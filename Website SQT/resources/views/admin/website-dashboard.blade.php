@extends('layouts.dashboard')
@section('title', 'Website dashboard')
@section('workspace', 'Website dashboard')
@section('workspace-navigation')
    <a href="{{ route('website-dashboard') }}" aria-current="page" class="block px-md py-sm rounded-lg bg-white/20 font-semibold">Website dashboard</a>
    @foreach(['training' => 'Training', 'consumables' => 'Consumables', 'equipment' => 'Equipment', 'calibration' => 'Calibration'] as $key => $label)
        <a href="{{ route('website-content.edit', $key) }}" class="block px-md py-sm rounded-lg hover:bg-white/10">{{ $label }}</a>
    @endforeach
    <a href="{{ route('team.edit') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Contact Us &amp; Team</a>
@endsection
@section('content')
<div class="max-w-5xl mx-auto">
    <p class="text-xs uppercase tracking-widest font-semibold text-secondary">PT Sarana Quality Teknik</p>
    <h1 class="mt-2 text-3xl font-bold text-primary">Website dashboard</h1>
    <p class="mt-3 text-on-surface-variant">Choose a section to update its website content.</p>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach(['training' => 'Training', 'consumables' => 'Consumables', 'equipment' => 'Equipment', 'calibration' => 'Calibration'] as $key => $label)
            <a href="{{ route('website-content.edit', $key) }}" class="rounded-xl border border-outline-variant bg-white p-6 font-semibold text-primary hover:bg-blue-50">{{ $label }} &rarr;</a>
        @endforeach
        <a href="{{ route('team.edit') }}" class="rounded-xl border border-outline-variant bg-white p-6 font-semibold text-primary hover:bg-blue-50">Contact Us &amp; Team &rarr;</a>
    </div>
</div>
@endsection
