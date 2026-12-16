<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ParticipantController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'company' => 'nullable|string|max:100',
            'registration_type' => 'required|in:certification,recertification',
            'batch_ids' => 'required_if:registration_type,certification|array|min:1',
            'batch_ids.*' => 'exists:batches,id',
            'recert_batch_ids' => 'required_if:registration_type,recertification|array|min:1',
            'recert_batch_ids.*' => 'exists:batches,id',
            'recert_date' => 'required_if:registration_type,recertification|date',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'batch_ids.required_if' => 'Pilih setidaknya satu batch sertifikasi.',
            'recert_batch_ids.required_if' => 'Pilih setidaknya satu batch re-sertifikasi.',
            'recert_date.required_if' => 'Tentukan tanggal yang diinginkan.',
        ]);

        DB::beginTransaction();

        try {
            $user = Auth::user();

            // Update User name
            $user->update([
                'name' => $request->name,
            ]);

            // Create participant profile (documents & NIK are null initially)
            $participant = Participant::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'phone' => $request->phone,
                'identity_number' => null,
                'company_name' => $request->company,
                'ktp_path' => null,
                'document_path' => null,
                'photo_path' => null,
            ]);

            // Create Registration(s) — expand bundles into individual method registrations
            $totalAmount = 0;
            $createdRegistrations = [];
            $regType = $request->registration_type;
            $batchIds = $regType === 'certification' ? $request->batch_ids : $request->recert_batch_ids;

            foreach ($batchIds as $batchId) {
                $batch = Batch::findOrFail($batchId);
                $methods = $batch->getIndividualMethods();

                foreach ($methods as $method) {
                    $regNumber = 'REG-' . date('Ymd') . '-' . sprintf('%04d', rand(1, 9999));
                    
                    $reg = Registration::create([
                        'participant_id' => $participant->id,
                        'registration_type' => $regType,
                        'registration_number' => $regNumber,
                        'status' => 'menunggu_verifikasi',
                        'batch_id' => $batch->id,
                        'method' => $method,
                        'level' => $batch->level,
                        'proposed_date' => $regType === 'recertification' ? clone \Carbon\Carbon::parse($request->recert_date) : null,
                    ]);
                    $createdRegistrations[] = $reg;
                }
                $totalAmount += $batch->price;
            }

            // Create Invoice
            $invNumber = 'INV-' . date('Y') . '-' . sprintf('%05d', rand(1, 99999));
            $invoice = Invoice::create([
                'participant_id' => $participant->id,
                'registration_id' => $createdRegistrations[0]->id ?? 0, // Dummy value for SQLite NOT NULL constraint
                'invoice_number' => $invNumber,
                'amount' => $totalAmount,
                'status' => 'unpaid',
            ]);

            // Update registration with invoice_id
            foreach ($createdRegistrations as $reg) {
                $reg->update(['invoice_id' => $invoice->id]);
            }

            DB::commit();

            return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil dikirim. Silakan lengkapi profil dan berkas persyaratan Anda di dashboard.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function addRegistration(Request $request)
    {
        $user = Auth::user();
        $participant = $user->participant;

        if (!$participant) {
            return redirect()->route('dashboard')->with('error', 'Profil peserta tidak ditemukan.');
        }

        $request->validate([
            'registration_type' => 'required|in:certification,recertification',
            'batch_ids' => 'required_if:registration_type,certification|array|min:1',
            'batch_ids.*' => 'exists:batches,id',
            'recert_batch_ids' => 'required_if:registration_type,recertification|array|min:1',
            'recert_batch_ids.*' => 'exists:batches,id',
            'recert_date' => 'required_if:registration_type,recertification|date',
        ], [
            'batch_ids.required_if' => 'Pilih setidaknya satu batch sertifikasi.',
            'recert_batch_ids.required_if' => 'Pilih setidaknya satu batch re-sertifikasi.',
            'recert_date.required_if' => 'Tentukan tanggal yang diinginkan.',
        ]);

        DB::beginTransaction();

        try {
            $totalAmount = 0;
            $createdRegistrations = [];
            $regType = $request->registration_type;
            $batchIds = $regType === 'certification' ? $request->batch_ids : $request->recert_batch_ids;

            foreach ($batchIds as $batchId) {
                $batch = Batch::findOrFail($batchId);
                $methods = $batch->getIndividualMethods();

                foreach ($methods as $method) {
                    $regNumber = 'REG-' . date('Ymd') . '-' . sprintf('%04d', rand(1, 9999));
                    
                    $reg = Registration::create([
                        'participant_id' => $participant->id,
                        'registration_type' => $regType,
                        'registration_number' => $regNumber,
                        'status' => 'menunggu_verifikasi',
                        'batch_id' => $batch->id,
                        'method' => $method,
                        'level' => $batch->level,
                        'proposed_date' => $regType === 'recertification' ? clone \Carbon\Carbon::parse($request->recert_date) : null,
                    ]);
                    $createdRegistrations[] = $reg;
                }
                $totalAmount += $batch->price;
            }

            $invNumber = 'INV-' . date('Y') . '-' . sprintf('%05d', rand(1, 99999));
            $invoice = Invoice::create([
                'participant_id' => $participant->id,
                'registration_id' => $createdRegistrations[0]->id ?? 0, // Dummy value for SQLite NOT NULL constraint
                'invoice_number' => $invNumber,
                'amount' => $totalAmount,
                'status' => 'unpaid',
            ]);

            foreach ($createdRegistrations as $reg) {
                $reg->update(['invoice_id' => $invoice->id]);
            }

            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Pendaftaran program baru berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function uploadDocuments(Request $request)
    {
        $user = Auth::user();
        
        // If an admin is uploading on behalf of a participant, they should pass participant_id
        if ($request->has('participant_id') && $user->hasRole(['Superadmin', 'Admin Training', 'Admin Keuangan'])) {
            $participant = \App\Models\Participant::find($request->participant_id);
        } else {
            $participant = $user->participant;
        }

        if (!$participant) {
            return redirect()->route('dashboard')->with('error', 'Profil peserta tidak ditemukan.');
        }



        $rules = [
            'cv' => ($participant->ktp_path ? 'nullable|' : 'required|') . 'file|mimes:pdf,doc,docx|max:2048',
            'ijazah' => ($participant->document_path ? 'nullable|' : 'required|') . 'file|mimes:pdf,jpg,jpeg,png|max:2048',
            'photo' => ($participant->photo_path ? 'nullable|' : 'required|') . 'file|image|mimes:jpg,jpeg,png|max:2048',
        ];

        $messages = [
            'cv.required' => 'File CV wajib diunggah.',
            'cv.file' => 'CV harus berupa file.',
            'cv.mimes' => 'Format CV harus berupa PDF, DOC, atau DOCX.',
            'cv.max' => 'Ukuran CV tidak boleh melebihi 2MB.',
            
            'ijazah.required' => 'File Ijazah wajib diunggah.',
            'ijazah.file' => 'Ijazah harus berupa file.',
            'ijazah.mimes' => 'Format Ijazah harus berupa PDF, JPG, JPEG, atau PNG.',
            'ijazah.max' => 'Ukuran Ijazah tidak boleh melebihi 2MB.',
            
            'photo.required' => 'File Foto wajib diunggah.',
            'photo.file' => 'Foto harus berupa file.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Format Foto harus berupa JPG, JPEG, atau PNG.',
            'photo.max' => 'Ukuran Foto tidak boleh melebihi 2MB.',
        ];

        $request->validate($rules, $messages);

        $updateData = [];

        if ($request->hasFile('cv')) {
            $updateData['ktp_path'] = $request->file('cv')->store('documents/cv', 'public');
        }

        if ($request->hasFile('ijazah')) {
            $updateData['document_path'] = $request->file('ijazah')->store('documents/ijazah', 'public');
        }

        if ($request->hasFile('photo')) {
            $updateData['photo_path'] = $request->file('photo')->store('documents/photo', 'public');
        }

        $participant->update($updateData);

        return redirect()->route('dashboard', ['tab' => 'document'])->with('success', 'Profil dan berkas persyaratan berhasil disimpan.');
    }

    public function uploadProof(Request $request, $invoiceId)
    {
        $request->validate([
            'payment_proof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'payment_proof.required' => 'Bukti pembayaran wajib diunggah.',
            'payment_proof.file' => 'Bukti pembayaran harus berupa file.',
            'payment_proof.mimes' => 'Format bukti pembayaran harus berupa PDF, JPG, JPEG, atau PNG.',
            'payment_proof.max' => 'Ukuran bukti pembayaran tidak boleh melebihi 2MB.',
        ]);

        $invoice = Invoice::findOrFail($invoiceId);

        $user = Auth::user();
        
        // Check if user owns this invoice or is an admin
        if ($invoice->participant->user_id !== $user->id && !$user->hasRole(['Superadmin', 'Admin Training', 'Admin Keuangan'])) {
            abort(403);
        }

        $path = $request->file('payment_proof')->store('payments', 'public');

        $invoice->update([
            'proof_of_payment_path' => $path,
            'status' => 'pending',
        ]);

        // Update registration status to waiting verification
        $invoice->registrations()->update([
            'status' => 'menunggu_verifikasi_pembayaran',
        ]);

        return redirect()->route('dashboard', ['tab' => 'payment'])->with('success', 'Bukti transfer berhasil diunggah. Menunggu validasi keuangan.');
    }

    public function updateAccount(Request $request)
    {
        $user = Auth::user();
        
        // Admin updating on behalf of a participant
        if ($request->has('participant_id') && $user->hasRole(['Superadmin', 'Admin Training', 'Admin Keuangan'])) {
            $participant = \App\Models\Participant::find($request->participant_id);
            if (!$participant) {
                return back()->with('error', 'Peserta tidak ditemukan.');
            }
            $targetUser = $participant->user;
        } else {
            $participant = $user->participant;
            $targetUser = $user;
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // Update Participant Details
        if ($participant) {
            $participant->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'company_name' => $request->company_name,
            ]);
        }

        // Update User Details
        $updateData = ['name' => $request->name];
        if ($request->filled('password')) {
            $updateData['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }
        $targetUser->update($updateData);

        return redirect()->route('dashboard', ['tab' => 'account'])->with('success', 'Informasi akun berhasil diperbarui.');
    }

    public function saveEyeTestScore(Request $request, $id)
    {
        $request->validate([
            'score' => 'required|integer|min:0'
        ]);

        $registration = Registration::findOrFail($id);
        
        $user = auth()->user();
        if ($user->hasRole('Participant') && $registration->participant_id !== optional($user->participant)->id) {
            abort(403, 'Unauthorized');
        }

        $registration->update([
            'shade_of_grey_score' => $request->score
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nilai tes mata berhasil disimpan.',
            'score' => $request->score
        ]);
    }

    public function saveColorBlindnessScore(Request $request, $id)
    {
        $request->validate([
            'score' => 'required|integer|min:0'
        ]);

        $registration = Registration::findOrFail($id);
        
        $user = auth()->user();
        if ($user->hasRole('Participant') && $registration->participant_id !== optional($user->participant)->id) {
            abort(403, 'Unauthorized');
        }

        $registration->update([
            'color_blindness_score' => $request->score
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nilai tes buta warna berhasil disimpan.',
            'score' => $request->score
        ]);
    }

    public function saveNearVisionScore(Request $request, $id)
    {
        $request->validate([
            'score' => 'required|integer|min:0',
            'corrected' => 'required|boolean'
        ]);

        $registration = Registration::findOrFail($id);
        
        $user = auth()->user();
        if ($user->hasRole('Participant') && $registration->participant_id !== optional($user->participant)->id) {
            abort(403, 'Unauthorized');
        }

        $registration->update([
            'near_vision_score' => $request->score,
            'near_vision_corrected' => $request->corrected
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nilai tes penglihatan dekat berhasil disimpan.',
            'score' => $request->score,
            'corrected' => $request->corrected
        ]);
    }
}
