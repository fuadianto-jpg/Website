<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OnlineTrainingRequestController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validateWithBag('onlineRegistration', [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:15'],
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
                    'participant_id' => $participant->id, 'name' => $data['name'], 'email' => null, 'phone' => $data['phone'],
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
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete(array_values($stored));
            report($exception);
            return back()->withInput($request->except(['cv', 'ijazah', 'photo']))->withErrors(['submit' => 'Your registration could not be saved. Please try again and select your documents again.'], 'onlineRegistration');
        }
        return redirect()->route($page)->with('online_registration_success', 'Your registration request has been received. The SQT team will contact you to confirm availability.')->withFragment('schedule');
    }
}
