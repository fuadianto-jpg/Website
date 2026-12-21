@extends('layouts.public')
@section('title', 'NDT Training & Certification')
@section('content')
    <!-- Hero Section -->
    <section class="home-hero home-geometric relative bg-white py-12 sm:py-20 lg:py-32 overflow-hidden" @if(website_hero_stored('home', 'hero_bg_color')) style="background-color: {{ website_hero_stored('home', 'hero_bg_color') }};" @endif>
        <div class="max-w-7xl mx-auto px-8 relative z-10 flex flex-col lg:flex-row items-center">
            <div class="lg:w-1/2 flex flex-col items-start lg:pr-8">
                <h1 class="text-[36px] sm:text-[48px] md:text-[64px] font-bold leading-[1.1] text-gray-900 mb-6 tracking-tight" @if(website_hero_stored('home', 'hero_text_color')) style="color: {{ website_hero_stored('home', 'hero_text_color') }};" @endif>
                    {!! website_hero_heading('home', 'text-highlight-inline') !!}
                </h1>
                <p class="text-lg text-gray-600 mb-10 max-w-lg leading-relaxed" @if(website_hero_stored('home', 'hero_text_color')) style="color: {{ website_hero_stored('home', 'hero_text_color') }}; opacity: 0.85;" @endif>
                    {{ website_content('home', 'description') }}
                </p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="#schedule" class="px-8 py-3.5 rounded bg-brand-700 text-white font-semibold text-sm uppercase tracking-wide hover:bg-brand-800 transition-colors shadow-md" @if(website_hero_stored('home', 'hero_accent_color')) style="background-color: {{ website_hero_stored('home', 'hero_accent_color') }};" @endif>
                        {{ website_content('home', 'cta_text', 'Training Schedule') }}
                    </a>
                    <button type="button" onclick="document.getElementById('online-registration').showModal()" aria-haspopup="dialog" aria-controls="online-registration" class="px-8 py-3.5 rounded bg-white border border-gray-300 text-gray-700 font-semibold text-sm uppercase tracking-wide hover:bg-gray-50 transition-colors">
                        Online Registration
                    </button>
                </div>
            </div>
            
            <div class="lg:w-1/2 mt-16 lg:mt-0 relative flex justify-center items-center">
                <!-- Training illustration -->
                <div class="relative w-full max-w-[500px]">
                    <div class="relative">
                    <img src="{{ website_content('home', 'hero_image') ? route('website-image', 'home') : asset('images/hero-arif-team-siui.png') }}" alt="Illustration of Arif Fuadianto teaching the SQT team with a SIUI ultrasonic flaw detector" class="block h-auto w-full rounded-3xl object-contain" />
                    <svg aria-hidden="true" class="home-ndt-pulse pointer-events-none absolute" style="left:39.4%;top:71.2%;width:6.3%;height:3.5%" viewBox="0 0 100 70" preserveAspectRatio="none">
                        <rect width="100" height="70" fill="#0a110d" />
                        <path d="M0 58 H12 L16 56 L20 12 L24 58 H40 L44 56 L48 31 L52 58 H71 L75 52 L78 58 H100" fill="none" stroke="#66f045" stroke-width="2.2" stroke-linejoin="round" />
                    </svg>
                    </div>
                    <p class="mt-4 text-center text-sm font-semibold italic text-slate-600">NDT Precision You Can Trust</p>
                </div>
            </div>
        </div>
    </section>
    <div class="home-content mx-auto max-w-7xl px-6 sm:px-8 pb-16">
        <nav id="home-nav" aria-label="Home navigation" class="sticky z-40 flex flex-wrap gap-2 border-b border-blue-100 bg-white py-4 text-sm font-semibold text-blue-900 before:absolute before:inset-y-0 before:left-1/2 before:-z-10 before:w-screen before:-translate-x-1/2 before:border-b before:border-blue-100 before:bg-white" style="top:var(--public-header-height, 80px)">
            <a href="#about-us" class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50">About Us</a>
            <a href="#schedule" class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50">Schedule</a>
            <a href="#home-consumables" class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50">Consumables</a>
            <a href="#home-services" class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50">Services</a>
            <a href="#home-clients" class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50">Clients</a>
            <a href="#home-contact" class="rounded-full border border-blue-200 bg-white px-4 py-2 hover:bg-blue-50">Contact Us</a>
        </nav>
        <div class="relative isolate p-4 sm:p-6 before:absolute before:inset-y-0 before:left-1/2 before:-z-10 before:w-screen before:-translate-x-1/2 before:bg-white">
        <div class="grid items-stretch gap-6 lg:grid-cols-2">
        <section id="about-us" aria-labelledby="about-us-title" class="rounded-2xl border border-blue-100 bg-white p-6 sm:p-10">
            <div><p class="text-xs font-bold uppercase tracking-widest text-brand-700">About us</p><h2 id="about-us-title" class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Your partner in NDT solutions.</h2><p class="mt-5 leading-relaxed text-slate-600">PT Sarana Quality Teknik supports industrial inspection through nondestructive testing training, inspection materials, equipment, and calibration services. We bring these services together to help customers develop practical skills and find the right tools for their work.</p><p class="mt-4 leading-relaxed text-slate-600">Based in Balikpapan, our team works closely with individuals and companies to understand their inspection and training needs. From exploring NDT methods to selecting products and discussing calibration, we are here to help you find a solution that fits.</p><a href="{{ route('contact') }}" class="mt-6 inline-block font-semibold text-brand-700 underline underline-offset-4">Get to know us &rarr;</a></div>
        </section>
        <section id="our-services" aria-labelledby="home-gallery-title" class="rounded-2xl border border-blue-100 bg-white p-6 sm:p-10">
            <div><h2 id="home-gallery-title" class="text-xs font-bold uppercase tracking-widest text-brand-700">Discover SQT</h2><p class="mt-3 text-slate-600">Explore the people, products and services behind SQT.</p></div>
            <div id="home-gallery" class="home-gallery mt-7" aria-label="NDT services gallery">
                @foreach ([
                    ['Training', website_content('training', 'hero_image') ? route('website-image', 'training') : asset('images/training-ikhwan-uniform.png'), 'NDT training instructor', website_content('training', 'heading'), 'bg-blue-50', 'text-brand-700'],
                    ['Training', asset('images/training-arif-mt-cans-v2.png'), 'Instructor demonstrating magnetic particle testing', website_content('training', 'heading'), 'bg-blue-50', 'text-brand-700'],
                    ['Equipment', website_content('equipment', 'hero_image') ? route('website-image', 'equipment') : asset('images/equipment-toha-selected.png'), 'NDT equipment', website_content('equipment', 'heading'), 'bg-slate-50', 'text-slate-700'],
                    ['Calibration', website_content('calibration', 'hero_image') ? route('website-image', 'calibration') : asset('images/calibration-indra-smartor-facing.png'), 'Calibration technician', website_content('calibration', 'heading'), 'bg-lime-50', 'text-emerald-700'],
                    ['Contact Us', asset('images/contact-ninik-grey-hijab.png'), 'Contact team', config('website-content.contact.heading'), 'bg-orange-50', 'text-orange-700'],
                ] as [$label, $image, $alt, $caption, $background, $color])
                    <figure class="home-gallery-slide overflow-hidden rounded-2xl border border-blue-100 bg-white" {{ $loop->first ? '' : 'hidden' }}><div class="flex h-56 items-center justify-center {{ $background }} p-4 sm:h-72"><img src="{{ $image }}" alt="{{ $alt }}" class="h-full w-full object-contain" loading="lazy"></div><figcaption class="p-5"><p class="text-xs font-bold uppercase tracking-widest {{ $color }}">{{ $label }}</p><p class="mt-2 font-semibold text-slate-900">{{ $caption }}</p></figcaption></figure>
                @endforeach
            </div>
            <div class="mt-5 flex justify-center gap-2" aria-label="Choose gallery image">@foreach (['training instructor', 'magnetic particle training', 'equipment', 'calibration', 'contact'] as $galleryItem)<button type="button" class="gallery-dot" data-gallery-index="{{ $loop->index }}" aria-label="Show {{ $galleryItem }} image" aria-controls="home-gallery" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>@endforeach</div>
        </section>
        </div>
        <script>(() => { const slides = [...document.querySelectorAll('#home-gallery .home-gallery-slide')], dots = [...document.querySelectorAll('[data-gallery-index]')], reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)'); let current = 0, timer; const show = index => { current = index; slides.forEach((slide, i) => { slide.hidden = i !== index; }); dots.forEach((button, i) => button.setAttribute('aria-pressed', String(i === index))); }; const start = () => { clearInterval(timer); if (!reducedMotion.matches && slides.length > 1) timer = setInterval(() => show((current + 1) % slides.length), 5000); }; dots.forEach((dot, index) => dot.addEventListener('click', () => { show(index); start(); })); reducedMotion.addEventListener?.('change', start); start(); })();</script>
        @include('training-schedule')
        @include('partials.website-content-items', ['section' => 'home'])
        <aside id="home-consumables" class="relative isolate overflow-hidden rounded-2xl border border-red-100 bg-red-50 px-7 py-10 sm:p-12">
            <div class="relative z-10 w-full sm:w-2/3">
                <p class="text-xs font-bold uppercase tracking-widest text-red-800">Featured brand</p>
                <h2 class="sr-only">MR Chemie</h2>
                <div class="mr-chemie-logo mt-4"><img src="{{ asset('images/mr-chemie-logo.png') }}" alt="MR Chemie NDT Materials"></div>
                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">@foreach (preg_split('/(invisible visible)/i', website_content('consumables', 'heading'), -1, PREG_SPLIT_DELIM_CAPTURE) as $part)@if (strcasecmp($part, 'invisible visible') === 0)<span class="hero-marker highlight-red">{{ $part }}</span>@else{{ $part }}@endif @endforeach</p>
                <p class="mt-3 text-slate-700">Explore penetrants, developers and magnetic particle supplies for your next inspection.</p>
                <a class="mt-6 inline-block font-semibold text-red-800 underline underline-offset-4" href="{{ route('consumables.index') }}">View catalogue &rarr;</a>
            </div>
            <div id="home-chemie-carousel" role="region" aria-roledescription="carousel" aria-label="MR Chemie product images" class="relative mt-6 flex h-48 w-full flex-col items-center justify-center sm:absolute sm:right-2 sm:top-1/2 sm:mt-0 sm:h-full sm:w-1/3 sm:-translate-y-1/2 sm:py-4">
                <div class="relative flex min-h-0 w-full flex-1 items-center justify-center">
                    @foreach ([['penetrant-trio.png', 'MR Chemie penetrant, developer and remover'], ['magnetic-enhanced.png', 'Illustration of MR Chemie magnetic particle products'], ['smartchoice-premium-caps.png', 'MR Chemie SmartChoice products']] as [$heroImage, $heroAlt])
                        <img data-home-chemie-slide src="{{ asset('images/mr-chemie/hero/'.$heroImage) }}" alt="{{ $heroAlt }}" class="h-full max-h-52 w-full object-contain {{ $heroImage === 'magnetic-enhanced.png' ? 'home-magnetic-aligned' : '' }}" {{ $loop->first ? '' : 'hidden' }}>
                    @endforeach
                    <div data-home-chemie-slide hidden class="home-high-temp" role="img" aria-label="MR Chemie High Temp products"><div class="home-high-temp-frame">@for($i = 1; $i <= 3; $i++)<img src="{{ asset('images/mr-chemie/hero/high-temp-enhanced.png') }}" alt="" aria-hidden="true" class="home-high-temp-cutout home-high-temp-{{ $i }}">@endfor</div></div>
                </div>
                <div class="mt-2 flex justify-center gap-2" aria-label="Choose product image">@foreach (['Penetrant Material', 'Magnetic Particle', 'SmartChoice', 'High Temp'] as $label)<button type="button" data-home-chemie-dot="{{ $loop->index }}" aria-label="Show {{ $label }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" class="home-chemie-dot h-2.5 w-2.5 rounded-full bg-red-200"></button>@endforeach</div>
            </div>
        </aside>
        <style>#home-chemie-carousel [data-home-chemie-slide][hidden]{display:none}.home-chemie-dot[aria-pressed="true"]{background:#991b1b}.home-magnetic-aligned{transform:scale(1.08)}.home-high-temp{height:100%;max-height:13rem;width:100%;display:flex;align-items:center;justify-content:center}.home-high-temp-frame{height:100%;max-width:100%;aspect-ratio:3/2;position:relative}.home-high-temp-cutout{position:absolute;inset:0;width:100%;height:100%}.home-high-temp-1{clip-path:polygon(14.7% 4%,15.3% 2%,34.8% 2%,35.5% 4%,35.5% 96%,34.8% 98%,15.3% 98%,14.7% 96%)}.home-high-temp-2{clip-path:polygon(39.5% 4%,40.2% 2%,59.8% 2%,60.5% 4%,60.5% 96%,59.8% 98%,40.2% 98%,39.5% 96%)}.home-high-temp-3{clip-path:polygon(64.5% 4%,65.2% 2%,84.8% 2%,85.5% 4%,85.5% 96%,84.8% 98%,65.2% 98%,64.5% 96%)}</style>
        <script>(() => { const root = document.getElementById('home-chemie-carousel'); const slides = [...root.querySelectorAll('[data-home-chemie-slide]')], dots = [...root.querySelectorAll('[data-home-chemie-dot]')], reducedMotion=window.matchMedia('(prefers-reduced-motion: reduce)');let current=0,timer;const show=i=>{current=i;slides.forEach((slide,index)=>slide.hidden=index!==i);dots.forEach((button,index)=>button.setAttribute('aria-pressed',String(index===i)))};const start=()=>{clearInterval(timer);if(!reducedMotion.matches&&slides.length>1)timer=setInterval(()=>show((current+1)%slides.length),3000)};dots.forEach((dot,i)=>dot.addEventListener('click',()=>{show(i);start()}));reducedMotion.addEventListener?.('change',start);start(); })();</script>
        <div id="home-services" class="mt-6 grid gap-6 md:grid-cols-2">
            <aside id="home-equipment" class="relative flex flex-col items-start overflow-hidden rounded-2xl border border-slate-100 bg-slate-50 p-7 sm:p-10">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-700">NDT Equipment</p>
                <h2 class="mt-4 text-3xl font-bold tracking-tight text-slate-900">@foreach (preg_split('/(Tools)/i', website_content('equipment', 'heading'), -1, PREG_SPLIT_DELIM_CAPTURE) as $part)@if (strcasecmp($part, 'Tools') === 0)<span class="hero-marker highlight-gray">{{ $part }}</span>@else{{ $part }}@endif @endforeach</h2>
                <p class="mt-3 max-w-md leading-relaxed text-slate-700">Explore NDT instruments and accessories, and contact our team for product enquiries.</p>
                <a class="mt-auto inline-block pt-6 font-semibold text-slate-800 underline underline-offset-4" href="{{ route('equipment') }}">Explore equipment &rarr;</a>
            </aside>
            <aside id="home-calibration" class="relative flex flex-col items-start overflow-hidden rounded-2xl border border-emerald-100 bg-emerald-50 p-7 sm:p-10">
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Calibration</p>
                <h2 class="mt-4 text-3xl font-bold tracking-tight text-slate-900">@foreach (preg_split('/(Precision)/i', website_content('calibration', 'heading'), -1, PREG_SPLIT_DELIM_CAPTURE) as $part)@if (strcasecmp($part, 'Precision') === 0)<span class="hero-marker highlight-green">{{ $part }}</span>@else{{ $part }}@endif @endforeach</h2>
                <p class="mt-3 max-w-md leading-relaxed text-slate-700">Discuss your equipment and calibration requirements with our team.</p>
                <a class="mt-auto inline-block pt-6 font-semibold text-emerald-800 underline underline-offset-4" href="{{ route('calibration') }}">Explore calibration &rarr;</a>
            </aside>
        </div>
        <section id="home-clients" class="client-section mt-6 rounded-2xl border border-blue-100 bg-white py-8 sm:py-10" aria-labelledby="clients-title">
            <div class="px-7 sm:px-10"><p class="text-xs font-bold uppercase tracking-widest text-brand-700">Trusted partnerships</p><h2 id="clients-title" class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Our Clients</h2></div>
            @php($clientLogos = ['40 49 130 50', '205 40 75 65', '320 37 90 63', '445 36 91 65', '558 46 132 45', '703 34 108 65', '835 30 73 72', '936 36 110 60', '1070 22 102 76', '42 139 130 47', '213 140 158 50', '397 140 141 47', '569 140 182 45', '788 130 120 65', '940 125 91 65', '1065 120 115 69', '40 201 105 76', '185 210 120 68', '355 205 70 70', '460 207 169 70', '655 215 150 50', '840 200 155 65', '1025 215 155 52', '80 305 135 60', '240 305 193 58', '465 290 118 78', '610 290 80 70', '698 310 162 42', '878 305 118 60', '1030 290 142 75', '462 390 135 93', '615 385 100 100'])
            <div class="client-marquee mt-6" aria-label="Client logos" tabindex="0">
                <div class="client-marquee-track">
                    @for ($copy = 0; $copy < 2; $copy++)
                        <div class="client-marquee-group" @if($copy) aria-hidden="true" @endif>
                            @foreach($clientLogos as $viewBox)
                                @php([$cropX, $cropY, $cropWidth, $cropHeight] = explode(' ', $viewBox))
                                <div class="client-logo"><svg viewBox="{{ $viewBox }}" role="img" aria-label="Client logo {{ $loop->iteration }}"><defs><clipPath id="client-crop-{{ $copy }}-{{ $loop->index }}"><rect x="{{ $cropX }}" y="{{ $cropY }}" width="{{ $cropWidth }}" height="{{ $cropHeight }}" /></clipPath><filter id="client-clean-{{ $copy }}-{{ $loop->index }}" color-interpolation-filters="sRGB"><feColorMatrix type="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  -.333 -.333 -.333 0 1"/><feComponentTransfer><feFuncA type="linear" slope="20" intercept="-1.2"/></feComponentTransfer></filter></defs><g clip-path="url(#client-crop-{{ $copy }}-{{ $loop->index }})"><image href="{{ asset('images/sqt-client-logos.png') }}" x="0" y="0" width="1200" height="522" filter="url(#client-clean-{{ $copy }}-{{ $loop->index }})" /></g></svg></div>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </section>
        <section id="home-contact" aria-labelledby="home-contact-title" class="mt-6 rounded-2xl border border-orange-100 bg-orange-50 p-7 sm:p-10 lg:p-12">
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                <div><p class="text-xs font-bold uppercase tracking-widest text-orange-700">Contact us</p><h2 id="home-contact-title" class="mt-4 text-3xl font-bold tracking-tight text-slate-900">@foreach (preg_split('/(right solution)/i', config('website-content.contact.heading'), -1, PREG_SPLIT_DELIM_CAPTURE) as $part)@if (strcasecmp($part, 'right solution') === 0)<span class="hero-marker highlight-orange">{{ $part }}</span>@else{{ $part }}@endif @endforeach</h2><p class="mt-3 max-w-sm leading-relaxed text-slate-700">Get in touch with our team about training, consumables, equipment, or calibration.</p></div>
                <div><h3 class="text-sm font-bold uppercase tracking-wider text-orange-800">Visit us</h3><address class="mt-3 max-w-xs not-italic leading-relaxed text-slate-700">PT Sarana Quality Teknik<br>Jl. Asoka Raya Blok G5 No. 3A, Pesona Country, Balikpapan Baru, Balikpapan 76114</address></div>
                <div><h3 class="text-sm font-bold uppercase tracking-wider text-orange-800">Get in touch</h3><div class="mt-4 flex flex-wrap items-center gap-3">
                    <a href="mailto:training@saranaqt.web.id" aria-label="Email PT Sarana Quality Teknik" title="Email" class="flex h-12 w-12 items-center justify-center rounded-full border border-red-200 bg-white text-red-600 hover:bg-red-50"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></a>
                    <a href="https://www.instagram.com/saranaqt/" target="_blank" rel="noopener noreferrer" aria-label="Instagram PT Sarana Quality Teknik" title="Instagram" class="instagram-contact-icon flex h-12 w-12 items-center justify-center rounded-full text-white"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".7" fill="currentColor" stroke="none"/></svg></a>
                    <a href="https://wa.me/62811546205" aria-label="WhatsApp PT Sarana Quality Teknik" title="WhatsApp" class="flex h-12 w-12 items-center justify-center rounded-full bg-green-600 text-white hover:bg-green-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.6 7.4L4 20l1.1-3.7a8.5 8.5 0 1 1 15.4-4.8Z"/><path d="M9 8.5c.3 3.1 2.4 5.2 5.5 6l1.1-1.1-1.7-1-1 .6a7 7 0 0 1-2.8-2.8l.6-1L9.7 7.5 9 8.5Z"/></svg></a>
                </div></div>
            </div>
        </section>
        </div>
    </div>
    <style>.home-content #about-us, .home-content #our-services, .home-content #schedule, .home-content #home-consumables, .home-content #home-services, .home-content #home-clients, .home-content #home-equipment, .home-content #home-calibration, .home-content #home-contact { scroll-margin-top: calc(var(--public-header-height, 80px) + var(--home-nav-height, 80px) + 12px); }</style>
    <script>(() => { const nav = document.getElementById('home-nav'); const update = () => document.documentElement.style.setProperty('--home-nav-height', `${nav.getBoundingClientRect().height}px`); update(); if (window.ResizeObserver) new ResizeObserver(update).observe(nav); else window.addEventListener('resize', update); })();</script>
@endsection
