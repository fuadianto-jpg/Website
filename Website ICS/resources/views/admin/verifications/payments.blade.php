@extends('layouts.dashboard')

@section('content')
<div class="mb-xl">
    <h1 class="font-headline-md text-[32px] text-primary mb-2">Pending Payment Verifications</h1>
    <p class="text-on-surface-variant">Review uploaded transfer receipts and validate course payments.</p>
</div>

@if(session('success'))
    <div class="mb-lg p-4 bg-green-100 border border-green-200 text-green-800 rounded-xl flex items-center">
        <span class="material-symbols-outlined mr-2">check_circle</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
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
                        <td class="p-md font-medium text-on-surface">
                            {{ $invoice->invoice_number }}
                        </td>
                        <td class="p-md text-on-surface-variant text-sm">
                            {{ $invoice->participant->user->name ?? 'Unknown' }}
                        </td>
                        <td class="p-md text-on-surface-variant text-sm">
                            @foreach($invoice->registrations as $reg)
                                <div>{{ $reg->method }} {{ $reg->level }} ({{ $reg->registration_type === 'recertification' ? 'Re-Cert' : 'Cert' }})</div>
                            @endforeach
                        </td>
                        <td class="p-md text-on-surface font-semibold">
                            Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                        </td>
                        <td class="p-md text-sm">
                            <a href="{{ asset('storage/' . $invoice->proof_of_payment_path) }}" target="_blank" class="text-secondary hover:underline inline-flex items-center">
                                <span class="material-symbols-outlined text-[18px] mr-1">receipt</span> View Receipt
                            </a>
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

    @if($invoices->hasPages())
        <div class="p-md border-t border-outline-variant bg-surface-container-low">
            {{ $invoices->links() }}
        </div>
    @endif
</div>
@endsection
