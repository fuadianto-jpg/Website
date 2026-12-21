@extends('layouts.public')
@section('title', 'Contact Us')
@section('content')
<section class="overflow-hidden bg-orange-50 bg-dots hero-dots" @if(website_hero_stored('contact', 'hero_bg_color')) style="background-color: {{ website_hero_stored('contact', 'hero_bg_color') }};" @endif>
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 sm:px-8 lg:grid-cols-2 lg:py-28">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-orange-700" @if(website_hero_stored('contact', 'hero_accent_color')) style="color: {{ website_hero_stored('contact', 'hero_accent_color') }};" @endif>{{ website_content('contact', 'eyebrow') }}</p>
            <h1 class="mt-5 max-w-xl text-5xl font-bold leading-tight tracking-tight text-slate-900 sm:text-6xl" @if(website_hero_stored('contact', 'hero_text_color')) style="color: {{ website_hero_stored('contact', 'hero_text_color') }};" @endif>{!! website_hero_heading('contact') !!}</h1>
            <p class="mt-6 max-w-lg text-lg leading-relaxed text-slate-600" @if(website_hero_stored('contact', 'hero_text_color')) style="color: {{ website_hero_stored('contact', 'hero_text_color') }}; opacity: 0.85;" @endif>{{ website_content('contact', 'description') }}</p>
            <a href="#kantor" class="mt-8 inline-flex rounded bg-orange-700 px-6 py-3.5 text-sm font-semibold uppercase tracking-wide text-white hover:bg-orange-800" @if(website_hero_stored('contact', 'hero_accent_color')) style="background-color: {{ website_hero_stored('contact', 'hero_accent_color') }};" @endif>{{ website_content('contact', 'cta_text', 'Find our office') }} &rarr;</a>
        </div>
        <figure id="contact-hero-carousel" class="mx-auto w-full" role="region" aria-roledescription="carousel" aria-label="Meet the SQT team">
            <div class="relative flex w-full items-center justify-center" style="aspect-ratio: 16 / 10;">
                <img data-contact-slide src="{{ website_content('contact', 'hero_image') ? route('website-image', 'contact') : asset('images/contact-ninik-grey-hijab.png') }}" alt="Illustration of Ninik Rahayu Ningrum working at her desk" class="h-full w-full object-contain">
                <img data-contact-slide hidden src="{{ asset('images/contact-sumardi-kanti-waist-up.png') }}" alt="AI-generated portrait of Sumardi and Kanti Sabariati shown waist-up together in business attire" class="h-full w-full object-contain">
            </div>
            @php
                $contactHeroMember = collect(team_members())->firstWhere('photo', 'images/team/Ninik.jpg');
                $sumardi = collect(team_members())->firstWhere('photo', 'images/team/Sumardi.jpg');
                $kanti = collect(team_members())->firstWhere('photo', 'images/team/Kanti.jpg');
            @endphp
            <figcaption class="mt-3 min-h-16 text-center text-sm text-slate-600">
                <div data-contact-caption><p class="italic">“Here to help with care and attention.”</p><p class="mt-1 font-semibold text-orange-800">{{ $contactHeroMember['name'] ?? 'Ninik Rahayu Ningrum' }}@if(!empty($contactHeroMember['position'])) <span class="font-normal text-slate-600">· {{ $contactHeroMember['position'] }}</span>@endif</p></div>
                <div data-contact-caption hidden>
                    <p class="font-semibold text-orange-800">{{ $sumardi['name'] ?? 'Sumardi' }} <span class="font-normal text-slate-600">· {{ $sumardi['position'] ?? 'Director' }}</span></p>
                    <p class="mt-1 font-semibold text-orange-800">{{ $kanti['name'] ?? 'Kanti Sabariati' }} <span class="font-normal text-slate-600">· {{ $kanti['position'] ?? 'Komisaris' }}</span></p>
                </div>
            </figcaption>
            <div class="mt-3 flex flex-wrap items-center justify-center gap-3">
                <button type="button" data-contact-dot="0" aria-label="Show Ninik" aria-pressed="true" class="contact-hero-dot h-3 w-3 rounded-full bg-orange-200"></button>
                <button type="button" data-contact-dot="1" aria-label="Show Sumardi and Kanti" aria-pressed="false" class="contact-hero-dot h-3 w-3 rounded-full bg-orange-200"></button>
                <button type="button" data-contact-pause class="rounded border border-orange-200 px-3 py-1 text-xs font-semibold text-orange-900 hover:bg-orange-100">Pause slideshow</button>
            </div>
        </figure>
    </div>
</section>
<style>
    #contact-hero-carousel [data-contact-slide][hidden], #contact-hero-carousel [data-contact-caption][hidden] { display: none; }
    #contact-hero-carousel .contact-hero-dot[aria-pressed="true"] { background: #c2410c; }
    #contact-hero-carousel button:focus-visible { outline: 2px solid #c2410c; outline-offset: 4px; }
</style>
<script>
(() => {
    const carousel = document.getElementById('contact-hero-carousel');
    const slides = [...carousel.querySelectorAll('[data-contact-slide]')];
    const captions = [...carousel.querySelectorAll('[data-contact-caption]')];
    const dots = [...carousel.querySelectorAll('[data-contact-dot]')];
    const pause = carousel.querySelector('[data-contact-pause]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let current = 0;
    let paused = reducedMotion.matches;
    let timer;
    const show = (index) => {
        current = index;
        slides.forEach((slide, i) => { slide.hidden = i !== index; });
        captions.forEach((caption, i) => { caption.hidden = i !== index; });
        dots.forEach((dot, i) => dot.setAttribute('aria-pressed', String(i === index)));
    };
    const restart = () => {
        clearInterval(timer);
        pause.textContent = paused ? 'Play slideshow' : 'Pause slideshow';
        if (!paused && !document.hidden && !carousel.matches(':hover') && !carousel.contains(document.activeElement)) {
            timer = setInterval(() => show((current + 1) % slides.length), 6000);
        }
    };
    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); restart(); }));
    pause.addEventListener('click', () => { paused = !paused; restart(); });
    carousel.addEventListener('mouseenter', restart);
    carousel.addEventListener('mouseleave', restart);
    carousel.addEventListener('focusin', restart);
    carousel.addEventListener('focusout', () => setTimeout(restart, 0));
    document.addEventListener('visibilitychange', restart);
    reducedMotion.addEventListener('change', () => { paused = reducedMotion.matches; restart(); });
    restart();
})();
</script>
<div class="contact-content">
    <nav id="contact-nav" aria-label="Contact page navigation" class="sticky z-40 mx-auto flex max-w-7xl flex-wrap gap-2 border-b border-blue-100 bg-white px-6 py-4 text-sm font-semibold text-orange-900 before:absolute before:inset-y-0 before:left-1/2 before:-z-10 before:w-screen before:-translate-x-1/2 before:border-b before:border-blue-100 before:bg-white sm:px-8" style="top:var(--public-header-height, 80px)">
        <a href="#our-team">Our Team</a>
        <a href="#kantor">Main Office</a>
        <a href="#office-location">Location</a>
        <button type="button" class="inline-flex items-center gap-2 rounded-full border border-orange-200 px-4 py-2 hover:bg-orange-50" onclick="document.getElementById('sqt-calendar-2027').showModal()" aria-haspopup="dialog" aria-controls="sqt-calendar-2027">
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
            Calendar 2027
        </button>
    </nav>
<section id="our-team" aria-labelledby="team-title" class="bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-6 sm:px-8">
        <p class="text-xs font-bold uppercase tracking-widest text-orange-700">Meet the people behind SQT</p>
        <h2 id="team-title" class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Our Team</h2>
        <p class="mt-4 max-w-2xl leading-relaxed text-slate-600">Meet the team supporting our training and inspection services.</p>
        <figure class="-mt-6 mx-auto max-w-4xl overflow-hidden">
            <img src="{{ asset('images/team/team-portrait-refined.png') }}" alt="AI-generated group portrait of the PT Sarana Quality Teknik team" loading="lazy" class="block h-auto w-full">
            <figcaption class="px-5 py-4 text-center"><p class="text-sm italic text-slate-600">“Working together to deliver quality you can trust.”</p><p class="mt-1 font-semibold text-orange-800">PT Sarana Quality Teknik Team</p></figcaption>
        </figure>
        <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
            @foreach (team_members() as $member)
                <article class="overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">
                    <div class="bg-orange-50 p-4"><img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" loading="lazy" class="mx-auto aspect-[4/5] w-full max-w-[160px] rounded-xl object-cover object-top"></div>
                    <div class="border-t border-orange-100 bg-orange-50 px-5 py-4">
                        <h3 class="text-lg font-bold text-slate-900">{{ $member['name'] }}</h3>
                        @if(!empty($member['position']))<p class="mt-1 text-sm text-slate-600">{{ $member['position'] }}</p>@endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
<div class="mx-auto max-w-7xl px-6 sm:px-8">
    <section id="kantor" aria-labelledby="lokasi" class="scroll-mt-40 py-16 md:scroll-mt-24 sm:py-20">
        <div class="rounded-2xl border border-orange-100 bg-white p-6 shadow-sm sm:p-8 lg:p-10">
        <div class="grid gap-8 md:grid-cols-2 md:items-center lg:gap-14">
        <div><p class="text-xs font-bold uppercase tracking-widest text-orange-700">Visit or contact us</p>
        <h2 id="lokasi" class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Main Office</h2>
        <p class="mt-4 font-semibold text-slate-800">PT Sarana Quality Teknik</p>
        <address class="mt-2 max-w-lg leading-relaxed not-italic text-slate-600">Jl. Asoka Raya Blok G5 No. 3A, Pesona Country, Balikpapan Baru, Balikpapan 76114</address>
        <a class="mt-4 inline-block text-sm font-semibold text-orange-800 underline underline-offset-4" href="https://www.google.com/maps/dir/?api=1&amp;destination=PT+Sarana+Quality+Teknik%2C+Balikpapan" target="_blank" rel="noopener noreferrer">Get directions &nearr;</a></div>
        <div class="border-t border-orange-100 pt-6 md:border-l md:border-t-0 md:pl-8 md:pt-0 lg:pl-12"><p class="text-xs font-bold uppercase tracking-widest text-orange-700">Get in touch</p>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">Connect with our team for training, equipment, consumables, and calibration enquiries.</p>
            <div class="mt-3 flex flex-wrap gap-3">
                <a href="mailto:training@saranaqt.web.id" aria-label="Email PT Sarana Quality Teknik" title="Email" class="flex h-12 w-12 items-center justify-center rounded-full border border-red-200 bg-white text-red-600 transition hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></a>
                <a href="https://www.instagram.com/saranaqt/" target="_blank" rel="noopener noreferrer" aria-label="Instagram PT Sarana Quality Teknik" title="Instagram" class="instagram-contact-icon flex h-12 w-12 items-center justify-center rounded-full text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".7" fill="currentColor" stroke="none"/></svg></a>
                <a href="https://wa.me/62811546205" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp PT Sarana Quality Teknik" title="WhatsApp" class="flex h-12 w-12 items-center justify-center rounded-full bg-green-600 text-white transition hover:bg-green-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.6 7.4L4 20l1.1-3.7a8.5 8.5 0 1 1 15.4-4.8Z"/><path d="M9 8.5c.3 3.1 2.4 5.2 5.5 6l1.1-1.1-1.7-1-1 .6a7 7 0 0 1-2.8-2.8l.6-1L9.7 7.5 9 8.5Z"/></svg></a>
                <span role="img" aria-label="YouTube (coming soon)" title="YouTube: coming soon" class="flex h-12 w-12 items-center justify-center rounded-full bg-red-600 text-white transition hover:bg-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor" class="h-6 w-6"><path d="M21.6 7.2a2.6 2.6 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4a2.6 2.6 0 0 0-1.8 1.8A27 27 0 0 0 2 12a27 27 0 0 0 .4 4.8 2.6 2.6 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.6 2.6 0 0 0 1.8-1.8A27 27 0 0 0 22 12a27 27 0 0 0-.4-4.8ZM10 15.2V8.8l5.5 3.2-5.5 3.2Z"/></svg></span>
            </div>
        </div></div></div>
    </section>
    <section id="office-location" aria-labelledby="location-title" class="pb-16 sm:pb-20">
        <p class="text-xs font-bold uppercase tracking-widest text-orange-700">Find us</p>
        <h2 id="location-title" class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Location</h2>
        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <figure class="overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">
                <figcaption class="flex flex-wrap items-center justify-between gap-3 px-6 py-5"><span class="text-lg font-bold text-slate-900">Google Maps</span><a class="text-sm font-semibold text-orange-800 underline underline-offset-4" href="https://www.google.com/maps/dir/?api=1&amp;destination=PT+Sarana+Quality+Teknik%2C+Balikpapan">Get directions &nearr;</a></figcaption>
                <iframe title="Map of the PT Sarana Quality Teknik office" loading="lazy" allowfullscreen class="block h-72 w-full sm:h-96" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3354.234237058979!2d116.86605308958808!3d-1.2431558166682712!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xd3076002d356a01d!2sPT.+Sarana+Quality+Teknik!5e0!3m2!1sen!2sid!4v1452754812633"></iframe>
            </figure>
            <figure class="overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">
                <figcaption class="flex flex-wrap items-center justify-between gap-3 px-6 py-5"><span class="text-lg font-bold text-slate-900">Google Street View</span><a class="text-sm font-semibold text-orange-800 underline underline-offset-4" href="https://www.google.com/maps/@?api=1&amp;map_action=pano&amp;pano=N57tw9E8ZZNJaqwF5Se7bw&amp;viewpoint=-1.242604685028953,116.8666022761594&amp;heading=261.07">View panorama &nearr;</a></figcaption>
                <iframe title="Street View of the PT Sarana Quality Teknik office" loading="lazy" allowfullscreen class="block h-72 w-full sm:h-96" src="https://www.google.com/maps/embed?pb=!1m0!3m2!1sen!2s!4v1477535886247!6m8!1m7!1sN57tw9E8ZZNJaqwF5Se7bw!2m2!1d-1.242604685028953!2d116.8666022761594!3f261.07!4f0.23999999999999488!5f0.4000000000000002"></iframe>
            </figure>
        </div>
    </section>
</div>

</div>
<style>.contact-content #kantor, .contact-content #our-team, .contact-content #office-location { scroll-margin-top: calc(var(--public-header-height, 80px) + var(--contact-nav-height, 80px) + 12px); }</style>
<script>(() => { const nav = document.getElementById('contact-nav'); const update = () => document.documentElement.style.setProperty('--contact-nav-height', `${nav.getBoundingClientRect().height}px`); update(); if (window.ResizeObserver) new ResizeObserver(update).observe(nav); else window.addEventListener('resize', update); })();</script>
@include('partials.calendar-2027')
@include('partials.website-content-items', ['section' => 'contact'])
@endsection
