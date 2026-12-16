@extends('layouts.dashboard')
@section('title', 'Our Team')
@section('workspace', 'Contact Us')
@section('workspace-navigation')
    <a href="{{ route('team.edit') }}" aria-current="page" class="block px-md py-sm rounded-lg bg-white/20 font-semibold">Our Team</a>
    <a href="{{ route('contact') }}#our-team" class="block px-md py-sm rounded-lg hover:bg-white/10">View public page</a>
@endsection
@section('content')
<div class="mx-auto max-w-4xl">
    <p class="text-xs font-semibold uppercase tracking-widest text-secondary">Contact Us dashboard</p>
    <h1 class="mt-2 text-3xl font-bold text-primary">Our Team</h1>
    <p class="mt-2 text-on-surface-variant">Edit the name and position displayed below each team photo.</p>
    @if(session('success'))<p role="status" class="mt-5 rounded-lg bg-green-100 p-4 text-green-800">{{ session('success') }}</p>@endif
    @if($errors->any())<div role="alert" class="mt-5 rounded-lg bg-red-100 p-4 text-red-800"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('team.update') }}" class="mt-6 space-y-4">
        @csrf @method('PUT')
        @foreach($team as $index => $member)
            <div class="flex flex-col gap-4 rounded-2xl border border-outline-variant bg-white p-5 sm:flex-row sm:items-center">
                <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" class="h-28 w-24 shrink-0 rounded-lg object-cover object-top">
                <div class="grid flex-1 gap-4 sm:grid-cols-2">
                    <label class="font-semibold">Name<input name="team[{{ $index }}][name]" value="{{ old('team.'.$index.'.name', $member['name']) }}" required maxlength="120" class="mt-2 w-full rounded-lg border-gray-300"></label>
                    <label class="font-semibold">Position<input name="team[{{ $index }}][position]" value="{{ old('team.'.$index.'.position', $member['position']) }}" maxlength="120" placeholder="Enter position" class="mt-2 w-full rounded-lg border-gray-300"></label>
                </div>
            </div>
        @endforeach
        <button type="submit" class="rounded-lg bg-primary px-5 py-3 font-semibold text-white">Save team information</button>
    </form>
</div>
@endsection
