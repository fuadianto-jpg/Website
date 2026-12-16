@extends('layouts.dashboard')

@section('content')
<div class="mb-xl">
    <h1 class="font-headline-md text-[32px] text-primary mb-2">Certificate &amp; Documents</h1>
    <p class="text-on-surface-variant">Input NDT exam scores, declare passing status, and generate digital certificates/ID cards.</p>
</div>

@if(session('success'))
    <div class="mb-lg p-4 bg-green-100 border border-green-200 text-green-800 rounded-xl flex items-center">
        <span class="material-symbols-outlined mr-2">check_circle</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="mb-lg p-4 bg-red-100 border border-red-200 text-red-800 rounded-xl flex items-center">
        <span class="material-symbols-outlined mr-2">error</span>
        <span>{{ session('error') }}</span>
    </div>
@endif

<div x-data="{ 
    activeTab: new URLSearchParams(window.location.search).get('tab') || 'cert',
    selectedIds: [],
    toggleSelection(id) {
        const index = this.selectedIds.indexOf(id);
        if (index > -1) {
            this.selectedIds.splice(index, 1);
        } else {
            if (this.selectedIds.length < 8) {
                this.selectedIds.push(id);
            } else {
                alert('You can only select up to 8 participants at a time.');
            }
        }
    },
    printSelected() {
        if (this.selectedIds.length === 0) return;
        const url = '{{ route('admin.graduations.print_id_cards') }}?' + this.selectedIds.map(id => 'ids[]=' + id).join('&');
        window.location.href = url;
    }
}">
    <!-- Toggle Tabs -->
    <div class="inline-flex bg-surface-container-high p-1 rounded-xl mb-6 shadow-sm border border-outline-variant">
        <button @click="activeTab = 'cert'; const url = new URL(window.location); url.searchParams.set('tab', 'cert'); window.history.pushState({}, '', url);" 
                :class="{'bg-primary text-on-primary shadow-sm': activeTab === 'cert', 'text-on-surface-variant hover:text-on-surface': activeTab !== 'cert'}"
                class="px-6 py-2.5 rounded-lg text-sm font-label-lg transition-all duration-200 uppercase tracking-wider font-semibold">
            Initial
        </button>
        <button @click="activeTab = 'recert'; const url = new URL(window.location); url.searchParams.set('tab', 'recert'); window.history.pushState({}, '', url);" 
                :class="{'bg-primary text-on-primary shadow-sm': activeTab === 'recert', 'text-on-surface-variant hover:text-on-surface': activeTab !== 'recert'}"
                class="px-6 py-2.5 rounded-lg text-sm font-label-lg transition-all duration-200 uppercase tracking-wider font-semibold">
            Re-Certification
        </button>
    </div>

    <!-- Print Action Bar -->
    <div x-show="selectedIds.length > 0" x-transition class="bg-primary/10 border border-primary/20 rounded-xl p-4 mb-6 flex items-center justify-between">
        <div class="flex items-center text-primary font-medium">
            <span class="material-symbols-outlined mr-2">check_circle</span>
            <span x-text="selectedIds.length + ' participant(s) selected for ID Card printing (Max 8)'"></span>
        </div>
        <button @click="printSelected()" class="px-5 py-2 bg-primary text-on-primary rounded-lg font-label-md uppercase tracking-wider shadow hover:bg-primary/90 flex items-center transition-colors">
            <span class="material-symbols-outlined mr-2 text-[18px]">print</span> Print ID Cards
        </button>
    </div>

    <!-- Initial Tab -->
    <div x-show="activeTab === 'cert'" class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden mb-6">
        <!-- Filter Bar -->
        <div class="p-md border-b border-outline-variant bg-surface-container-low flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md">
            <div class="flex items-center space-x-2">
                <span class="material-symbols-outlined text-on-surface-variant text-[20px]">filter_list</span>
                <span class="font-label-lg text-on-surface font-medium text-sm">Filter Registrations</span>
            </div>
            <form action="{{ route('admin.graduations.index') }}" method="GET" class="flex items-center space-x-3">
                <input type="hidden" name="tab" value="cert">
                
                <!-- Month Filter -->
                <div class="relative flex items-center">
                    <select name="month" onchange="this.form.submit()" class="rounded-xl border border-outline-variant focus:border-primary focus:ring-primary bg-surface-container-lowest text-sm py-2 px-xl pr-10 text-on-surface appearance-none min-w-[150px] cursor-pointer shadow-sm">
                        <option value="">All Months</option>
                        @for($m = 1; $m <= 12; $m++)
                            @php
                                $monthVal = sprintf('%02d', $m);
                                $monthName = DateTime::createFromFormat('!m', $m)->format('F');
                            @endphp
                            <option value="{{ $monthVal }}" {{ request('month') == $monthVal ? 'selected' : '' }}>
                                {{ $monthName }}
                            </option>
                        @endfor
                    </select>
                    <span class="material-symbols-outlined absolute right-3 pointer-events-none text-on-surface-variant text-[18px]">keyboard_arrow_down</span>
                </div>

                <!-- Year Filter -->
                <div class="relative flex items-center">
                    <select name="year" onchange="this.form.submit()" class="rounded-xl border border-outline-variant focus:border-primary focus:ring-primary bg-surface-container-lowest text-sm py-2 px-xl pr-10 text-on-surface appearance-none min-w-[120px] cursor-pointer shadow-sm">
                        <option value="">All Years</option>
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>
                                {{ $yr }}
                            </option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 pointer-events-none text-on-surface-variant text-[18px]">keyboard_arrow_down</span>
                </div>

                @if(request()->filled('month') || request()->filled('year'))
                    <a href="{{ route('admin.graduations.index', ['tab' => 'cert']) }}" class="text-xs font-label-md uppercase tracking-wider text-error hover:text-error/80 font-semibold transition-colors flex items-center">
                        <span class="material-symbols-outlined text-[16px] mr-1">close</span> Clear
                    </a>
                @endif
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                        <th class="p-md font-medium w-10"></th>
                        <th class="p-md font-medium">Participant</th>
                        <th class="p-md font-medium">Program / Batch</th>
                        <th class="p-md font-medium">Exam Result</th>
                        <th class="p-md font-medium">Status</th>
                        <th class="p-md font-medium text-right">No Certificate</th>
                        <th class="p-md font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($certificationRegistrations as $reg)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="p-md">
                                @if($reg->passing_status === 'lulus')
                                    <input type="checkbox" :checked="selectedIds.includes({{ $reg->id }})" @change="toggleSelection({{ $reg->id }})" class="rounded text-primary focus:ring-primary bg-surface-container-lowest border-outline-variant cursor-pointer w-4 h-4">
                                @endif
                            </td>
                            <td class="p-md font-medium text-on-surface">
                                {{ $reg->participant->user->name }}
                            </td>
                            <td class="p-md text-on-surface-variant text-sm">
                                {{ $reg->method }} {{ $reg->level }} ({{ $reg->registration_type === 'recertification' ? 'Re-Cert' : 'Cert' }})
                            </td>
                            <td class="p-md text-sm">
                                @if($reg->score_general !== null && $reg->score_specific !== null && $reg->score_practical !== null)
                                    <div class="text-on-surface-variant">
                                        G: {{ number_format($reg->score_general, 1) }} | S: {{ number_format($reg->score_specific, 1) }} | P: {{ number_format($reg->score_practical, 1) }}
                                    </div>
                                @else
                                    <span class="text-on-surface-variant/50 font-medium">Belum Ujian</span>
                                @endif
                            </td>
                            <td class="p-md">
                                @if($reg->passing_status === 'lulus')
                                    <span class="inline-flex items-center text-green-700 bg-green-100 px-2.5 py-0.5 rounded-full text-xs font-medium uppercase">Pass</span>
                                @elseif($reg->passing_status === 'tidak_lulus')
                                    <span class="inline-flex items-center text-red-700 bg-red-100 px-2.5 py-0.5 rounded-full text-xs font-medium uppercase">Failed</span>
                                @else
                                    <span class="inline-flex items-center text-on-surface-variant bg-surface-container px-2.5 py-0.5 rounded-full text-xs font-medium uppercase">Pending</span>
                                @endif
                            </td>
                            <td class="p-md text-right">
                                @if($reg->passing_status === 'lulus')
                                    @if($reg->certificate_number)
                                        <div class="px-2 py-1 bg-surface-variant text-on-surface-variant rounded text-xs font-mono inline-block">
                                            {{ $reg->certificate_number }}
                                        </div>
                                    @else
                                        @php
                                            $computedAverage = ($reg->score_general + $reg->score_specific + $reg->score_practical) / 3;
                                        @endphp
                                        <form action="{{ route('admin.graduations.update_status', $reg->id) }}" method="POST" class="inline-flex items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="score" value="{{ isset($computedAverage) ? (int)$computedAverage : (int)$reg->score }}">
                                            <input type="hidden" name="passing_status" value="lulus">
                                            <button type="submit" class="px-3 py-1.5 bg-primary text-on-primary rounded text-xs font-label-md hover:bg-primary-dark transition-colors">
                                                Save &amp; Generate Cert
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <span class="text-xs text-on-surface-variant/60">No Certificate</span>
                                @endif
                            </td>
                            <td class="p-md text-right space-x-1 whitespace-nowrap">
                                @if($reg->passing_status === 'lulus')
                                    <a href="{{ route('admin.graduations.download_cert', $reg->id) }}" onclick="event.preventDefault(); openPreviewModal(this.href, 'Certificate - {{ $reg->participant->user->name }}')" class="inline-flex items-center px-2 py-1 bg-primary text-on-primary rounded text-xs font-label-md hover:opacity-90">
                                        <span class="material-symbols-outlined text-[14px] mr-1">workspace_premium</span> Certificate
                                    </a>
                                    <a href="{{ route('admin.graduations.download_idcard', $reg->id) }}" onclick="event.preventDefault(); openPreviewModal(this.href, 'ID Card - {{ $reg->participant->user->name }}')" class="inline-flex items-center px-2 py-1 bg-secondary text-on-secondary rounded text-xs font-label-md hover:opacity-90">
                                        <span class="material-symbols-outlined text-[14px] mr-1">badge</span> ID Card
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-xl text-center text-on-surface-variant">No paid registrations available for grading.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($certificationRegistrations->hasPages())
            <div class="p-md border-t border-outline-variant bg-surface-container-low">
                {{ $certificationRegistrations->appends(['tab' => 'cert', 'month' => request('month'), 'year' => request('year')])->links() }}
            </div>
        @endif
    </div>

    <!-- Re-Certification Tab -->
    <div x-show="activeTab === 'recert'" style="display: none;" class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden mb-6">
        <!-- Filter Bar -->
        <div class="p-md border-b border-outline-variant bg-surface-container-low flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md">
            <div class="flex items-center space-x-2">
                <span class="material-symbols-outlined text-on-surface-variant text-[20px]">filter_list</span>
                <span class="font-label-lg text-on-surface font-medium text-sm">Filter Registrations</span>
            </div>
            <form action="{{ route('admin.graduations.index') }}" method="GET" class="flex items-center space-x-3">
                <input type="hidden" name="tab" value="recert">
                
                <!-- Month Filter -->
                <div class="relative flex items-center">
                    <select name="month" onchange="this.form.submit()" class="rounded-xl border border-outline-variant focus:border-primary focus:ring-primary bg-surface-container-lowest text-sm py-2 px-xl pr-10 text-on-surface appearance-none min-w-[150px] cursor-pointer shadow-sm">
                        <option value="">All Months</option>
                        @for($m = 1; $m <= 12; $m++)
                            @php
                                $monthVal = sprintf('%02d', $m);
                                $monthName = DateTime::createFromFormat('!m', $m)->format('F');
                            @endphp
                            <option value="{{ $monthVal }}" {{ request('month') == $monthVal ? 'selected' : '' }}>
                                {{ $monthName }}
                            </option>
                        @endfor
                    </select>
                    <span class="material-symbols-outlined absolute right-3 pointer-events-none text-on-surface-variant text-[18px]">keyboard_arrow_down</span>
                </div>

                <!-- Year Filter -->
                <div class="relative flex items-center">
                    <select name="year" onchange="this.form.submit()" class="rounded-xl border border-outline-variant focus:border-primary focus:ring-primary bg-surface-container-lowest text-sm py-2 px-xl pr-10 text-on-surface appearance-none min-w-[120px] cursor-pointer shadow-sm">
                        <option value="">All Years</option>
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>
                                {{ $yr }}
                            </option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 pointer-events-none text-on-surface-variant text-[18px]">keyboard_arrow_down</span>
                </div>

                @if(request()->filled('month') || request()->filled('year'))
                    <a href="{{ route('admin.graduations.index', ['tab' => 'recert']) }}" class="text-xs font-label-md uppercase tracking-wider text-error hover:text-error/80 font-semibold transition-colors flex items-center">
                        <span class="material-symbols-outlined text-[16px] mr-1">close</span> Clear
                    </a>
                @endif
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                        <th class="p-md font-medium w-10"></th>
                        <th class="p-md font-medium">Participant</th>
                        <th class="p-md font-medium">Program / Batch</th>
                        <th class="p-md font-medium">Exam Result</th>
                        <th class="p-md font-medium">Status</th>
                        <th class="p-md font-medium text-right">No Certificate</th>
                        <th class="p-md font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($recertificationRegistrations as $reg)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="p-md">
                                @if($reg->passing_status === 'lulus')
                                    <input type="checkbox" :checked="selectedIds.includes({{ $reg->id }})" @change="toggleSelection({{ $reg->id }})" class="rounded text-primary focus:ring-primary bg-surface-container-lowest border-outline-variant cursor-pointer w-4 h-4">
                                @endif
                            </td>
                            <td class="p-md font-medium text-on-surface">
                                {{ $reg->participant->user->name }}
                            </td>
                            <td class="p-md text-on-surface-variant text-sm">
                                {{ $reg->method }} {{ $reg->level }} ({{ $reg->registration_type === 'recertification' ? 'Re-Cert' : 'Cert' }})
                            </td>
                            <td class="p-md text-sm">
                                @if($reg->score_general !== null && $reg->score_specific !== null && $reg->score_practical !== null)
                                    <div class="text-on-surface-variant">
                                        G: {{ number_format($reg->score_general, 1) }} | S: {{ number_format($reg->score_specific, 1) }} | P: {{ number_format($reg->score_practical, 1) }}
                                    </div>
                                @else
                                    <span class="text-on-surface-variant/50 font-medium">Belum Ujian</span>
                                @endif
                            </td>
                            <td class="p-md">
                                @if($reg->passing_status === 'lulus')
                                    <span class="inline-flex items-center text-green-700 bg-green-100 px-2.5 py-0.5 rounded-full text-xs font-medium uppercase">Pass</span>
                                @elseif($reg->passing_status === 'tidak_lulus')
                                    <span class="inline-flex items-center text-red-700 bg-red-100 px-2.5 py-0.5 rounded-full text-xs font-medium uppercase">Failed</span>
                                @else
                                    <span class="inline-flex items-center text-on-surface-variant bg-surface-container px-2.5 py-0.5 rounded-full text-xs font-medium uppercase">Pending</span>
                                @endif
                            </td>
                            <td class="p-md text-right">
                                @if($reg->passing_status === 'lulus')
                                    @if($reg->certificate_number)
                                        <div class="px-2 py-1 bg-surface-variant text-on-surface-variant rounded text-xs font-mono inline-block">
                                            {{ $reg->certificate_number }}
                                        </div>
                                    @else
                                        @php
                                            $computedAverage = ($reg->score_general + $reg->score_specific + $reg->score_practical) / 3;
                                        @endphp
                                        <button type="button" onclick="openRecertModal({{ $reg->id }}, {{ isset($computedAverage) ? (int)$computedAverage : (int)$reg->score }})" class="px-3 py-1.5 bg-primary text-on-primary rounded text-xs font-label-md hover:bg-primary-dark transition-colors">
                                            Save &amp; Generate Cert
                                        </button>
                                    @endif
                                @else
                                    <span class="text-xs text-on-surface-variant/60">No Certificate</span>
                                @endif
                            </td>
                            <td class="p-md text-right space-x-1 whitespace-nowrap">
                                @if($reg->passing_status === 'lulus')
                                    <a href="{{ route('admin.graduations.download_cert', $reg->id) }}" onclick="event.preventDefault(); openPreviewModal(this.href, 'Certificate - {{ $reg->participant->user->name }}')" class="inline-flex items-center px-2 py-1 bg-primary text-on-primary rounded text-xs font-label-md hover:opacity-90">
                                        <span class="material-symbols-outlined text-[14px] mr-1">workspace_premium</span> Certificate
                                    </a>
                                    <a href="{{ route('admin.graduations.download_idcard', $reg->id) }}" onclick="event.preventDefault(); openPreviewModal(this.href, 'ID Card - {{ $reg->participant->user->name }}')" class="inline-flex items-center px-2 py-1 bg-secondary text-on-secondary rounded text-xs font-label-md hover:opacity-90">
                                        <span class="material-symbols-outlined text-[14px] mr-1">badge</span> ID Card
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-xl text-center text-on-surface-variant">No paid registrations available for grading.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($recertificationRegistrations->hasPages())
            <div class="p-md border-t border-outline-variant bg-surface-container-low">
                {{ $recertificationRegistrations->appends(['tab' => 'recert', 'month' => request('month'), 'year' => request('year')])->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Preview Modal -->
<div id="previewModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 backdrop-blur-sm">
    <div class="bg-surface-container-lowest w-11/12 max-w-5xl h-[85vh] rounded-2xl shadow-2xl flex flex-col overflow-hidden border border-outline-variant">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-surface-container-low border-b border-outline-variant flex justify-between items-center">
            <h3 class="font-headline-sm text-lg text-primary flex items-center">
                <span class="material-symbols-outlined mr-2">visibility</span> 
                <span id="previewModalTitle">Document Preview</span>
            </h3>
            <div class="flex items-center gap-3">
                <button onclick="printIframe()" class="inline-flex items-center px-4 py-2 bg-primary text-on-primary rounded-xl text-xs font-label-md hover:bg-primary-dark transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[16px] mr-1">print</span> Print
                </button>
                <button onclick="closePreviewModal()" class="w-8 h-8 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
        </div>
        <!-- Modal Body -->
        <div class="flex-1 bg-surface-container-lowest p-4 relative">
            <iframe id="previewIframe" class="w-full h-full border-0 rounded-xl bg-white shadow-inner" src=""></iframe>
        </div>
    </div>
</div>

<!-- Recertification Form Modal -->
<div id="recertModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 backdrop-blur-sm">
    <div class="bg-surface-container-lowest w-full max-w-md rounded-2xl shadow-2xl flex flex-col overflow-hidden border border-outline-variant">
        <form id="recertForm" method="POST" action="">
            @csrf
            <input type="hidden" name="score" id="recertScore" value="">
            <input type="hidden" name="passing_status" value="lulus">
            
            <div class="px-6 py-4 bg-surface-container-low border-b border-outline-variant flex justify-between items-center">
                <h3 class="font-headline-sm text-lg text-primary">Initial Training Details</h3>
                <button type="button" onclick="closeRecertModal()" class="text-on-surface-variant hover:text-on-surface">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <div class="p-6 space-y-4">
                <p class="text-sm text-on-surface-variant mb-4">Please provide the initial training details to be printed on the certificate.</p>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1">Start Date</label>
                        <input type="date" name="initial_training_start" required class="w-full rounded-xl border-outline-variant bg-surface-container-lowest focus:ring-primary focus:border-primary text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1">End Date</label>
                        <input type="date" name="initial_training_end" required class="w-full rounded-xl border-outline-variant bg-surface-container-lowest focus:ring-primary focus:border-primary text-sm">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1">Previous Training Note</label>
                    <input type="text" name="previous_training_note" value="Previous training by PT. Sarana Quality Teknik, Balikpapan" required class="w-full rounded-xl border-outline-variant bg-surface-container-lowest focus:ring-primary focus:border-primary text-sm">
                    <p class="text-[11px] text-on-surface-variant mt-1">e.g. Previous training by PT. Sarana Quality Teknik, Balikpapan</p>
                </div>
            </div>
            
            <div class="px-6 py-4 bg-surface-container-low border-t border-outline-variant flex justify-end gap-3">
                <button type="button" onclick="closeRecertModal()" class="px-4 py-2 text-on-surface-variant font-label-md hover:bg-surface-container transition-colors rounded-xl">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-primary text-on-primary font-label-md rounded-xl hover:bg-primary-dark transition-colors">Save &amp; Generate</button>
            </div>
        </form>
    </div>
</div>

<script>
function openPreviewModal(url, title) {
    const modal = document.getElementById('previewModal');
    const iframe = document.getElementById('previewIframe');
    const titleEl = document.getElementById('previewModalTitle');
    
    titleEl.textContent = title || 'Document Preview';
    iframe.src = url;
    modal.classList.remove('hidden');
}

function closePreviewModal() {
    const modal = document.getElementById('previewModal');
    const iframe = document.getElementById('previewIframe');
    
    iframe.src = '';
    modal.classList.add('hidden');
}

function printIframe() {
    const iframe = document.getElementById('previewIframe');
    if (iframe.contentWindow) {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
    }
}

function openRecertModal(regId, score) {
    const modal = document.getElementById('recertModal');
    const form = document.getElementById('recertForm');
    const scoreInput = document.getElementById('recertScore');
    
    form.action = `/admin/graduations/${regId}/status`;
    scoreInput.value = score;
    modal.classList.remove('hidden');
}

function closeRecertModal() {
    const modal = document.getElementById('recertModal');
    modal.classList.add('hidden');
}
</script>
@endsection
