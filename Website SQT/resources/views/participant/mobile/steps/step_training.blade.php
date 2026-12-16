{{-- ===== STEP 3: TRAINING / ABSENSI ===== --}}
@php $stepDone3 = $isTraining; @endphp
<div id="step-3" class="relative flex">
    <div class="flex flex-col items-center mr-3 pt-3">
        <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 z-10 {{ $stepDone3 ? 'step-dot-done' : 'bg-gray-200' }}">
            @if($stepDone3)
                <span class="material-symbols-outlined text-white text-[14px]">check</span>
            @else
                <span class="material-symbols-outlined text-[14px]" style="color:#888">school</span>
            @endif
        </div>
        <div class="step-connector {{ $stepDone3 ? 'done' : '' }} flex-grow mt-1"></div>
    </div>

    <div class="flex-grow pb-3">
        <button onclick="toggleStep('step-3')"
            class="w-full flex items-center justify-between text-left py-3 px-4 rounded-2xl bg-surface-container border border-outline-variant/50 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="font-bold text-gray-800 text-sm">Training</span>
                <span class="text-[11px] {{ $activeReg->attendance_completed ? 'text-primary' : 'text-on-surface-variant' }} font-medium">{{ $activeReg->attendance_completed ? 'Verified' : 'In Progress' }}</span>
            </div>
            <span id="step-3-chevron" class="material-symbols-outlined text-[20px] text-on-surface-variant step-chevron">expand_more</span>
        </button>

        <div id="step-3-content" class="step-content">
            <div class="bg-white border border-outline-variant border-t-0 rounded-b-2xl px-4 pt-2 pb-4 shadow-sm">

                {{-- Batch schedule info --}}
                <div class="p-3 bg-surface-container rounded-xl mb-3">
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-on-surface-variant">Mulai</span>
                        <span class="font-semibold text-on-surface">{{ $activeReg->batch->start_date->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-on-surface-variant">Selesai</span>
                        <span class="font-semibold text-on-surface">{{ $activeReg->batch->end_date->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-on-surface-variant">Metode</span>
                        <span class="font-semibold text-on-surface">{{ $activeReg->batch->method }} – Level {{ $activeReg->batch->level }}</span>
                    </div>
                </div>

                @if(!$isPaid)
                    <div class="flex items-start gap-2 p-3 bg-yellow-50 rounded-xl">
                        <span class="material-symbols-outlined text-yellow-600 text-[18px]">lock</span>
                        <p class="text-xs text-yellow-800">Akses training akan terbuka setelah pembayaran Anda diverifikasi.</p>
                    </div>
                @elseif($isTraining)
                    <div class="flex items-start gap-2 p-3 bg-green-50 rounded-xl">
                        <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                        <p class="text-xs text-green-800">Training selesai. Kehadiran Anda sudah tercatat oleh admin.</p>
                    </div>
                @else
                    <div class="flex items-start gap-2 p-3 bg-blue-50 rounded-xl">
                        <span class="material-symbols-outlined text-blue-600 text-[18px]">event</span>
                        <p class="text-xs text-blue-800">Training sedang berlangsung. Pastikan hadir sesuai jadwal di atas.</p>
                    </div>
                @endif

                {{-- Attendance records if any --}}
                @if($activeReg->attendances && $activeReg->attendances->count() > 0)
                    <div class="mt-3">
                        <p class="text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider mb-2">Rekap Absensi</p>
                        <div class="space-y-1.5">
                            @foreach($activeReg->attendances->take(5) as $att)
                                <div class="flex justify-between items-center p-2.5 rounded-xl bg-surface-container text-xs">
                                    <span class="text-on-surface-variant">{{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}</span>
                                    <span class="font-semibold {{ $att->status === 'hadir' ? 'text-green-700' : 'text-red-600' }}">
                                        {{ ucfirst($att->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
