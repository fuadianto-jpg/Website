{{-- ===== STEP 0: AKUN ===== --}}
@php $stepDone = true; $stepActive = ($currentStage == 0); @endphp
<div id="step-0" class="relative flex">
    {{-- Connector + Dot Column --}}
    <div class="flex flex-col items-center mr-3 pt-3">
        <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 z-10 {{ $stepDone ? 'step-dot-done' : 'bg-gray-200' }}">
            <span class="material-symbols-outlined text-white text-[14px]">{{ $stepDone ? 'check' : 'person' }}</span>
        </div>
        <div class="step-connector done flex-grow mt-1 mb-0"></div>
    </div>

    {{-- Card --}}
    <div class="flex-grow pb-3">
        <button onclick="toggleStep('step-0')"
            class="w-full flex items-center justify-between text-left py-3 px-4 rounded-2xl bg-surface-container border border-outline-variant/50 shadow-sm mb-0">
            <div class="flex items-center gap-2">
                <span class="font-bold text-gray-800 text-sm">Account</span>
                <span class="text-[11px] text-on-surface-variant font-medium">Registered {{ $activeReg->created_at->format('M d') }}</span>
            </div>
            <span id="step-0-chevron" class="material-symbols-outlined text-[20px] text-on-surface-variant step-chevron">expand_more</span>
        </button>

        <div id="step-0-content" class="step-content">
            <div class="bg-white border border-outline-variant border-t-0 rounded-b-2xl px-4 pt-2 pb-4 shadow-sm">
                {{-- Info --}}
                <div class="flex items-start gap-2 p-3 bg-green-50 rounded-xl mb-4">
                    <span class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                    <p class="text-xs text-green-800">Akun aktif sejak {{ $activeReg->created_at->format('d M Y') }}. Perbarui data di bawah jika perlu.</p>
                </div>

                <form action="{{ route('participant.update_account') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="participant_id" value="{{ $participant->id ?? '' }}">

                    <div>
                        <label class="block text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Nama Lengkap</label>
                        <input name="name" type="text" value="{{ old('name', $participant->name ?? $dashboardUser->name) }}" required
                               class="w-full rounded-xl border border-outline-variant/70 bg-surface-container px-3 py-2.5 text-sm focus:border-secondary focus:ring-1 focus:ring-secondary outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">No. WhatsApp</label>
                        <input name="phone" type="tel" value="{{ old('phone', $participant->phone ?? '') }}" required
                               class="w-full rounded-xl border border-outline-variant/70 bg-surface-container px-3 py-2.5 text-sm focus:border-secondary focus:ring-1 focus:ring-secondary outline-none"
                               placeholder="08xxxx">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Perusahaan (Opsional)</label>
                        <input name="company_name" type="text" value="{{ old('company_name', $participant->company_name ?? '') }}"
                               class="w-full rounded-xl border border-outline-variant/70 bg-surface-container px-3 py-2.5 text-sm focus:border-secondary focus:ring-1 focus:ring-secondary outline-none">
                    </div>

                    <div class="border-t border-outline-variant pt-3">
                        <p class="text-[11px] text-on-surface-variant mb-2 font-semibold uppercase tracking-wider">Ubah Password (Opsional)</p>
                        <div class="space-y-2">
                            <input name="password" type="password" autocomplete="new-password"
                                   class="w-full rounded-xl border border-outline-variant/70 bg-surface-container px-3 py-2.5 text-sm focus:border-secondary focus:ring-1 focus:ring-secondary outline-none"
                                   placeholder="Password baru">
                            <input name="password_confirmation" type="password" autocomplete="new-password"
                                   class="w-full rounded-xl border border-outline-variant/70 bg-surface-container px-3 py-2.5 text-sm focus:border-secondary focus:ring-1 focus:ring-secondary outline-none"
                                   placeholder="Konfirmasi password">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-primary text-white font-semibold text-sm shadow-sm hover:bg-primary/90 transition-colors">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
