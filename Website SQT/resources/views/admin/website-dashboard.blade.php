@extends('layouts.dashboard')
@section('title', 'Website Management')
@section('workspace', 'Website Management')
@section('workspace-navigation')
    <a href="{{ route('website-dashboard') }}" aria-current="page" class="block px-md py-sm rounded-lg bg-white/20 font-semibold">Website Management</a>
    <a href="{{ route('mobile-catalog.index') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Mobile Catalog App</a>
    @foreach([
        'home' => 'Home',
        'training' => 'Training',
        'consumables' => 'Consumables',
        'equipment' => 'Equipment',
        'calibration' => 'Calibration',
        'contact' => 'Contact Us',
    ] as $key => $label)
        <a href="{{ route('website-content.edit', $key) }}" class="block px-md py-sm rounded-lg hover:bg-white/10">{{ $label }}</a>
    @endforeach
    <a href="{{ route('team.edit') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Team Directory</a>
@endsection
@section('content')
<div class="max-w-5xl mx-auto">
    <p class="text-xs uppercase tracking-widest font-semibold text-secondary">PT Sarana Quality Teknik</p>
    <h1 class="mt-2 text-3xl font-bold text-primary">Website Management</h1>
    <p class="mt-3 text-on-surface-variant">Choose a website page to manage. Each page includes a <strong>Hero</strong> editor (text &amp; colors) and a <strong>Content &amp; Catalog</strong> editor.</p>
    <div class="mt-6 rounded-2xl border border-blue-200 bg-gradient-to-r from-blue-50 to-slate-50 p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Mobile WebApp</p>
            <p class="mt-1 text-lg font-bold text-primary">Mobile Catalog App (Add &amp; Edit)</p>
            <p class="text-sm text-on-surface-variant">Touch-friendly 1-column catalog editor designed specifically for smartphones.</p>
        </div>
        <a href="{{ route('mobile-catalog.index') }}" class="rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white shadow-sm hover:opacity-90">Open Mobile Catalog App &rarr;</a>
    </div>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach([
            'home' => ['Home', 'Main hero & homepage highlights', 'border-blue-200 bg-blue-50/70'],
            'training' => ['Training', 'Training hero, courses & highlights', 'border-sky-200 bg-sky-50/70'],
            'consumables' => ['Consumables', 'MR Chemie hero & product catalog', 'border-red-200 bg-red-50/70'],
            'equipment' => ['Equipment', 'Equipment hero & NDT product catalog', 'border-slate-200 bg-slate-50'],
            'calibration' => ['Calibration', 'Calibration hero & services', 'border-lime-200 bg-lime-50/70'],
            'contact' => ['Contact Us', 'Contact hero & office highlights', 'border-orange-200 bg-orange-50/70'],
        ] as $key => [$label, $desc, $cardClass])
            <a href="{{ route('website-content.edit', $key) }}" class="group rounded-2xl border {{ $cardClass }} p-6 transition hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-lg font-bold text-primary">{{ $label }}</span>
                    <span class="text-primary transition group-hover:translate-x-1">&rarr;</span>
                </div>
                <p class="mt-2 text-sm text-on-surface-variant">{{ $desc }}</p>
                <div class="mt-4 flex gap-2 text-xs font-semibold">
                    <span class="rounded-full bg-white px-2.5 py-1 text-slate-700 border border-slate-200">Hero</span>
                    <span class="rounded-full bg-white px-2.5 py-1 text-slate-700 border border-slate-200">Content</span>
                </div>
            </a>
        @endforeach
    </div>
    <div class="mt-6 rounded-2xl border border-outline-variant bg-white p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="font-semibold text-primary">Team Directory &amp; Contact Profiles</p>
            <p class="text-sm text-on-surface-variant">Manage the team member profiles shown on the Contact Us page.</p>
        </div>
        <a href="{{ route('team.edit') }}" class="rounded-lg border border-outline-variant px-4 py-2 text-sm font-semibold text-primary hover:bg-slate-50">Manage Team &rarr;</a>
    </div>
</div>
@endsection
