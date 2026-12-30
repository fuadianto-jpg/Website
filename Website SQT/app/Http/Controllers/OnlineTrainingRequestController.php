<?php

namespace App\Http\Controllers;

use App\Mail\AdminNewTrainingRegistrationNotification;
use App\Mail\OnlineTrainingRegistrationConfirmation;
use App\Models\Batch;
use App\Models\Participant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OnlineTrainingRequestController extends Controller
{
    public function store(Request $request)
    {
        Batch::syncScheduleStatuses();

        $data = $request->validateWithBag('onlineRegistration', [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:15'],
            'email' => ['required_if:applicant_type,individual', 'nullable', 'email', 'max:254'],
            'applicant_type' => ['required', Rule::in(['individual', 'company'])],
            'company' => ['required_if:applicant_type,company', 'nullable', 'string', 'max:100'],
            'contact_name' => ['required_if:applicant_type,company', 'nullable', 'string', 'max:150'],
            'contact_phone' => ['required_if:applicant_type,company', 'nullable', 'string', 'max:30'],
            'contact_email' => ['required_if:applicant_type,company', 'nullable', 'email', 'max:254'],
            'registration_type' => ['required', Rule::in(['certification', 'recertification'])],
            'batch_id' => ['required_if:registration_type,certification', 'nullable', 'integer', Rule::exists('batches', 'id')->where('status', 'active')->where('batch_type', $request->input('registration_type'))->where('method', $request->input('training'))->where(fn ($query) => $query->whereDate('start_date', '>=', today('Asia/Makassar')->toDateString()))],
            'proposed_date' => ['required_if:registration_type,recertification', 'nullable', 'date'],
            'training' => ['required', Rule::in(['PT & MT Level II', 'UT Level II', 'UT Thickness Gauging'])],
            'notes' => ['nullable', 'string', 'max:2000'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
            'ijazah' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'return_page' => ['required', Rule::in(['home', 'training'])],
        ]);
        $page = $data['return_page'];
        $stored = [];
        try {
            foreach (['cv', 'ijazah', 'photo'] as $field) {
                $path = $request->file($field)->store('online-enrollment/'.$field, 'local');
                if (! $path) { throw new \RuntimeException('Upload failed.'); }
                $stored[$field] = $path;
            }
            DB::transaction(function () use ($data, $stored) {
                $participant = Participant::create(['name' => $data['name'], 'phone' => $data['phone'], 'company_name' => $data['company'] ?? null, 'ktp_path' => null, 'document_path' => null, 'photo_path' => null]);
                DB::table('online_training_requests')->insert([
                    'participant_id' => $participant->id, 'name' => $data['name'], 'email' => $data['applicant_type'] === 'individual' ? $data['email'] : null, 'phone' => $data['phone'],
                    'company' => $data['applicant_type'] === 'company' ? $data['company'] : null, 'applicant_type' => $data['applicant_type'],
                    'contact_name' => $data['applicant_type'] === 'company' ? $data['contact_name'] : null,
                    'contact_phone' => $data['applicant_type'] === 'company' ? $data['contact_phone'] : null,
                    'contact_email' => $data['applicant_type'] === 'company' ? $data['contact_email'] : null,
                    'registration_type' => $data['registration_type'], 'batch_id' => $data['batch_id'] ?? null,
                    'proposed_date' => $data['proposed_date'] ?? null, 'training' => $data['training'], 'notes' => $data['notes'] ?? null,
                    'cv_path' => $stored['cv'], 'ijazah_path' => $stored['ijazah'], 'photo_path' => $stored['photo'],
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            });
            $this->syncToGoogleSheets($data, $stored, $request);
            $this->sendConfirmationEmail($data);
            $this->sendAdminNotificationEmail($data);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete(array_values($stored));
            report($exception);
            return back()->withInput($request->except(['cv', 'ijazah', 'photo']))->withErrors(['submit' => 'Your registration could not be saved. Please try again and select your documents again.'], 'onlineRegistration');
        }
        $recipientEmail = $data['applicant_type'] === 'company' ? ($data['contact_email'] ?? null) : ($data['email'] ?? null);

        return redirect()->route($page)
            ->with('online_registration_success', 'Your registration request has been received. The SQT team will contact you to confirm availability.')
            ->with('online_registration_summary', [
                'name' => $data['name'],
                'training' => $data['training'],
                'email' => $recipientEmail,
            ])
            ->withFragment('schedule');
    }

    private function sendConfirmationEmail(array $data): void
    {
        $recipientEmail = $data['applicant_type'] === 'company'
            ? ($data['contact_email'] ?? null)
            : ($data['email'] ?? null);

        if (empty($recipientEmail)) {
            return;
        }

        try {
            $batch = !empty($data['batch_id']) ? Batch::find($data['batch_id']) : null;
            $scheduleLabel = $batch
                ? trim(($batch->batch_number ? 'Batch #' . $batch->batch_number . ' · ' : '') . $batch->start_date->format('d M Y') . ' – ' . $batch->end_date->format('d M Y'))
                : (!empty($data['proposed_date']) ? 'Preferred date: ' . $data['proposed_date'] : 'To be confirmed');

            Mail::to($recipientEmail)->send(new OnlineTrainingRegistrationConfirmation([
                'recipient_name' => $data['applicant_type'] === 'company' ? ($data['contact_name'] ?: $data['name']) : $data['name'],
                'participant_name' => $data['name'],
                'company' => $data['applicant_type'] === 'company' ? ($data['company'] ?? null) : null,
                'registration_type_label' => $data['registration_type'] === 'recertification' ? 'Renewal / Recertification' : 'Initial Certification',
                'training' => $data['training'],
                'schedule_label' => $scheduleLabel,
            ]));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private function sendAdminNotificationEmail(array $data): void
    {
        $adminEmail = (string) config('mail.from.address', 'admin@saranaqt.com');
        if (empty($adminEmail)) {
            return;
        }

        try {
            $batch = !empty($data['batch_id']) ? Batch::find($data['batch_id']) : null;
            $scheduleLabel = $batch
                ? trim(($batch->batch_number ? 'Batch #' . $batch->batch_number . ' · ' : '') . $batch->start_date->format('d M Y') . ' – ' . $batch->end_date->format('d M Y'))
                : (!empty($data['proposed_date']) ? 'Preferred date: ' . $data['proposed_date'] : 'To be confirmed');

            Mail::to($adminEmail)->send(new AdminNewTrainingRegistrationNotification([
                'applicant_type_label' => $data['applicant_type'] === 'company' ? 'Company' : 'Individual',
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['applicant_type'] === 'company' ? ($data['contact_email'] ?? null) : ($data['email'] ?? null),
                'company' => $data['applicant_type'] === 'company' ? ($data['company'] ?? null) : null,
                'contact_name' => $data['contact_name'] ?? null,
                'contact_phone' => $data['contact_phone'] ?? null,
                'registration_type_label' => $data['registration_type'] === 'recertification' ? 'Renewal / Recertification' : 'Initial Certification',
                'training' => $data['training'],
                'schedule_label' => $scheduleLabel,
                'notes' => $data['notes'] ?? null,
            ]));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private function syncToGoogleSheets(array $data, array $stored, Request $request): void
    {
        $webhookUrl = config('services.google_sheets.webhook_url');
        if (empty($webhookUrl)) {
            return;
        }

        try {
            $batch = !empty($data['batch_id']) ? Batch::find($data['batch_id']) : null;
            $batchLabel = $batch
                ? trim(($batch->batch_number ? 'Batch #' . $batch->batch_number . ' · ' : '') . $batch->start_date->format('d M Y') . ' – ' . $batch->end_date->format('d M Y'))
                : '';

            if ($data['registration_type'] === 'recertification') {
                $refDate = !empty($data['proposed_date'])
                    ? Carbon::parse($data['proposed_date'])
                    : now('Asia/Makassar');
                $folderYear = $refDate->format('Y');
                $folderBatch = $refDate->format('F');
            } else {
                $folderYear = $batch?->start_date?->format('Y') ?? now('Asia/Makassar')->format('Y');
                $folderBatch = $batch
                    ? trim(($batch->batch_number ? 'Batch #' . $batch->batch_number . ' - ' : '') . $batch->method)
                    : $data['training'];
            }

            $encodeFile = function (string $field) use ($stored, $request): array {
                $file = $request->file($field);
                $bytes = Storage::disk('local')->get($stored[$field]);
                return [
                    'filename' => $file ? $file->getClientOriginalName() : basename($stored[$field]),
                    'mime' => $file ? ($file->getMimeType() ?: 'application/octet-stream') : 'application/octet-stream',
                    'base64' => base64_encode($bytes),
                ];
            };

            Http::timeout(30)->post($webhookUrl, [
                'secret' => config('services.google_sheets.secret'),
                'registered_at' => now('Asia/Makassar')->format('Y-m-d H:i:s'),
                'applicant_type' => $data['applicant_type'],
                'name' => $data['name'],
                'email' => $data['applicant_type'] === 'individual' ? ($data['email'] ?? '') : '',
                'phone' => $data['phone'],
                'company' => $data['applicant_type'] === 'company' ? ($data['company'] ?? '') : '',
                'contact_name' => $data['applicant_type'] === 'company' ? ($data['contact_name'] ?? '') : '',
                'contact_phone' => $data['applicant_type'] === 'company' ? ($data['contact_phone'] ?? '') : '',
                'contact_email' => $data['applicant_type'] === 'company' ? ($data['contact_email'] ?? '') : '',
                'registration_type' => $data['registration_type'],
                'training' => $data['training'],
                'batch_label' => $batchLabel,
                'folder_year' => $folderYear,
                'folder_batch' => $folderBatch,
                'proposed_date' => $data['proposed_date'] ?? '',
                'notes' => $data['notes'] ?? '',
                'files' => [
                    'cv' => $encodeFile('cv'),
                    'ijazah' => $encodeFile('ijazah'),
                    'photo' => $encodeFile('photo'),
                ],
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
