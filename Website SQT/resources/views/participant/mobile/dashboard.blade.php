@extends('layouts.mobile')

@section('styles')
<style>
    /* ===== Accordion Step ===== */
    .step-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                    opacity 0.25s ease;
        opacity: 0;
    }
    .step-content.open {
        max-height: 2000px;
        opacity: 1;
    }
    .step-chevron {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .step-chevron.rotated {
        transform: rotate(180deg);
    }

    /* ===== Bottom Sheet ===== */
    .bottom-sheet-backdrop {
        transition: opacity 0.3s ease;
        opacity: 0;
        pointer-events: none;
    }
    .bottom-sheet-backdrop.active {
        opacity: 1;
        pointer-events: all;
    }
    .bottom-sheet {
        transform: translateY(100%);
        transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        max-height: 88vh;
        overflow-y: auto;
        overscroll-behavior: contain;
    }
    .bottom-sheet.open {
        transform: translateY(0);
    }

    /* ===== Hero Card Gradient ===== */
    .hero-gradient {
        background: linear-gradient(135deg, #2a3d50 0%, #0060ac 60%, #1a7fc4 100%);
    }

    /* ===== Status Pill ===== */
    .step-dot-done   { background: #5d5f5f; }
    .step-dot-active { background: #fff; border: 3px solid #5d5f5f; box-shadow: 0 0 0 3px rgba(93,95,95,0.3); }
    .step-dot-pending { background: #c4c7c8; }

    /* ===== Connector Line ===== */
    .step-connector { width: 2px; background: #c4c7c8; min-height: 24px; flex-shrink: 0; }
    .step-connector.done { background: #5d5f5f; }

    /* ===== File Upload Button ===== */
    .upload-btn input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }

    /* ===== Batch Card ===== */
    .batch-card {
        background: #fff;
        border: 1.5px solid #e0e3e5;
        border-radius: 16px;
        transition: box-shadow 0.2s, border-color 0.2s;
        -webkit-tap-highlight-color: transparent;
    }
    .batch-card:active { transform: scale(0.98); }

    /* ===== Floating Action Button area ===== */
    .fab-area { position: fixed; bottom: 80px; right: 16px; z-index: 40; }

    /* Pulse animation for attention */
    @keyframes pulse-ring {
        0%   { box-shadow: 0 0 0 0 rgba(0,96,172,0.4); }
        70%  { box-shadow: 0 0 0 10px rgba(0,96,172,0); }
        100% { box-shadow: 0 0 0 0 rgba(0,96,172,0); }
    }
    .pulse { animation: pulse-ring 2s infinite; }

    /* Tab active indicator in bottom-sheet */
    .bs-tab { border-bottom: 2px solid transparent; }
    .bs-tab.active { border-bottom-color: #0060ac; color: #0060ac; }

    body { padding-bottom: 80px; }

    /* Smooth scroll page */
    html { scroll-behavior: smooth; }
</style>
@endsection

@section('content')

{{-- ========================================================
     FLASH MESSAGES
     ======================================================== --}}
@if(session('success'))
    <div id="flash-success" class="mb-4 px-4 py-3 bg-green-100 border border-green-200 text-green-800 rounded-2xl flex items-center gap-2 text-sm shadow-sm">
        <span class="material-symbols-outlined text-[18px] text-green-700">check_circle</span>
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="ml-auto text-green-600"><span class="material-symbols-outlined text-[16px]">close</span></button>
    </div>
@endif
@if(session('error'))
    <div id="flash-error" class="mb-4 px-4 py-3 bg-red-100 border border-red-200 text-red-800 rounded-2xl flex items-center gap-2 text-sm shadow-sm">
        <span class="material-symbols-outlined text-[18px] text-red-700">error</span>
        <span>{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()" class="ml-auto text-red-600"><span class="material-symbols-outlined text-[16px]">close</span></button>
    </div>
@endif

{{-- ========================================================
     CASE A: BELUM ADA REGISTRASI AKTIF
     ======================================================== --}}
@if(!$activeReg)

    {{-- Hero greeting --}}
    <div class="bg-surface-container border border-outline-variant rounded-3xl px-5 py-6 mb-6 relative overflow-hidden shadow-sm">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-primary/5 rounded-full"></div>
        <div class="absolute -left-6 bottom-0 w-28 h-28 bg-primary/5 rounded-full"></div>
        <div class="relative z-10">
            <p class="text-on-surface-variant text-xs font-medium uppercase tracking-widest mb-1">Selamat Datang</p>
            <h1 class="text-2xl font-bold leading-tight text-primary">Hi, {{ explode(' ', $dashboardUser->name)[0] }}! 👋</h1>
            <p class="text-on-surface text-sm mt-2">Pilih batch pelatihan NDT untuk memulai perjalanan sertifikasi Anda.</p>
        </div>
    </div>

    {{-- No active registration info card --}}
    <div class="bg-white border border-outline-variant rounded-2xl p-4 mb-5 shadow-sm flex items-start gap-3">
        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-secondary text-[22px]">event_note</span>
        </div>
        <div>
            <p class="font-semibold text-on-surface text-sm">Belum Ada Pelatihan Aktif</p>
            <p class="text-xs text-on-surface-variant mt-0.5">Daftarkan diri ke salah satu batch di bawah untuk memulai.</p>
        </div>
    </div>

    {{-- Available Batches - Certification --}}
    <div class="mb-2">
        <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-widest mb-3 px-1">Initial (Sertifikasi)</p>
        <div class="space-y-3">
            @forelse($certificationBatches as $batch)
                <div class="batch-card p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-secondary bg-secondary/10 px-2 py-0.5 rounded-full">Level {{ $batch->level }}</span>
                            <h4 class="font-bold text-on-surface text-base mt-1.5">{{ $batch->method }}</h4>
                        </div>
                        <span class="text-xs text-on-surface-variant flex items-center gap-1 mt-1 bg-surface-container px-2 py-0.5 rounded-full">
                            <span class="material-symbols-outlined text-[14px]">group</span>
                            {{ $batch->quota - $batch->registrations->count() }} sisa
                        </span>
                    </div>
                    <p class="text-xs text-on-surface-variant flex items-center gap-1.5 mb-4">
                        <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                        {{ \Carbon\Carbon::parse($batch->start_date)->format('d M') }} – {{ \Carbon\Carbon::parse($batch->end_date)->format('d M Y') }}
                    </p>
                    <form action="{{ route('participant.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="batch_id" value="{{ $batch->id }}">
                        <button type="submit" class="w-full bg-secondary text-white text-sm font-semibold py-2.5 rounded-xl hover:bg-secondary/90 transition-colors shadow-sm">
                            Daftar Sekarang
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-8 text-on-surface-variant">
                    <span class="material-symbols-outlined text-[36px] mb-2 block">event_busy</span>
                    <p class="text-sm">Tidak ada batch tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Available Batches - Re-Certification --}}
    <div class="mt-6 mb-6">
        <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-widest mb-3 px-1">Renewal (Re-Sertifikasi)</p>
        <div class="space-y-3">
            @forelse($recertificationBatches as $batch)
                <div class="batch-card p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-secondary bg-secondary/10 px-2 py-0.5 rounded-full">Level {{ $batch->level }}</span>
                            <h4 class="font-bold text-on-surface text-base mt-1.5">{{ $batch->method }}</h4>
                        </div>
                        <span class="text-xs text-on-surface-variant flex items-center gap-1 mt-1 bg-surface-container px-2 py-0.5 rounded-full">
                            <span class="material-symbols-outlined text-[14px]">group</span>
                            {{ $batch->quota - $batch->registrations->count() }} sisa
                        </span>
                    </div>
                    <p class="text-xs text-on-surface-variant flex items-center gap-1.5 mb-4">
                        <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                        {{ \Carbon\Carbon::parse($batch->start_date)->format('d M') }} – {{ \Carbon\Carbon::parse($batch->end_date)->format('d M Y') }}
                    </p>
                    <form action="{{ route('participant.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <input type="hidden" name="batch_id" value="{{ $batch->id }}">
                        
                        <div>
                            <label class="block text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Target Date</label>
                            <input type="date" name="recert_date" required class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-3 py-2 text-sm">
                            @error('recert_date') <p class="text-error text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="w-full bg-secondary text-white text-sm font-semibold py-2.5 rounded-xl hover:bg-secondary/90 transition-colors shadow-sm">
                            Daftar Sekarang
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-8 text-on-surface-variant">
                    <span class="material-symbols-outlined text-[36px] mb-2 block">event_busy</span>
                    <p class="text-sm">Tidak ada batch tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>

{{-- ========================================================
     CASE B: ADA REGISTRASI AKTIF
     ======================================================== --}}
@else

@php
    $isVerified = in_array($activeReg->status, ['menunggu_pembayaran', 'menunggu_verifikasi_pembayaran', 'lunas']);
    $isPaid     = $activeReg->status === 'lunas';
    $isTraining = $activeReg->attendance_completed ?? false;
    $hasExam    = ($activeReg->theory_score !== null || $activeReg->shade_of_grey_score !== null || $activeReg->color_blindness_score !== null || $activeReg->near_vision_score !== null);
    $isGraduated = $activeReg->status === 'completed' && $activeReg->passing_status === 'lulus';
    $uploadedCount = ($participant->ktp_path ? 1 : 0) + ($participant->document_path ? 1 : 0) + ($participant->photo_path ? 1 : 0);

    // Determine current stage index (0-5)
    $currentStage = 0;
    if ($isGraduated)        $currentStage = 5;
    elseif ($hasExam)        $currentStage = 4;
    elseif ($isTraining)     $currentStage = 3;
    elseif ($isPaid)         $currentStage = 3;
    elseif ($isVerified)     $currentStage = 2;
    elseif ($activeReg)      $currentStage = 1;

    $statusLabels = [
        'menunggu_verifikasi'           => ['label' => 'Menunggu Verifikasi Dokumen', 'color' => 'yellow'],
        'dokumen_ditolak'               => ['label' => 'Dokumen Ditolak', 'color' => 'red'],
        'menunggu_pembayaran'           => ['label' => 'Menunggu Pembayaran', 'color' => 'orange'],
        'menunggu_verifikasi_pembayaran'=> ['label' => 'Verifikasi Pembayaran', 'color' => 'yellow'],
        'lunas'                         => ['label' => 'Lunas – Siap Training', 'color' => 'green'],
        'completed'                     => ['label' => 'Selesai', 'color' => 'blue'],
    ];
    $statusInfo = $statusLabels[$activeReg->status] ?? ['label' => ucfirst(str_replace('_', ' ', $activeReg->status)), 'color' => 'gray'];

    $statusColorMap = [
        'yellow' => 'bg-yellow-100 text-yellow-800',
        'orange' => 'bg-orange-100 text-orange-800',
        'red'    => 'bg-red-100 text-red-800',
        'green'  => 'bg-green-100 text-green-800',
        'blue'   => 'bg-blue-100 text-blue-800',
        'gray'   => 'bg-gray-100 text-gray-700',
    ];
    $statusPillClass = $statusColorMap[$statusInfo['color']] ?? 'bg-gray-100 text-gray-700';
@endphp

{{-- ===== HERO CARD ===== --}}
<div class="bg-surface-container border border-outline-variant rounded-3xl px-5 py-6 mb-5 relative overflow-hidden shadow-sm">
    <div class="relative z-10">
        <p class="text-on-surface-variant text-[10px] font-semibold uppercase tracking-widest mb-0.5">
            {{ $activeReg->batch->type == 'certification' ? 'Initial' : 'Renewal' }}
        </p>
        <h1 class="text-xl font-bold text-primary leading-tight">{{ $activeReg->batch->method }}</h1>
        <p class="text-on-surface-variant text-sm mt-0.5">{{ $activeReg->batch->level }}</p>

        <div class="flex items-center justify-between mt-4 pt-3 border-t border-outline-variant">
            <span class="text-[11px] font-bold px-3 py-1 rounded-full {{ $statusPillClass }}">
                {{ $statusInfo['label'] }}
            </span>
        </div>
    </div>
</div>


{{-- ===== VERTICAL STEPPER / ACCORDION ===== --}}
<div class="space-y-0 mb-6" id="stepper">

    {{-- ---- STEP 0: AKUN ---- --}}
    @include('participant.mobile.steps.step_account')

    {{-- ---- STEP 1: DOKUMEN ---- --}}
    @include('participant.mobile.steps.step_document')

    {{-- ---- STEP 2: PEMBAYARAN / INVOICE ---- --}}
    @include('participant.mobile.steps.step_payment')

    {{-- ---- STEP 3: TRAINING ---- --}}
    @include('participant.mobile.steps.step_training')

    {{-- ---- STEP 4: UJIAN ---- --}}
    @include('participant.mobile.steps.step_exam')

    {{-- ---- STEP 5: SERTIFIKAT ---- --}}
    @include('participant.mobile.steps.step_certificate')

</div>

{{-- ===== TAMBAH BATCH BARU (FAB) ===== --}}
<div class="fab-area">
    <button onclick="document.getElementById('bs-add-batch').classList.add('open'); document.getElementById('bs-backdrop').classList.add('active');"
        class="w-14 h-14 rounded-full bg-secondary text-white shadow-xl flex items-center justify-center pulse">
        <span class="material-symbols-outlined">add</span>
    </button>
</div>

{{-- ===== BOTTOM SHEET: TAMBAH BATCH ===== --}}
<div id="bs-backdrop" class="bottom-sheet-backdrop fixed inset-0 bg-black/40 z-50 backdrop-blur-sm"
     onclick="closeAllBottomSheets()"></div>

<div id="bs-add-batch" class="bottom-sheet fixed bottom-0 left-0 right-0 z-50 bg-white rounded-t-3xl shadow-2xl">
    <div class="w-10 h-1 bg-gray-200 rounded-full mx-auto mt-3 mb-4"></div>
    <div class="px-5 pb-2 flex justify-between items-center border-b border-outline-variant">
        <h2 class="font-bold text-on-surface text-base">Tambah Batch Baru</h2>
        <button onclick="closeAllBottomSheets()" class="text-on-surface-variant p-1">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <div class="p-5 overflow-y-auto" style="max-height:70vh">
        <form action="{{ route('participant.add_registration') }}" method="POST" id="addBatchForm" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-1.5">Jenis Registrasi</label>
                <select name="registration_type" id="bs_reg_type"
                        onchange="
                            document.getElementById('bs_cert_fields').classList.toggle('hidden', this.value !== 'certification');
                            document.getElementById('bs_recert_fields').classList.toggle('hidden', this.value !== 'recertification');
                        "
                        class="w-full rounded-xl border-outline-variant/50 bg-surface-container px-4 py-3 text-sm">
                    <option value="certification">Initial</option>
                    <option value="recertification">Renewal</option>
                </select>
            </div>
            <div id="bs_cert_fields">
                <label class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-2">Pilih Batch</label>
                <div class="space-y-2">
                    @isset($certificationBatches)
                    @foreach($certificationBatches as $batch)
                        <label class="flex items-center gap-3 p-3 rounded-xl bg-surface-container border border-outline-variant cursor-pointer">
                            <input type="checkbox" name="batch_ids[]" value="{{ $batch->id }}" class="w-5 h-5 rounded text-secondary">
                            <div>
                                <p class="font-semibold text-on-surface text-sm">{{ $batch->method }} – Level {{ $batch->level }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $batch->start_date->format('d M Y') }}</p>
                            </div>
                        </label>
                    @endforeach
                    @endisset
                </div>
            </div>
            <div id="bs_recert_fields" class="hidden mt-4 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant mb-2 uppercase tracking-wider">Select Methods for Renewal</label>
                    <div class="grid grid-cols-2 gap-2 bg-surface-container-lowest p-3 rounded-xl border border-outline-variant/50">
                        @foreach(\App\Models\NdtMethod::orderBy('name')->pluck('name') as $m)
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" name="recert_methods[]" value="{{ $m }}" class="w-4 h-4 rounded text-secondary focus:ring-secondary border-outline-variant/50">
                                <span class="text-on-surface text-sm">{{ $m }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant mb-2 uppercase tracking-wider">Target Level</label>
                    <select name="recert_level" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container-lowest px-4 py-3 text-sm">
                        <option value="Level I">Level I</option>
                        <option value="Level II" selected>Level II</option>
                        <option value="Level III">Level III</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant mb-2 uppercase tracking-wider">Target Date</label>
                    <input type="date" name="recert_date" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container-lowest px-4 py-3 text-sm">
                </div>
            </div>
            <button type="submit" class="w-full py-3.5 rounded-xl bg-secondary text-white font-semibold text-sm shadow-md">
                Submit Registrasi
            </button>
        </form>
    </div>
</div>

@endif {{-- end @if(!$activeReg) @else --}}

@if($activeReg)
    @include('participant.mobile.eye_test_modals')
@endif
@endsection

@section('scripts')
<script>
// ============================================
// ACCORDION STEP LOGIC
// ============================================
function openStep(id) {
    const content = document.getElementById(id + '-content');
    const chevron  = document.getElementById(id + '-chevron');
    if (!content) return;

    const isOpen = content.classList.contains('open');

    // Close all
    document.querySelectorAll('.step-content').forEach(c => {
        c.classList.remove('open');
    });
    document.querySelectorAll('.step-chevron').forEach(c => {
        c.classList.remove('rotated');
    });

    // Toggle clicked
    if (!isOpen) {
        content.classList.add('open');
        if (chevron) chevron.classList.add('rotated');
        // Scroll into view after short delay
        setTimeout(() => {
            const el = document.getElementById(id);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
    }
}

function toggleStep(id) {
    openStep(id);
}

// ============================================
// BOTTOM SHEET LOGIC
// ============================================
function closeAllBottomSheets() {
    document.querySelectorAll('.bottom-sheet').forEach(bs => bs.classList.remove('open'));
    document.getElementById('bs-backdrop')?.classList.remove('active');
}

// ============================================
// AUTO-OPEN CURRENT STEP
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const currentStage = {{ $currentStage ?? 0 }};
    const stageMap = ['step-0','step-1','step-2','step-3','step-4','step-5'];
    if (stageMap[currentStage]) {
        openStep(stageMap[currentStage]);
    }

    // Auto-dismiss flash messages after 5s
    setTimeout(() => {
        document.getElementById('flash-success')?.remove();
        document.getElementById('flash-error')?.remove();
    }, 5000);
});
</script>

@if($activeReg)
    @include('participant.mobile.eye_test_scripts')
@endif
@endsection
