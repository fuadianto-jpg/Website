
        @if($activeReg->invoice)
            <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col">
                <div class="p-lg border-b border-outline-variant flex justify-between items-center">
                    <h2 class="font-headline-sm text-primary">Invoice Details</h2>
                    <div class="px-2 py-1 bg-surface-container text-on-surface-variant rounded text-[10px] font-label-md uppercase">
                        {{ strtoupper($activeReg->invoice->status) }}
                    </div>
                </div>
                <div class="p-lg">
                    <div class="flex justify-between text-sm mb-3">
                        <span class="text-on-surface-variant">Invoice No.</span>
                        <span class="font-medium text-on-surface">{{ $activeReg->invoice->invoice_number }}</span>
                    </div>
                    <div class="flex justify-between text-sm mb-3">
                        <span class="text-on-surface-variant">Date Issued</span>
                        <span class="font-medium text-on-surface">{{ $activeReg->invoice->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-4 border-t border-b border-outline-variant mb-6">
                        <span class="font-label-md text-on-surface-variant uppercase tracking-wider">Total Amount</span>
                        <span class="font-headline-md text-primary text-[24px]">Rp {{ number_format($activeReg->invoice->amount, 0, ',', '.') }}</span>
                    </div>
                    
                    @if($activeReg->invoice->status === 'unpaid')
                        <div class="mb-6">
                            <h4 class="font-label-md text-[11px] text-on-surface-variant uppercase tracking-wider mb-2">Payment Instructions</h4>
                            <div class="bg-surface-container-low p-4 rounded-xl border border-outline-variant/50 relative">
                                <p class="text-sm text-on-surface-variant mb-1">Bank Mandiri</p>
                                <p class="font-headline-sm text-primary tracking-wider mb-1">123-456-789-0123</p>
                                <p class="text-xs text-on-surface-variant">A/N PT Sarana Quality Teknik</p>
                            </div>
                        </div>


                    @elseif($activeReg->invoice->status === 'pending')
                        <div class="bg-yellow-50 text-yellow-800 p-4 rounded-xl text-sm border border-yellow-200">
                            <span class="font-semibold block mb-1">Status: Pending Verification</span>
                            You have uploaded the proof of transfer. We will process it shortly.
                        </div>
                    @elseif($activeReg->invoice->status === 'paid')
                        <div class="bg-green-50 text-green-800 p-4 rounded-xl text-sm border border-green-200 flex items-center">
                            <span class="material-symbols-outlined text-[20px] mr-2">check_circle</span>
                            <span>Invoice Paid. Access to training is open.</span>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        