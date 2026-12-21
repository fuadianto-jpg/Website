@extends('layouts.public')
@section('title', 'Calibration')
@section('content')
<div>
    <section class="overflow-hidden bg-lime-50 bg-dots hero-dots" @if(website_hero_stored('calibration', 'hero_bg_color')) style="background-color: {{ website_hero_stored('calibration', 'hero_bg_color') }};" @endif>
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 sm:px-8 lg:grid-cols-2 lg:py-28">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-lime-700" @if(website_hero_stored('calibration', 'hero_accent_color')) style="color: {{ website_hero_stored('calibration', 'hero_accent_color') }};" @endif>{{ website_content('calibration', 'eyebrow') }}</p>
                <h1 class="mt-5 max-w-xl text-5xl font-bold leading-tight tracking-tight text-slate-900 sm:text-6xl" @if(website_hero_stored('calibration', 'hero_text_color')) style="color: {{ website_hero_stored('calibration', 'hero_text_color') }};" @endif>{!! website_hero_heading('calibration') !!}</h1>
                <p class="mt-6 max-w-lg text-lg leading-relaxed text-slate-600" @if(website_hero_stored('calibration', 'hero_text_color')) style="color: {{ website_hero_stored('calibration', 'hero_text_color') }}; opacity: 0.85;" @endif>{{ website_content('calibration', 'description') }}</p>
                <a href="{{ route('contact') }}" class="mt-8 inline-flex rounded bg-lime-700 px-6 py-3.5 text-sm font-semibold uppercase tracking-wide text-white hover:bg-lime-800" @if(website_hero_stored('calibration', 'hero_accent_color')) style="background-color: {{ website_hero_stored('calibration', 'hero_accent_color') }};" @endif>{{ website_content('calibration', 'cta_text', 'Contact our team') }} &rarr;</a>
            </div>
            <figure class="mx-auto w-full">
            <div class="relative flex w-full items-center justify-center {{ website_content('calibration', 'hero_image') ? 'overflow-hidden rounded-3xl border border-lime-100 bg-white shadow-sm' : '' }}" style="aspect-ratio: 16 / 10;">
                @if(website_content('calibration', 'hero_image'))
                <img src="{{ route('website-image', 'calibration') }}" alt="Calibration" class="h-full w-full object-cover">
                @else
                <img src="{{ asset('images/calibration-indra-smartor-facing.png') }}" alt="Illustration of Indra Maulana calibrating an SIUI Smartor with a V1 reference block" class="h-full w-full object-contain">
                @endif
            </div>
            @unless(website_content('calibration', 'hero_image'))
                @php($heroMember = collect(team_members())->firstWhere('photo', 'images/team/Indra-Maulana.png'))
                <figcaption class="mt-3 text-center text-sm text-slate-600"><p class="italic">“Precision and care in every measurement.”</p><p class="mt-1 font-semibold text-lime-800">{{ $heroMember['name'] ?? 'Indra Maulana' }}@if(!empty($heroMember['position'])) <span class="font-normal text-slate-600">· {{ $heroMember['position'] }}</span>@endif</p></figcaption>
            @endunless
            </figure>
        </div>
    </section>
    <nav id="calibration-nav" aria-label="Calibration navigation" class="sticky z-40 mx-auto flex max-w-7xl flex-wrap gap-2 border-b border-blue-100 bg-white px-6 py-4 text-sm font-semibold before:absolute before:inset-y-0 before:left-1/2 before:-z-10 before:w-screen before:-translate-x-1/2 before:border-b before:border-blue-100 before:bg-white sm:px-8" style="top:var(--public-header-height, 80px)">
        <a href="#calibration-enquiries">Calibration Enquiries</a><a href="#calibration-process">Our Process</a>
    </nav>
    <section id="calibration-enquiries" class="mx-auto max-w-7xl px-6 py-16 sm:px-8 sm:py-20">
        <div class="max-w-2xl"><p class="text-xs font-bold uppercase tracking-widest text-lime-700">Calibration enquiries</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Tell us what you need calibrated.</h2><p class="mt-4 leading-relaxed text-slate-600">Share the instrument type, make and model with our team. We can help you check the available services, process, and quotation for your equipment.</p></div>
        <div id="calibration-process" class="mt-9 grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-lime-100 bg-lime-50 p-6"><span class="text-sm font-bold text-lime-700">01</span><h3 class="mt-3 font-bold text-slate-900">Tell us about your equipment</h3><p class="mt-2 text-sm leading-relaxed text-slate-600">Provide the instrument details and your calibration needs.</p></div>
            <div class="rounded-xl border border-lime-100 bg-lime-50 p-6"><span class="text-sm font-bold text-lime-700">02</span><h3 class="mt-3 font-bold text-slate-900">Discuss your requirements</h3><p class="mt-2 text-sm leading-relaxed text-slate-600">Our team can confirm the applicable service and quotation.</p></div>
            <div class="rounded-xl border border-lime-100 bg-lime-50 p-6"><span class="text-sm font-bold text-lime-700">03</span><h3 class="mt-3 font-bold text-slate-900">Arrange the next steps</h3><p class="mt-2 text-sm leading-relaxed text-slate-600">Coordinate the schedule and equipment handover with our team.</p></div>
        </div>
        <a href="{{ route('contact') }}" class="mt-8 inline-block font-semibold text-lime-800 underline underline-offset-4">Get in touch &rarr;</a>
    </section>
</div>
@include('partials.website-content-items', ['section' => 'calibration'])
@endsection
