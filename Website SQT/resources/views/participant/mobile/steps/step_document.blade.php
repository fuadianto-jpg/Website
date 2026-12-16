{{-- ===== STEP 1: DOKUMEN ===== --}}
@php $stepDone1 = $isVerified; @endphp
<div id="step-1" class="relative flex">
    <div class="flex flex-col items-center mr-3 pt-3">
        <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 z-10 {{ $stepDone1 ? 'step-dot-done' : 'bg-gray-200' }}">
            @if($stepDone1)
                <span class="material-symbols-outlined text-white text-[14px]">check</span>
            @else
                <span class="material-symbols-outlined text-white text-[14px]" style="color:#888">fact_check</span>
            @endif
        </div>
        <div class="step-connector {{ $stepDone1 ? 'done' : '' }} flex-grow mt-1"></div>
    </div>

    <div class="flex-grow pb-3">
        <button onclick="toggleStep('step-1')"
            class="w-full flex items-center justify-between text-left py-3 px-4 rounded-2xl bg-surface-container border border-outline-variant/50 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="font-bold text-gray-800 text-sm">Document</span>
                <span class="text-[11px] {{ $isVerified ? 'text-primary' : 'text-on-surface-variant' }} font-medium">{{ $isVerified ? 'Verified ' . $activeReg->updated_at->format('M d') : 'Pending' }}</span>
            </div>
            <span id="step-1-chevron" class="material-symbols-outlined text-[20px] text-on-surface-variant step-chevron">expand_more</span>
        </button>

        <div id="step-1-content" class="step-content">
            <div class="bg-white border border-outline-variant border-t-0 rounded-b-2xl px-4 pt-2 pb-4 shadow-sm">
                @if($isVerified)
                    <div class="flex items-start gap-2 p-3 bg-green-50 rounded-xl mb-4">
                        <span class="material-symbols-outlined text-green-600 text-[18px]">verified</span>
                        <p class="text-xs text-green-800">Semua dokumen telah diverifikasi oleh admin. Anda tidak perlu mengunggah ulang.</p>
                    </div>
                @endif

                <form action="{{ route('participant.upload_documents') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <input type="hidden" name="participant_id" value="{{ $participant->id ?? '' }}">

                    {{-- CV --}}
                    <div class="p-3 rounded-xl bg-surface-container border border-outline-variant">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px] text-on-surface-variant">description</span>
                                <span class="text-sm font-semibold text-on-surface">Curriculum Vitae (CV)</span>
                            </div>
                            @if($participant->ktp_path)
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">✓ Ada</span>
                                    <a href="{{ asset('storage/' . $participant->ktp_path) }}" target="_blank" class="text-primary text-[11px] underline">Lihat</a>
                                </div>
                            @else
                                <span class="text-[10px] bg-red-100 text-red-600 px-2 py-0.5 rounded-full font-semibold">Belum Ada</span>
                            @endif
                        </div>
                        <label class="relative flex items-center gap-2 py-2 px-3 rounded-lg bg-white border border-dashed border-outline-variant cursor-pointer text-xs text-primary font-semibold">
                            <span class="material-symbols-outlined text-[16px]">upload</span>
                            <span>Pilih File CV</span>
                            <input name="cv" type="file" {{ !$participant->ktp_path ? 'required' : '' }} class="absolute inset-0 opacity-0 cursor-pointer" accept=".pdf,.jpg,.jpeg,.png">
                        </label>
                    </div>

                    {{-- Ijazah --}}
                    <div class="p-3 rounded-xl bg-surface-container border border-outline-variant">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px] text-on-surface-variant">school</span>
                                <span class="text-sm font-semibold text-on-surface">Ijazah Terakhir</span>
                            </div>
                            @if($participant->document_path)
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">✓ Ada</span>
                                    <a href="{{ asset('storage/' . $participant->document_path) }}" target="_blank" class="text-primary text-[11px] underline">Lihat</a>
                                </div>
                            @else
                                <span class="text-[10px] bg-red-100 text-red-600 px-2 py-0.5 rounded-full font-semibold">Belum Ada</span>
                            @endif
                        </div>
                        <label class="relative flex items-center gap-2 py-2 px-3 rounded-lg bg-white border border-dashed border-outline-variant cursor-pointer text-xs text-primary font-semibold">
                            <span class="material-symbols-outlined text-[16px]">upload</span>
                            <span>Pilih File Ijazah</span>
                            <input name="ijazah" type="file" {{ !$participant->document_path ? 'required' : '' }} class="absolute inset-0 opacity-0 cursor-pointer" accept=".pdf,.jpg,.jpeg,.png">
                        </label>
                    </div>

                    {{-- Foto --}}
                    <div class="p-3 rounded-xl bg-surface-container border border-outline-variant">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px] text-on-surface-variant">badge</span>
                                <span class="text-sm font-semibold text-on-surface">Foto 3×4</span>
                            </div>
                            @if($participant->photo_path)
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">✓ Ada</span>
                                    <a href="{{ asset('storage/' . $participant->photo_path) }}" target="_blank" class="text-primary text-[11px] underline">Lihat</a>
                                </div>
                            @else
                                <span class="text-[10px] bg-red-100 text-red-600 px-2 py-0.5 rounded-full font-semibold">Belum Ada</span>
                            @endif
                        </div>
                        <label class="relative flex items-center gap-2 py-2 px-3 rounded-lg bg-white border border-dashed border-outline-variant cursor-pointer text-xs text-primary font-semibold">
                            <span class="material-symbols-outlined text-[16px]">upload</span>
                            <span>Pilih Foto 3×4</span>
                            <input name="photo" type="file" {{ !$participant->photo_path ? 'required' : '' }} class="absolute inset-0 opacity-0 cursor-pointer" accept=".jpg,.jpeg,.png">
                        </label>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-primary text-white font-semibold text-sm shadow-sm hover:bg-primary/90 transition-colors">
                        Simpan & Kirim Dokumen
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
