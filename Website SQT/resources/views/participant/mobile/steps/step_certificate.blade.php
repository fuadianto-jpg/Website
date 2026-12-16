{{-- ===== STEP 5: SERTIFIKAT ===== --}}
<div id="step-5" class="relative flex">
    <div class="flex flex-col items-center mr-3 pt-3">
        <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 z-10 {{ $isGraduated ? 'step-dot-done' : 'bg-gray-200' }}">
            @if($isGraduated)
                <span class="material-symbols-outlined text-white text-[14px]">check</span>
            @else
                <span class="material-symbols-outlined text-[14px]" style="color:#888">workspace_premium</span>
            @endif
        </div>
        {{-- No connector after last step --}}
    </div>

    <div class="flex-grow pb-3">
        <button onclick="toggleStep('step-5')"
            class="w-full flex items-center justify-between text-left py-3 px-4 rounded-2xl bg-surface-container border border-outline-variant/50 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="font-bold text-gray-800 text-sm">Certificate</span>
                <span class="text-[11px] {{ $isGraduated ? 'text-primary' : 'text-on-surface-variant' }} font-medium">{{ $isGraduated ? 'Issued' : 'Pending' }}</span>
            </div>
            <span id="step-5-chevron" class="material-symbols-outlined text-[20px] text-on-surface-variant step-chevron">expand_more</span>
        </button>

        <div id="step-5-content" class="step-content">
            <div class="bg-white border border-outline-variant border-t-0 rounded-b-2xl px-4 pt-2 pb-4 shadow-sm">

                @if(!$isGraduated)
                    <div class="flex items-start gap-2 p-3 bg-surface-container rounded-xl">
                        <span class="material-symbols-outlined text-on-surface-variant text-[18px]">lock</span>
                        <p class="text-xs text-on-surface-variant">Sertifikat akan tersedia setelah Anda dinyatakan lulus ujian dan semua proses selesai.</p>
                    </div>
                @else
                    <div class="flex items-start gap-2 p-3 bg-blue-50 rounded-xl mb-4">
                        <span class="material-symbols-outlined text-blue-600 text-[20px]">emoji_events</span>
                        <div>
                            <p class="text-sm font-bold text-blue-900">Selamat! Anda Lulus 🎉</p>
                            <p class="text-xs text-blue-700 mt-0.5">Sertifikat NDT Anda telah diterbitkan.</p>
                        </div>
                    </div>

                    @if($activeReg->isCompanyRegistration())
                        <p class="text-sm text-slate-600">Sertifikat diserahkan melalui penanggung jawab perusahaan.</p>
                    @elseif($activeReg->graduation)
                        <div class="p-3 bg-surface-container rounded-xl mb-3">
                            @if($activeReg->graduation->certificate_number)
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-on-surface-variant">No. Sertifikat</span>
                                <span class="font-bold text-on-surface">{{ $activeReg->graduation->certificate_number }}</span>
                            </div>
                            @endif
                            @if($activeReg->graduation->valid_until)
                            <div class="flex justify-between text-xs">
                                <span class="text-on-surface-variant">Berlaku Hingga</span>
                                <span class="font-semibold text-on-surface">{{ \Carbon\Carbon::parse($activeReg->graduation->valid_until)->format('d M Y') }}</span>
                            </div>
                            @endif
                        </div>

                        <a href="{{ route('admin.graduations.certificate', $activeReg->graduation->id) }}" target="_blank"
                           class="flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-primary text-white font-semibold text-sm shadow-sm hover:bg-primary/90 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">download</span>
                            Download Sertifikat
                        </a>
                    @endif
                @endif

            </div>
        </div>
    </div>
</div>
