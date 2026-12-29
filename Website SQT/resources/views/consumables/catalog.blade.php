<section id="about" class="scroll-mt-40 overflow-hidden bg-red-50 bg-dots hero-dots md:scroll-mt-24" @if(website_hero_stored('consumables', 'hero_bg_color')) style="background-color: {{ website_hero_stored('consumables', 'hero_bg_color') }};" @endif>
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 sm:px-8 lg:grid-cols-2 lg:py-28">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-red-800" @if(website_hero_stored('consumables', 'hero_accent_color')) style="color: {{ website_hero_stored('consumables', 'hero_accent_color') }};" @endif>{{ website_content('consumables', 'eyebrow') }}</p>
            <div class="mr-chemie-logo mt-4"><img src="{{ asset('images/mr-chemie-logo.png') }}" alt="MR Chemie NDT Materials"></div>
            <h1 class="mt-5 max-w-xl text-5xl font-bold leading-tight tracking-tight text-slate-900 sm:text-6xl" @if(website_hero_stored('consumables', 'hero_text_color')) style="color: {{ website_hero_stored('consumables', 'hero_text_color') }};" @endif>{!! website_hero_heading('consumables') !!}</h1>
            <p class="mt-6 max-w-lg text-lg leading-relaxed text-slate-600" @if(website_hero_stored('consumables', 'hero_text_color')) style="color: {{ website_hero_stored('consumables', 'hero_text_color') }}; opacity: 0.85;" @endif>{{ website_content('consumables', 'description') }}</p>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#premium-series" class="inline-flex rounded bg-red-800 px-6 py-3.5 text-sm font-semibold uppercase tracking-wide text-white hover:bg-red-900" @if(website_hero_stored('consumables', 'hero_accent_color')) style="background-color: {{ website_hero_stored('consumables', 'hero_accent_color') }};" @endif>{{ website_content('consumables', 'cta_text', 'Explore products') }} &rarr;</a>
                <a href="https://wa.me/6281142007034" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded bg-emerald-600 px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.47 0 .12 5.35.12 11.94c0 2.1.55 4.16 1.6 5.97L0 24l6.26-1.64a11.9 11.9 0 005.8 1.48h.01c6.59 0 11.94-5.35 11.94-11.94 0-3.19-1.24-6.19-3.49-8.42zm-8.46 18.35h-.01a9.9 9.9 0 01-5.04-1.38l-.36-.21-3.71.97.99-3.62-.24-.37a9.9 9.9 0 01-1.52-5.28c0-5.47 4.45-9.92 9.92-9.92 2.65 0 5.14 1.03 7.01 2.91a9.86 9.86 0 012.91 7.01c0 5.47-4.45 9.92-9.95 9.92zm5.44-7.43c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.21 5.08 4.5.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>
                    <span>WA Sales: +62 811-4200-7034</span>
                </a>
            </div>
        </div>
        <div id="consumables-hero-carousel" role="region" aria-roledescription="carousel" aria-label="MR Chemie product images" class="w-full">
            <div class="flex aspect-[600/365] items-center justify-center">
                @foreach ([['penetrant-trio.png', 'MR Chemie penetrant, developer and remover'], ['magnetic-enhanced.png', 'Illustration of MR Chemie magnetic particle inspection products'], ['smartchoice-premium-caps.png', 'MR Chemie SmartChoice products'], ['high-temp-enhanced.png', 'MR 68 H penetrant, MR 70 H developer and MR 91 H remover for high-temperature inspection']] as [$image, $alt])
                    <div data-hero-slide class="h-full w-full" {{ $loop->first ? '' : 'hidden' }}><img src="{{ asset('images/mr-chemie/hero/'.$image).'?v='.@filemtime(public_path('images/mr-chemie/hero/'.$image)) }}" alt="{{ $alt }}" class="h-full w-full object-contain"></div>
                @endforeach
            </div>
            <p id="consumables-hero-label" class="mt-3 text-center text-sm font-bold uppercase tracking-widest text-red-800" aria-live="polite">Penetrant Material</p>
            <div class="mt-4 flex justify-center gap-2" aria-label="Choose product image">
                @foreach (['Penetrant Material', 'Magnetic Particle', 'SmartChoice', 'High Temp'] as $label)<button type="button" data-hero-dot="{{ $loop->index }}" aria-label="Show {{ $label }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" class="hero-product-dot h-3 w-3 rounded-full bg-red-200 hover:bg-red-600"></button>@endforeach
            </div>
        </div>
    </div>
</section>
<nav id="catalogue-navigation" aria-label="Catalogue navigation" class="sticky z-40 mx-auto flex max-w-7xl flex-wrap gap-2 border-b border-blue-100 bg-white px-6 py-4 text-sm font-semibold before:absolute before:inset-y-0 before:left-1/2 before:-z-10 before:w-screen before:-translate-x-1/2 before:border-b before:border-blue-100 before:bg-white sm:px-8" style="top:var(--public-header-height, 80px)">
    <a href="#chemie-discovery">About MR Chemie</a><a href="#premium-series">Premium Series</a><a href="#smartchoice">SmartChoice</a><a href="#high-temperature">High Temp</a><a href="#coverage-calculator">Savings Calculator</a>
</nav>
<style>#consumables-hero-carousel [data-hero-slide][hidden]{display:none}.hero-product-dot[aria-pressed="true"]{background:#991b1b}.hero-magnetic-products{filter:saturate(1.2) contrast(1.04);transform:scale(1.04)}</style>
<style>
    .hero-magnetic-aligned{transform:scale(1.08)}
    .high-temp-slide{display:flex;align-items:center;justify-content:center}.high-temp-frame{position:relative;height:100%;aspect-ratio:3/2;max-width:100%}.high-temp-cutout{position:absolute;inset:0;width:100%;height:100%;object-fit:fill}.high-temp-cutout-1{clip-path:polygon(14.7% 4%,15.3% 2%,34.8% 2%,35.5% 4%,35.5% 96%,34.8% 98%,15.3% 98%,14.7% 96%)}.high-temp-cutout-2{clip-path:polygon(39.5% 4%,40.2% 2%,59.8% 2%,60.5% 4%,60.5% 96%,59.8% 98%,40.2% 98%,39.5% 96%)}.high-temp-cutout-3{clip-path:polygon(64.5% 4%,65.2% 2%,84.8% 2%,85.5% 4%,85.5% 96%,84.8% 98%,65.2% 98%,64.5% 96%)}
</style>
<script>(() => { const carousel = document.getElementById('consumables-hero-carousel'); const slides = [...carousel.querySelectorAll('[data-hero-slide]')], dots = [...carousel.querySelectorAll('[data-hero-dot]')], labels = ['Penetrant Material', 'Magnetic Particle', 'SmartChoice', 'High Temp'], reducedMotion=window.matchMedia('(prefers-reduced-motion: reduce)');let current=0,timer;const show=i=>{current=i;slides.forEach((slide,index)=>slide.hidden=index!==i);dots.forEach((button,index)=>button.setAttribute('aria-pressed',String(index===i)));document.getElementById('consumables-hero-label').textContent=labels[i]};const start=()=>{clearInterval(timer);if(!reducedMotion.matches&&slides.length>1)timer=setInterval(()=>show((current+1)%slides.length),3000)};dots.forEach((dot,i)=>dot.addEventListener('click',()=>{show(i);start()}));reducedMotion.addEventListener?.('change',start);start(); })();</script>
<section id="chemie-discovery" aria-labelledby="consumables-video-title" class="bg-white">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-6 pt-14 pb-6 sm:px-8 sm:pt-16 sm:pb-8 lg:grid-cols-2 lg:gap-20 xl:gap-24">
        <div>
        <p class="text-xs font-bold uppercase tracking-widest text-red-800">MR Chemie</p>
        <h2 id="consumables-video-title" class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Discover MR Chemie</h2>
        <div class="mt-4 max-w-xl space-y-4 leading-relaxed text-slate-600">
            <p>We are MR Chemie and <strong>we make the invisible visible.</strong></p>
            <p><strong>Now Available in Indonesia at PT Sarana Quality Teknik.</strong> Produk NDT dari Jerman kini hadir di Balikpapan untuk mendukung kebutuhan inspeksi Anda.</p>
            <p>MR Chemie menyediakan pilihan penetrant, developer, cleaner, dan material magnetic particle untuk membantu menghasilkan indikasi yang jelas. Pilihan produknya mendukung berbagai kebutuhan pengujian permukaan, termasuk inspeksi visual dan fluoresen.</p>
            <p class="text-sm font-semibold text-red-800">#NDTIndonesia #MRChemie #NDTMaterials #PenetrantTesting #MagneticParticleTesting #Balikpapan</p>
        </div>
        </div>
        <div class="w-full" role="region" aria-roledescription="carousel" aria-label="MR Chemie product highlights" id="chemie-carousel">
            <div class="relative overflow-hidden rounded-2xl border border-red-100 bg-white">
                <div class="chemie-slide aspect-video bg-slate-900" role="group" aria-roledescription="slide" aria-label="1 of 4"><iframe class="h-full w-full" src="https://www.youtube-nocookie.com/embed/lqxvy5WUffE" title="MR Chemie video" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
                <div class="chemie-slide" role="group" aria-roledescription="slide" aria-label="2 of 4" hidden><img src="{{ asset('images/mr-chemie/carousel/coverage.png') }}" alt="MR Chemie surface area coverage test comparison" class="block aspect-video w-full object-contain" loading="lazy"></div>
                <div class="chemie-slide" role="group" aria-roledescription="slide" aria-label="3 of 4" hidden><img src="{{ asset('images/mr-chemie/carousel/ecoline.png') }}" alt="MR Chemie Ecoline product information" class="block aspect-video w-full object-contain" loading="lazy"></div>
                <div class="chemie-slide" role="group" aria-roledescription="slide" aria-label="4 of 4" hidden><img src="{{ asset('images/mr-chemie/carousel/comparison.png') }}" alt="Fluorescent inspection comparison between MR Chemie and competitor B" class="block aspect-video w-full object-contain" loading="lazy"></div>
                <button type="button" data-chemie-prev aria-label="Previous slide" class="absolute left-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-slate-900/70 text-2xl text-white hover:bg-red-800">&#8249;</button>
                <button type="button" data-chemie-next aria-label="Next slide" class="absolute right-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-slate-900/70 text-2xl text-white hover:bg-red-800">&#8250;</button>
            </div>
            <div class="mt-4 flex justify-center gap-2" aria-label="Choose slide">
                @for ($slide = 0; $slide < 4; $slide++)
                    <button type="button" data-chemie-dot="{{ $slide }}" aria-label="Show slide {{ $slide + 1 }}" aria-pressed="{{ $slide === 0 ? 'true' : 'false' }}" class="chemie-carousel-dot h-3 w-3 rounded-full bg-red-200 transition-colors hover:bg-red-600"></button>
                @endfor
            </div>
        </div>
        <style>.chemie-slide[hidden] { display: none; } .chemie-carousel-dot[aria-pressed="true"] { background-color: #991b1b; }</style>
        <script>(() => { const carousel = document.getElementById('chemie-carousel'); const slides = [...carousel.querySelectorAll('.chemie-slide')]; const dots = [...carousel.querySelectorAll('[data-chemie-dot]')]; const video = carousel.querySelector('iframe'); let current = 0; const show = (index) => { const next = (index + slides.length) % slides.length; if (current === 0 && next !== 0) video.src = video.src; current = next; slides.forEach((slide, i) => slide.hidden = i !== current); dots.forEach((dot, i) => dot.setAttribute('aria-pressed', String(i === current))); }; carousel.querySelector('[data-chemie-prev]').addEventListener('click', () => show(current - 1)); carousel.querySelector('[data-chemie-next]').addEventListener('click', () => show(current + 1)); dots.forEach((dot, i) => dot.addEventListener('click', () => show(i))); })();</script>
    </div>
</section>
<section class="bg-white">
<div class="mx-auto max-w-7xl px-6 sm:px-8 pt-6 pb-24 md:pb-14">
    @php($series = ['premium-series' => 'Premium Series', 'smartchoice' => 'SmartChoice', 'high-temperature' => 'High Temp'])
    @php($seriesDescriptions = [
        'premium-series' => 'Explore the Premium Series, including selected low-toxicity and biodegradable products for penetrant and magnetic particle testing. Refer to each product specification and safety data sheet for its properties.',
        'smartchoice' => 'Discover SmartChoice, an affordable range of penetrants, developers, cleaners and magnetic particle inspection materials.',
        'high-temperature' => 'Explore the High Temp range, designed for inspection at elevated temperatures. Check each product specification for its applicable temperature range.',
    ])
    @php($productDescriptions = website_content('consumables', 'products', []))
    @php($threeAkImages = [
        'MR 72' => 'https://3akchemie.com/wp-content/uploads/2023/03/WhatsApp-Image-2022-10-22-at-1.30.56-PM-700x700.jpeg',
        'MR 76 S' => 'https://3akchemie.com/wp-content/uploads/2023/03/WhatsApp-Image-2022-10-22-at-1.30.56-PM-1-700x700.jpeg',
        'MR 76 F' => 'https://3akchemie.com/wp-content/uploads/2023/03/MR76F-700x700.jpg',
        'MR 114 HB' => 'https://3akchemie.com/wp-content/uploads/2023/03/MR-114HB-copy-700x700.jpg',
        'MR 76 SH' => 'https://3akchemie.com/wp-content/uploads/2023/03/MR-76SH-copy-700x700.jpg',
        'MR 68 H' => 'https://3akchemie.com/wp-content/uploads/2023/03/MR-68H-700x700.jpg',
        'MR 70 H' => 'https://3akchemie.com/wp-content/uploads/2023/03/MR-70H-700x700.jpg',
        'MR 91 H' => 'https://3akchemie.com/wp-content/uploads/2023/03/MR-91H-700x700.jpg',
        'MR 62' => 'https://3akchemie.com/wp-content/uploads/2023/03/WhatsApp-Image-2022-10-22-at-1.32.07-PM-1-700x700.jpeg',
        'MR 672 F' => 'https://3akchemie.com/wp-content/uploads/2023/03/MR-672F-700x700.jpg',
        'MR 67' => 'https://3akchemie.com/wp-content/uploads/2023/02/MR-67-Bulk-1-scaled-300x300.jpg',
        'MR 79' => 'https://3akchemie.com/wp-content/uploads/2023/03/MR-79-700x700.jpg',
        'MR 70 I' => 'https://3akchemie.com/wp-content/uploads/2023/03/WhatsApp-Image-2023-01-12-at-7.32.09-PM-1-700x700.jpeg',
        'MR 70' => 'https://3akchemie.com/wp-content/uploads/2023/03/WhatsApp-Image-2022-10-22-at-1.32.09-PM-1-700x700.jpeg',
        'SP-10' => 'https://3akchemie.com/wp-content/uploads/2023/03/Smart-Choice-SP-10-700x700.jpg',
        'WP-15' => 'https://3akchemie.com/wp-content/uploads/2023/03/Smart-Choice-WP-15-700x700.jpg',
        'SC-20' => 'https://3akchemie.com/wp-content/uploads/2023/03/Smart-Choice-SP-20-700x700.jpg',
        'SD-30' => 'https://3akchemie.com/wp-content/uploads/2023/03/Smart-Choice-SP-30-700x700.jpg',
        'MR 230' => 'https://3akchemie.com/wp-content/uploads/2023/03/MR-230-copy-700x700.jpg',
    ])
    <div class="max-w-2xl pt-10 sm:pt-14">
        <p class="text-xs font-bold uppercase tracking-widest text-red-800">Consumables catalogue</p>
        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">NDT inspection materials</h2>
        <p class="mt-4 leading-relaxed text-slate-600">Explore MR Chemie penetrants, developers, cleaners, and magnetic particle inspection materials available through PT Sarana Quality Teknik.</p>
    </div>
    <p class="text-sm text-slate-600">Select a product to see its application and download its documents.</p>

    {{-- Mobile Search & Segmented Pill Filters (md:hidden) --}}
    <div id="mobile-consumables-bar" class="sticky z-30 -mx-6 mt-4 border-y border-slate-100 bg-white/85 px-4 py-3 backdrop-blur-md transition-all md:hidden" style="top:var(--public-header-height, 64px)">
        <div class="relative flex items-center">
            <svg class="pointer-events-none absolute left-3.5 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
            <input id="mobile-consumables-search" type="search" placeholder="Search MR®70, penetrant, cleaner..." class="w-full rounded-full border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 focus:border-red-700 focus:bg-white focus:outline-none">
        </div>
        <div class="no-scrollbar mt-2.5 flex gap-2 overflow-x-auto pb-0.5" role="tablist" aria-label="Filter series">
            <button type="button" data-series-filter="all" aria-selected="true" class="mobile-pill shrink-0 rounded-full bg-red-800 px-3.5 py-1.5 text-xs font-semibold text-white">All Series</button>
            @foreach ($series as $slug => $name)
                <button type="button" data-series-filter="{{ $slug }}" aria-selected="false" class="mobile-pill shrink-0 rounded-full bg-slate-100 px-3.5 py-1.5 text-xs font-semibold text-slate-700">{{ $name }}</button>
            @endforeach
        </div>
        <div class="no-scrollbar mt-2 flex gap-1.5 overflow-x-auto pb-0.5" aria-label="Filter product type">
            @foreach (['all' => 'All Types', 'penetrant' => 'Penetrant', 'developer' => 'Developer', 'cleaner' => 'Cleaner / Remover', 'magnetic' => 'Magnetic'] as $typeKey => $typeLabel)
                <button type="button" data-type-filter="{{ $typeKey }}" aria-pressed="{{ $typeKey === 'all' ? 'true' : 'false' }}" class="mobile-chip shrink-0 rounded-full border px-3 py-1 text-[11px] font-semibold {{ $typeKey === 'all' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-600' }}">{{ $typeLabel }}</button>
            @endforeach
        </div>
    </div>

    {{-- Mobile Horizontal Peeking Carousel (Featured Products) --}}
    @php($featuredCodes = ['MR 311-R', 'MR 70', 'MR 79', 'MR 85', 'MR 76 F'])
    <div id="mobile-featured-carousel" class="mt-6 md:hidden">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Popular Products</h3>
            <span class="text-xs font-semibold text-red-800">Swipe &rarr;</span>
        </div>
        <div class="no-scrollbar mt-3 flex snap-x snap-mandatory gap-3 overflow-x-auto pb-2">
            @foreach ($featuredCodes as $fCode)
                @php($fProd = $catalog->firstWhere('code', $fCode))
                @if ($fProd)
                    @php($fDisplay = preg_match('/^MR\s+(.+)$/', $fProd['code'], $m) ? 'MR<sup class="text-[0.65em] font-semibold">&reg;</sup>'.e(str_replace(' ', '', $m[1])) : e($fProd['code']))
                    @php($fImg = asset('images/mr-chemie/'.$fProd['image']).'?v='.@filemtime(public_path('images/mr-chemie/'.$fProd['image'])))
                    <div class="relative w-[68%] shrink-0 snap-start rounded-2xl border border-slate-200/80 bg-gradient-to-b from-slate-50 to-white p-3.5 shadow-sm">
                        <button type="button" class="fav-btn absolute right-3 top-3 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-slate-500 shadow-sm backdrop-blur" data-fav-id="consumables-{{ $fProd['code'] }}" data-fav-title="{{ strip_tags($fDisplay) }}" data-fav-subtitle="{{ $fProd['description'] }}" data-fav-image="{{ $fImg }}" aria-label="Save {{ $fProd['code'] }}" aria-pressed="false">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/></svg>
                        </button>
                        <button type="button" class="flex w-full flex-col items-center text-center" onclick="document.querySelector('[data-product-code=\'{{ $fProd['code'] }}\']')?.click()">
                            <img loading="lazy" src="{{ $fImg }}" alt="{{ $fProd['code'] }}" class="product-cutout-static h-32 w-full object-contain">
                            <span class="mt-2 text-sm font-bold text-slate-900">{!! $fDisplay !!}</span>
                            <span class="mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $fProd['description'] }}</span>
                        </button>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Mobile Empty State (when filter returns 0 products) --}}
    <div id="mobile-consumables-empty" hidden class="mt-10 rounded-3xl border border-slate-100 bg-slate-50/70 px-6 py-12 text-center md:hidden">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white text-slate-400 shadow-sm">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
        </div>
        <p class="mt-4 text-base font-bold text-slate-900">No matching products</p>
        <p class="mt-1 text-sm text-slate-500">Try a different keyword or reset the category filters.</p>
        <button type="button" id="mobile-consumables-reset" class="mt-5 rounded-full bg-red-800 px-5 py-2.5 text-xs font-semibold text-white">Reset Filters</button>
    </div>
    @foreach ($series as $slug => $name)
        <section id="{{ $slug }}" class="catalogue-category mt-10 border-t border-red-100 pt-6">
            <h2 class="text-2xl font-bold text-red-900">{{ $name }}</h2>
            <p class="mt-2 mb-5 max-w-3xl leading-relaxed text-slate-600">{{ $seriesDescriptions[$slug] }}</p>
            <div class="grid auto-rows-fr grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($catalog->where('series', $slug) as $product)
                    @php($product['description'] = $productDescriptions[$product['code']] ?? $product['description'])
                    @php($displayCode = preg_match('/^MR\s+(.+)$/', $product['code'], $m) ? 'MR<sup class="text-[0.65em] font-semibold">&reg;</sup>'.e(str_replace(' ', '', $m[1])) : e($product['code']))
                    @php($productImage = !empty(website_content('consumables', 'product_images', [])[$product['code']]) ? route('consumable-product-image', $product['code']) : asset('images/mr-chemie/'.$product['image']).'?v='.@filemtime(public_path('images/mr-chemie/'.$product['image'])))
                    @php($dialogId = 'product-'.$slug.'-'.$loop->index)
                    @php($descLower = strtolower($product['description']))
                    @php($productType = str_contains($descLower, 'penetrant') && !str_contains($descLower, 'removal') && !str_contains($descLower, 'makes penetrant') ? 'penetrant' : (str_contains($descLower, 'developer') ? 'developer' : (str_contains($descLower, 'cleaner') || str_contains($descLower, 'remover') ? 'cleaner' : 'magnetic')))
                    <div class="product-card relative h-full overflow-hidden rounded-2xl border border-slate-200/90 bg-gradient-to-b from-slate-50/70 to-white transition-shadow duration-300 hover:border-red-200 hover:shadow-lg" data-series="{{ $slug }}" data-type="{{ $productType }}" data-search="{{ strtolower($product['code'].' '.$product['description']) }}">
                        <button type="button" class="fav-btn absolute right-2.5 top-2.5 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-slate-400 shadow-sm backdrop-blur hover:text-red-600 md:hidden" data-fav-id="consumables-{{ $product['code'] }}" data-fav-title="{{ strip_tags($displayCode) }}" data-fav-subtitle="{{ $product['description'] }}" data-fav-image="{{ $productImage }}" aria-label="Save {{ $product['code'] }}" aria-pressed="false">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/></svg>
                        </button>
                        <button type="button" data-product-code="{{ $product['code'] }}" class="group flex h-full w-full cursor-pointer flex-col items-center justify-start p-4 text-center focus-visible:outline-red-800" onclick="document.getElementById('{{ $dialogId }}').showModal()" aria-label="Details for {{ $product['code'] }}" aria-haspopup="dialog">
                            <div class="product-stage flex h-40 sm:h-48 w-full items-center justify-center rounded-lg">
                                <img loading="lazy" class="product-cutout h-full w-full object-contain" src="{{ $productImage }}" data-fallback="{{ asset('images/mr-chemie/'.$product['image']) }}" onerror="this.onerror=null;this.src=this.dataset.fallback" alt="{{ $product['code'] }}">
                            </div>
                            <span class="mt-2 block font-bold text-slate-900 group-hover:text-red-700">{!! $displayCode !!}</span>
                            <span class="mt-1 block text-sm text-slate-600 group-hover:text-red-700">{{ $product['description'] }}</span>
                        </button>
                        <dialog id="{{ $dialogId }}" aria-labelledby="{{ $dialogId }}-title" class="product-dialog">
                            <div class="flex justify-center pt-3 pb-1 md:hidden"><span class="h-1.5 w-10 rounded-full bg-slate-300"></span></div>
                            <div class="product-dialog-header flex items-start justify-between gap-4 border-b border-red-100 bg-red-50 px-6 py-5 sm:px-8">
                                <div><p class="text-xs font-bold uppercase tracking-widest text-red-800">MR Chemie <span class="text-red-400">/</span> {{ $name }}</p><h3 id="{{ $dialogId }}-title" class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{!! $displayCode !!}</h3></div>
                                <form method="dialog"><button aria-label="Close product details" class="flex h-10 w-10 items-center justify-center rounded-full border border-red-200 bg-white text-2xl leading-none text-red-800 hover:bg-red-100">&times;</button></form>
                            </div>
                            <div class="grid gap-6 p-6 sm:grid-cols-2 sm:gap-8 sm:p-8">
                                <div class="flex min-h-52 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-b from-slate-50 to-slate-100/80 p-5"><img loading="lazy" class="product-cutout-static h-56 w-full object-contain sm:h-64" src="{{ $productImage }}" data-fallback="{{ asset('images/mr-chemie/'.$product['image']) }}" onerror="this.onerror=null;this.src=this.dataset.fallback" alt="{{ $product['code'] }}"></div>
                                <div class="flex flex-col justify-center">
                                    <h4 class="text-xs font-bold uppercase tracking-widest text-red-800">About this product</h4>
                                    <p class="mt-3 text-base leading-relaxed text-slate-700">{{ $product['description'] }}</p>
                                    <div class="mt-6 border-t border-slate-200 pt-5"><h4 class="text-xs font-bold uppercase tracking-widest text-red-800">Product documents</h4>
                                    <p class="mt-2 text-sm text-slate-500">Download the available documents below.</p>
                                    <div class="mt-4 space-y-2 text-sm">
                                        @foreach ($product['documents'] as $label => $url)
                                            <a class="flex w-fit items-center gap-2 font-semibold text-red-800 underline underline-offset-4 hover:text-red-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-800" href="{{ $url }}" download><span>{{ $label }} <span class="font-normal">(PDF)</span></span><span aria-hidden="true">&darr;</span></a>
                                        @endforeach
                                        @unless (isset($product['documents']['MSDS / SDS']))
                                            <a class="block text-red-800 underline" href="mailto:sales@saranaqt.web.id?subject={{ rawurlencode('SDS request for '.$product['code']) }}">Request the SDS from SQT</a>
                                        @endunless
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </dialog>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
    <section id="coverage-calculator" aria-labelledby="coverage-calculator-title" class="mt-14 rounded-2xl border border-red-100 bg-red-50 p-6 sm:p-10">
        <p class="text-xs font-bold uppercase tracking-widest text-red-800">MR Chemie · White Contrast Paint</p>
        <h2 id="coverage-calculator-title" class="mt-3 text-3xl font-bold tracking-tight text-slate-900">White Contrast Paint Savings Calculator</h2>
        <p class="mt-4 max-w-3xl leading-relaxed text-slate-700">Estimate the quantity and cost of white contrast paint for magnetic particle testing, using the surface coverage shown in the reference test.</p>
        <div class="mt-6 grid items-start gap-8 lg:grid-cols-2 lg:gap-10">
        <figure class="overflow-hidden rounded-xl border border-red-100 bg-white">
            <img src="{{ asset('images/mr-chemie/carousel/coverage.png') }}" alt="Reference surface coverage test: MR Chemie 4 square metres, competitors 2.2, 2.3 and 2.4 square metres" class="block h-auto w-full" loading="lazy">
            <figcaption class="border-t border-red-100 px-4 py-3 text-sm text-slate-600">White contrast paint surface coverage test used as the basis for this estimate.</figcaption>
        </figure>
        <div>
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="text-sm font-semibold text-slate-800">Surface area (m²)<input id="coverage-area" type="number" min="0.01" step="any" value="100" class="mt-2 block w-full rounded-lg border border-red-200 bg-white px-3 py-3 font-normal text-slate-900"></label>
            <label class="text-sm font-semibold text-slate-800">Comparison<select id="coverage-competitor" class="mt-2 block w-full rounded-lg border border-red-200 bg-white px-3 py-3 font-normal text-slate-900"><option value="2.2">Competitor 1 · 2.2 m²</option><option value="2.3">Competitor 2 · 2.3 m²</option><option value="2.4">Competitor 3 · 2.4 m²</option></select></label>
            <label class="text-sm font-semibold text-slate-800">MR Chemie price per unit (Rp)<input id="coverage-mr-price" type="number" min="0" step="any" placeholder="Enter price" class="mt-2 block w-full rounded-lg border border-red-200 bg-white px-3 py-3 font-normal text-slate-900"></label>
            <label class="text-sm font-semibold text-slate-800">Competitor price per unit (Rp)<input id="coverage-other-price" type="number" min="0" step="any" placeholder="Enter price" class="mt-2 block w-full rounded-lg border border-red-200 bg-white px-3 py-3 font-normal text-slate-900"></label>
        </div>
        <div aria-live="polite" id="coverage-result" class="mt-6 rounded-xl border border-red-100 bg-white p-5"></div>
        <p class="mt-4 text-sm leading-relaxed text-slate-600">Reference: MR Chemie 4 m² versus competitors 2.2, 2.3 or 2.4 m² per equivalent test unit. Estimated quantities are rounded up to whole units. The reference image does not specify package sizes or test conditions; actual coverage and costs may differ.</p>
        </div>
        </div>
        <div class="mt-8 border-t border-red-200 pt-6">
            <h3 class="text-lg font-bold text-red-900">Why can it be more economical?</h3>
            <p class="mt-2 max-w-4xl leading-relaxed text-slate-700">The potential savings come from coverage and contrast, rather than assuming there is more paint in the can. MR Chemie white contrast paint can provide clear contrast with fewer coats, helping you cover more surface with less product. The number of coats needed depends on the surface and application conditions.</p>
            <p class="mt-4 leading-relaxed text-slate-700">For a product demonstration, contact Muhammad Toha through the SQT team.</p>
            <a href="https://wa.me/62811546205?text=Hello%2C%20I%20would%20like%20to%20request%20a%20white%20contrast%20paint%20demonstration%20with%20Muhammad%20Toha." target="_blank" rel="noopener noreferrer" class="mt-3 inline-block font-semibold text-red-800 underline underline-offset-4 hover:text-red-900">Request a demo with Muhammad Toha &rarr;</a>
        </div>
    </section>
    <script>(() => {
        const ids = ['coverage-area', 'coverage-competitor', 'coverage-mr-price', 'coverage-other-price'];
        const inputs = ids.map(id => document.getElementById(id));
        const output = document.getElementById('coverage-result');
        const money = value => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
        function update() {
            const [area, competitor, mrPrice, otherPrice] = inputs.map(input => input.valueAsNumber ?? Number(input.value));
            const coverage = Number(inputs[1].value);
            if (!Number.isFinite(area) || area <= 0) { output.textContent = 'Enter a surface area greater than zero.'; return; }
            const mrUnits = Math.ceil(area / 4), otherUnits = Math.ceil(area / coverage);
            const quantities = `MR Chemie: ${mrUnits} units · Competitor: ${otherUnits} units · ${otherUnits - mrUnits} fewer units estimated`;
            if (!Number.isFinite(mrPrice) || !Number.isFinite(otherPrice) || mrPrice < 0 || otherPrice < 0) { output.textContent = `${quantities}. Enter both unit prices to compare costs.`; return; }
            const mrCost = mrUnits * mrPrice, otherCost = otherUnits * otherPrice, difference = otherCost - mrCost;
            output.textContent = `${quantities}. MR Chemie: ${money(mrCost)} · Competitor: ${money(otherCost)} · ${difference >= 0 ? 'Estimated saving' : 'Estimated additional cost'}: ${money(Math.abs(difference))}.`;
        }
        inputs.forEach(input => input.addEventListener('input', update));
        update();
    })();</script>
    <a class="mt-10 inline-block text-sm underline" href="{{ route('consumables.dashboard') }}">Consumables dashboard</a>
</div>
</section>
<style>
.no-scrollbar::-webkit-scrollbar { display: none; }
.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
.catalogue-category { scroll-margin-top: calc(var(--public-header-height, 80px) + var(--catalogue-navigation-height, 80px) + 12px); }
.product-dialog { width: min(92vw, 760px); max-height: 85vh; padding: 0; border: 0; border-radius: 16px; box-shadow: 0 20px 60px #0005; }
.product-dialog::backdrop { background: rgba(15, 23, 42, .65); }
.product-stage { perspective: 700px; }
.product-cutout {
    --rx: 0deg;
    --ry: 0deg;
    --sx: 0px;
    --sy: 10px;
    --scale: 1;
    transform: rotateX(var(--rx)) rotateY(var(--ry)) scale(var(--scale));
    filter: drop-shadow(var(--sx) var(--sy) 14px rgba(15, 23, 42, 0.16));
    transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1), filter 220ms cubic-bezier(0.22, 1, 0.36, 1);
    will-change: transform, filter;
}
.product-card:hover .product-cutout {
    --scale: 1.09;
    filter: drop-shadow(var(--sx) var(--sy) 18px rgba(15, 23, 42, 0.24));
}
.product-cutout-static {
    filter: drop-shadow(0 12px 18px rgba(15, 23, 42, 0.18));
}
@media (prefers-reduced-motion: reduce) {
    .product-cutout { transition: none; transform: none !important; }
}
</style>
<script>
    (() => {
        const nav = document.getElementById('catalogue-navigation');
        const updateNavHeight = () => document.documentElement.style.setProperty('--catalogue-navigation-height', `${nav.getBoundingClientRect().height}px`);
        updateNavHeight();
        if (window.ResizeObserver) new ResizeObserver(updateNavHeight).observe(nav);
        else window.addEventListener('resize', updateNavHeight);

        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('.product-card').forEach(card => {
                const img = card.querySelector('.product-cutout');
                if (!img) return;
                card.addEventListener('pointermove', e => {
                    const rect = card.getBoundingClientRect();
                    const nx = (e.clientX - rect.left) / rect.width - 0.5;
                    const ny = (e.clientY - rect.top) / rect.height - 0.5;
                    img.style.setProperty('--rx', `${(-ny * 14).toFixed(2)}deg`);
                    img.style.setProperty('--ry', `${(nx * 16).toFixed(2)}deg`);
                    img.style.setProperty('--sx', `${(-nx * 12).toFixed(1)}px`);
                    img.style.setProperty('--sy', `${(12 - ny * 8).toFixed(1)}px`);
                });
                card.addEventListener('pointerleave', () => {
                    img.style.setProperty('--rx', '0deg');
                    img.style.setProperty('--ry', '0deg');
                    img.style.setProperty('--sx', '0px');
                    img.style.setProperty('--sy', '10px');
                });
            });
        }

        // Mobile search + segmented pill + choice chip filters
        const searchInput = document.getElementById('mobile-consumables-search');
        const seriesBtns = [...document.querySelectorAll('[data-series-filter]')];
        const typeBtns = [...document.querySelectorAll('[data-type-filter]')];
        const cards = [...document.querySelectorAll('.product-card')];
        const sections = [...document.querySelectorAll('.catalogue-category')];
        const emptyBox = document.getElementById('mobile-consumables-empty');
        const featuredBox = document.getElementById('mobile-featured-carousel');
        let activeSeries = 'all';
        let activeType = 'all';

        function applyMobileFilter() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            let visibleCount = 0;
            cards.forEach(card => {
                const matchSeries = activeSeries === 'all' || card.dataset.series === activeSeries;
                const matchType = activeType === 'all' || card.dataset.type === activeType;
                const matchQuery = !q || (card.dataset.search || '').includes(q);
                const show = matchSeries && matchType && matchQuery;
                card.hidden = !show;
                if (show) visibleCount++;
            });
            sections.forEach(sec => {
                const anyVisible = [...sec.querySelectorAll('.product-card')].some(c => !c.hidden);
                sec.hidden = !anyVisible;
            });
            if (emptyBox) emptyBox.hidden = visibleCount > 0;
            if (featuredBox) featuredBox.hidden = Boolean(q || activeSeries !== 'all' || activeType !== 'all');
        }

        seriesBtns.forEach(btn => btn.addEventListener('click', () => {
            activeSeries = btn.dataset.seriesFilter;
            seriesBtns.forEach(b => {
                const on = b === btn;
                b.setAttribute('aria-selected', String(on));
                b.className = on
                    ? 'mobile-pill shrink-0 rounded-full bg-red-800 px-3.5 py-1.5 text-xs font-semibold text-white'
                    : 'mobile-pill shrink-0 rounded-full bg-slate-100 px-3.5 py-1.5 text-xs font-semibold text-slate-700';
            });
            applyMobileFilter();
        }));

        typeBtns.forEach(btn => btn.addEventListener('click', () => {
            activeType = btn.dataset.typeFilter;
            typeBtns.forEach(b => {
                const on = b === btn;
                b.setAttribute('aria-pressed', String(on));
                b.className = on
                    ? 'mobile-chip shrink-0 rounded-full border border-slate-900 bg-slate-900 px-3 py-1 text-[11px] font-semibold text-white'
                    : 'mobile-chip shrink-0 rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold text-slate-600';
            });
            applyMobileFilter();
        }));

        searchInput?.addEventListener('input', applyMobileFilter);
        document.getElementById('mobile-consumables-reset')?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            seriesBtns[0]?.click();
            typeBtns[0]?.click();
        });
    })();
</script>
@include('partials.mobile-catalog-dock')
