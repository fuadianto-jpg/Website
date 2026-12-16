<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class GraduationController extends Controller
{
    public function index(Request $request)
    {
        // Fetch participants who are paid (lunas) or already graded
        $certQuery = Registration::with('participant.user', 'batch')
            ->whereIn('status', ['lunas', 'completed'])
            ->where('registration_type', 'certification');

        if ($request->filled('month')) {
            $certQuery->whereHas('batch', function($q) use ($request) {
                $q->whereMonth('start_date', $request->month);
            });
        }
        
        if ($request->filled('year')) {
            $certQuery->whereHas('batch', function($q) use ($request) {
                $q->whereYear('start_date', $request->year);
            });
        }

        $certificationRegistrations = $certQuery->orderBy('updated_at', 'desc')
            ->paginate(10, ['*'], 'cert_page');

        $recertQuery = Registration::with('participant.user', 'batch')
            ->whereIn('status', ['lunas', 'completed'])
            ->where('registration_type', 'recertification');

        if ($request->filled('month')) {
            $recertQuery->whereHas('batch', function($q) use ($request) {
                $q->whereMonth('start_date', $request->month);
            });
        }
        
        if ($request->filled('year')) {
            $recertQuery->whereHas('batch', function($q) use ($request) {
                $q->whereYear('start_date', $request->year);
            });
        }

        $recertificationRegistrations = $recertQuery->orderBy('updated_at', 'desc')
            ->paginate(10, ['*'], 'recert_page');

        $years = \App\Models\Batch::pluck('start_date')
            ->map(fn($date) => \Carbon\Carbon::parse($date)->year)
            ->unique()
            ->sortDesc()
            ->values();

        return view('admin.graduations.index', compact('certificationRegistrations', 'recertificationRegistrations', 'years'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'score' => 'required|integer|between:0,100',
            'passing_status' => 'required|in:lulus,tidak_lulus',
            'initial_training_start' => 'nullable|date',
            'initial_training_end' => 'nullable|date',
            'previous_training_note' => 'nullable|string',
        ]);

        $registration = Registration::findOrFail($id);
        
        $certNumber = null;
        if ($request->passing_status === 'lulus') {
            $certNumber = $registration->certificate_number ?: $this->generateCertificateNumber($registration);
        }

        $registration->update([
            'score' => $request->score,
            'passing_status' => $request->passing_status,
            'certificate_number' => $certNumber,
            'initial_training_start' => $request->initial_training_start,
            'initial_training_end' => $request->initial_training_end,
            'previous_training_note' => $request->previous_training_note,
            'status' => 'completed', // mark flow as completed
        ]);

        return redirect()->route('admin.graduations.index')->with('success', 'Hasil ujian berhasil disimpan.');
    }

    private function generateCertificateNumber($registration)
    {
        $year = date('y');
        $fullYear = date('Y');

        $countThisYear = Registration::whereNotNull('certificate_number')
            ->whereYear('updated_at', $fullYear)
            ->count();
        $sequence = str_pad($countThisYear + 1, 4, '0', STR_PAD_LEFT);

        $methodRaw = $registration->batch ? $registration->batch->method : $registration->method;
        
        $ndtMethod = \App\Models\NdtMethod::where('name', $methodRaw)->first();
        $methodCode = $ndtMethod ? $ndtMethod->code : strtoupper(substr($methodRaw, 0, 2));

        $typeCode = $registration->registration_type === 'recertification' ? 'R' : 'N';

        return "{$sequence}/{$methodCode}/{$typeCode}/{$year}";
    }

    public function downloadSkl($id)
    {
        $registration = Registration::with('participant.user', 'batch')->findOrFail($id);
        
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($registration->participant->user_id !== $user->id && !$user->hasRole(['Superadmin', 'Admin Training'])) {
            abort(403);
        }
        
        return view('pdf.skl', compact('registration'));
    }

    public function downloadCertificate($id)
    {
        $registration = Registration::with('participant.user', 'batch')->findOrFail($id);

        $user = \Illuminate\Support\Facades\Auth::user();
        if ($registration->participant->user_id !== $user->id && !$user->hasRole(['Superadmin', 'Admin Training'])) {
            abort(403);
        }

        if (! $user->hasRole(['Superadmin', 'Admin Training']) && $registration->isCompanyRegistration()) {
            abort(403, 'Sertifikat diserahkan melalui penanggung jawab perusahaan.');
        }

        if ($registration->passing_status !== 'lulus') {
            return back()->with('error', 'Peserta belum dinyatakan lulus.');
        }
        
        if ($registration->registration_type === 'recertification') {
            return view('pdf.certificate_recert', compact('registration'));
        }

        return view('pdf.certificate_cert', compact('registration'));
    }

    public function downloadIdCard($id)
    {
        $registration = Registration::with('participant.user', 'batch')->findOrFail($id);
        
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($registration->participant->user_id !== $user->id && !$user->hasRole(['Superadmin', 'Admin Training'])) {
            abort(403);
        }
        
        $allRegistrations = Registration::where('participant_id', $registration->participant_id)
            ->where('passing_status', 'lulus')
            ->get();

        return view('pdf.idcard', compact('registration', 'allRegistrations'));
    }
    public function downloadAttendance($id)
    {
        $registration = Registration::with('participant.user', 'batch')->findOrFail($id);
        
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($registration->participant->user_id !== $user->id && !$user->hasRole(['Superadmin', 'Admin Training'])) {
            abort(403);
        }
        
        return view('pdf.attendance', compact('registration'));
    }

    public function printIdCards(Request $request)
    {
        $ids = $request->input('ids', []);
        
        $registrations = Registration::with(['participant.user', 'batch', 'participant.registrations.batch'])
            ->whereIn('id', $ids)
            ->where('passing_status', 'lulus')
            ->get();
            
        // Check if all registrations belong to the same batch
        $batch = null;
        if ($registrations->isNotEmpty()) {
            $batchIds = $registrations->pluck('batch_id')->unique();
            if ($batchIds->count() === 1) {
                $batch = $registrations->first()->batch;
            }
        }
            
        return view('admin.graduations.print_id_cards', compact('registrations', 'batch', 'ids'));
    }

    public function printIdCardsContent(Request $request)
    {
        $ids = $request->input('ids', []);
        
        $registrations = Registration::with(['participant.user', 'batch', 'participant.registrations.batch'])
            ->whereIn('id', $ids)
            ->where('passing_status', 'lulus')
            ->get();
            
        return view('admin.graduations.print_id_cards_content', compact('registrations'));
    }
}
