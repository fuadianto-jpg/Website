@extends('layouts.public')
@section('title', 'NDT Equipment & Accessories')
@section('content')
<section class="overflow-hidden bg-slate-50 bg-dots hero-dots" @if(website_hero_stored('equipment', 'hero_bg_color')) style="background-color: {{ website_hero_stored('equipment', 'hero_bg_color') }};" @endif>
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 sm:px-8 lg:grid-cols-2 lg:py-28">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-slate-700" @if(website_hero_stored('equipment', 'hero_accent_color')) style="color: {{ website_hero_stored('equipment', 'hero_accent_color') }};" @endif>{{ website_content('equipment', 'eyebrow') }}</p>
            <h1 class="mt-5 max-w-xl text-5xl font-bold leading-tight tracking-tight text-slate-900 sm:text-6xl" @if(website_hero_stored('equipment', 'hero_text_color')) style="color: {{ website_hero_stored('equipment', 'hero_text_color') }};" @endif>{!! website_hero_heading('equipment') !!}</h1>
            <p class="mt-6 max-w-lg text-lg leading-relaxed text-slate-600" @if(website_hero_stored('equipment', 'hero_text_color')) style="color: {{ website_hero_stored('equipment', 'hero_text_color') }}; opacity: 0.85;" @endif>{{ website_content('equipment', 'description') }}</p>
            <a href="#equipment-categories" class="mt-8 inline-flex rounded bg-slate-700 px-6 py-3.5 text-sm font-semibold uppercase tracking-wide text-white hover:bg-slate-800" @if(website_hero_stored('equipment', 'hero_accent_color')) style="background-color: {{ website_hero_stored('equipment', 'hero_accent_color') }};" @endif>{{ website_content('equipment', 'cta_text', 'Explore equipment') }} &rarr;</a>
        </div>
        <figure class="mx-auto w-full">
        <div class="relative flex w-full items-center justify-center {{ website_content('equipment', 'hero_image') ? 'overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm' : '' }}" style="aspect-ratio:16 / 10;">
            @if(website_content('equipment', 'hero_image'))
            <img src="{{ route('website-image', 'equipment') }}" alt="NDT equipment" class="h-full w-full object-cover">
            @else
            <img src="{{ asset('images/equipment-toha-selected.png') }}" alt="Illustration of Muhammad Toha presenting an SIUI Smartor ultrasonic flaw detector" class="h-full w-full object-contain">
            @endif
        </div>
        @unless(website_content('equipment', 'hero_image'))
            @php($heroMember = collect(team_members())->firstWhere('photo', 'images/team/Muhammad-Toha.png'))
            <figcaption class="mt-3 text-center text-sm text-slate-600"><p class="italic">“Helping you find the right tools for every inspection.”</p><p class="mt-1 font-semibold text-slate-800">{{ $heroMember['name'] ?? 'Muhammad Toha' }}@if(!empty($heroMember['position'])) <span class="font-normal text-slate-600">· {{ $heroMember['position'] }}</span>@endif</p></figcaption>
        @endunless
        </figure>
    </div>
</section>
<nav id="equipment-nav" aria-label="Equipment categories" class="sticky z-40 mx-auto flex max-w-7xl flex-wrap gap-2 border-b border-blue-100 bg-white px-6 py-4 text-sm font-semibold before:absolute before:inset-y-0 before:left-1/2 before:-z-10 before:w-screen before:-translate-x-1/2 before:border-b before:border-blue-100 before:bg-white sm:px-8" style="top:var(--public-header-height, 80px)">
    @foreach(equipment_catalog() as $slug => $category)
        <a href="#equipment-{{ $slug }}">{{ $category['title'] }}</a>
    @endforeach
</nav>
<section id="equipment-categories" class="scroll-mt-40 bg-white md:scroll-mt-24">
    <div class="mx-auto max-w-7xl px-6 pt-16 pb-24 sm:px-8 sm:py-20 md:pb-20">
        <div class="max-w-2xl"><p class="text-xs font-bold uppercase tracking-widest text-slate-700">Equipment catalogue</p><h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">NDT instruments and accessories</h2><p class="mt-4 leading-relaxed text-slate-600">Explore equipment listed by PT Sarana Quality Teknik. Contact our team to confirm current availability, specifications, and pricing.</p></div>

        {{-- Mobile Search & Segmented Category Pills (md:hidden) --}}
        <div id="mobile-equipment-bar" class="sticky z-30 -mx-6 mt-5 border-y border-slate-100 bg-white/85 px-4 py-3 backdrop-blur-md md:hidden" style="top:var(--public-header-height, 64px)">
            <div class="relative flex items-center">
                <svg class="pointer-events-none absolute left-3.5 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                <input id="mobile-equipment-search" type="search" placeholder="Search Smartor, CTS-9005, yoke..." class="w-full rounded-full border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 focus:border-slate-700 focus:bg-white focus:outline-none">
            </div>
            <div class="no-scrollbar mt-2.5 flex gap-2 overflow-x-auto pb-0.5" role="tablist" aria-label="Filter equipment categories">
                <button type="button" data-eq-filter="all" aria-selected="true" class="shrink-0 rounded-full bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-white">All Equipment</button>
                @foreach(equipment_catalog() as $slug => $category)
                    <button type="button" data-eq-filter="{{ $slug }}" aria-selected="false" class="shrink-0 rounded-full bg-slate-100 px-3.5 py-1.5 text-xs font-semibold text-slate-700">{{ $category['short'] }}</button>
                @endforeach
            </div>
        </div>

        {{-- Mobile Empty State --}}
        <div id="mobile-equipment-empty" hidden class="mt-8 rounded-3xl border border-slate-100 bg-slate-50/70 px-6 py-12 text-center md:hidden">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white text-slate-400 shadow-sm">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
            </div>
            <p class="mt-4 text-base font-bold text-slate-900">No matching equipment</p>
            <p class="mt-1 text-sm text-slate-500">Try a different keyword or reset the category filter.</p>
            <button type="button" id="mobile-equipment-reset" class="mt-5 rounded-full bg-slate-900 px-5 py-2.5 text-xs font-semibold text-white">Reset Filters</button>
        </div>
        @php($equipmentDescriptions = website_content('equipment', 'products', []))
        @php($equipmentImages = website_content('equipment', 'product_images', []))
        @foreach(equipment_catalog() as $slug => $category)
            <section id="equipment-{{ $slug }}" class="equipment-category mt-10 border-t border-slate-100 pt-7">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-700">{{ $category['short'] }} equipment</p><h3 class="mt-2 text-2xl font-bold text-slate-900">{{ $category['title'] }}</h3><p class="mt-2 max-w-2xl leading-relaxed text-slate-600">{{ $category['description'] }}</p>
                <div class="mt-6 grid auto-rows-fr gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($category['products'] as $product)
                        @php($dialogId = 'equipment-'.$slug.'-'.$loop->index)
                        @php($productCode = $product['code'])
                        @php($productImage = !empty($product['image']) ? route('equipment-product-image', $productCode) : ($product['source_image'] ?? ''))
                        <article class="equipment-card relative rounded-2xl border border-slate-200/90 bg-gradient-to-b from-slate-50/70 to-white" data-eq-cat="{{ $slug }}" data-eq-search="{{ strtolower($product['name'].' '.$product['type'].' '.$product['description']) }}">
                            <button type="button" class="fav-btn absolute right-2.5 top-2.5 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-slate-400 shadow-sm backdrop-blur hover:text-red-600 md:hidden" data-fav-id="equipment-{{ $productCode }}" data-fav-title="{{ $product['name'] }}" data-fav-subtitle="{{ $product['type'] }}" data-fav-image="{{ $productImage }}" aria-label="Save {{ $product['name'] }}" aria-pressed="false">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/></svg>
                            </button>
                            <button type="button" aria-haspopup="dialog" onclick="document.getElementById('{{ $dialogId }}').showModal()" class="flex h-full w-full flex-col items-center justify-start p-4 text-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-slate-700">
                                <img loading="lazy" class="h-40 w-full object-contain sm:h-48" src="{{ $productImage }}" alt="{{ $product['name'] }}" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                                <span hidden class="flex h-40 items-center justify-center text-sm text-slate-500 sm:h-48">Image unavailable</span>
                                <span class="mt-2 block font-bold leading-snug text-slate-900">{{ $product['name'] }}</span>
                                <span class="mt-1 block text-sm text-slate-600">{{ $product['description'] }}</span>
                            </button>
                            <dialog id="{{ $dialogId }}" aria-labelledby="{{ $dialogId }}-title" class="equipment-dialog">
                                <div class="flex justify-center pt-3 pb-1 md:hidden"><span class="h-1.5 w-10 rounded-full bg-slate-300"></span></div>
                                <div class="flex items-start justify-between gap-4 border-b border-slate-100 bg-slate-50 px-6 py-5 sm:px-8"><div><p class="text-xs font-bold uppercase tracking-widest text-slate-700">{{ $category['title'] }} · {{ $product['type'] }}</p><h3 id="{{ $dialogId }}-title" class="mt-2 text-2xl font-bold text-slate-900">{{ $product['name'] }}</h3></div><form method="dialog"><button aria-label="Close product details" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-2xl text-slate-800">&times;</button></form></div>
                                <div class="grid gap-6 p-6 sm:grid-cols-2 sm:gap-8 sm:p-8"><div class="flex min-h-52 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-white p-5"><img loading="lazy" class="h-56 w-full object-contain sm:h-64" src="{{ $productImage }}" alt="{{ $product['name'] }}" onerror="this.hidden=true;this.nextElementSibling.hidden=false"><span hidden class="text-sm text-slate-500">Image unavailable</span></div><div><h4 class="text-xs font-bold uppercase tracking-widest text-slate-700">About this product</h4><p class="mt-3 leading-relaxed text-slate-700">{{ $product['description'] }}</p><p class="mt-5 text-sm text-slate-500">Contact our team to confirm availability, specifications, and price.</p><a href="{{ route('contact') }}" class="mt-6 inline-block font-semibold text-slate-700 underline underline-offset-4">Enquire about this product &rarr;</a></div></div>
                            </dialog>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
        <aside class="mt-12 rounded-2xl border border-slate-100 bg-slate-50 p-7 sm:p-10"><h2 class="text-2xl font-bold text-slate-900">Looking for something else?</h2><p class="mt-3 max-w-2xl text-slate-600">Ask our team about thickness gauges, probes, cables, visual inspection tools, and other NDT accessories.</p><a href="{{ route('contact') }}" class="mt-6 inline-flex rounded bg-slate-700 px-6 py-3 text-sm font-semibold uppercase tracking-wide text-white hover:bg-slate-800">Contact our team &rarr;</a></aside>
    </div>
</section>
<style>
.no-scrollbar::-webkit-scrollbar { display: none; }
.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
.equipment-card [hidden] { display: none !important; }
.equipment-category { scroll-margin-top: calc(var(--public-header-height, 80px) + var(--equipment-nav-height, 80px) + 12px); }
.equipment-card { transition: border-color 180ms ease, box-shadow 180ms ease; }
.equipment-card:hover, .equipment-card:focus-within { border-color: #475569; box-shadow: inset 0 0 0 1px #475569, 0 0 18px rgba(71, 85, 105, .16); }
.equipment-dialog { width: min(92vw, 620px); max-height: 85vh; padding: 0; border: 0; border-radius: 16px; box-shadow: 0 20px 60px #0005; }
.equipment-dialog::backdrop { background: rgba(15, 23, 42, .65); }
</style>
<script>
    (() => {
        const nav = document.getElementById('equipment-nav');
        const update = () => document.documentElement.style.setProperty('--equipment-nav-height', `${nav.getBoundingClientRect().height}px`);
        update();
        if (window.ResizeObserver) new ResizeObserver(update).observe(nav);
        else window.addEventListener('resize', update);

        const search = document.getElementById('mobile-equipment-search');
        const pills = [...document.querySelectorAll('[data-eq-filter]')];
        const cards = [...document.querySelectorAll('.equipment-card')];
        const sections = [...document.querySelectorAll('.equipment-category')];
        const emptyBox = document.getElementById('mobile-equipment-empty');
        let activeCat = 'all';

        function applyEqFilter() {
            const q = (search?.value || '').trim().toLowerCase();
            let count = 0;
            cards.forEach(card => {
                const show = (activeCat === 'all' || card.dataset.eqCat === activeCat) && (!q || (card.dataset.eqSearch || '').includes(q));
                card.hidden = !show;
                if (show) count++;
            });
            sections.forEach(sec => {
                sec.hidden = ![...sec.querySelectorAll('.equipment-card')].some(c => !c.hidden);
            });
            if (emptyBox) emptyBox.hidden = count > 0;
        }

        pills.forEach(btn => btn.addEventListener('click', () => {
            activeCat = btn.dataset.eqFilter;
            pills.forEach(b => {
                const on = b === btn;
                b.setAttribute('aria-selected', String(on));
                b.className = on
                    ? 'shrink-0 rounded-full bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-white'
                    : 'shrink-0 rounded-full bg-slate-100 px-3.5 py-1.5 text-xs font-semibold text-slate-700';
            });
            applyEqFilter();
        }));
        search?.addEventListener('input', applyEqFilter);
        document.getElementById('mobile-equipment-reset')?.addEventListener('click', () => {
            if (search) search.value = '';
            pills[0]?.click();
        });
    })();
</script>
@include('partials.mobile-catalog-dock')
@include('partials.website-content-items', ['section' => 'equipment'])
@endsection
