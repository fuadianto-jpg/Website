@extends('layouts.dashboard')

@section('title', 'Print ID Cards - ' . ($batch ? $batch->method : 'Mixed Batches'))

@section('content')
<div class="mb-lg no-print">
    <div class="flex items-center gap-2 mb-2 text-on-surface-variant font-label-md text-sm">
        <a href="{{ route('admin.graduations.index') }}" class="hover:text-primary transition-colors">Certificate &amp; Documents</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-on-surface">Print Selected ID Cards</span>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-outline-variant pb-4">
        <div>
            <h1 class="font-headline-md text-primary flex items-center gap-3">
                <span class="material-symbols-outlined">badge</span>
                @if($batch)
                    NDT-{{ $batch->method }}-{{ $batch->start_date->format('y') }}{{ str_pad($batch->id, 2, '0', STR_PAD_LEFT) }}
                @else
                    Mixed Batches ({{ count($registrations) }} Cards)
                @endif
            </h1>
            <div class="flex items-center gap-6 mt-2 text-on-surface-variant text-sm">
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[18px]">group</span>
                    {{ $registrations->count() }} Participants Selected
                </span>
                @if($batch)
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                    Instructor: {{ $batch->lecture ?: 'N/A' }}
                </span>
                @endif
            </div>
        </div>
        <div class="flex items-center gap-3" x-data="{ side: 'front' }">
            @php
                $iframeUrlBase = route('admin.graduations.print_id_cards.content') . '?' . http_build_query(['ids' => $ids]);
            @endphp
            <div class="flex bg-surface border border-outline-variant rounded-xl overflow-hidden shadow-sm">
                <button @click="side = 'front'; document.getElementById('print-frame').src = '{!! $iframeUrlBase !!}&side=front'" 
                        :class="side === 'front' ? 'bg-secondary text-on-secondary font-bold' : 'text-on-surface hover:bg-surface-variant'" 
                        class="px-5 py-2.5 font-label-md text-sm transition-colors">
                    Front Side
                </button>
                <button @click="side = 'back'; document.getElementById('print-frame').src = '{!! $iframeUrlBase !!}&side=back'" 
                        :class="side === 'back' ? 'bg-secondary text-on-secondary font-bold' : 'text-on-surface hover:bg-surface-variant'" 
                        class="px-5 py-2.5 font-label-md text-sm transition-colors border-l border-outline-variant">
                    Mirror Back
                </button>
            </div>
            <button onclick="document.getElementById('print-frame').contentWindow.print()" class="px-6 py-2.5 bg-primary text-on-primary rounded-xl font-label-md uppercase tracking-wider shadow hover:bg-primary/90 flex items-center transition-colors">
                <span class="material-symbols-outlined mr-2">print</span> Print Cards
            </button>
        </div>
    </div>
</div>

<div class="w-full bg-surface-container pb-xl pt-4 rounded-xl border border-outline-variant overflow-hidden" style="height: 1200px;">
    <iframe id="print-frame" src="{!! $iframeUrlBase !!}&side=front" style="width: 100%; height: 100%; border: none;"></iframe>
</div>
@endsection
