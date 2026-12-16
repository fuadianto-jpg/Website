@extends('layouts.dashboard')

@section('content')
<div class="mb-xl">
    <h1 class="font-headline-md text-[32px] text-primary mb-2">Pending Verifications</h1>
    <p class="text-on-surface-variant">Review and verify required submissions (documents & payments) from participants.</p>
</div>

@if(session('success'))
    <div class="mb-lg p-4 bg-green-100 border border-green-200 text-green-800 rounded-xl flex items-center">
        <span class="material-symbols-outlined mr-2">check_circle</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div x-data="{ activeTab: new URLSearchParams(window.location.search).get('tab') || '{{ Auth::user()->hasRole('Admin Keuangan') ? 'payments' : 'docs' }}' }">
    
    <!-- Toggle Tabs -->
    <div class="inline-flex bg-surface-container-high p-1 rounded-xl mb-6 shadow-sm border border-outline-variant">
        @if(Auth::user()->hasAnyRole(['Superadmin', 'Admin Training']))
            <button @click="activeTab = 'docs'; const url = new URL(window.location); url.searchParams.set('tab', 'docs'); window.history.pushState({}, '', url);" 
                    :class="activeTab === 'docs' ? 'bg-primary text-on-primary shadow-sm font-semibold' : 'text-on-surface-variant hover:text-on-surface'"
                    class="px-5 py-2 text-sm rounded-lg transition-all font-label-lg">
                DOCUMENT
            </button>
        @endif
        @if(Auth::user()->hasAnyRole(['Superadmin', 'Admin Keuangan']))
            <button @click="activeTab = 'payments'; const url = new URL(window.location); url.searchParams.set('tab', 'payments'); window.history.pushState({}, '', url);" 
                    :class="activeTab === 'payments' ? 'bg-primary text-on-primary shadow-sm font-semibold' : 'text-on-surface-variant hover:text-on-surface'"
                    class="px-5 py-2 text-sm rounded-lg transition-all font-label-lg">
                PAYMENT
            </button>
        @endif
    </div>

    <!-- Document Verification Tab -->
    @if(Auth::user()->hasAnyRole(['Superadmin', 'Admin Training']))
        <div x-show="activeTab === 'docs'" class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col mb-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                            <th class="p-md font-medium">Participant Name</th>
                            <th class="p-md font-medium">Batch / Method</th>
                            <th class="p-md font-medium">CV</th>
                            <th class="p-md font-medium">Ijazah</th>
                            <th class="p-md font-medium">Photo</th>
                            <th class="p-md font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse($registrations as $reg)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-md font-medium text-on-surface">{{ $reg->participant->user->name ?? 'Unknown' }}</td>
                                <td class="p-md text-on-surface-variant text-sm">
                                    {{ $reg->method }} {{ $reg->level }} ({{ $reg->registration_type === 'recertification' ? 'Re-Cert' : 'Cert' }})
                                </td>
                                <td class="p-md text-sm">
                                    <a href="{{ asset('storage/' . $reg->participant->ktp_path) }}" target="_blank" class="text-secondary hover:underline inline-flex items-center">
                                        <span class="material-symbols-outlined text-[18px] mr-1">description</span> View
                                    </a>
                                </td>
                                <td class="p-md text-sm">
                                    <a href="{{ asset('storage/' . $reg->participant->document_path) }}" target="_blank" class="text-secondary hover:underline inline-flex items-center">
                                        <span class="material-symbols-outlined text-[18px] mr-1">school</span> View
                                    </a>
                                </td>
                                <td class="p-md text-sm">
                                    <a href="{{ asset('storage/' . $reg->participant->photo_path) }}" target="_blank" class="text-secondary hover:underline inline-flex items-center">
                                        <span class="material-symbols-outlined text-[18px] mr-1">image</span> View
                                    </a>
                                </td>
                                <td class="p-md text-right flex justify-end space-x-2">
                                    <form action="{{ route('admin.verifications.verify_doc', $reg->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-green-600 text-white rounded-lg text-xs font-label-md uppercase tracking-wider hover:bg-green-700 transition-colors">
                                            Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.verifications.reject_doc', $reg->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-error text-white rounded-lg text-xs font-label-md uppercase tracking-wider hover:bg-error/95 transition-colors">
                                            Reject
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-xl text-center text-on-surface-variant">No pending document verifications.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($registrations, 'hasPages') && $registrations->hasPages())
                <div class="p-md border-t border-outline-variant bg-surface-container-low">
                    {{ $registrations->appends(['tab' => 'docs'])->links() }}
                </div>
            @endif
        </div>
    @endif

    <!-- Payment Verification Tab -->
    @if(Auth::user()->hasAnyRole(['Superadmin', 'Admin Keuangan']))
        <div x-show="activeTab === 'payments'" style="display: none;" class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                            <th class="p-md font-medium">Invoice Number</th>
                            <th class="p-md font-medium">Participant</th>
                            <th class="p-md font-medium">Batch / Program</th>
                            <th class="p-md font-medium">Amount</th>
                            <th class="p-md font-medium">Proof of Payment</th>
                            <th class="p-md font-medium text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse($invoices as $invoice)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-md font-medium text-on-surface">{{ $invoice->invoice_number }}</td>
                                <td class="p-md text-on-surface-variant text-sm">{{ $invoice->participant->user->name ?? 'Unknown' }}</td>
                                <td class="p-md text-on-surface-variant text-sm">
                                    @foreach($invoice->registrations as $reg)
                                        <div>{{ $reg->method }} {{ $reg->level }} ({{ $reg->registration_type === 'recertification' ? 'Re-Cert' : 'Cert' }})</div>
                                    @endforeach
                                </td>
                                <td class="p-md text-on-surface font-semibold">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                                <td class="p-md text-sm">
                                    @if($invoice->proof_of_payment_path)
                                        <a href="{{ asset('storage/' . $invoice->proof_of_payment_path) }}" target="_blank" class="text-secondary hover:underline inline-flex items-center">
                                            <span class="material-symbols-outlined text-[18px] mr-1">receipt</span> View Receipt
                                        </a>
                                    @else
                                        <span class="text-xs text-on-surface-variant italic">No proof uploaded</span>
                                    @endif
                                </td>
                                <td class="p-md text-right flex justify-end">
                                    <form action="{{ route('admin.verifications.verify_payment', $invoice->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-primary text-on-primary rounded-xl text-xs font-label-md uppercase tracking-wider hover:bg-primary/95 transition-colors">
                                            Approve Payment
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-xl text-center text-on-surface-variant">No pending payments to verify.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($invoices, 'hasPages') && $invoices->hasPages())
                <div class="p-md border-t border-outline-variant bg-surface-container-low">
                    {{ $invoices->appends(['tab' => 'payments'])->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
