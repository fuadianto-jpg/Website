@extends('layouts.dashboard')
@section('title', 'Online participant')
@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('admin.participants.index') }}" class="text-secondary font-semibold underline">&larr; Participant Management</a>
    <h1 class="mt-5 text-3xl font-bold text-primary">{{ $onlineRequest->name }}</h1>
    <p class="mt-2 text-on-surface-variant">Online registration request · pending admin follow-up</p>
    <div class="mt-6 rounded-2xl border border-outline-variant bg-white p-6">
        <dl class="grid gap-5 sm:grid-cols-2">
            @foreach(['Participant email (if previously provided)' => $onlineRequest->email ?: '—', 'Phone' => $onlineRequest->phone, 'Registering as' => $onlineRequest->applicant_type === 'company' ? 'Company' : 'Individual', 'Company' => $onlineRequest->company ?: '—', 'Person in charge' => $onlineRequest->contact_name ?: '—', 'Contact WhatsApp / phone' => $onlineRequest->contact_phone ?: '—', 'Contact email' => $onlineRequest->contact_email ?: '—', 'Certificate delivery' => $onlineRequest->applicant_type === 'company' ? 'Through company contact' : 'Participant', 'Registration type' => $onlineRequest->registration_type === 'recertification' ? 'Renewal' : 'Initial', 'Training' => $onlineRequest->training, 'Batch' => $batch ? $batch->method.' · '.$batch->start_date->format('d M Y') : 'To be confirmed', 'Preferred date' => $onlineRequest->proposed_date ?: '—', 'Notes' => $onlineRequest->notes ?: '—'] as $label => $value)
                <div><dt class="text-xs uppercase tracking-wider text-on-surface-variant">{{ $label }}</dt><dd class="mt-1 whitespace-pre-wrap font-medium">{{ $value }}</dd></div>
            @endforeach
        </dl>
    </div>
    <section class="mt-6 rounded-2xl border border-outline-variant bg-white p-6"><h2 class="text-xl font-bold text-primary">Documents</h2><p class="mt-2 text-sm text-on-surface-variant">Documents are accessible only to authorized training administrators.</p><div class="mt-4 flex flex-wrap gap-3">
        @foreach(['cv' => 'CV', 'ijazah' => 'Ijazah', 'photo' => 'Foto'] as $document => $label)
            @if($onlineRequest->{$document.'_path'})<a href="{{ route('admin.online-registrations.document', [$onlineRequest->id, $document]) }}" class="rounded-lg bg-primary px-4 py-2 font-semibold text-white">Download {{ $label }}</a>@endif
        @endforeach
    </div></section>
</div>
@endsection
