<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Invoice;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    // Document & Payment Verifications
    public function index()
    {
        $user = auth()->user();
        
        $registrations = collect();
        $invoices = collect();

        if ($user->hasAnyRole(['Superadmin', 'Admin Training'])) {
            $registrations = Registration::with('participant.user', 'batch')
                ->where('status', 'menunggu_verifikasi')
                ->orderBy('created_at', 'asc')
                ->paginate(10, ['*'], 'doc_page');
        }

        if ($user->hasAnyRole(['Superadmin', 'Admin Keuangan'])) {
            $invoices = Invoice::with(['participant.user', 'registrations.batch'])
                ->where('status', 'pending')
                ->orderBy('updated_at', 'asc')
                ->paginate(10, ['*'], 'pay_page');
        }

        return view('admin.verifications.index', compact('registrations', 'invoices'));
    }

    public function verifyDocument($id)
    {
        $registration = Registration::findOrFail($id);

        // Also update sibling registrations from the same batch+participant (bundle)
        Registration::where('batch_id', $registration->batch_id)
            ->where('participant_id', $registration->participant_id)
            ->where('status', 'menunggu_verifikasi')
            ->update(['status' => 'menunggu_pembayaran']);

        return redirect()->route('admin.verifications.index')->with('success', 'Berkas pendaftaran berhasil diverifikasi. Status diperbarui menjadi Menunggu Pembayaran.');
    }

    public function rejectDocument($id)
    {
        $registration = Registration::findOrFail($id);

        // Also reject sibling registrations from the same batch+participant (bundle)
        Registration::where('batch_id', $registration->batch_id)
            ->where('participant_id', $registration->participant_id)
            ->where('status', 'menunggu_verifikasi')
            ->update(['status' => 'dokumen_ditolak']);

        return redirect()->route('admin.verifications.index')->with('success', 'Berkas pendaftaran berhasil ditolak.');
    }

    public function verifyPayment($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->update([
            'status' => 'paid'
        ]);

        $invoice->registrations()->update([
            'status' => 'lunas'
        ]);

        return redirect()->route('admin.verifications.index', ['tab' => 'payments'])->with('success', 'Pembayaran berhasil diverifikasi. Status pendaftaran diperbarui menjadi Lunas.');
    }
}
