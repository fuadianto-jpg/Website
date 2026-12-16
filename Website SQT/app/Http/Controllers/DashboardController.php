<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Batch;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('Admin Website') && ! $user->hasRole('Superadmin')) {
            return redirect()->route('website-dashboard');
        }

        if ($user->hasRole(['Superadmin', 'Admin Training', 'Admin Keuangan'])) {
            $totalParticipants = \App\Models\Participant::count();
            $activeBatches = \App\Models\Batch::where('status', 'active')->count();
            $pendingVerificationsCount = \App\Models\Registration::where('status', 'menunggu_verifikasi')->count();
            $overdueInvoicesCount = \App\Models\Invoice::where('status', 'unpaid')->count();

            // Fetch top 5 pending verifications
            $pendingVerifications = \App\Models\Registration::with(['participant.user', 'batch'])
                ->whereIn('status', ['menunggu_verifikasi', 'dokumen_ditolak'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // Fetch top 5 pending payment verifications (invoices)
            $pendingPayments = \App\Models\Invoice::with(['participant.user', 'registrations.batch'])
                ->where('status', 'pending')
                ->orderBy('updated_at', 'asc')
                ->take(5)
                ->get();

            // Build recent activities dynamically
            $activities = [];

            // Get recent registrations
            $recentRegistrations = \App\Models\Registration::with(['participant.user', 'batch'])
                ->orderBy('created_at', 'desc')
                ->take(3)
                ->get();
            foreach ($recentRegistrations as $reg) {
                $activities[] = [
                    'icon' => 'receipt',
                    'icon_color' => 'text-surface-tint',
                    'title' => ($reg->participant->user->name ?? 'Unknown') . ' - Registered for ' . ($reg->batch->method ?? $reg->method),
                    'time' => $reg->created_at,
                    'subtitle' => $reg->created_at->diffForHumans() . ' • ' . ($reg->registration_number ?? 'Pending')
                ];
            }

            // Get recent approved payments
            $recentPayments = \App\Models\Invoice::with(['participant.user', 'registrations.batch'])
                ->where('status', 'paid')
                ->orderBy('updated_at', 'desc')
                ->take(3)
                ->get();
            foreach ($recentPayments as $inv) {
                $activities[] = [
                    'icon' => 'check_circle',
                    'icon_color' => 'text-green-600',
                    'title' => 'Payment Verified - ' . ($inv->participant->user->name ?? 'Unknown'),
                    'time' => $inv->updated_at,
                    'subtitle' => $inv->updated_at->diffForHumans() . ' • Invoice ' . $inv->invoice_number
                ];
            }

            // Sort activities by time descending
            usort($activities, function($a, $b) {
                return $b['time']->timestamp <=> $a['time']->timestamp;
            });
            $activities = array_slice($activities, 0, 5);

            return view('admin.dashboard', compact(
                'totalParticipants',
                'activeBatches',
                'pendingVerificationsCount',
                'overdueInvoicesCount',
                'pendingVerifications',
                'pendingPayments',
                'activities'
            ));
        }

        // Participant Dashboard Data
        if (!session()->has('view_mode')) {
            return redirect()->route('participant.view_selection');
        }

        $participant = $user->participant;
        $registrations = $participant ? $participant->registrations()->with('batch', 'invoice')->get() : collect();
        $groupedRegistrations = $registrations->groupBy('batch_id');
        $certificationBatches = Batch::where('status', 'active')->where('batch_type', 'certification')->get();
        $recertificationBatches = Batch::where('status', 'active')->where('batch_type', 'recertification')->get();
        $dashboardUser = $user;

        $activeReg = $registrations->sortByDesc('created_at')->first();
        $batchRegs = collect();
        if ($activeReg) {
            $batchRegs = $registrations->where('batch_id', $activeReg->batch_id);
        }

        $viewTemplate = session('view_mode') == 'mobile' ? 'participant.mobile.dashboard' : 'participant.dashboard';

        return view($viewTemplate, compact('participant', 'registrations', 'groupedRegistrations', 'certificationBatches', 'recertificationBatches', 'activeReg', 'batchRegs', 'dashboardUser'));
    }
    public function showRegistration($id)
    {
        $user = Auth::user();
        
        if ($user->hasRole(['Superadmin', 'Admin Training', 'Admin Keuangan'])) {
            return redirect()->route('dashboard'); // Admins don't use this view
        }

        if (!session()->has('view_mode')) {
            return redirect()->route('participant.view_selection');
        }

        $participant = $user->participant;
        if (!$participant) {
            abort(404);
        }

        $registrations = $participant->registrations()->with('batch', 'invoice')->get();
        $groupedRegistrations = $registrations->groupBy('batch_id');
        $certificationBatches = Batch::where('status', 'active')->where('batch_type', 'certification')->get();
        $recertificationBatches = Batch::where('status', 'active')->where('batch_type', 'recertification')->get();

        $activeReg = $registrations->where('id', $id)->first();
        if (!$activeReg) abort(404);
            
        $batchRegs = $registrations->where('batch_id', $activeReg->batch_id);
            
        $dashboardUser = $user;

        $viewTemplate = session('view_mode') == 'mobile' ? 'participant.mobile.dashboard' : 'participant.dashboard';

        return view($viewTemplate, compact('participant', 'registrations', 'groupedRegistrations', 'certificationBatches', 'recertificationBatches', 'activeReg', 'batchRegs', 'dashboardUser'));
    }

    public function viewSelection()
    {
        $user = Auth::user();
        if ($user->hasRole(['Superadmin', 'Admin Training', 'Admin Keuangan'])) {
            return redirect()->route('dashboard');
        }

        return view('participant.view_selection');
    }

    public function setViewMode(Request $request)
    {
        $request->validate([
            'mode' => 'required|in:mobile,desktop'
        ]);

        session(['view_mode' => $request->mode]);

        return redirect()->route('dashboard');
    }
}
