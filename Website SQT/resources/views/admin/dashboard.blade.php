@extends('layouts.dashboard')
@section('title', 'Training dashboard')
@section('workspace', 'Training Dashboard')

@section('content')
<div class="dashboard-intro mb-xl">
    <p class="dashboard-intro-label">PT SARANA QUALITY TEKNIK · TRAINING</p>
    <h1>Training dashboard</h1>
    <p>Manage participants, training activities, and website content in one place.</p>
    <a href="{{ route('training') }}">View training page <span aria-hidden="true">↗</span></a>
</div>
@if(Auth::user()->hasAnyRole(['Superadmin', 'Admin Training']))
<div class="dashboard-quick-links mb-xl">
    <a class="dashboard-quick-link quick-training" href="{{ route('website-content.edit', 'training') }}"><span class="material-symbols-outlined">edit_document</span><span><strong>Training content</strong><small>Update the training page</small></span><b aria-hidden="true">→</b></a>
    <a class="dashboard-quick-link quick-training" href="{{ route('admin.alumni-gallery.index') }}"><span class="material-symbols-outlined">photo_library</span><span><strong>Alumni gallery</strong><small>Manage training photos</small></span><b aria-hidden="true">→</b></a>
    @role('Superadmin')
    <a class="dashboard-quick-link quick-consumables" href="{{ route('consumables.dashboard') }}"><span class="material-symbols-outlined">inventory_2</span><span><strong>Consumables</strong><small>Manage MR Chemie content</small></span><b aria-hidden="true">→</b></a>
    <a class="dashboard-quick-link quick-equipment" href="{{ route('website-content.edit', 'equipment') }}"><span class="material-symbols-outlined">precision_manufacturing</span><span><strong>Equipment</strong><small>Manage products and content</small></span><b aria-hidden="true">→</b></a>
    <a class="dashboard-quick-link quick-calibration" href="{{ route('website-content.edit', 'calibration') }}"><span class="material-symbols-outlined">straighten</span><span><strong>Calibration</strong><small>Update calibration content</small></span><b aria-hidden="true">→</b></a>
    <a class="dashboard-quick-link quick-contact" href="{{ route('team.edit') }}"><span class="material-symbols-outlined">groups</span><span><strong>Our team</strong><small>Update team profiles</small></span><b aria-hidden="true">→</b></a>
    @endrole
</div>
@endif
<style>
.dashboard-intro{position:relative;overflow:hidden;border:1px solid #d6e7ff;border-radius:20px;padding:28px 32px;background:#edf5ff}
.dashboard-intro-label{font-size:11px;font-weight:800;letter-spacing:.12em;color:#0054a6}.dashboard-intro h1{font-size:32px;line-height:1.15;color:#10213b;margin:10px 0}.dashboard-intro>p:not(.dashboard-intro-label){color:#52627a;max-width:650px}.dashboard-intro>a{display:inline-block;margin-top:16px;color:#0054a6;font-weight:700;font-size:14px;text-decoration:underline;text-underline-offset:4px}
.dashboard-quick-links{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));gap:14px}.dashboard-quick-link{display:flex;align-items:center;gap:12px;min-height:90px;padding:16px;border:1px solid #dce8f5;border-radius:16px;background:#fff;color:#0054a6;transition:transform .18s,box-shadow .18s}.dashboard-quick-link:hover{transform:translateY(-2px);box-shadow:0 10px 24px #14345a14}.dashboard-quick-link>span:first-child{display:grid;place-items:center;width:40px;height:40px;border-radius:12px;background:#edf5ff;font-size:21px}.dashboard-quick-link strong,.dashboard-quick-link small{display:block}.dashboard-quick-link strong{color:#12213a;font-size:14px}.dashboard-quick-link small{color:#64748b;font-size:12px;margin-top:3px}.dashboard-quick-link b{margin-left:auto}.quick-consumables{color:#b91c1c}.quick-consumables>span:first-child{background:#fef2f2}.quick-equipment{color:#475569}.quick-equipment>span:first-child{background:#f1f5f9}.quick-calibration{color:#4d7c0f}.quick-calibration>span:first-child{background:#f1fbdc}.quick-contact{color:#c2410c}.quick-contact>span:first-child{background:#fff3e9}
@media(max-width:600px){.dashboard-intro{padding:24px}.dashboard-intro h1{font-size:27px}}
</style>

<!-- Metrics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-lg mb-xl">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-lg shadow-sm">
        <div class="flex justify-between items-start mb-md">
            <span class="font-label-md uppercase tracking-wider text-on-surface-variant">Total Participants</span>
            <span class="material-symbols-outlined text-secondary">group</span>
        </div>
        <div class="font-display-lg text-[32px] text-primary mb-1">{{ number_format($totalParticipants) }}</div>
        <div class="text-sm text-on-surface-variant">Registered users</div>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-lg shadow-sm">
        <div class="flex justify-between items-start mb-md">
            <span class="font-label-md uppercase tracking-wider text-on-surface-variant">Active Batches</span>
            <span class="material-symbols-outlined text-secondary">layers</span>
        </div>
        <div class="font-display-lg text-[32px] text-primary mb-1">{{ $activeBatches }}</div>
        <div class="text-sm text-on-surface-variant">Ongoing training & renewal</div>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-lg shadow-sm">
        <div class="flex justify-between items-start mb-md">
            <span class="font-label-md uppercase tracking-wider text-on-surface-variant">Pending Verifications</span>
            <div class="p-1 bg-error-container text-error rounded"><span class="material-symbols-outlined text-[18px]">fact_check</span></div>
        </div>
        <div class="font-display-lg text-[32px] text-primary mb-1">{{ $pendingVerificationsCount }}</div>
        <div class="text-sm text-error font-medium">Documents to verify</div>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-lg shadow-sm">
        <div class="flex justify-between items-start mb-md">
            <span class="font-label-md uppercase tracking-wider text-on-surface-variant">Unpaid Invoices</span>
            <div class="p-1 bg-surface-variant text-on-surface-variant rounded"><span class="material-symbols-outlined text-[18px]">warning</span></div>
        </div>
        <div class="font-display-lg text-[32px] text-primary mb-1">{{ $overdueInvoicesCount }}</div>
        <div class="text-sm text-on-surface-variant">Awaiting payment</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-xl">
    <!-- Pending Verifications Table with Tabs -->
    <div x-data="{ activeSubTab: 'docs' }" class="lg:col-span-2 bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col">
        <div class="p-lg border-b border-outline-variant flex justify-between items-center flex-wrap gap-4">
            <div class="inline-flex bg-surface-container-high p-1 rounded-xl shadow-sm border border-outline-variant">
                <button @click="activeSubTab = 'docs'" 
                        :class="activeSubTab === 'docs' ? 'bg-primary text-on-primary shadow-sm font-semibold' : 'text-on-surface-variant hover:text-on-surface'"
                        class="px-4 py-1.5 text-xs rounded-lg transition-all font-label-lg">
                    DOCUMENT ({{ $pendingVerifications->count() }})
                </button>
                <button @click="activeSubTab = 'payments'" 
                        :class="activeSubTab === 'payments' ? 'bg-primary text-on-primary shadow-sm font-semibold' : 'text-on-surface-variant hover:text-on-surface'"
                        class="px-4 py-1.5 text-xs rounded-lg transition-all font-label-lg">
                    PAYMENT ({{ $pendingPayments->count() }})
                </button>
            </div>
            
            <a :href="activeSubTab === 'docs' ? '{{ route('admin.verifications.index') }}' : '{{ route('admin.verifications.index', ['tab' => 'payments']) }}'" 
               class="text-secondary text-sm font-label-md flex items-center hover:underline">
                View All <span class="material-symbols-outlined text-[16px] ml-1">arrow_forward</span>
            </a>
        </div>

        <!-- Documents Sub-Tab Content -->
        <div x-show="activeSubTab === 'docs'" class="overflow-x-auto flex-grow">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                        <th class="p-md font-medium">Applicant Name</th>
                        <th class="p-md font-medium">Program Batch</th>
                        <th class="p-md font-medium">Status</th>
                        <th class="p-md font-medium text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($pendingVerifications as $reg)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="p-md font-medium text-on-surface">{{ $reg->participant->user->name ?? 'Unknown' }}</td>
                            <td class="p-md text-on-surface-variant">{{ $reg->batch->method ?? $reg->method }} - {{ $reg->batch->level ?? $reg->level }}</td>
                            <td class="p-md">
                                @if($reg->status === 'menunggu_verifikasi')
                                    <span class="inline-block px-2 py-1 bg-surface-variant text-on-surface-variant rounded text-xs">Menunggu Verifikasi</span>
                                @elseif($reg->status === 'dokumen_ditolak')
                                    <span class="inline-block px-2 py-1 bg-error-container text-error rounded text-xs">Dokumen Ditolak</span>
                                @else
                                    <span class="inline-block px-2 py-1 bg-surface-variant text-on-surface-variant rounded text-xs">{{ $reg->status }}</span>
                                @endif
                            </td>
                            <td class="p-md text-right">
                                <a href="{{ route('admin.verifications.index') }}" class="px-4 py-2 bg-primary text-on-primary rounded text-sm font-label-md inline-block hover:bg-primary/95 transition-colors">Review</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-xl text-center text-on-surface-variant">No pending document verifications.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Payments Sub-Tab Content -->
        <div x-show="activeSubTab === 'payments'" style="display: none;" class="overflow-x-auto flex-grow">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                        <th class="p-md font-medium">Applicant Name</th>
                        <th class="p-md font-medium">Invoice No.</th>
                        <th class="p-md font-medium">Amount</th>
                        <th class="p-md font-medium text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($pendingPayments as $inv)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="p-md font-medium text-on-surface">{{ $inv->participant->user->name ?? 'Unknown' }}</td>
                            <td class="p-md text-on-surface-variant font-mono text-sm">{{ $inv->invoice_number }}</td>
                            <td class="p-md text-on-surface-variant font-medium">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                            <td class="p-md text-right">
                                <a href="{{ route('admin.verifications.index', ['tab' => 'payments']) }}" class="px-4 py-2 bg-secondary text-on-secondary rounded text-sm font-label-md inline-block hover:bg-secondary/95 transition-colors">Verify</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-xl text-center text-on-surface-variant">No pending payment verifications.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col">
        <div class="p-lg border-b border-outline-variant">
            <h2 class="font-headline-sm text-primary">Recent Activity</h2>
        </div>
        <div class="p-lg space-y-6 flex-grow">
            @forelse($activities as $act)
                <div class="flex space-x-4">
                    <div class="mt-1"><span class="material-symbols-outlined {{ $act['icon_color'] }}">{{ $act['icon'] }}</span></div>
                    <div>
                        <p class="text-sm text-on-surface font-medium">{{ $act['title'] }}</p>
                        <p class="text-xs text-on-surface-variant">{{ $act['subtitle'] }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-on-surface-variant text-center py-lg">No recent activity.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
