{{-- ===== STEP 2: PEMBAYARAN / INVOICE ===== --}}
@php $stepDone2 = $isPaid; @endphp
<div id="step-2" class="relative flex">
    <div class="flex flex-col items-center mr-3 pt-3">
        <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 z-10 {{ $stepDone2 ? 'step-dot-done' : 'bg-gray-200' }}">
            @if($stepDone2)
                <span class="material-symbols-outlined text-white text-[14px]">check</span>
            @else
                <span class="material-symbols-outlined text-[14px]" style="color:#888">payments</span>
            @endif
        </div>
        <div class="step-connector {{ $stepDone2 ? 'done' : '' }} flex-grow mt-1"></div>
    </div>

    <div class="flex-grow pb-3">
        <button onclick="toggleStep('step-2')"
            class="w-full flex items-center justify-between text-left py-3 px-4 rounded-2xl bg-surface-container border border-outline-variant/50 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="font-bold text-gray-800 text-sm">Payment</span>
                <span class="text-[11px] {{ $isPaid ? 'text-primary' : 'text-on-surface-variant' }} font-medium">{{ $isPaid ? 'Verified ' . ($activeReg->invoice ? $activeReg->invoice->updated_at->format('M d') : '') : 'Pending' }}</span>
            </div>
            <span id="step-2-chevron" class="material-symbols-outlined text-[20px] text-on-surface-variant step-chevron">expand_more</span>
        </button>

        <div id="step-2-content" class="step-content">
            <div class="bg-white border border-outline-variant border-t-0 rounded-b-2xl px-4 pt-2 pb-4 shadow-sm">

                @if(!$activeReg->invoice)
                    <div class="flex items-start gap-2 p-3 bg-surface-container rounded-xl">
                        <span class="material-symbols-outlined text-on-surface-variant text-[18px]">info</span>
                        <p class="text-xs text-on-surface-variant">Admin belum menerbitkan tagihan for registrasi ini. Mohon tunggu konfirmasi.</p>
                    </div>

                @elseif($activeReg->invoice->status === 'unpaid')
                    {{-- Invoice detail --}}
                    <div class="p-3 bg-surface-container rounded-xl mb-3">
                        <div class="flex justify-between text-xs mb-2">
                            <span class="text-on-surface-variant">No. Invoice</span>
                            <span class="font-semibold text-on-surface">{{ $activeReg->invoice->invoice_number }}</span>
                        </div>
                        <div class="flex justify-between text-xs mb-2">
                            <span class="text-on-surface-variant">Tanggal</span>
                            <span class="font-semibold text-on-surface">{{ $activeReg->invoice->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-outline-variant">
                            <span class="text-xs text-on-surface-variant font-semibold uppercase tracking-wider">Total</span>
                            <span class="text-lg font-bold text-primary">Rp {{ number_format($activeReg->invoice->amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="p-3 bg-blue-50 rounded-xl mb-3">
                        <p class="text-xs font-semibold text-blue-800 mb-1">Instruksi Pembayaran</p>
                        <p class="text-xs text-blue-700">Bank Mandiri</p>
                        <p class="text-sm font-bold text-blue-900 tracking-wider">123-456-789-0123</p>
                        <p class="text-[11px] text-blue-600">A/N PT Sarana Quality Teknik</p>
                    </div>

                    <form action="{{ route('participant.upload_proof', $activeReg->invoice->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <label class="relative flex items-center gap-2 py-2.5 px-3 rounded-xl bg-surface-container border border-dashed border-outline-variant cursor-pointer text-xs text-primary font-semibold">
                            <span class="material-symbols-outlined text-[18px]">upload_file</span>
                            <span>Pilih Bukti Transfer</span>
                            <input name="payment_proof" type="file" required class="absolute inset-0 opacity-0 cursor-pointer" accept=".jpg,.jpeg,.png,.pdf">
                        </label>
                        <button type="submit" class="w-full py-3 rounded-xl bg-primary text-white font-semibold text-sm shadow-sm hover:bg-primary/90 transition-colors">
                            Upload Bukti Pembayaran
                        </button>
                    </form>

                @elseif($activeReg->invoice->status === 'pending')
                    <div class="flex items-start gap-2 p-3 bg-yellow-50 rounded-xl mb-3">
                        <span class="material-symbols-outlined text-yellow-600 text-[18px]">hourglass_empty</span>
                        <p class="text-xs text-yellow-800">Bukti transfer Anda sedang diverifikasi oleh admin. Biasanya 1–2 jam kerja.</p>
                    </div>
                    @if($activeReg->invoice->proof_of_payment_path)
                        <a href="{{ asset('storage/' . $activeReg->invoice->proof_of_payment_path) }}" target="_blank"
                           class="flex items-center gap-2 p-3 rounded-xl bg-surface-container border border-outline-variant text-sm text-primary font-semibold mb-3">
                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                            Lihat Bukti Transfer
                        </a>
                    @endif
                    <form action="{{ route('participant.upload_proof', $activeReg->invoice->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <label class="relative flex items-center gap-2 py-2 px-3 rounded-xl bg-surface-container border border-dashed border-outline-variant cursor-pointer text-xs text-on-surface-variant font-semibold">
                            <span class="material-symbols-outlined text-[16px]">upload</span>
                            <span>Unggah Ulang (Opsional)</span>
                            <input name="payment_proof" type="file" required class="absolute inset-0 opacity-0 cursor-pointer" accept=".jpg,.jpeg,.png,.pdf">
                        </label>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-surface-container text-on-surface font-semibold text-sm border border-outline-variant">
                            Kirim Ulang
                        </button>
                    </form>

                @elseif($activeReg->invoice->status === 'paid')
                    <div class="flex items-start gap-2 p-3 bg-green-50 rounded-xl">
                        <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                        <div>
                            <p class="text-xs font-semibold text-green-800">Pembayaran Lunas</p>
                            <p class="text-xs text-green-700 mt-0.5">Akses pelatihan telah dibuka. Silakan ikuti jadwal training.</p>
                        </div>
                    </div>
                    <div class="mt-3 p-3 bg-surface-container rounded-xl">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-on-surface-variant">No. Invoice</span>
                            <span class="font-semibold">{{ $activeReg->invoice->invoice_number }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-outline-variant">
                            <span class="text-xs text-on-surface-variant font-semibold uppercase">Total Dibayar</span>
                            <span class="font-bold text-primary">Rp {{ number_format($activeReg->invoice->amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
