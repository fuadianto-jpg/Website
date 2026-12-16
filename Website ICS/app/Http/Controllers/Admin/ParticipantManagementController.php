<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ParticipantManagementController extends Controller
{
    public function showOnline(int $id)
    {
        $onlineRequest = \DB::table('online_training_requests')->where('id', $id)->first();
        abort_unless($onlineRequest, 404);
        $batch = $onlineRequest->batch_id ? \App\Models\Batch::find($onlineRequest->batch_id) : null;
        return view('admin.participants.online-detail', compact('onlineRequest', 'batch'));
    }

    public function downloadOnlineDocument(int $id, string $document)
    {
        abort_unless(in_array($document, ['cv', 'ijazah', 'photo'], true), 404);
        $entry = \DB::table('online_training_requests')->where('id', $id)->first();
        $field = $document.'_path';
        abort_unless($entry && $entry->$field && \Storage::disk('local')->exists($entry->$field), 404);
        return \Storage::disk('local')->download($entry->$field);
    }
    public function index()
    {
        $participants = User::role('Participant')
            ->with(['participant', 'loginLogs' => function($q) {
                $q->latest()->limit(1);
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $certificationBatches = \App\Models\Batch::where('status', 'active')->where('batch_type', 'certification')->get();
        $recertificationBatches = \App\Models\Batch::where('status', 'active')->where('batch_type', 'recertification')->get();
            
        $onlineRequests = \DB::table('online_training_requests')->orderByDesc('created_at')->orderByDesc('id')->paginate(15, ['*'], 'requests_page');
        return view('admin.participants.index', compact('participants', 'certificationBatches', 'recertificationBatches', 'onlineRequests'));
    }
    
    public function show(User $user)
    {
        $participant = $user->participant;
        $registrations = $participant ? $participant->registrations()->with('batch', 'invoice')->get() : collect();
        $groupedRegistrations = $registrations->groupBy('batch_id');
        $certificationBatches = \App\Models\Batch::where('status', 'active')->where('batch_type', 'certification')->get();
        $recertificationBatches = \App\Models\Batch::where('status', 'active')->where('batch_type', 'recertification')->get();

        $activeReg = $registrations->sortByDesc('created_at')->first();
        $batchRegs = collect();
        if ($activeReg) {
            $batchRegs = $registrations->where('batch_id', $activeReg->batch_id);
        }

        $dashboardUser = $user;
        $isAdminView = true;

        return view('participant.dashboard', compact(
            'participant', 'registrations', 'groupedRegistrations', 
            'certificationBatches', 'recertificationBatches', 
            'activeReg', 'batchRegs', 'dashboardUser', 'isAdminView'
        ));
    }
    
    public function updatePassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed'
        ]);
        
        $user->update([
            'password' => Hash::make($request->password)
        ]);
        
        return redirect()->back()->with('success', 'Password berhasil diubah untuk ' . $user->name);
    }
    
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'Akun participant berhasil dihapus.');
    }

    public function storeManual(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:6',
            'phone' => 'required|string|max:15',
            'company_name' => 'nullable|string|max:100',
            'registration_type' => 'required|in:certification,recertification',
            'batch_id' => 'required|exists:batches,id',
            'recert_date' => 'required_if:registration_type,recertification|date',
            'status' => 'required|in:menunggu_verifikasi,menunggu_pembayaran,lunas',
        ]);

        \DB::beginTransaction();
        try {
            // 1. Create User
            $password = $request->password ?: 'password';
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => \Hash::make($password),
            ]);
            $user->assignRole('Participant');

            // 2. Create Participant Profile
            $participant = \App\Models\Participant::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'phone' => $request->phone,
                'company_name' => $request->company_name,
                'ktp_path' => null,
                'document_path' => null,
                'photo_path' => null,
            ]);

            // 3. Get Batch and create Registration(s)
            $createdRegistrations = [];
            
            $batch = \App\Models\Batch::findOrFail($request->batch_id);
            $methods = $batch->getIndividualMethods();
            $batchPrice = $batch->price;

            foreach ($methods as $method) {
                $regNumber = 'REG-' . date('Ymd') . '-' . sprintf('%04d', rand(1, 9999));
                
                $reg = \App\Models\Registration::create([
                    'participant_id' => $participant->id,
                    'registration_type' => $request->registration_type,
                    'registration_number' => $regNumber,
                    'status' => $request->status,
                    'batch_id' => $batch->id,
                    'method' => $method,
                    'level' => $batch->level,
                    'proposed_date' => $request->registration_type === 'recertification' ? clone \Carbon\Carbon::parse($request->recert_date) : null,
                ]);
                $createdRegistrations[] = $reg;
            }

            // 4. Create Invoice
            $invNumber = 'INV-' . date('Y') . '-' . sprintf('%05d', rand(1, 99999));
            $invStatus = 'unpaid';
            if ($request->status === 'lunas') {
                $invStatus = 'paid';
            }

            $invoice = \App\Models\Invoice::create([
                'participant_id' => $participant->id,
                'registration_id' => $createdRegistrations[0]->id ?? 0,
                'invoice_number' => $invNumber,
                'amount' => $batchPrice,
                'status' => $invStatus,
            ]);

            // Update registration with invoice_id
            foreach ($createdRegistrations as $reg) {
                $reg->update(['invoice_id' => $invoice->id]);
            }

            \DB::commit();

            return redirect()->route('admin.participants.index')->with('success', 'Peserta baru berhasil didaftarkan secara manual.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => 'Gagal mendaftarkan peserta: ' . $e->getMessage()]);
        }
    }
}
