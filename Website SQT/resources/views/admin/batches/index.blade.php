@extends('layouts.dashboard')

@section('content')
<div class="flex justify-between items-center mb-xl">
    <div>
        <h1 class="font-headline-md text-[32px] text-primary mb-2">Manage NDT Batches</h1>
        <p class="text-on-surface-variant">Create and manage schedules for NDT training programs.</p>
    </div>
    <div class="flex items-center space-x-3">
        @if(Auth::user()->hasAnyRole(['Superadmin']))
        <a href="{{ route('admin.ndt_methods.index') }}" class="px-xl py-3 bg-surface-container text-on-surface-variant border border-outline-variant rounded-xl font-label-md uppercase tracking-wider flex items-center shadow-sm hover:bg-surface-container-high transition-colors">
            <span class="material-symbols-outlined mr-2 text-[20px]">build</span> Edit Methods
        </a>
        @endif
        <a href="{{ route('admin.batches.create') }}" class="px-xl py-3 bg-primary text-on-primary rounded-xl font-label-md uppercase tracking-wider flex items-center shadow-md hover:bg-primary/90 transition-colors">
            <span class="material-symbols-outlined mr-2 text-[20px]">add</span> Add New Batch
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-lg p-4 bg-green-100 border border-green-200 text-green-800 rounded-xl flex items-center">
        <span class="material-symbols-outlined mr-2">check_circle</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div x-data="{ activeTab: new URLSearchParams(window.location.search).get('tab') || 'cert', showGenerateModal: false, selectedBatchId: null, selectedBatchName: '' }">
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

    <!-- Initial Tab -->
    <div x-show="activeTab === 'cert'" class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
        <!-- Filter Bar -->
        <div class="p-md border-b border-outline-variant bg-surface-container-low flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md">
            <div class="flex items-center space-x-2">
                <span class="material-symbols-outlined text-on-surface-variant text-[20px]">filter_list</span>
                <span class="font-label-lg text-on-surface font-medium text-sm">Filter Batches</span>
            </div>
            <form action="{{ route('admin.batches.index') }}" method="GET" class="flex items-center space-x-3">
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
                    <a href="{{ route('admin.batches.index', ['tab' => 'cert']) }}" class="text-xs font-label-md uppercase tracking-wider text-error hover:text-error/80 font-semibold transition-colors flex items-center">
                        <span class="material-symbols-outlined text-[16px] mr-1">close</span> Clear
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                        <th class="p-md font-medium">Program / Method</th>
                        <th class="p-md font-medium">Level</th>
                        <th class="p-md font-medium">Schedule</th>
                        <th class="p-md font-medium">Quota</th>
                        <th class="p-md font-medium">Status</th>
                        <th class="p-md font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($certificationBatches as $batch)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="p-md font-medium text-on-surface">
                                {{ $batch->method }}
                                @if($batch->batch_number)<span class="block text-xs text-on-surface-variant">Batch {{ $batch->batch_number }} · {{ $batch->start_date->year }}</span>@endif
                            </td>
                            <td class="p-md text-on-surface-variant font-semibold">{{ $batch->level }}</td>
                            <td class="p-md text-sm text-on-surface-variant">
                                {{ $batch->start_date->format('d M Y') }} - {{ $batch->end_date->format('d M Y') }}
                            </td>
                            <td class="p-md text-sm text-on-surface-variant">
                                {{ $batch->uniqueParticipantsCount() }} / {{ $batch->quota }}
                            </td>
                            <td class="p-md">
                                @if($batch->status === 'active')
                                    <span class="inline-flex items-center text-green-700 bg-green-100 px-2 py-1 rounded text-[10px] font-label-md uppercase">Open Registration</span>
                                @elseif($batch->status === 'inactive')
                                    <span class="inline-flex items-center text-on-surface-variant bg-surface-container px-2 py-1 rounded text-[10px] font-label-md uppercase">On Schedule</span>
                                @else
                                    <span class="inline-flex items-center text-blue-700 bg-blue-100 px-2 py-1 rounded text-[10px] font-label-md uppercase">Completed</span>
                                @endif
                            </td>
                            <td class="p-md text-right flex justify-end space-x-2">
                                <button @click="showGenerateModal = true; selectedBatchId = {{ $batch->id }}; selectedBatchName = '{{ addslashes($batch->method) }}'" class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Generate Documents">
                                    <span class="material-symbols-outlined text-[20px]">print</span>
                                </button>
                                <a href="{{ route('admin.batches.show', $batch->id) }}" class="p-2 text-on-surface-variant hover:text-secondary transition-colors" title="View Participants & Scores">
                                    <span class="material-symbols-outlined text-[20px]">group</span>
                                </a>
                                <a href="{{ route('admin.batches.edit', $batch->id) }}" class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Edit Batch">
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-xl text-center text-on-surface-variant">No certification batches found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($certificationBatches->hasPages())
            <div class="p-md border-t border-outline-variant bg-surface-container-low">
                {{ $certificationBatches->appends(['tab' => 'cert', 'month' => request('month'), 'year' => request('year')])->links() }}
            </div>
        @endif
    </div>

    <!-- Recertification Tab -->
    <div x-show="activeTab === 'recert'" style="display: none;" class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                        <th class="p-md font-medium">Program / Method</th>
                        <th class="p-md font-medium">Level</th>
                        <th class="p-md font-medium">Period</th>
                        <th class="p-md font-medium">Quota</th>
                        <th class="p-md font-medium">Status</th>
                        <th class="p-md font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($recertificationBatches as $batch)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="p-md font-medium text-on-surface">
                                {{ $batch->method }} (Renewal)
                            </td>
                            <td class="p-md text-on-surface-variant font-semibold">{{ $batch->level }}</td>
                            <td class="p-md text-sm text-on-surface-variant">
                                {{ $batch->start_date->format('M Y') }}
                            </td>
                            <td class="p-md text-sm text-on-surface-variant">
                                {{ $batch->uniqueParticipantsCount() }} / {{ $batch->quota }}
                            </td>
                            <td class="p-md">
                                @if($batch->status === 'active')
                                    <span class="inline-flex items-center text-green-700 bg-green-100 px-2 py-1 rounded text-[10px] font-label-md uppercase">Active</span>
                                @elseif($batch->status === 'inactive')
                                    <span class="inline-flex items-center text-on-surface-variant bg-surface-container px-2 py-1 rounded text-[10px] font-label-md uppercase">Inactive</span>
                                @else
                                    <span class="inline-flex items-center text-blue-700 bg-blue-100 px-2 py-1 rounded text-[10px] font-label-md uppercase">Completed</span>
                                @endif
                            </td>
                            <td class="p-md text-right flex justify-end space-x-2">
                                <a href="{{ route('admin.batches.show', $batch->id) }}" class="p-2 text-on-surface-variant hover:text-secondary transition-colors" title="View Participants & Scores">
                                    <span class="material-symbols-outlined text-[20px]">group</span>
                                </a>
                                <a href="{{ route('admin.batches.edit', $batch->id) }}" class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Edit Batch">
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-xl text-center text-on-surface-variant">No re-certification batches found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($recertificationBatches->hasPages())
            <div class="p-md border-t border-outline-variant bg-surface-container-low">
                {{ $recertificationBatches->appends(['tab' => 'recert'])->links() }}
            </div>
        @endif
    </div>

    <!-- Generate Modal -->
    <div x-show="showGenerateModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity" x-transition.opacity>
        <div class="bg-surface-container-lowest w-full max-w-md p-6 rounded-2xl shadow-xl flex flex-col" @click.outside="showGenerateModal = false">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-headline-sm text-primary text-xl">Generate Documents</h3>
                <button @click="showGenerateModal = false" class="text-on-surface-variant hover:text-error transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <p class="text-on-surface-variant mb-6 text-sm">
                Select a document to generate for Batch <strong x-text="selectedBatchName" class="text-on-surface"></strong>.
            </p>
            
            <div class="space-y-3">
                <a :href="`/admin/batches/${selectedBatchId}/attendance`" target="_blank" @click="showGenerateModal = false" class="w-full flex items-center justify-between p-4 border border-outline-variant rounded-xl hover:bg-surface-container-low transition-colors group">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center mr-4">
                            <span class="material-symbols-outlined">fact_check</span>
                        </div>
                        <div class="text-left">
                            <h4 class="font-label-lg text-on-surface group-hover:text-primary transition-colors">Daftar Hadir</h4>
                            <p class="text-[12px] text-on-surface-variant">Generate attendance list for participants.</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-outline-variant group-hover:text-primary">arrow_forward_ios</span>
                </a>
                
                <a :href="`/admin/batches/${selectedBatchId}/receipt`" target="_blank" @click="showGenerateModal = false" class="w-full flex items-center justify-between p-4 border border-outline-variant rounded-xl hover:bg-surface-container-low transition-colors group">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-secondary/10 text-secondary rounded-lg flex items-center justify-center mr-4">
                            <span class="material-symbols-outlined">receipt_long</span>
                        </div>
                        <div class="text-left">
                            <h4 class="font-label-lg text-on-surface group-hover:text-secondary transition-colors">Tanda Terima</h4>
                            <p class="text-[12px] text-on-surface-variant">Generate receipt of documents.</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-outline-variant group-hover:text-secondary">arrow_forward_ios</span>
                </a>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button @click="showGenerateModal = false" class="px-6 py-2 bg-surface-container text-on-surface-variant rounded-lg font-label-md hover:bg-surface-container-high transition-colors">Cancel</button>
            </div>
        </div>
    </div>
</div>
@endsection
