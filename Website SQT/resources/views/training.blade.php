@extends('layouts.public')
@section('title', 'NDT Training')
@section('content')
<section class="overflow-hidden bg-blue-50 bg-dots hero-dots" @if(website_hero_stored('training', 'hero_bg_color')) style="background-color: {{ website_hero_stored('training', 'hero_bg_color') }};" @endif>
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 sm:px-8 lg:grid-cols-2 lg:py-28">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-700" @if(website_hero_stored('training', 'hero_accent_color')) style="color: {{ website_hero_stored('training', 'hero_accent_color') }};" @endif>{{ website_content('training', 'eyebrow') }}</p>
            <div class="mt-4 flex items-center gap-4">
                <div class="flex h-16 w-24 shrink-0 items-center justify-center"><img src="{{ asset('images/logo-multi-spec-sinergindo.png') }}" alt="Logo PT Multi Spec Sinergindo" class="h-full w-full object-contain mix-blend-multiply"></div>
                <p class="text-sm leading-relaxed text-slate-600"><span class="block text-xs font-semibold uppercase tracking-widest text-brand-700">Collaborated with</span><span class="mt-1 block font-semibold text-slate-800">PT Multi Spec Sinergindo</span></p>
            </div>
            <h1 class="mt-5 max-w-xl text-5xl font-bold leading-tight tracking-tight text-slate-900 sm:text-6xl" @if(website_hero_stored('training', 'hero_text_color')) style="color: {{ website_hero_stored('training', 'hero_text_color') }};" @endif>{!! website_hero_heading('training') !!}</h1>
            <p class="mt-6 max-w-lg text-lg leading-relaxed text-slate-600" @if(website_hero_stored('training', 'hero_text_color')) style="color: {{ website_hero_stored('training', 'hero_text_color') }}; opacity: 0.85;" @endif>{{ website_content('training', 'description') }}</p>
            <a href="#schedule" class="mt-8 inline-flex rounded bg-brand-700 px-6 py-3.5 text-sm font-semibold uppercase tracking-wide text-white hover:bg-brand-800" @if(website_hero_stored('training', 'hero_accent_color')) style="background-color: {{ website_hero_stored('training', 'hero_accent_color') }};" @endif>{{ website_content('training', 'cta_text', 'View training schedule') }} &rarr;</a>
        </div>
        <div id="training-hero-carousel" class="mx-auto w-full" role="region" aria-roledescription="carousel" aria-label="Training instructors">
            <div class="relative flex w-full items-center justify-center" style="aspect-ratio: 16 / 10;">
                <img data-hero-slide src="{{ website_content('training', 'hero_image') ? route('website-image', 'training') : asset('images/training-ikhwan-uniform.png') }}" alt="{{ website_content('training', 'hero_image') ? 'NDT training' : 'Illustration of instructor Ikhwan Nasuardi demonstrating ultrasonic testing' }}" class="h-full w-full {{ website_content('training', 'hero_image') ? 'rounded-3xl object-cover' : 'object-contain' }}">
                <img data-hero-slide hidden src="{{ asset('images/training-arif-mt-cans-v2.png') }}" alt="Illustration of instructor Arif Fuadianto demonstrating magnetic particle testing with an AC yoke and MR Chemie materials" class="h-full w-full object-contain">
            </div>
            <div class="mt-3 min-h-12 text-center text-sm text-slate-600" aria-live="polite">
                <div data-hero-caption @if(website_content('training', 'hero_image')) hidden @endif>
                    <p class="italic">“Building skills through knowledge and practice.”</p>
                    <p class="mt-1 font-semibold text-blue-900">{{ collect(team_members())->firstWhere('photo', 'images/team/Ikhwan.jpg')['name'] ?? 'Ikhwan Nasuardi' }} <span class="font-normal text-slate-600">· NDT Instructor</span></p>
                </div>
                <div data-hero-caption hidden>
                    <p class="italic">“Sharing knowledge for confident inspection.”</p>
                    <p class="mt-1 font-semibold text-blue-900">{{ collect(team_members())->firstWhere('photo', 'images/team/Fuad.jpg')['name'] ?? 'Arif Fuadianto' }} <span class="font-normal text-slate-600">· NDT Instructor</span></p>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-center gap-3" aria-label="Choose instructor image">
                <button type="button" data-hero-dot="0" aria-label="Show ultrasonic training image" aria-pressed="true" class="hero-carousel-dot h-3 w-3 rounded-full bg-blue-200"></button>
                <button type="button" data-hero-dot="1" aria-label="Show magnetic particle training image" aria-pressed="false" class="hero-carousel-dot h-3 w-3 rounded-full bg-blue-200"></button>
            </div>
        </div>
    </div>
</section>
<style>#training-hero-carousel [data-hero-slide][hidden],#training-hero-carousel [data-hero-caption][hidden]{display:none}.hero-carousel-dot[aria-pressed="true"]{background:#0054a6}</style>
<script>(() => { const carousel = document.getElementById('training-hero-carousel'); const slides = [...carousel.querySelectorAll('[data-hero-slide]')]; const captions = [...carousel.querySelectorAll('[data-hero-caption]')]; const firstIsCustom = @json((bool) website_content('training', 'hero_image')); const dots = [...carousel.querySelectorAll('[data-hero-dot]')]; let current = 0; let timer; const show = index => { current = index; slides.forEach((slide, i) => slide.hidden = i !== current); captions.forEach((caption, i) => caption.hidden = i !== current || (i === 0 && firstIsCustom)); dots.forEach((dot, i) => dot.setAttribute('aria-pressed', String(i === current))); }; const stop = () => clearInterval(timer); const start = () => { stop(); if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => show((current + 1) % slides.length), 6000); }; dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); stop(); })); carousel.addEventListener('mouseenter', stop); carousel.addEventListener('mouseleave', start); carousel.addEventListener('focusin', stop); carousel.addEventListener('focusout', event => { if (!carousel.contains(event.relatedTarget)) start(); }); start(); })();</script>
<div class="training-content mx-auto max-w-7xl px-6 sm:px-8 pb-14 space-y-12">
    <nav id="training-nav" aria-label="Training navigation" class="sticky z-40 flex flex-wrap gap-2 border-b border-blue-100 bg-white py-4 text-sm font-semibold text-blue-900 before:absolute before:inset-y-0 before:left-1/2 before:-z-10 before:w-screen before:-translate-x-1/2 before:border-b before:border-blue-100 before:bg-white" style="top:var(--public-header-height, 80px)">
        <a class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50" href="#requirements">Training Requirement</a><a class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50" href="#methods">Method Overview</a><a class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50" href="#schedule">Schedule</a><a class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50" href="#registration">Registration</a><a class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50" href="#certificate-holder">Certificate Holder</a><a class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50" href="#faq">FAQ</a>
    </nav>
    <div class="grid items-stretch gap-6 lg:grid-cols-2">
    <section id="methods" class="order-2 scroll-mt-24 rounded-2xl border border-blue-100 bg-white p-6 sm:p-8" data-training-carousel><p class="text-xs font-bold uppercase tracking-widest text-brand-700">Explore the methods</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Method Overview</h2>
        <div class="mt-6" aria-label="NDT methods">
        @foreach ([
            ['Penetrant Testing (PT)', 'Cairan penetran membantu menunjukkan cacat yang terbuka pada permukaan material tidak berpori.', true, 'border-red-200 bg-red-50 text-red-900'],
            ['Magnetic Particle Testing (MT)', 'Partikel magnetik membantu menunjukkan cacat pada atau dekat permukaan material feromagnetik.', true, 'border-green-200 bg-green-50 text-green-900'],
            ['Ultrasonic Testing (UT)', 'Gelombang suara berfrekuensi tinggi membantu mendeteksi cacat di dalam material.', true, 'border-blue-200 bg-blue-50 text-blue-900'],
            ['UT Thickness Gauging', 'Pengukuran ultrasonik digunakan untuk mengetahui ketebalan material.', true, 'border-purple-200 bg-purple-50 text-purple-900'],
            ['Eddy Current Testing (ET)', 'Induksi elektromagnetik digunakan untuk memeriksa material yang menghantarkan listrik.', false, 'border-amber-200 bg-amber-50 text-amber-900'],
            ['Radiographic Testing (RT)', 'Radiasi digunakan untuk menunjukkan kondisi dan cacat di dalam material.', false, 'border-indigo-200 bg-indigo-50 text-indigo-900'],
        ] as [$method, $summary, $available, $colors])
            @php($methodIndex = $loop->index)
            @php($details = [
                ['Cairan penetran diaplikasikan pada permukaan bersih dan tidak berpori, lalu meresap ke dalam diskontinuitas yang terbuka ke permukaan. Kelebihan penetran dibersihkan dan developer digunakan untuk memperjelas indikasi.', 'Umumnya digunakan pada sambungan las, coran, dan komponen logam atau material tidak berpori lain yang sesuai.'],
                ['Medan magnet diterapkan pada komponen feromagnetik. Partikel magnetik berkumpul pada kebocoran medan yang disebabkan oleh diskontinuitas di permukaan atau dekat permukaan.', 'Sering digunakan pada sambungan las dan komponen baja, menggunakan peralatan seperti magnetic yoke serta partikel tampak atau fluoresen.'],
                ['Probe mengirimkan gelombang suara berfrekuensi tinggi ke dalam komponen. Sinyal pantul dapat menunjukkan diskontinuitas internal sesuai teknik pengujian dan materialnya.', 'Digunakan untuk memeriksa sambungan las dan komponen lain dengan flaw detector, probe, serta blok referensi yang sesuai.'],
                ['Thickness gauge mengukur waktu rambat pulsa ultrasonik di dalam material untuk memperkirakan ketebalannya.', 'Umumnya digunakan untuk memantau ketebalan dinding dan korosi pada pipa, tangki, serta komponen lain yang dapat diakses.'],
                ['Medan elektromagnetik bolak-balik menghasilkan arus pada material konduktif. Perubahan respons dapat menunjukkan kondisi pada atau dekat permukaan.', 'Dapat digunakan untuk memeriksa tubing dan komponen konduktif. Pelatihan metode ini belum tersedia.'],
                ['Sinar-X atau sinar gamma menembus komponen untuk menghasilkan citra yang dapat menunjukkan kondisi dan diskontinuitas di dalamnya.', 'Digunakan pada sambungan las dan coran serta memerlukan pengendalian keselamatan radiasi yang sesuai. Pelatihan metode ini belum tersedia.'],
            ])
            <div class="method-choice" data-carousel-slide {{ $methodIndex ? 'hidden' : '' }}>
            <button type="button" onclick="document.getElementById('method-detail-{{ $methodIndex }}').showModal()" aria-haspopup="dialog" class="method-card flex h-full min-h-64 w-full flex-col rounded-2xl border p-6 text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 {{ $colors }}">
                <span aria-hidden="true" class="method-code">{{ ['PT', 'MT', 'UT', 'UT · TG', 'ET', 'RT'][$methodIndex] }}</span>
                <span class="mt-4 text-lg font-bold">{{ $method }}</span><span class="mt-3 leading-relaxed text-slate-700">{{ $summary }}</span>@unless($available)<span class="mt-auto pt-4"><span class="method-status">Not yet available</span></span>@endunless
            </button>
            <dialog id="method-detail-{{ $methodIndex }}" aria-labelledby="method-title-{{ $methodIndex }}" class="w-11/12 max-w-2xl rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60" style="max-height: 90vh;">
                <div class="flex items-start justify-between gap-4 border-b p-6 {{ $colors }}"><div><p class="text-xs font-bold uppercase tracking-widest">NDT Method</p><h3 id="method-title-{{ $methodIndex }}" class="mt-2 text-2xl font-bold">{{ $method }}</h3></div><form method="dialog"><button aria-label="Close method details" class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-2xl leading-none">&times;</button></form></div>
                <div class="space-y-5 p-6 leading-relaxed text-slate-700 sm:p-8"><div><h4 class="font-bold text-slate-900">How It Works</h4><p class="mt-2">{{ $details[$methodIndex][0] }}</p></div><div><h4 class="font-bold text-slate-900">Applications</h4><p class="mt-2">{{ $details[$methodIndex][1] }}</p></div>@unless($available)<p class="font-semibold text-slate-700">Pelatihan untuk metode ini belum tersedia.</p>@endunless<form method="dialog"><button class="font-semibold text-brand-700 underline underline-offset-4">Close</button></form></div>
            </dialog>
            </div>
        @endforeach
        </div>
        <div class="mt-5 flex items-center justify-center gap-4" aria-label="Method carousel controls"><button type="button" data-carousel-prev aria-label="Previous method" class="rounded-full border border-blue-200 px-3 py-1 text-xl text-blue-800 hover:bg-blue-50">&lsaquo;</button><div class="flex gap-2">@for ($i = 0; $i < 6; $i++)<button type="button" data-carousel-dot="{{ $i }}" aria-label="Show method {{ $i + 1 }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" class="training-carousel-dot h-3 w-3 rounded-full bg-blue-200"></button>@endfor</div><button type="button" data-carousel-next aria-label="Next method" class="rounded-full border border-blue-200 px-3 py-1 text-xl text-blue-800 hover:bg-blue-50">&rsaquo;</button></div>
    </section>
    <section id="requirements" class="order-1 scroll-mt-24 rounded-2xl border border-blue-100 bg-white p-6 sm:p-8" data-training-carousel>
        <p class="text-xs font-bold uppercase tracking-widest text-brand-700">NDT Level II</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Training Requirement</h2>
        <p lang="id" class="mt-4 max-w-3xl leading-relaxed text-slate-600">Kenali persyaratan peserta serta tahapan pelatihan dan sertifikasi NDT yang mengacu pada ASNT SNT-TC-1A.</p>
        <div lang="id" class="mt-6">
            <div data-carousel-slide class="min-h-40 rounded-xl border border-blue-100 bg-blue-50 p-5"><h3 class="text-lg font-bold text-slate-900">Requirements</h3><p class="mt-2 text-sm leading-relaxed text-slate-600">Siapkan CV dan pas foto, pahami bahasa Inggris pasif, dan penuhi persyaratan pendidikan atau pengalaman NDT.</p></div>
            <div data-carousel-slide hidden class="min-h-40 rounded-xl border border-blue-100 bg-blue-50 p-5"><h3 class="text-lg font-bold text-slate-900">Training &amp; Qualification</h3><p class="mt-2 text-sm leading-relaxed text-slate-600">Ikuti teori dan praktik serta penuhi persyaratan ujian, pemeriksaan mata, dan pengalaman kerja yang berlaku.</p></div>
            <div data-carousel-slide hidden class="min-h-40 rounded-xl border border-blue-100 bg-blue-50 p-5"><h3 class="text-lg font-bold text-slate-900">Certification</h3><p class="mt-2 text-sm leading-relaxed text-slate-600">Sertifikasi personel menjadi tanggung jawab employer sesuai written practice perusahaan.</p></div>
        </div>
        <div class="mt-5 flex items-center justify-center gap-4" aria-label="Requirements carousel controls"><button type="button" data-carousel-prev aria-label="Previous information" class="rounded-full border border-blue-200 px-3 py-1 text-xl text-blue-800 hover:bg-blue-50">&lsaquo;</button><div class="flex gap-2">@for ($i = 0; $i < 3; $i++)<button type="button" data-carousel-dot="{{ $i }}" aria-label="Show information {{ $i + 1 }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" class="training-carousel-dot h-3 w-3 rounded-full bg-blue-200"></button>@endfor</div><button type="button" data-carousel-next aria-label="Next information" class="rounded-full border border-blue-200 px-3 py-1 text-xl text-blue-800 hover:bg-blue-50">&rsaquo;</button></div>
        <div class="mt-6 flex flex-wrap gap-6"><button type="button" onclick="document.getElementById('training-information').showModal()" aria-haspopup="dialog" class="font-semibold text-brand-700 underline underline-offset-4 hover:text-brand-800">View Requirement &rarr;</button><button type="button" onclick="document.getElementById('public-eye-test').showModal()" aria-haspopup="dialog" class="font-semibold text-brand-700 underline underline-offset-4 hover:text-brand-800">Eye Test &rarr;</button></div>
    </section>
    </div>
    <style>.training-carousel-dot[aria-pressed="true"]{background:#0054a6}</style>
    <script>document.querySelectorAll('[data-training-carousel]').forEach(carousel => { const slides = [...carousel.querySelectorAll('[data-carousel-slide]')], dots = [...carousel.querySelectorAll('[data-carousel-dot]')]; let current = 0; const show = index => { current = (index + slides.length) % slides.length; slides.forEach((slide, i) => slide.hidden = i !== current); dots.forEach((dot, i) => dot.setAttribute('aria-pressed', String(i === current))); }; carousel.querySelector('[data-carousel-prev]').addEventListener('click', () => show(current - 1)); carousel.querySelector('[data-carousel-next]').addEventListener('click', () => show(current + 1)); dots.forEach((dot, i) => dot.addEventListener('click', () => show(i))); });</script>
    <div class="home-geometric-section relative isolate space-y-12 before:absolute before:inset-y-0 before:left-1/2 before:-z-10 before:w-screen before:-translate-x-1/2 before:bg-white">
    @include('training-schedule')
    @include('partials.website-content-items', ['section' => 'training'])
    <div class="grid items-stretch gap-6 lg:grid-cols-2">
    <section id="registration" class="training-section rounded-2xl border border-blue-100 bg-white p-6 sm:p-10">
        <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Start your training</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Registration</h2>
        <p class="mt-4 max-w-3xl leading-relaxed text-slate-600">Submit your training registration without creating an account. Complete your personal details, select your training, and upload your CV, diploma, and photograph.</p>
        <p class="mt-3 text-sm text-slate-600">Our team will contact you to confirm the schedule and availability.</p>
        <button type="button" onclick="document.getElementById('online-registration').showModal()" aria-haspopup="dialog" class="mt-6 inline-block font-semibold text-brand-700 underline underline-offset-4 hover:text-brand-800">Online Registration &rarr;</button>
    </section>
    <section id="certificate-holder" class="training-section rounded-2xl border border-blue-100 bg-white p-6 sm:p-10">
        <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Certificate enquiries</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Certificate Holder</h2>
        <p class="mt-4 max-w-3xl leading-relaxed text-slate-600">For information about a certificate issued by PT Sarana Quality Teknik, contact our team with the certificate holder's name and certificate number.</p>
        <div class="mt-6 flex flex-wrap gap-6"><a href="{{ route('contact') }}" class="font-semibold text-brand-700 underline underline-offset-4 hover:text-brand-800">Contact SQT &rarr;</a></div>
    </section>
    </div>
    @include('training-alumni')
    <section id="faq" lang="id" class="training-section rounded-2xl border border-blue-100 bg-white p-6 sm:p-10">
        <p class="text-xs font-bold uppercase tracking-widest text-brand-700">Training information</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Frequently Asked Questions</h2>
        <div class="mt-6 divide-y divide-blue-100">
            @foreach ([
                ['Apakah pelatihan di SQT dilakukan secara online atau offline?', 'Pelatihan dilakukan secara offline atau tatap muka agar peserta dapat langsung berlatih menggunakan alat dan bahan uji NDT.'],
                ['Apakah harus mengikuti Level I dulu sebelum Level II?', 'Tidak harus. Peserta dapat langsung mengikuti Level II jika memiliki pengalaman atau pengetahuan dasar yang cukup. Konsultasikan dengan tim kami untuk evaluasi kelayakan.'],
                ['Metode apa saja yang tersedia dalam pelatihan NDT?', 'Pelatihan tersedia untuk Penetrant Testing (PT), Magnetic Particle Testing (MT), Ultrasonic Testing (UT), dan UT Thickness Gauging. Eddy Current Testing dan Radiographic Testing belum tersedia.'],
                ['Apa saja persyaratan mengikuti pelatihan?', 'Peserta perlu menyiapkan CV dan pas foto berwarna 3 × 4 cm, memahami bahasa Inggris pasif, serta memenuhi salah satu persyaratan pendidikan atau pengalaman yang tercantum pada Training Requirements.'],
                ['Apakah tersedia in-house training di perusahaan?', 'Tersedia in-house training dengan minimum 10 peserta. Tim kami akan membawa alat dan instruktur ke lokasi Anda. Hubungi kami untuk membahas kebutuhan dan ketersediaan.'],
                ['Di mana lokasi pelatihan reguler SQT?', 'Pelatihan reguler dilaksanakan di PT Sarana Quality Teknik, Jl. Asoka Raya Blok G5 No. 3A, Pesona Country, Balikpapan Baru, Balikpapan 76114.'],
                ['Apa saja fasilitas pelatihan yang disediakan?', 'Pelatihan mencakup materi, praktik menggunakan alat NDT, konsumsi dan sertifikat sesuai hasil pelatihan. Hubungi tim kami untuk informasi fasilitas selengkapnya.'],
                ['Bagaimana cara mendaftar pelatihan?', 'Isi formulir Online Registration atau hubungi tim SQT melalui WhatsApp atau email. Tim kami akan mengonfirmasi jadwal, ketersediaan, dan langkah pembayaran.'],
            ] as [$question, $answer])
                <details class="group py-4"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900 marker:content-none">{{ $question }}<span aria-hidden="true" class="text-xl leading-none text-brand-700 group-open:hidden">+</span><span aria-hidden="true" class="hidden text-xl leading-none text-brand-700 group-open:inline">−</span></summary><p class="mt-3 max-w-3xl leading-relaxed text-slate-600">{{ $answer }}</p></details>
            @endforeach
        </div>
    </section>
    </div>
    @include('training-information')
    @include('public-eye-test')
    @if(request()->query('open') === 'requirements')
        <script>document.getElementById('training-information').showModal();</script>
    @endif
</div>
<style>.training-content #requirements, .training-content #methods, .training-content #schedule, .training-content .training-section { scroll-margin-top: calc(var(--public-header-height, 80px) + var(--training-nav-height, 80px) + 12px); }</style>
<script>(() => { const nav = document.getElementById('training-nav'); const update = () => document.documentElement.style.setProperty('--training-nav-height', `${nav.getBoundingClientRect().height}px`); update(); if (window.ResizeObserver) new ResizeObserver(update).observe(nav); else window.addEventListener('resize', update); })();</script>
@endsection
