{{-- ===== STEP 4: UJIAN / EXAM ===== --}}
@php $stepDone4 = $hasExam; @endphp
<div id="step-4" class="relative flex">
    <div class="flex flex-col items-center mr-3 pt-3">
        <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 z-10 {{ $stepDone4 ? 'step-dot-done' : 'bg-gray-200' }}">
            @if($stepDone4)
                <span class="material-symbols-outlined text-white text-[14px]">check</span>
            @else
                <span class="material-symbols-outlined text-[14px]" style="color:#888">assignment</span>
            @endif
        </div>
        <div class="step-connector {{ $stepDone4 ? 'done' : '' }} flex-grow mt-1"></div>
    </div>

    <div class="flex-grow pb-3">
        <button onclick="toggleStep('step-4')"
            class="w-full flex items-center justify-between text-left py-3 px-4 rounded-2xl bg-surface-container border border-outline-variant/50 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="font-bold text-gray-800 text-sm">Exam</span>
                <span class="text-[11px] {{ $activeReg->theory_score !== null || $activeReg->shade_of_grey_score !== null || $activeReg->color_blindness_score !== null || $activeReg->near_vision_score !== null ? 'text-primary' : 'text-on-surface-variant' }} font-medium">{{ $activeReg->theory_score !== null || $activeReg->shade_of_grey_score !== null || $activeReg->color_blindness_score !== null || $activeReg->near_vision_score !== null ? 'Completed' : 'Pending' }}</span>
            </div>
            <span id="step-4-chevron" class="material-symbols-outlined text-[20px] text-on-surface-variant step-chevron">expand_more</span>
        </button>

        <div id="step-4-content" class="step-content">
            <div class="bg-white border border-outline-variant border-t-0 rounded-b-2xl px-4 pt-2 pb-4 shadow-sm">

                {{-- Tes Mata --}}
                <p class="text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider mb-3 mt-1">Tes Penglihatan Fisik</p>
                <div class="space-y-3 mb-5">
                    {{-- Shade of Grey --}}
                    <div class="border border-outline-variant rounded-xl p-3 bg-surface-container-lowest">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-semibold text-on-surface">Shade of Grey</span>
                            @if($activeReg->shade_of_grey_score !== null)
                                <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Selesai ({{ $activeReg->shade_of_grey_score }})</span>
                            @endif
                        </div>
                        <button type="button" onclick="openEyeTestModal()" class="w-full text-center py-2 px-4 {{ $activeReg->shade_of_grey_score !== null ? 'border border-primary text-primary hover:bg-primary-container' : 'bg-primary text-on-primary shadow-sm hover:bg-primary/90' }} rounded-full text-xs font-medium transition-colors">
                            {{ $activeReg->shade_of_grey_score !== null ? 'Ulangi Tes' : 'Mulai Tes' }}
                        </button>
                    </div>
                    
                    {{-- Ishihara --}}
                    <div class="border border-outline-variant rounded-xl p-3 bg-surface-container-lowest">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-semibold text-on-surface">Buta Warna (Ishihara)</span>
                            @if($activeReg->color_blindness_score !== null)
                                <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Selesai ({{ $activeReg->color_blindness_score }})</span>
                            @endif
                        </div>
                        <button type="button" onclick="openColorTestModal()" class="w-full text-center py-2 px-4 {{ $activeReg->color_blindness_score !== null ? 'border border-primary text-primary hover:bg-primary-container' : 'bg-primary text-on-primary shadow-sm hover:bg-primary/90' }} rounded-full text-xs font-medium transition-colors">
                            {{ $activeReg->color_blindness_score !== null ? 'Ulangi Tes' : 'Mulai Tes' }}
                        </button>
                    </div>

                    {{-- Near Vision --}}
                    <div class="border border-outline-variant rounded-xl p-3 bg-surface-container-lowest">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-semibold text-on-surface">Near Vision</span>
                            @if($activeReg->near_vision_score !== null)
                                <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Lulus</span>
                            @endif
                        </div>
                        <button type="button" onclick="openNearVisionModal()" class="w-full text-center py-2 px-4 {{ $activeReg->near_vision_score !== null ? 'border border-primary text-primary hover:bg-primary-container' : 'bg-primary text-on-primary shadow-sm hover:bg-primary/90' }} rounded-full text-xs font-medium transition-colors">
                            {{ $activeReg->near_vision_score !== null ? 'Ulangi Tes' : 'Mulai Tes' }}
                        </button>
                    </div>
                </div>

                {{-- Rekap Nilai Admin --}}
                @if($activeReg->theory_score !== null)
                    <hr class="border-outline-variant my-4">
                    <p class="text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider mb-2">Rekap Nilai</p>
                    <div class="space-y-2">
                        <div class="flex justify-between items-center p-3 rounded-xl bg-surface-container text-sm">
                            <span class="text-on-surface-variant">Ujian Teori</span>
                            <span class="font-bold {{ $activeReg->theory_score >= 70 ? 'text-green-700' : 'text-red-600' }}">
                                {{ $activeReg->theory_score }}
                            </span>
                        </div>
                    </div>

                    @if($activeReg->passing_status)
                        <div class="mt-3 p-3 rounded-xl flex items-center gap-2 {{ $activeReg->passing_status === 'lulus' ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-800' }}">
                            <span class="material-symbols-outlined text-[20px]">{{ $activeReg->passing_status === 'lulus' ? 'emoji_events' : 'cancel' }}</span>
                            <div>
                                <p class="font-semibold text-sm">{{ $activeReg->passing_status === 'lulus' ? 'Lulus' : 'Tidak Lulus' }}</p>
                                <p class="text-xs">Status akhir ujian Anda.</p>
                            </div>
                        </div>
                    @endif
                @endif

            </div>
        </div>
    </div>
</div>
