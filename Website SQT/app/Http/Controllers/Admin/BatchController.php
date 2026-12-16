<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Registration;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    public function index(Request $request)
    {
        $certQuery = Batch::where('batch_type', 'certification');
        
        if ($request->filled('month')) {
            $certQuery->whereMonth('start_date', $request->month);
        }

        if ($request->filled('year')) {
            $certQuery->whereYear('start_date', $request->year);
        }
        
        $certificationBatches = $certQuery->orderBy('start_date', 'desc')
            ->paginate(10, ['*'], 'cert_page');
            
        $recertificationBatches = Batch::where('batch_type', 'recertification')->orderBy('start_date', 'desc')->paginate(10, ['*'], 'recert_page');

        $years = Batch::where('batch_type', 'certification')
            ->pluck('start_date')
            ->map(fn($date) => \Carbon\Carbon::parse($date)->year)
            ->unique()
            ->sortDesc()
            ->values();

        return view('admin.batches.index', compact('certificationBatches', 'recertificationBatches', 'years'));
    }

    public function create()
    {
        $templates = \App\Models\BatchTemplate::orderBy('name')->get();
        return view('admin.batches.create', compact('templates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'batch_type' => 'required|in:certification,recertification',
            'method' => 'required|string|max:100', // Batch Name
            'methods' => 'required|array|min:1',
            'methods.*' => 'string',
            'level' => 'required|string|max:20',
            'start_date' => 'required_if:batch_type,certification|nullable|date',
            'end_date' => 'required_if:batch_type,certification|nullable|date|after_or_equal:start_date',
            'location' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:1',
            'status' => 'required_if:batch_type,certification|nullable|in:active,inactive,completed',
            'training_dates' => 'nullable|array',
            'training_dates.*.start' => 'nullable|date',
            'training_dates.*.end' => 'nullable|date|after_or_equal:training_dates.*.start',
            'lecture' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:50',
            'training_days' => 'nullable|integer|min:1|max:365',
        ]);

        $data = $request->all();
        $data['bundle_methods'] = $request->methods;
        $data['training_dates'] = $request->batch_type === 'recertification' ? null : $request->training_dates;
        
        if ($request->batch_type === 'recertification') {
            $data['start_date'] = date('Y-01-01');
            $data['end_date'] = date('Y-12-31');
            $data['status'] = 'active';
            $data['lecture'] = null;
        }

        Batch::create($data);

        return redirect()->route('admin.batches.index')->with('success', 'Batch berhasil ditambahkan.');
    }

    public function edit(Batch $batch)
    {
        $templates = \App\Models\BatchTemplate::orderBy('name')->get();
        return view('admin.batches.edit', compact('batch', 'templates'));
    }

    public function update(Request $request, Batch $batch)
    {
        $request->validate([
            'batch_type' => 'required|in:certification,recertification',
            'method' => 'required|string|max:100',
            'methods' => 'required|array|min:1',
            'methods.*' => 'string',
            'level' => 'required|string|max:20',
            'start_date' => 'required_if:batch_type,certification|nullable|date',
            'end_date' => 'required_if:batch_type,certification|nullable|date|after_or_equal:start_date',
            'location' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:1',
            'status' => 'required_if:batch_type,certification|nullable|in:active,inactive,completed',
            'training_dates' => 'nullable|array',
            'training_dates.*.start' => 'nullable|date',
            'training_dates.*.end' => 'nullable|date|after_or_equal:training_dates.*.start',
            'lecture' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:50',
            'training_days' => 'nullable|integer|min:1|max:365',
        ]);

        $data = $request->all();
        $data['bundle_methods'] = $request->methods;
        $data['training_dates'] = $request->batch_type === 'recertification' ? null : $request->training_dates;

        if ($request->batch_type === 'recertification') {
            $data['start_date'] = date('Y-01-01');
            $data['end_date'] = date('Y-12-31');
            $data['status'] = 'active';
            $data['lecture'] = null;
        }

        $batch->update($data);

        return redirect()->route('admin.batches.index')->with('success', 'Batch berhasil diperbarui.');
    }

    public function destroy(Batch $batch)
    {
        $batch->delete();
        return redirect()->route('admin.batches.index')->with('success', 'Batch berhasil dihapus.');
    }

    public function show(Batch $batch)
    {
        // Load all registrations for this batch
        $registrations = Registration::with('participant.user')
            ->where('batch_id', $batch->id)
            ->get();
            
        return view('admin.batches.show', compact('batch', 'registrations'));
    }

    public function updateScore(Request $request, Registration $registration)
    {
        $request->validate([
            'score_general' => 'nullable|numeric|min:0|max:100',
            'score_specific' => 'nullable|numeric|min:0|max:100',
            'score_practical' => 'nullable|numeric|min:0|max:100',
            'near_vision_score' => 'nullable|integer',
            'near_vision_corrected' => 'nullable|integer',
            'color_blindness_score' => 'nullable|integer',
        ]);

        $scoreGeneral = $request->score_general;
        $scoreSpecific = $request->score_specific;
        $scorePractical = $request->score_practical;

        $passingStatus = 'menunggu';
        if ($scoreGeneral !== null && $scoreSpecific !== null && $scorePractical !== null) {
            $average = ($scoreGeneral + $scoreSpecific + $scorePractical) / 3;
            $passingStatus = $average >= 80 ? 'lulus' : 'tidak_lulus';
        }

        $registration->update([
            'score_general' => $scoreGeneral,
            'score_specific' => $scoreSpecific,
            'score_practical' => $scorePractical,
            'score' => isset($average) ? $average : null,
            'passing_status' => $passingStatus,
            'attendance_completed' => $request->boolean('attendance_completed'),
            'near_vision_score' => $request->filled('near_vision_score') ? $request->near_vision_score : null,
            'near_vision_corrected' => $request->filled('near_vision_corrected') ? $request->near_vision_corrected : 0,
            'color_blindness_score' => $request->filled('color_blindness_score') ? $request->color_blindness_score : null,
            'scores_updated_at' => now(),
        ]);

        return redirect()->route('admin.batches.show', $registration->batch_id)->with('success', 'Nilai dan status kehadiran berhasil disimpan.');
    }

    public function attendancePdf(Batch $batch)
    {
        $registrations = Registration::with('participant.user')->where('batch_id', $batch->id)->get();
        return view('pdf.batch_attendance', compact('batch', 'registrations'));
    }

    public function receiptPdf(Batch $batch)
    {
        $registrations = Registration::with('participant.user')->where('batch_id', $batch->id)->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.batch_receipt', compact('batch', 'registrations'))
            ->setPaper('a4', 'portrait');
        return $pdf->stream('Tanda_Terima_' . str_replace(' ', '_', $batch->method) . '.pdf');
    }
}
