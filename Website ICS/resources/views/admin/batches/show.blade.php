@extends('layouts.dashboard')

@section('content')
<div class="mb-xl flex justify-between items-start">
    <div>
        <div class="flex items-center gap-4 mb-2">
            <a href="{{ route('admin.batches.index') }}" class="text-on-surface-variant hover:text-primary transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <h1 class="font-headline-md text-[32px] text-primary">
                Batch Details: {{ $batch->method }} {{ $batch->level }}
            </h1>
        </div>
        <p class="text-on-surface-variant">Manage participants and input scores for this batch.</p>
    </div>
    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('admin.batches.attendance', $batch->id) }}" target="_blank" class="bg-primary text-on-primary px-4 py-2 rounded-xl text-sm font-label-md uppercase tracking-wider flex items-center gap-2 hover:bg-primary/90 transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">print</span> Cetak Daftar Hadir
        </a>
    </div>
</div>

<!-- Batch Info -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-lg shadow-sm mb-xl">
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-md">
        <div>
            <p class="text-xs text-on-surface-variant font-label-md uppercase tracking-wider mb-1">Date</p>
            <p class="text-on-surface font-medium">{{ $batch->start_date->format('d M Y') }} - {{ $batch->end_date->format('d M Y') }}</p>
        </div>
        <div>
            <p class="text-xs text-on-surface-variant font-label-md uppercase tracking-wider mb-1">Location</p>
            <p class="text-on-surface font-medium">{{ $batch->location }}</p>
        </div>
        <div>
            <p class="text-xs text-on-surface-variant font-label-md uppercase tracking-wider mb-1">Lecture</p>
            <p class="text-on-surface font-medium">{{ $batch->lecture ?: '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-on-surface-variant font-label-md uppercase tracking-wider mb-1">Status</p>
            <span class="inline-block px-2 py-1 bg-surface-variant text-on-surface-variant rounded text-xs uppercase font-medium">
                {{ $batch->status }}
            </span>
        </div>
        <div>
            <p class="text-xs text-on-surface-variant font-label-md uppercase tracking-wider mb-1">Participants</p>
            <p class="text-on-surface font-medium">{{ $registrations->unique('participant_id')->count() }} / {{ $batch->quota }}</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="mb-lg p-md bg-green-100 text-green-800 rounded-lg flex items-center gap-2">
    <span class="material-symbols-outlined">check_circle</span>
    {{ session('success') }}
</div>
@endif

<!-- Participants Table -->
<div x-data="{ activeMethod: 'all' }" class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col">
    <div class="p-lg border-b border-outline-variant flex justify-between items-center flex-wrap gap-4">
        <h2 class="font-headline-sm text-primary">Participants & Scores</h2>
        @if(count($batch->getIndividualMethods()) > 1)
            <div class="inline-flex bg-surface-container-high p-1 rounded-xl shadow-sm border border-outline-variant">
                <button @click="activeMethod = 'all'" 
                        :class="activeMethod === 'all' ? 'bg-primary text-on-primary shadow-sm font-semibold' : 'text-on-surface-variant hover:text-on-surface'"
                        class="px-4 py-1.5 text-xs rounded-lg transition-all font-label-lg">
                    ALL
                </button>
                @foreach($batch->getIndividualMethods() as $method)
                    <button @click="activeMethod = '{{ $method }}'" 
                            :class="activeMethod === '{{ $method }}' ? 'bg-primary text-on-primary shadow-sm font-semibold' : 'text-on-surface-variant hover:text-on-surface'"
                            class="px-4 py-1.5 text-xs rounded-lg transition-all font-label-lg">
                        {{ strtoupper($method) }}
                    </button>
                @endforeach
            </div>
        @endif
    </div>
    <div class="overflow-x-auto flex-grow">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                    <th class="p-md font-medium">Name</th>
                    <th class="p-md font-medium">Method</th>
                    <th class="p-md font-medium">Company</th>
                    <th class="p-md font-medium">Attendance</th>
                    <th class="p-md font-medium">General</th>
                    <th class="p-md font-medium">Specific</th>
                    <th class="p-md font-medium">Practical</th>
                    <th class="p-md font-medium">Average</th>
                    <th class="p-md font-medium">Passing Status</th>
                    <th class="p-md font-medium text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($registrations as $registration)
                <tr x-show="activeMethod === 'all' || activeMethod === '{{ $registration->method }}'" class="hover:bg-surface-container-low transition-colors">
                    <td class="p-md text-on-surface font-medium">
                        {{ $registration->participant->name }}
                    </td>
                    <td class="p-md text-on-surface-variant text-sm">
                        <span class="font-medium">{{ $registration->method }}</span>
                    </td>
                    <td class="p-md text-on-surface-variant">
                        {{ $registration->participant->company_name }}
                    </td>
                    <td class="p-md">
                        @if($registration->attendance_completed)
                            <span class="inline-flex items-center text-green-700 bg-green-100 px-2 py-0.5 rounded text-[10px] font-label-md uppercase">Lengkap</span>
                        @else
                            <span class="inline-flex items-center text-on-surface-variant bg-surface-container px-2 py-0.5 rounded text-[10px] font-label-md uppercase">Pending</span>
                        @endif
                    </td>
                    <td class="p-md text-on-surface text-sm">
                        {{ $registration->score_general !== null ? number_format($registration->score_general, 2) : '-' }}
                    </td>
                    <td class="p-md text-on-surface text-sm">
                        {{ $registration->score_specific !== null ? number_format($registration->score_specific, 2) : '-' }}
                    </td>
                    <td class="p-md text-on-surface text-sm">
                        {{ $registration->score_practical !== null ? number_format($registration->score_practical, 2) : '-' }}
                    </td>
                    <td class="p-md text-on-surface font-medium text-sm">
                        @if($registration->score_general !== null && $registration->score_specific !== null && $registration->score_practical !== null)
                            {{ number_format(($registration->score_general + $registration->score_specific + $registration->score_practical) / 3, 2) }}
                        @else
                            <span class="text-on-surface-variant/50">-</span>
                        @endif
                    </td>
                    <td class="p-md text-sm">
                        @if($registration->passing_status === 'lulus')
                            <span class="inline-flex items-center text-green-700 bg-green-100 px-2.5 py-0.5 rounded-full text-xs font-medium uppercase">Pass</span>
                        @elseif($registration->passing_status === 'tidak_lulus')
                            <span class="inline-flex items-center text-red-700 bg-red-100 px-2.5 py-0.5 rounded-full text-xs font-medium uppercase">Failed</span>
                        @else
                            <span class="inline-flex items-center text-on-surface-variant bg-surface-container px-2.5 py-0.5 rounded-full text-xs font-medium uppercase">Pending</span>
                        @endif
                    </td>
                    <td class="p-md text-right">
                        @php
                            $generalVal = $registration->score_general !== null ? $registration->score_general : 'null';
                            $specificVal = $registration->score_specific !== null ? $registration->score_specific : 'null';
                            $practicalVal = $registration->score_practical !== null ? $registration->score_practical : 'null';
                            $attendanceVal = $registration->attendance_completed ? 1 : 0;
                            
                            $nvScoreVal = $registration->near_vision_score !== null ? $registration->near_vision_score : 'null';
                            $nvCorrectedVal = $registration->near_vision_corrected ? 1 : 0;
                            $cbScoreVal = $registration->color_blindness_score !== null ? $registration->color_blindness_score : 'null';
                            $sgScoreVal = $registration->shade_of_grey_score !== null ? $registration->shade_of_grey_score : 'null';

                            // Consolidated self-test scores for peeking (cross-registration search for same participant)
                            $participantSgScore = $registration->participant->registrations->whereNotNull('shade_of_grey_score')->first()->shade_of_grey_score ?? null;
                            $participantCbScore = $registration->participant->registrations->whereNotNull('color_blindness_score')->first()->color_blindness_score ?? null;
                            $participantNvScore = $registration->participant->registrations->whereNotNull('near_vision_score')->first()->near_vision_score ?? null;
                            $participantNvCorrected = $registration->participant->registrations->whereNotNull('near_vision_score')->first()->near_vision_corrected ?? false;

                            $selfSgVal = $participantSgScore !== null ? $participantSgScore : 'null';
                            $selfCbVal = $participantCbScore !== null ? $participantCbScore : 'null';
                            $selfNvVal = $participantNvScore !== null ? $participantNvScore : 'null';
                            $selfNvCorrectedVal = $participantNvCorrected ? 1 : 0;
                        @endphp
                        <button type="button" 
                                onclick="openScoreModal({{ $registration->id }}, '{{ addslashes($registration->participant->name) }}', '{{ addslashes($registration->method) }}', {{ $generalVal }}, {{ $specificVal }}, {{ $practicalVal }}, {{ $attendanceVal }}, {{ $nvScoreVal }}, {{ $nvCorrectedVal }}, {{ $cbScoreVal }}, {{ $sgScoreVal }}, {{ $selfSgVal }}, {{ $selfCbVal }}, {{ $selfNvVal }}, {{ $selfNvCorrectedVal }})"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary text-on-primary rounded-xl text-xs font-label-md hover:bg-primary-dark transition-colors shadow-sm">
                            <span class="material-symbols-outlined text-[16px]">edit_note</span> Score
                        </button>
                        @if($registration->scores_updated_at)
                            <div class="text-[9px] text-on-surface-variant mt-1">
                                {{ $registration->scores_updated_at->timezone('Asia/Jakarta')->format('d M H:i') }}
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="p-xl text-center text-on-surface-variant">
                        No participants registered for this batch.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Score Input Modal -->
<div id="scoreModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-surface-container-lowest w-full max-w-md rounded-3xl shadow-2xl overflow-hidden flex flex-col border border-outline-variant animate-in fade-in zoom-in duration-200">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-surface-container-low border-b border-outline-variant flex justify-between items-center">
            <h3 class="font-headline-sm text-lg text-primary flex items-center">
                <span class="material-symbols-outlined mr-2">edit_note</span> 
                <span>Input Nilai Ujian & Kehadiran</span>
            </h3>
            <button onclick="closeScoreModal()" class="w-8 h-8 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <!-- Modal Body -->
        <form id="scoreForm" action="" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <p class="text-[10px] text-on-surface-variant uppercase tracking-wider font-label-md">Peserta / Metode</p>
                <p id="modalParticipantName" class="font-semibold text-on-surface text-base"></p>
                <p id="modalParticipantMethod" class="text-xs text-on-surface-variant mt-0.5"></p>
            </div>

            <!-- Peek Section (Hasil Tes Mandiri) -->
            <div class="bg-surface-container p-3 rounded-xl border border-outline-variant/30 space-y-2">
                <p class="text-[10px] text-primary uppercase font-bold tracking-wider flex items-center">
                    <span class="material-symbols-outlined text-[14px] mr-1">visibility</span> Hasil Uji Mandiri Peserta (Dashboard)
                </p>
                <div class="grid grid-cols-3 gap-2 text-[11px] text-on-surface-variant">
                    <div>
                        <span class="block text-[9px] uppercase">Contrast (Grey)</span>
                        <span id="peekContrast" class="font-semibold text-on-surface">-</span>
                    </div>
                    <div>
                        <span class="block text-[9px] uppercase">Color (Ishihara)</span>
                        <span id="peekColor" class="font-semibold text-on-surface">-</span>
                    </div>
                    <div>
                        <span class="block text-[9px] uppercase">Near Vision</span>
                        <span id="peekNear" class="font-semibold text-on-surface">-</span>
                    </div>
                </div>
            </div>
            
            <hr class="border-outline-variant">

            <!-- Attendance -->
            <div class="flex items-center justify-between py-1 bg-surface-container-low px-3 rounded-xl">
                <label class="font-label-md text-xs uppercase tracking-wider text-on-surface-variant">Kehadiran Pelatihan</label>
                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                    <input type="checkbox" name="attendance_completed" id="modalAttendance" value="1"
                           class="rounded border-outline-variant/80 text-primary focus:ring-primary w-4 h-4">
                    <span class="text-xs text-on-surface font-semibold uppercase tracking-wider">Lengkap</span>
                </label>
            </div>

            <hr class="border-outline-variant">

            <!-- Scores & Vision Tests -->
            <div class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-label-md text-on-surface-variant uppercase tracking-wider mb-1">Near Vision</label>
                        <select id="modalNearVisionSelect" onchange="updateNearVisionInputs()"
                                class="w-full bg-surface-container px-3 py-2 rounded-xl border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-xs font-medium">
                            <option value="">Pending</option>
                            <option value="satisfactory">Satisfactory</option>
                            <option value="corrected">With Correction Lens</option>
                        </select>
                        <input type="hidden" name="near_vision_score" id="modalNearVisionScore" value="">
                        <input type="hidden" name="near_vision_corrected" id="modalNearVisionCorrected" value="0">
                    </div>
                    <div>
                        <label class="block text-xs font-label-md text-on-surface-variant uppercase tracking-wider mb-1">Color Vision</label>
                        <select id="modalColorVisionSelect" onchange="updateColorVisionInput()"
                                class="w-full bg-surface-container px-3 py-2 rounded-xl border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-xs font-medium">
                            <option value="">Pending</option>
                            <option value="satisfactory">Satisfactory</option>
                            <option value="deficiency">Red &amp; Green Deficiency</option>
                        </select>
                        <input type="hidden" name="color_blindness_score" id="modalColorBlindnessScore" value="">
                    </div>
                </div>

                <hr class="border-outline-variant/50 my-2">

                <div>
                    <label class="block text-xs font-label-md text-on-surface-variant uppercase tracking-wider mb-1">General Score</label>
                    <input type="number" step="0.01" min="0" max="100" name="score_general" id="modalScoreGeneral"
                           class="w-full bg-surface-container px-3 py-2 rounded-xl border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm" placeholder="0 - 100">
                </div>
                <div>
                    <label class="block text-xs font-label-md text-on-surface-variant uppercase tracking-wider mb-1">Specific Score</label>
                    <input type="number" step="0.01" min="0" max="100" name="score_specific" id="modalScoreSpecific"
                           class="w-full bg-surface-container px-3 py-2 rounded-xl border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm" placeholder="0 - 100">
                </div>
                <div>
                    <label class="block text-xs font-label-md text-on-surface-variant uppercase tracking-wider mb-1">Practical Score</label>
                    <input type="number" step="0.01" min="0" max="100" name="score_practical" id="modalScorePractical"
                           class="w-full bg-surface-container px-3 py-2 rounded-xl border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm" placeholder="0 - 100">
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="pt-4 flex justify-end gap-2 border-t border-outline-variant mt-6">
                <button type="button" onclick="closeScoreModal()" class="px-4 py-2 text-on-surface-variant hover:text-primary transition-colors text-xs font-label-md uppercase tracking-wider">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-primary text-on-primary hover:bg-primary-dark rounded-xl text-xs font-label-md uppercase tracking-wider shadow-sm transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function updateNearVisionInputs() {
    const val = document.getElementById('modalNearVisionSelect').value;
    const scoreInput = document.getElementById('modalNearVisionScore');
    const correctedInput = document.getElementById('modalNearVisionCorrected');
    
    if (val === 'satisfactory') {
        scoreInput.value = '1';
        correctedInput.value = '0';
    } else if (val === 'corrected') {
        scoreInput.value = '1';
        correctedInput.value = '1';
    } else {
        scoreInput.value = '';
        correctedInput.value = '0';
    }
}

function updateColorVisionInput() {
    const val = document.getElementById('modalColorVisionSelect').value;
    const cbScoreInput = document.getElementById('modalColorBlindnessScore');
    
    if (val === 'satisfactory') {
        cbScoreInput.value = '100';
    } else if (val === 'deficiency') {
        cbScoreInput.value = '0';
    } else {
        cbScoreInput.value = '';
    }
}

function openScoreModal(regId, name, method, general, specific, practical, attendance, nvScore, nvCorrected, cbScore, sgScore, selfSg, selfCb, selfNv, selfNvCorrected) {
    const modal = document.getElementById('scoreModal');
    const form = document.getElementById('scoreForm');
    
    document.getElementById('modalParticipantName').textContent = name;
    document.getElementById('modalParticipantMethod').textContent = method;
    
    // Set Main Scores
    document.getElementById('modalScoreGeneral').value = general !== null ? general : '';
    document.getElementById('modalScoreSpecific').value = specific !== null ? specific : '';
    document.getElementById('modalScorePractical').value = practical !== null ? practical : '';
    
    document.getElementById('modalAttendance').checked = attendance === 1;
    
    // Set Near Vision
    const nvSelect = document.getElementById('modalNearVisionSelect');
    const nvScoreInput = document.getElementById('modalNearVisionScore');
    const nvCorrectedInput = document.getElementById('modalNearVisionCorrected');
    if (nvScore === 1) {
        if (nvCorrected === 1) {
            nvSelect.value = 'corrected';
            nvScoreInput.value = '1';
            nvCorrectedInput.value = '1';
        } else {
            nvSelect.value = 'satisfactory';
            nvScoreInput.value = '1';
            nvCorrectedInput.value = '0';
        }
    } else {
        nvSelect.value = '';
        nvScoreInput.value = '';
        nvCorrectedInput.value = '0';
    }
    
    // Set Color Vision
    const cbSelect = document.getElementById('modalColorVisionSelect');
    const cbScoreInput = document.getElementById('modalColorBlindnessScore');
    if (cbScore !== null) {
        if (cbScore >= 80) {
            cbSelect.value = 'satisfactory';
            cbScoreInput.value = cbScore.toString();
        } else {
            cbSelect.value = 'deficiency';
            cbScoreInput.value = cbScore.toString();
        }
    } else {
        cbSelect.value = '';
        cbScoreInput.value = '';
    }
    
    // Peeking feature: Display participant's self-test scores (aggregated cross-registration)
    document.getElementById('peekContrast').innerHTML = selfSg !== null ? `<strong>${selfSg}</strong> / 25` : '<span class="text-on-surface-variant/40">Belum Uji</span>';
    
    let colorText = '<span class="text-on-surface-variant/40">Belum Uji</span>';
    if (selfCb !== null) {
        colorText = selfCb >= 80 ? '<span class="text-green-600 font-semibold">Normal</span>' : '<span class="text-red-600 font-semibold">Defisiensi</span>';
    }
    document.getElementById('peekColor').innerHTML = colorText;
    
    let nearText = '<span class="text-on-surface-variant/40">Belum Uji</span>';
    if (selfNv === 1) {
        nearText = selfNvCorrected === 1 ? '<span class="text-green-600 font-semibold">Corrected</span>' : '<span class="text-green-600 font-semibold">Satisfactory</span>';
    }
    document.getElementById('peekNear').innerHTML = nearText;
    
    form.action = "{{ url('admin/registrations') }}/" + regId + "/score";
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeScoreModal() {
    const modal = document.getElementById('scoreModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endsection
