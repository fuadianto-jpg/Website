<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SaranaLink">
    <title>SaranaLink | PT Sarana Quality Teknik</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sqt.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-sqt.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [data-mobile-hero-slide][hidden] { display: none !important; }

        .alumni-poster{position:relative;container-type:inline-size;aspect-ratio:4/3;display:flex;flex-direction:column;text-align:left;background-color:#fff;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160' viewBox='0 0 160 160'%3E%3Cg fill='none' stroke='%23799fc8' stroke-opacity='.55' stroke-width='.7'%3E%3Cpath d='M0 17 135 152 M-18 28 113 159 M18 0 160 142 M42 0 160 118 M0 55 105 160 M62 0 160 98 M0 88 72 160 M91 0 160 69 M0 132 28 160 M132 0 160 28 M160 19 19 160 M160 41 41 160 M138 0 0 138 M112 0 0 112 M85 0 0 85 M160 73 73 160 M160 102 102 160 M52 0 0 52 M160 140 140 160'/%3E%3C/g%3E%3Cg fill='none' stroke='%23799fc8' stroke-opacity='.65' stroke-width='1' stroke-dasharray='13 5 3 8'%3E%3Cpath d='M0 22 138 160 M0 49 111 160 M25 0 160 135 M55 0 160 105 M160 25 25 160 M130 0 0 130 M100 0 0 100 M160 75 75 160'/%3E%3C/g%3E%3C/svg%3E"),url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160' viewBox='0 0 160 160'%3E%3Cg fill='none' stroke='%23799fc8' stroke-opacity='.48' stroke-width='.8' stroke-dasharray='22 9 4 7 11 13'%3E%3Cpath d='M0 10 150 160 M0 72 88 160 M36 0 160 124 M80 0 160 80 M160 12 12 160 M123 0 0 123 M160 57 57 160 M160 114 114 160'/%3E%3C/g%3E%3C/svg%3E");background-size:144px 144px,144px 144px;background-blend-mode:multiply}
        .alumni-poster::after{content:"";position:absolute;inset:0;border:clamp(3px,.7cqw,6px) solid #fff;box-shadow:inset 0 0 0 2px #93b4dc;pointer-events:none}
        .alumni-photo-frame{height:74%;min-height:0;padding:2.4% 2.4% 0;background:transparent}
        .alumni-photo{display:block;width:100%;height:100%;min-height:0;object-fit:contain;object-position:center;background:transparent;border-radius:4px 4px 0 0}
        .alumni-brand-top{position:absolute;top:4.8%;left:5.6%;display:flex;align-items:center;gap:4px;color:#fff;text-shadow:0 1px 4px #000,0 0 8px #0008;pointer-events:none}
        .alumni-brand-top .alumni-logo{width:6cqw;height:6cqw;object-fit:contain;flex:none}
        .alumni-brand-top strong,.alumni-brand-top span{display:block;line-height:1.15}
        .alumni-brand-top strong{font-size:2.1cqw}
        .alumni-brand-top span{font-size:1.45cqw}
        .alumni-caption{position:static;height:26%;flex:none;display:flex;align-items:center;gap:2.5%;padding:1.5% 5%;background:transparent;color:#102b54;text-shadow:none}
        .alumni-caption-info{min-width:0}
        .alumni-caption-label{font-size:1.7cqw;line-height:1.1;font-weight:700;letter-spacing:.05em;color:#0054a6}
        .alumni-caption h3{font-size:3cqw;line-height:1.15;font-weight:800;margin:.7% 0;display:inline;background:linear-gradient(transparent 55%,#bfdbfe 55%);box-decoration-break:clone;-webkit-box-decoration-break:clone;color:#102b54}
        .alumni-caption-info p:not(.alumni-caption-label){font-size:2.1cqw;line-height:1.25;color:#34465e}

        @keyframes panelIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes sheetUp {
            from { opacity: 0; transform: translateY(28px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes backdropFade {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes navIconPop {
            0% { transform: translate3d(0, 5px, 0) scale(0.84) rotate(0deg); }
            38% { transform: translate3d(0, -7px, 0) scale(1.14) rotate(-190deg); }
            68% { transform: translate3d(0, 2px, 0) scale(0.97) rotate(-320deg); }
            86% { transform: translate3d(0, -2px, 0) scale(1.06) rotate(-350deg); }
            100% { transform: translate3d(0, 0, 0) scale(1.04) rotate(-360deg); }
        }
        .nav-icon-active svg {
            will-change: transform;
            animation: navIconPop 620ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .animate-panel { animation: panelIn 240ms cubic-bezier(0.16, 1, 0.3, 1) both; }

        dialog.bottom-sheet {
            margin: auto auto 0 auto;
            width: 100%;
            max-width: 28rem;
            max-height: 92vh;
            border-radius: 1.75rem 1.75rem 0 0;
            border: 0;
            padding: 0;
            box-shadow: 0 -18px 50px rgba(15, 23, 42, 0.25);
        }
        dialog.bottom-sheet[open] {
            animation: sheetUp 280ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        dialog.bottom-sheet::backdrop {
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            animation: backdropFade 220ms ease-out both;
        }
    </style>
</head>
<body class="bg-[#ECEBE6] text-[#1E293B] font-['Inter',sans-serif] antialiased">
    <div class="relative mx-auto min-h-screen max-w-md bg-[#F9F8F6] pb-28 shadow-2xl sm:overflow-hidden sm:border-x sm:border-slate-200/80">
        {{-- Sticky Top App Bar --}}
        <header id="saranalink-topbar" class="sticky top-0 z-30 bg-[#F9F8F6]/95 backdrop-blur-md border-b border-slate-200/50">
            <div class="grid h-12 grid-cols-3 items-center px-3">
                <div class="flex items-center">
                    <button type="button" id="btn-topbar-back" aria-label="Back" class="flex h-9 w-9 items-center justify-center rounded-full text-slate-800 transition hover:bg-slate-200/50 active:scale-90">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                </div>
                <h1 id="topbar-title" class="text-center text-[15px] font-bold tracking-tight text-[#1E293B]">Home</h1>
                <div class="flex items-center justify-end gap-0.5">
                    <button type="button" id="btn-topbar-search" aria-label="Search" class="flex h-9 w-9 items-center justify-center rounded-full text-slate-800 transition hover:bg-slate-200/50 active:scale-90">
                        <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                    <button type="button" id="btn-topbar-filter" aria-label="Filter" class="flex h-9 w-9 items-center justify-center rounded-full text-slate-800 transition hover:bg-slate-200/50 active:scale-90">
                        <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8h9m4 0h3M13 8a2 2 0 104 0 2 2 0 00-4 0zM4 16h3m4 0h9M7 16a2 2 0 104 0 2 2 0 00-4 0z"/></svg>
                    </button>
                    <button type="button" id="btn-topbar-cart" aria-label="Keranjang Belanja" class="relative flex h-9 w-9 items-center justify-center rounded-full text-slate-800 transition hover:bg-slate-200/50 active:scale-90">
                        <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6h13M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/></svg>
                        <span id="cart-badge-count" hidden class="absolute -right-0.5 top-0.5 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-red-600 px-1 text-[9px] font-extrabold text-white shadow">0</span>
                    </button>
                </div>
            </div>
            <div id="topbar-search-wrap" hidden class="border-t border-slate-200/60 px-4 py-2">
                <div class="relative">
                    <input id="mobile-search" type="search" placeholder="Cari produk, kode, atau batch..." class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 pr-8 text-xs text-slate-800 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none">
                </div>
            </div>
        </header>

        {{-- Alerts --}}
        <div class="px-4 space-y-2">
            @if(session('success'))
                <div role="status" class="animate-panel rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800 shadow-sm">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div role="alert" class="animate-panel rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800 shadow-sm">
                    <ul class="list-disc pl-4 space-y-0.5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
        </div>

        {{-- Main Panels --}}
        <main class="px-4 pt-0 space-y-3">
            {{-- 0. SARANALINK APP HOME --}}
            <section data-mobile-panel="home" class="animate-panel space-y-4 pt-3">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1E324B] via-[#152438] to-[#0f172a] p-5 text-white shadow-lg">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-200/80">Mobile App Workspace</p>
                            <h2 class="mt-1 text-2xl font-extrabold tracking-tight">SaranaLink</h2>
                            <p class="mt-1 text-xs leading-relaxed text-slate-300">Kelola katalog produk, foto alumni training, dan harga secara cepat dari perangkat mobile.</p>
                        </div>
                        <img src="{{ asset('images/logo-sqt.png') }}" alt="SQT" class="h-12 w-12 shrink-0 rounded-2xl bg-white/10 p-1.5 object-contain">
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-2">
                        <div class="rounded-2xl bg-white/10 px-3 py-2.5 backdrop-blur">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-blue-200">Alumni</p>
                            <p class="mt-0.5 text-lg font-extrabold">{{ count($alumniPhotos ?? []) }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 px-3 py-2.5 backdrop-blur">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-blue-200">Consumable</p>
                            <p class="mt-0.5 text-lg font-extrabold">{{ count($consumablesCatalog ?? []) }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 px-3 py-2.5 backdrop-blur">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-blue-200">Equipment</p>
                            <p class="mt-0.5 text-lg font-extrabold">{{ collect($equipmentCategories ?? [])->sum(fn ($c) => count($c['products'] ?? [])) }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="px-1 text-[11px] font-bold uppercase tracking-widest text-slate-400">Quick Menu</p>
                    <div class="mt-2 grid grid-cols-2 gap-3">
                        <button type="button" data-home-jump="training" class="flex flex-col items-start rounded-2xl bg-white p-4 text-left shadow-sm ring-1 ring-slate-200/70 transition active:scale-[0.98]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6"/></svg>
                            </span>
                            <span class="mt-3 text-sm font-bold text-slate-900">Training Alumni</span>
                            <span class="mt-0.5 text-[11px] text-slate-500">Foto batch &amp; sertifikasi</span>
                        </button>
                        <button type="button" data-home-jump="consumables" class="flex flex-col items-start rounded-2xl bg-white p-4 text-left shadow-sm ring-1 ring-slate-200/70 transition active:scale-[0.98]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6v4l3 3v9a2 2 0 01-2 2H8a2 2 0 01-2-2v-9l3-3V3z"/></svg>
                            </span>
                            <span class="mt-3 text-sm font-bold text-slate-900">Consumables</span>
                            <span class="mt-0.5 text-[11px] text-slate-500">MR Chemie aerosol &amp; kimia</span>
                        </button>
                        <button type="button" data-home-jump="equipment" class="flex flex-col items-start rounded-2xl bg-white p-4 text-left shadow-sm ring-1 ring-slate-200/70 transition active:scale-[0.98]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7zm4 3h8m-8 4h5"/></svg>
                            </span>
                            <span class="mt-3 text-sm font-bold text-slate-900">Equipment</span>
                            <span class="mt-0.5 text-[11px] text-slate-500">Alat inspeksi &amp; harga</span>
                        </button>
                        <button type="button" id="btn-home-orders" class="flex flex-col items-start rounded-2xl bg-white p-4 text-left shadow-sm ring-1 ring-slate-200/70 transition active:scale-[0.98]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            </span>
                            <span class="mt-3 text-sm font-bold text-slate-900">Riwayat Transaksi</span>
                            <span class="mt-0.5 text-[11px] text-slate-500">Log keluar stok &amp; customer</span>
                        </button>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200/70 space-y-2.5">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">Shortcuts</p>
                    <a href="{{ route('website-dashboard') }}" class="flex items-center justify-between rounded-xl bg-[#F9F8F6] px-3.5 py-2.5 text-xs font-bold text-slate-800">
                        <span>Website Management</span>
                        <span class="text-slate-400">&rarr;</span>
                    </a>
                    <a href="{{ route('dashboard') }}" class="flex items-center justify-between rounded-xl bg-[#F9F8F6] px-3.5 py-2.5 text-xs font-bold text-slate-800">
                        <span>Training Management</span>
                        <span class="text-slate-400">&rarr;</span>
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center justify-between rounded-xl bg-[#F9F8F6] px-3.5 py-2.5 text-xs font-bold text-slate-800">
                        <span>Lihat Website Publik</span>
                        <span class="text-slate-400">&rarr;</span>
                    </a>
                </div>
            </section>

            {{-- 1. CONSUMABLES PANEL (Hero + 3 Overlapping Sub-Menus + Product Grid) --}}
            <section data-mobile-panel="consumables" class="animate-panel space-y-2.5" hidden>
                @php($consHeroBg = website_hero_stored('consumables', 'hero_bg_color') ?: '#FEF2F2')
                @php($consHeroText = website_hero_stored('consumables', 'hero_text_color') ?: '#0F172A')
                @php($consHeroAccent = website_hero_stored('consumables', 'hero_accent_color') ?: '#991B1B')
                {{-- 3D Pop-Out Hero Card (Red Concept) --}}
                <div class="relative mt-5">
                    <div class="relative rounded-3xl bg-dots hero-dots px-4 pt-4 pb-4 shadow-sm ring-1 ring-red-200/60" style="background-color: {{ $consHeroBg }}; color: {{ $consHeroText }}; clip-path: inset(-48px 0 0 0 round 0 0 24px 24px);">
                        <div class="grid w-full grid-cols-12 items-end gap-1">
                            <div class="col-span-6 relative z-10 self-center py-2">
                                <div class="mr-chemie-logo" style="width: 132px; max-width: 100%; height: 34px;"><img src="{{ asset('images/mr-chemie-logo.png') }}" alt="MR Chemie"></div>
                                <h2 class="mt-2 text-[19px] font-extrabold leading-[1.12] tracking-tight">{!! website_hero_heading('consumables') !!}</h2>
                            </div>
                            <div class="col-span-6 relative z-20 -mt-9 -mb-4 flex items-end justify-end pointer-events-none">
                                <img src="{{ asset('images/consumables-toha-mr76s.png').'?v='.@filemtime(public_path('images/consumables-toha-mr76s.png')) }}" alt="Toha holding MR Chemie 76S" class="h-48 w-full object-contain object-bottom drop-shadow-[0_10px_18px_rgba(15,23,42,0.18)]">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pill Category Filter (Red Concept) --}}
                <div class="relative z-10 flex items-center gap-2 overflow-x-auto no-scrollbar pt-0.5 pb-0.5">
                    @foreach([
                        ['all', 'All'],
                        ['premium-series', 'Premium'],
                        ['smartchoice', 'SmartChoice'],
                        ['high-temperature', 'High Temp'],
                        ['out-of-stock', 'Out of Stock'],
                    ] as [$sKey, $sLabel])
                        <button type="button" data-cons-series="{{ $sKey }}" class="{{ $sKey === 'all' ? 'shrink-0 rounded-full bg-[#991B1B] px-3.5 py-1.5 text-[11px] font-bold text-white shadow-sm transition-all duration-200 active:scale-95' : 'shrink-0 rounded-full bg-white/85 px-3.5 py-1.5 text-[11px] font-semibold text-slate-700 ring-1 ring-red-200/70 backdrop-blur-md transition-all duration-200 hover:bg-white active:scale-95' }}">
                            {{ $sLabel }}
                        </button>
                    @endforeach
                </div>

                {{-- Section Header --}}
                <div id="cons-grid-anchor" class="flex items-center justify-between pt-0.5">
                    <h3 id="cons-active-heading" class="text-sm font-extrabold tracking-tight text-[#1E324B]">All Consumables</h3>
                    <button type="button" id="btn-cons-view-all" class="text-[11px] font-bold text-red-800 hover:text-red-700">View All &rarr;</button>
                </div>

                {{-- Lookbook Coverflow Product Slider (Large Portrait Cards + Full Description + Real-Time Stock) --}}
                <div id="cons-coverflow-stage" class="relative -mx-4 overflow-hidden bg-white py-2 border-y border-slate-100 select-none">
                    {{-- Sliding Track --}}
                    <div id="cons-cf-viewport" class="relative h-[336px] w-full overflow-hidden">
                        <div id="cons-cf-track" class="flex h-full items-center" style="transition: transform 440ms cubic-bezier(0.22, 1, 0.36, 1); will-change: transform;">
                            @foreach($consumablesCatalog as $product)
                                @php($descVal = $consumablesData['products'][$product['code']] ?? $product['description'])
                                @php($priceVal = format_idr($consumablesData['product_prices'][$product['code']] ?? ''))
                                @php($stockVal = (int) ($consumablesData['product_stocks'][$product['code']] ?? 0))
                                @php($imgVal = !empty($consumablesData['product_images'][$product['code']]) ? route('consumable-product-image', $product['code']) : (!empty($product['image']) ? asset('images/mr-chemie/'.$product['image']).'?v='.@filemtime(public_path('images/mr-chemie/'.$product['image'])) : ''))
                                @php($dispCode = preg_match('/^MR\s+(.+)$/', $product['code'], $m) ? 'MR®'.str_replace(' ', '', $m[1]) : $product['code'])
                                <div role="button" tabindex="0" data-mobile-card data-cf-item data-series="{{ $product['series'] ?? '' }}" data-search="{{ strtolower(($product['name'] ?? $product['code']).' '.$product['code'].' '.($product['series'] ?? '')) }}"
                                    data-kind="consumable"
                                    data-code="{{ $product['code'] }}"
                                    data-name="{{ $dispCode }}"
                                    data-series-label="{{ str_replace('-', ' ', ucfirst($product['series'] ?? 'MR Chemie')) }}"
                                    data-price="{{ $priceVal }}"
                                    data-stock="{{ $stockVal }}"
                                    data-description="{{ $descVal }}"
                                    data-image="{{ $imgVal }}"
                                    class="flex min-h-[304px] w-[228px] shrink-0 cursor-pointer flex-col justify-between rounded-3xl bg-[#F9F8F6] p-3 text-left ring-1 ring-slate-200/80 shadow-md focus:outline-none"
                                    style="transition: transform 440ms cubic-bezier(0.22, 1, 0.36, 1), opacity 360ms ease; transform-origin: center center;">
                                    <div class="relative flex h-36 w-full items-center justify-center overflow-hidden rounded-2xl bg-white/85 p-1.5">
                                        <span data-stock-badge class="absolute right-1.5 top-1.5 rounded-full px-2 py-0.5 text-[9px] font-bold ring-1 {{ $stockVal > 0 ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-rose-50 text-rose-700 ring-rose-200' }}">
                                            {{ $stockVal > 0 ? 'Stok: '.$stockVal : 'Habis' }}
                                        </span>
                                        @if($imgVal)
                                            <img src="{{ $imgVal }}" alt="{{ $product['code'] }}" class="h-full w-full object-contain pointer-events-none">
                                        @else
                                            <span class="text-[10px] text-slate-400">No img</span>
                                        @endif
                                    </div>
                                    <div class="mt-2 min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-1">
                                            <span class="truncate rounded-full bg-red-50 px-1.5 py-0.5 text-[8px] font-bold uppercase tracking-wider text-red-800">{{ str_replace('-', ' ', $product['series'] ?? 'MR Chemie') }}</span>
                                            @if($priceVal)
                                                <span class="shrink-0 text-[10px] font-extrabold text-emerald-700">{{ $priceVal }}</span>
                                            @endif
                                        </div>
                                        <h4 class="mt-1 truncate text-sm font-extrabold tracking-tight text-[#1E324B]">{{ $dispCode }}</h4>
                                        <p class="mt-0.5 text-[10.5px] leading-snug text-slate-500 whitespace-normal">{{ $descVal }}</p>
                                    </div>
                                    <button type="button" data-add-to-cart class="mt-1.5 w-full rounded-xl py-1.5 text-[10px] font-bold transition active:scale-95 {{ $stockVal > 0 ? 'bg-[#991B1B] text-white shadow-sm hover:bg-red-800' : 'bg-slate-200 text-slate-400 cursor-not-allowed' }}" {{ $stockVal > 0 ? '' : 'disabled' }}>
                                        {{ $stockVal > 0 ? '+ Keranjang' : 'Stok Habis' }}
                                    </button>
                                </div>
                            @endforeach
                        </div>

                        {{-- Subtle Left / Right Arrows --}}
                        <button type="button" id="cons-cf-prev" aria-label="Previous product" class="absolute left-3 top-1/2 z-30 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-slate-600 shadow-sm ring-1 ring-slate-200/70 backdrop-blur transition hover:text-[#1E324B] active:scale-90">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" id="cons-cf-next" aria-label="Next product" class="absolute right-3 top-1/2 z-30 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-slate-600 shadow-sm ring-1 ring-slate-200/70 backdrop-blur transition hover:text-[#1E324B] active:scale-90">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>

                    {{-- Counter Pill (Right Below Card Slider) --}}
                    <div class="mt-1.5 flex items-center justify-center gap-2 text-[10px] font-semibold text-slate-400">
                        <span id="cons-cf-counter">1 / {{ count($consumablesCatalog) }}</span>
                        <span>·</span>
                        <span>Geser atau klik kartu</span>
                    </div>
                </div>
            </section>

            {{-- 4. EQUIPMENT PANEL (Hero + 3 Sub-Menus + Coverflow Slider) --}}
            <section data-mobile-panel="equipment" class="animate-panel space-y-2.5" hidden>
                @php($eqHeroBg = website_hero_stored('equipment', 'hero_bg_color') ?: '#F8FAFC')
                @php($eqHeroText = website_hero_stored('equipment', 'hero_text_color') ?: '#0F172A')
                @php($eqHeroAccent = website_hero_stored('equipment', 'hero_accent_color') ?: '#334155')
                {{-- 3D Pop-Out Hero Card (Dark Gray Concept) --}}
                <div class="relative mt-5">
                    <div class="relative rounded-3xl bg-dots hero-dots px-4 pt-4 pb-4 shadow-sm ring-1 ring-slate-300/70" style="background-color: {{ $eqHeroBg }}; color: {{ $eqHeroText }}; clip-path: inset(-48px 0 0 0 round 0 0 24px 24px);">
                        <div class="grid w-full grid-cols-12 items-end gap-1">
                            <div class="col-span-6 relative z-10 self-center py-2">
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('images/logo-sqt.png') }}" alt="PT Sarana Quality Teknik" class="h-8 w-auto shrink-0 object-contain">
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-extrabold leading-tight text-slate-900">PT Sarana Quality Teknik</p>
                                        <p class="text-[9px] font-medium leading-tight text-slate-600">NDT Precision You Can Trust</p>
                                    </div>
                                </div>
                                <h2 class="mt-2 text-[19px] font-extrabold leading-[1.12] tracking-tight">{!! website_hero_heading('equipment') !!}</h2>
                            </div>
                            <div class="col-span-6 relative z-20 -mt-9 -mb-4 flex items-end justify-end pointer-events-none">
                                <img src="{{ asset('images/equipment-indra-smartor.png').'?v='.@filemtime(public_path('images/equipment-indra-smartor.png')) }}" alt="Indra using SIUI Smartor" class="h-48 w-full object-contain object-bottom drop-shadow-[0_10px_18px_rgba(15,23,42,0.18)]">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pill Category Filter (Dark Gray Concept) --}}
                <div class="relative z-10 flex items-center gap-2 overflow-x-auto no-scrollbar pt-0.5 pb-0.5">
                    @foreach([
                        ['all', 'All'],
                        ['ultrasonic', 'Ultrasonic'],
                        ['magnetic-particle', 'Magnetic'],
                        ['liquid-penetrant', 'Penetrant'],
                        ['out-of-stock', 'Out of Stock'],
                    ] as [$eKey, $eLabel])
                        <button type="button" data-eq-series="{{ $eKey }}" class="{{ $eKey === 'all' ? 'shrink-0 rounded-full bg-slate-700 px-3.5 py-1.5 text-[11px] font-bold text-white shadow-sm transition-all duration-200 active:scale-95' : 'shrink-0 rounded-full bg-white/85 px-3.5 py-1.5 text-[11px] font-semibold text-slate-700 ring-1 ring-slate-300/70 backdrop-blur-md transition-all duration-200 hover:bg-white active:scale-95' }}">
                            {{ $eLabel }}
                        </button>
                    @endforeach
                </div>

                {{-- Section Header --}}
                <div class="flex items-center justify-between pt-0.5">
                    <h3 id="eq-active-heading" class="text-sm font-extrabold tracking-tight text-[#1E324B]">All Equipment</h3>
                    <button type="button" id="btn-eq-view-all" class="text-[11px] font-bold text-slate-700 hover:text-slate-900">View All &rarr;</button>
                </div>

                {{-- Lookbook Coverflow Product Slider (Large Portrait Cards + Full Description + Real-Time Stock) --}}
                <div id="eq-coverflow-stage" class="relative -mx-4 overflow-hidden bg-white py-2 border-y border-slate-100 select-none">
                    <div id="eq-cf-viewport" class="relative h-[336px] w-full overflow-hidden">
                        <div id="eq-cf-track" class="flex h-full items-center" style="transition: transform 440ms cubic-bezier(0.22, 1, 0.36, 1); will-change: transform;">
                            @foreach($equipmentCategories as $slug => $cat)
                                @foreach($cat['products'] as $prod)
                                    @php($prodImg = !empty($prod['image']) ? route('equipment-product-image', $prod['code']) : ($prod['source_image'] ?? ''))
                                    @php($eqPriceVal = format_idr($prod['price'] ?? ''))
                                    @php($eqStockVal = (int) ($prod['stock'] ?? 0))
                                    <div role="button" tabindex="0" data-mobile-card data-eq-cf-item data-series="{{ $slug }}" data-search="{{ strtolower($prod['name'].' '.($prod['type'] ?? '').' '.$cat['title']) }}"
                                        data-kind="equipment"
                                        data-code="{{ $prod['code'] }}"
                                        data-action="{{ route('equipment-catalog.update', $prod['code']) }}"
                                        data-name="{{ $prod['name'] }}"
                                        data-type="{{ $prod['type'] ?? '' }}"
                                        data-category="{{ $slug }}"
                                        data-series-label="{{ $cat['title'] }}"
                                        data-price="{{ $eqPriceVal }}"
                                        data-stock="{{ $eqStockVal }}"
                                        data-description="{{ $prod['description'] }}"
                                        data-image="{{ $prodImg }}"
                                        class="flex min-h-[304px] w-[228px] shrink-0 cursor-pointer flex-col justify-between rounded-3xl bg-[#F9F8F6] p-3 text-left ring-1 ring-slate-200/80 shadow-md focus:outline-none"
                                        style="transition: transform 440ms cubic-bezier(0.22, 1, 0.36, 1), opacity 360ms ease; transform-origin: center center;">
                                        <div class="relative flex h-36 w-full items-center justify-center overflow-hidden rounded-2xl bg-white/85 p-1.5">
                                            <span data-stock-badge class="absolute right-1.5 top-1.5 rounded-full px-2 py-0.5 text-[9px] font-bold ring-1 {{ $eqStockVal > 0 ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-rose-50 text-rose-700 ring-rose-200' }}">
                                                {{ $eqStockVal > 0 ? 'Stok: '.$eqStockVal : 'Habis' }}
                                            </span>
                                            @if($prodImg)
                                                <img src="{{ $prodImg }}" alt="{{ $prod['name'] }}" class="h-full w-full object-contain pointer-events-none">
                                            @else
                                                <span class="text-[10px] text-slate-400">No img</span>
                                            @endif
                                        </div>
                                        <div class="mt-2 min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-1">
                                                <span class="truncate rounded-full bg-slate-200/80 px-1.5 py-0.5 text-[8px] font-bold uppercase tracking-wider text-slate-700">{{ $cat['title'] }}</span>
                                                @if($eqPriceVal)
                                                    <span class="shrink-0 text-[10px] font-extrabold text-emerald-700">{{ $eqPriceVal }}</span>
                                                @endif
                                            </div>
                                            <h4 class="mt-1 truncate text-sm font-extrabold tracking-tight text-[#1E324B]">{{ $prod['name'] }}</h4>
                                            <p class="mt-0.5 text-[10.5px] leading-snug text-slate-500 whitespace-normal">{{ $prod['description'] }}</p>
                                        </div>
                                        <button type="button" data-add-to-cart class="mt-1.5 w-full rounded-xl py-1.5 text-[10px] font-bold transition active:scale-95 {{ $eqStockVal > 0 ? 'bg-slate-700 text-white shadow-sm hover:bg-slate-800' : 'bg-slate-200 text-slate-400 cursor-not-allowed' }}" {{ $eqStockVal > 0 ? '' : 'disabled' }}>
                                            {{ $eqStockVal > 0 ? '+ Keranjang' : 'Stok Habis' }}
                                        </button>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                        <button type="button" id="eq-cf-prev" aria-label="Previous equipment" class="absolute left-3 top-1/2 z-30 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-slate-600 shadow-sm ring-1 ring-slate-200/70 backdrop-blur transition hover:text-[#1E324B] active:scale-90">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" id="eq-cf-next" aria-label="Next equipment" class="absolute right-3 top-1/2 z-30 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-slate-600 shadow-sm ring-1 ring-slate-200/70 backdrop-blur transition hover:text-[#1E324B] active:scale-90">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>

                    <div class="mt-1.5 flex items-center justify-center gap-2 text-[10px] font-semibold text-slate-400">
                        <span id="eq-cf-counter">1 / {{ collect($equipmentCategories)->sum(fn ($c) => count($c['products'])) }}</span>
                        <span>·</span>
                        <span>Geser atau klik kartu</span>
                    </div>
                </div>
            </section>

            {{-- 3. TRAINING PANEL (Hero + 3 Sub-Menus + Alumni Coverflow Slider) --}}
            <section data-mobile-panel="training" class="animate-panel space-y-2.5" hidden>
                @php($trHeroBg = website_hero_stored('training', 'hero_bg_color') ?: '#EFF6FF')
                @php($trHeroText = website_hero_stored('training', 'hero_text_color') ?: '#0F172A')
                @php($trHeroAccent = website_hero_stored('training', 'hero_accent_color') ?: '#1D4ED8')
                {{-- 3D Pop-Out Hero Card (Blue Concept) --}}
                <div class="relative mt-5">
                    <div class="relative rounded-3xl bg-dots hero-dots px-4 pt-4 pb-4 shadow-sm ring-1 ring-blue-200/70" style="background-color: {{ $trHeroBg }}; color: {{ $trHeroText }}; clip-path: inset(-48px 0 0 0 round 0 0 24px 24px);">
                        <div class="grid w-full grid-cols-12 items-end gap-1">
                            <div class="col-span-6 relative z-10 self-center py-2">
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('images/logo-multi-spec-sinergindo.png') }}" alt="Multi Spec Sinergindo" class="h-8 w-auto shrink-0 object-contain">
                                    <p class="text-[11px] font-bold leading-tight text-slate-900">PT Multi Spec Sinergindo</p>
                                </div>
                                <h2 class="mt-2 text-[19px] font-extrabold leading-[1.12] tracking-tight">{!! website_hero_heading('training') !!}</h2>
                            </div>
                            <div class="col-span-6 relative z-20 -mt-9 -mb-4 flex items-end justify-end pointer-events-none">
                                <img src="{{ asset('images/training-ikhwan-teaching.png').'?v='.@filemtime(public_path('images/training-ikhwan-teaching.png')) }}" alt="Ikhwan teaching NDT" class="h-48 w-full object-contain object-bottom drop-shadow-[0_10px_18px_rgba(15,23,42,0.18)]">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pill Category Filter (Blue Concept) --}}
                <div class="relative z-10 flex items-center gap-2 overflow-x-auto no-scrollbar pt-0.5 pb-0.5">
                    @foreach([
                        ['all', 'All'],
                        ['ut', 'UT'],
                        ['pt-mt', 'MT & PT'],
                        ['utg', 'UTG'],
                    ] as [$tKey, $tLabel])
                        <button type="button" data-tr-series="{{ $tKey }}" class="{{ $tKey === 'all' ? 'shrink-0 rounded-full bg-blue-700 px-3.5 py-1.5 text-[11px] font-bold text-white shadow-sm transition-all duration-200 active:scale-95' : 'shrink-0 rounded-full bg-white/85 px-3.5 py-1.5 text-[11px] font-semibold text-slate-700 ring-1 ring-blue-200/70 backdrop-blur-md transition-all duration-200 hover:bg-white active:scale-95' }}">
                            {{ $tLabel }}
                        </button>
                    @endforeach
                </div>

                {{-- Section Header --}}
                <div class="flex items-center justify-between pt-0.5">
                    <h3 id="tr-active-heading" class="text-sm font-extrabold tracking-tight text-[#1E324B]">Alumni Gallery</h3>
                    <button type="button" id="btn-tr-view-all" class="text-[11px] font-bold text-blue-700 hover:text-blue-800">View All &rarr;</button>
                </div>

                @if(count($alumniEntries))
                    {{-- Lookbook Coverflow Alumni Slider (Unified Portrait Cards) --}}
                    <div id="tr-coverflow-stage" class="relative -mx-4 overflow-hidden bg-white py-2 border-y border-slate-100 select-none">
                        <div id="tr-cf-viewport" class="relative h-[328px] w-full overflow-hidden">
                            <div id="tr-cf-track" class="flex h-full items-center" style="transition: transform 440ms cubic-bezier(0.22, 1, 0.36, 1); will-change: transform;">
                                @foreach($alumniEntries as $entry)
                                    @php($mLower = strtolower($entry['method']))
                                    @php($mGroup = (str_contains($mLower, 'thickness') || str_contains($mLower, 'utg')) ? 'utg' : (str_contains($mLower, 'ut') ? 'ut' : 'pt-mt'))
                                    @php($periodText = (!empty($entry['period_start']) && !empty($entry['period_end'])) ? \Carbon\Carbon::parse($entry['period_start'])->format('d M').' - '.\Carbon\Carbon::parse($entry['period_end'])->format('d M Y') : '')
                                    <button type="button" data-mobile-card data-tr-cf-item data-series="{{ $mGroup }}" data-search="{{ strtolower($entry['method'].' '.$entry['batch'].' '.$entry['year']) }}"
                                        data-kind="alumni"
                                        data-update-action="{{ route('admin.alumni-gallery.update', $entry['id']) }}"
                                        data-delete-action="{{ route('admin.alumni-gallery.destroy', $entry['id']) }}"
                                        data-method="{{ $entry['method'] }}"
                                        data-batch="{{ $entry['batch'] }}"
                                        data-year="{{ $entry['year'] }}"
                                        data-period-start="{{ $entry['period_start'] ?? '' }}"
                                        data-period-end="{{ $entry['period_end'] ?? '' }}"
                                        data-batch-id="{{ $entry['batch_id'] ?? '' }}"
                                        data-series-label="{{ $entry['year'] }} · {{ $entry['batch'] }}"
                                        data-price="{{ $periodText }}"
                                        data-description="{{ $entry['batch'] }}{{ $periodText ? ' · '.$periodText : '' }}"
                                        data-image="{{ route('alumni-photo', $entry['id']) }}"
                                        class="flex min-h-[296px] w-[228px] shrink-0 flex-col justify-between rounded-3xl bg-[#F9F8F6] p-3 text-left ring-1 ring-slate-200/80 shadow-md focus:outline-none"
                                        style="transition: transform 440ms cubic-bezier(0.22, 1, 0.36, 1), opacity 360ms ease; transform-origin: center center;">
                                        <div class="w-full overflow-hidden rounded-2xl bg-white shadow-sm">
                                            <div class="alumni-poster w-full pointer-events-none">
                                                <div class="alumni-photo-frame">
                                                    <img class="alumni-photo" src="{{ route('alumni-photo', $entry['id']) }}" alt="{{ $entry['method'] }}" loading="lazy">
                                                </div>
                                                <div class="alumni-brand-top">
                                                    <img src="{{ asset('images/logo-sqt.png') }}" alt="" class="alumni-logo">
                                                    <div><strong>PT Sarana Quality Teknik</strong><span>NDT Precision You Can Trust</span></div>
                                                </div>
                                                <div class="alumni-caption">
                                                    <div class="alumni-caption-info">
                                                        <p class="alumni-caption-label">NDT TRAINING</p>
                                                        <h3>{{ $entry['method'] }}</h3>
                                                        <p>Batch {{ $entry['batch'] }} · {{ $entry['year'] }}</p>
                                                        @if($periodText)<p>{{ $periodText }}</p>@endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-2 min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-1">
                                                <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-blue-800">{{ $entry['year'] }} · {{ $entry['batch'] }}</span>
                                                @if($periodText)
                                                    <span class="truncate text-[9px] font-semibold text-slate-500">{{ $periodText }}</span>
                                                @endif
                                            </div>
                                            <h4 class="mt-1.5 text-[13px] font-extrabold leading-snug tracking-tight text-[#1E324B] whitespace-normal">{{ $entry['method'] }}</h4>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                            <button type="button" id="tr-cf-prev" aria-label="Previous alumni" class="absolute left-3 top-1/2 z-30 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-slate-600 shadow-sm ring-1 ring-slate-200/70 backdrop-blur transition hover:text-[#1E324B] active:scale-90">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" id="tr-cf-next" aria-label="Next alumni" class="absolute right-3 top-1/2 z-30 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-slate-600 shadow-sm ring-1 ring-slate-200/70 backdrop-blur transition hover:text-[#1E324B] active:scale-90">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>

                        <div class="mt-1.5 flex items-center justify-center gap-2 text-[10px] font-semibold text-slate-400">
                            <span id="tr-cf-counter">1 / {{ count($alumniEntries) }}</span>
                            <span>·</span>
                            <span>Geser atau klik kartu</span>
                        </div>
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-xs text-slate-500">No alumni photos yet. Tap <strong>+ Add alumni</strong> to upload.</div>
                @endif
            </section>

            <div id="mobile-empty-search" hidden class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-xs text-slate-500">
                No matching items found.
            </div>
        </main>

        {{-- Floating Add Button above Bottom Navigation (Right) --}}
        <div class="pointer-events-none fixed bottom-[86px] left-1/2 z-30 flex w-full max-w-md -translate-x-1/2 justify-end px-4">
            <button type="button" id="btn-floating-add" class="pointer-events-auto inline-flex items-center gap-1 rounded-full bg-[#0f172a] px-4 py-2 text-[11px] font-bold text-white shadow-[0_10px_24px_rgba(15,23,42,0.28)] ring-1 ring-white/20 transition active:scale-95">
                <span id="btn-floating-add-label">+ Add item</span>
            </button>
        </div>

        {{-- Floating Curved-Notch Bottom Navigation Bar (Micro-Interaction Style) --}}
        <nav id="saranalink-bottom-nav" aria-label="Bottom navigation" class="fixed bottom-0 left-1/2 z-30 h-[72px] w-full max-w-md -translate-x-1/2 select-none">
            {{-- Sliding White Bar with Curved Active Notch --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div id="nav-notch-track" class="relative h-full w-1/4" style="will-change: transform; transition: transform 420ms cubic-bezier(0.22, 1, 0.36, 1);">
                    <div class="absolute right-full top-[12px] bottom-0 w-[600px] bg-white"></div>
                    <svg class="block h-full w-full" viewBox="0 0 100 72" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0 12 L16 12 C28 12 31 36 50 36 C69 36 72 12 84 12 L100 12 L100 72 L0 72 Z" fill="#ffffff"/>
                    </svg>
                    <div class="absolute left-full top-[12px] bottom-0 w-[600px] bg-white"></div>
                </div>
            </div>

            {{-- 4 Navigation Items --}}
            <div class="relative z-10 grid h-full grid-cols-4 items-end pb-2">
                @foreach([
                    ['home', 'Home', 'M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z'],
                    ['training', 'Training', 'M12 14l9-5-9-5-9 5 9 5zm0 0v6'],
                    ['consumables', 'Consumable', 'M9 3h6v4l3 3v9a2 2 0 01-2 2H8a2 2 0 01-2-2v-9l3-3V3z'],
                    ['equipment', 'Equipment', 'M4 7a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7z'],
                ] as [$navKey, $navLabel, $navIcon])
                    <button type="button" data-bottom-nav="{{ $navKey }}" class="group relative flex flex-col items-center justify-end transition-transform duration-150 active:scale-90 focus:outline-none">
                        <span data-nav-circle class="flex h-11 w-11 items-center justify-center rounded-full {{ $navKey === 'home' ? 'nav-icon-active -translate-y-3 scale-105 bg-white text-[#1E324B] shadow-[0_8px_20px_rgba(15,23,42,0.16)] ring-1 ring-slate-100' : 'translate-y-1 scale-95 bg-transparent text-slate-500' }}" style="transition: transform 460ms cubic-bezier(0.32, 1.32, 0.52, 1), background-color 300ms ease, box-shadow 300ms ease, color 250ms ease;">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $navIcon }}"/></svg>
                        </span>
                        <span data-nav-label class="mt-0.5 text-[10px] transition-colors duration-200 {{ $navKey === 'home' ? 'font-bold text-[#1E324B]' : 'font-medium text-slate-500' }}">{{ $navLabel }}</span>
                    </button>
                @endforeach
            </div>
        </nav>
    </div>

    {{-- BOTTOM SHEET: ADD --}}
    <dialog id="sheet-add" class="bottom-sheet">
        <div class="p-5 pb-8 overflow-y-auto max-h-[88vh]">
            <div class="mx-auto mb-3 h-1.5 w-12 rounded-full bg-slate-200"></div>
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold text-slate-900">+ Add Catalog Item</h2>
                <form method="dialog"><button aria-label="Close" class="rounded-full px-2.5 py-1 text-xl text-slate-500">&times;</button></form>
            </div>
            <div class="mt-3 grid grid-cols-3 gap-1.5 rounded-2xl bg-slate-100 p-1">
                <button type="button" data-add-mode="page" class="rounded-xl bg-white py-2 text-xs font-bold text-slate-900 shadow-sm">Page Item</button>
                <button type="button" data-add-mode="alumni" class="rounded-xl py-2 text-xs font-semibold text-slate-600">Alumni Photo</button>
                <button type="button" data-add-mode="equipment" class="rounded-xl py-2 text-xs font-semibold text-slate-600">Equipment</button>
            </div>

            {{-- Add Page Item --}}
            <form id="form-add-page" method="POST" enctype="multipart/form-data" action="{{ route('website-content.items.store', 'home') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Target Page</label>
                    <select id="add-page-section" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm">
                        <option value="home">Home</option>
                        <option value="calibration">Calibration</option>
                        <option value="contact">Contact Us</option>
                    </select>
                </div>
                <div><label class="block text-xs font-semibold text-slate-700">Title</label><input name="title" required maxlength="160" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-semibold text-slate-700">Badge</label><input name="badge" maxlength="80" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                    <div><label class="block text-xs font-semibold text-slate-700">Price (IDR)</label><input name="price" maxlength="80" placeholder="Rp 5.000.000" data-idr-input class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                </div>
                <div><label class="block text-xs font-semibold text-slate-700">Description</label><textarea name="description" rows="3" required maxlength="1500" class="mt-1 w-full rounded-xl border-slate-300 text-sm"></textarea></div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Photo (Camera / Gallery)</label>
                    <input id="add-page-image" type="file" name="image" accept="image/*" class="sr-only">
                    <div class="mt-1.5 grid grid-cols-2 gap-2">
                        <button type="button" data-pick-gallery="add-page-image" class="flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white py-2.5 text-xs font-bold text-slate-700 transition active:scale-95">
                            <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Galeri</span>
                        </button>
                        <button type="button" data-pick-camera="add-page-image" class="flex items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 py-2.5 text-xs font-bold text-blue-800 transition active:scale-95">
                            <svg class="h-4 w-4 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Kamera</span>
                        </button>
                    </div>
                    <p data-file-name="add-page-image" class="mt-1 text-[10px] text-slate-400">Belum ada gambar dipilih</p>
                    <img id="add-page-preview" src="" alt="Preview" class="mt-2 h-24 w-full rounded-xl border border-slate-200 bg-slate-50 object-contain hidden">
                </div>
                <button type="submit" class="w-full rounded-2xl py-3.5 text-sm font-bold text-white shadow-md" style="background:#1d4ed8; color:#ffffff;">Save Item</button>
            </form>

            {{-- Add Alumni Photo --}}
            <form id="form-add-alumni" method="POST" enctype="multipart/form-data" action="{{ route('admin.alumni-gallery.store') }}" class="mt-4 space-y-3" hidden>
                @csrf
                <div><label class="block text-xs font-semibold text-slate-700">NDT Method</label><input name="method" required maxlength="100" placeholder="e.g. UT Level II" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-semibold text-slate-700">Batch</label><input name="batch" required maxlength="100" placeholder="Batch #1" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                    <div><label class="block text-xs font-semibold text-slate-700">Year</label><input type="number" name="year" required min="1900" max="2100" value="{{ date('Y') }}" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-semibold text-slate-700">Period Start</label><input type="date" name="period_start" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                    <div><label class="block text-xs font-semibold text-slate-700">Period End</label><input type="date" name="period_end" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Alumni Photo (Camera / Gallery)</label>
                    <input id="add-al-photo" type="file" name="photo" required accept="image/*" class="sr-only">
                    <div class="mt-1.5 grid grid-cols-2 gap-2">
                        <button type="button" data-pick-gallery="add-al-photo" class="flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white py-2.5 text-xs font-bold text-slate-700 transition active:scale-95">
                            <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Galeri</span>
                        </button>
                        <button type="button" data-pick-camera="add-al-photo" class="flex items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 py-2.5 text-xs font-bold text-blue-800 transition active:scale-95">
                            <svg class="h-4 w-4 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Kamera</span>
                        </button>
                    </div>
                    <p data-file-name="add-al-photo" class="mt-1 text-[10px] text-slate-400">Belum ada foto dipilih</p>
                    <img id="add-al-preview" src="" alt="Preview" class="mt-2 h-24 w-full rounded-xl border border-slate-200 bg-slate-50 object-contain hidden">
                </div>
                <button type="submit" class="w-full rounded-2xl py-3.5 text-sm font-bold text-white shadow-md" style="background:#1d4ed8; color:#ffffff;">Upload Alumni Photo</button>
            </form>

            {{-- Add Equipment Product --}}
            <form id="form-add-eq" method="POST" enctype="multipart/form-data" action="{{ route('equipment-catalog.store') }}" class="mt-4 space-y-3" hidden>
                @csrf
                <input type="hidden" name="return_back" value="1">
                <div><label class="block text-xs font-semibold text-slate-700">Product Name</label><input name="name" required maxlength="160" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-semibold text-slate-700">Type / Model</label><input name="type" required maxlength="120" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                    <div><label class="block text-xs font-semibold text-slate-700">Price (IDR)</label><input name="price" maxlength="80" placeholder="Rp 12.500.000" data-idr-input class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                </div>
                <div><label class="block text-xs font-semibold text-slate-700">Category</label><select name="category" required class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm">@foreach($equipmentCategories as $slug => $cat)<option value="{{ $slug }}">{{ $cat['title'] }}</option>@endforeach</select></div>
                <div><label class="block text-xs font-semibold text-slate-700">Description</label><textarea name="description" rows="3" required maxlength="1000" class="mt-1 w-full rounded-xl border-slate-300 text-sm"></textarea></div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Photo (Camera / Gallery)</label>
                    <input id="add-eq-image" type="file" name="image" accept="image/*" class="sr-only">
                    <div class="mt-1.5 grid grid-cols-2 gap-2">
                        <button type="button" data-pick-gallery="add-eq-image" class="flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white py-2.5 text-xs font-bold text-slate-700 transition active:scale-95">
                            <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Galeri</span>
                        </button>
                        <button type="button" data-pick-camera="add-eq-image" class="flex items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 py-2.5 text-xs font-bold text-blue-800 transition active:scale-95">
                            <svg class="h-4 w-4 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Kamera</span>
                        </button>
                    </div>
                    <p data-file-name="add-eq-image" class="mt-1 text-[10px] text-slate-400">Belum ada gambar dipilih</p>
                    <img id="add-eq-preview" src="" alt="Preview" class="mt-2 h-24 w-full rounded-xl border border-slate-200 bg-slate-50 object-contain hidden">
                </div>
                <button type="submit" class="w-full rounded-2xl py-3.5 text-sm font-bold text-white shadow-md" style="background:#1d4ed8; color:#ffffff;">Save Equipment Product</button>
            </form>
        </div>
    </dialog>

    {{-- BOTTOM SHEET: EDIT ALUMNI --}}
    <dialog id="sheet-edit-alumni" class="bottom-sheet">
        <div class="p-5 pb-8 overflow-y-auto max-h-[88vh]">
            <div class="mx-auto mb-3 h-1.5 w-12 rounded-full bg-slate-200"></div>
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold text-slate-900">Edit Alumni Photo</h2>
                <form method="dialog"><button aria-label="Close" class="rounded-full px-2.5 py-1 text-xl text-slate-500">&times;</button></form>
            </div>
            <form id="m-form-alumni" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf @method('PUT')
                <div class="flex justify-center rounded-2xl border border-slate-200 bg-slate-50 p-2">
                    <img id="m-al-preview" src="" alt="Preview" class="h-36 w-full rounded-xl object-cover">
                </div>
                <div><label class="block text-xs font-semibold text-slate-700">NDT Method</label><input id="m-al-method" name="method" required maxlength="100" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-semibold text-slate-700">Batch</label><input id="m-al-batch" name="batch" required maxlength="100" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                    <div><label class="block text-xs font-semibold text-slate-700">Year</label><input id="m-al-year" type="number" name="year" required min="1900" max="2100" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-semibold text-slate-700">Period Start</label><input id="m-al-start" type="date" name="period_start" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                    <div><label class="block text-xs font-semibold text-slate-700">Period End</label><input id="m-al-end" type="date" name="period_end" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Replace Photo</label>
                    <input id="m-al-photo" type="file" name="photo" accept="image/*" class="sr-only">
                    <div class="mt-1.5 grid grid-cols-2 gap-2">
                        <button type="button" data-pick-gallery="m-al-photo" class="flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white py-2 text-xs font-bold text-slate-700 transition active:scale-95"><span>Galeri</span></button>
                        <button type="button" data-pick-camera="m-al-photo" class="flex items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 py-2 text-xs font-bold text-blue-800 transition active:scale-95"><span>Kamera</span></button>
                    </div>
                    <p data-file-name="m-al-photo" class="mt-1 text-[10px] text-slate-400"></p>
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="button" id="m-btn-delete-alumni" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-700">Delete</button>
                    <button type="submit" class="flex-1 rounded-2xl py-3 text-sm font-bold text-white shadow-md" style="background:#1d4ed8; color:#ffffff;">Save Changes</button>
                </div>
            </form>
            <form id="m-form-delete-alumni" method="POST" class="hidden">@csrf @method('DELETE')</form>
        </div>
    </dialog>

    {{-- BOTTOM SHEET: EDIT EQUIPMENT --}}
    <dialog id="sheet-edit-eq" class="bottom-sheet">
        <div class="p-5 pb-8 overflow-y-auto max-h-[88vh]">
            <div class="mx-auto mb-3 h-1.5 w-12 rounded-full bg-slate-200"></div>
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold text-slate-900">Edit Equipment</h2>
                <form method="dialog"><button aria-label="Close" class="rounded-full px-2.5 py-1 text-xl text-slate-500">&times;</button></form>
            </div>
            <form id="m-form-eq" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf @method('PUT')
                <input type="hidden" name="return_back" value="1">
                <div class="flex justify-center rounded-2xl border border-slate-200 bg-slate-50 p-2">
                    <img id="m-eq-preview" src="" alt="Preview" class="h-32 w-full object-contain hidden">
                </div>
                <div><label class="block text-xs font-semibold text-slate-700">Product Name</label><input id="m-eq-name" name="name" required maxlength="160" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                <div class="grid grid-cols-3 gap-2">
                    <div><label class="block text-xs font-semibold text-slate-700">Type</label><input id="m-eq-type" name="type" required maxlength="120" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                    <div><label class="block text-xs font-semibold text-slate-700">Price (IDR)</label><input id="m-eq-price" name="price" maxlength="80" placeholder="Rp 12.500.000" data-idr-input class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                    <div><label class="block text-xs font-semibold text-slate-700">Stok</label><input id="m-eq-stock" name="stock" type="number" min="0" value="0" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                </div>
                <div><label class="block text-xs font-semibold text-slate-700">Category</label><select id="m-eq-category" name="category" required class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm">@foreach($equipmentCategories as $slug => $cat)<option value="{{ $slug }}">{{ $cat['title'] }}</option>@endforeach</select></div>
                <div><label class="block text-xs font-semibold text-slate-700">Description</label><textarea id="m-eq-description" name="description" rows="3" required maxlength="1000" class="mt-1 w-full rounded-xl border-slate-300 text-sm"></textarea></div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Replace Photo</label>
                    <input id="m-eq-image" type="file" name="image" accept="image/*" class="sr-only">
                    <div class="mt-1.5 grid grid-cols-2 gap-2">
                        <button type="button" data-pick-gallery="m-eq-image" class="flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white py-2 text-xs font-bold text-slate-700 transition active:scale-95"><span>Galeri</span></button>
                        <button type="button" data-pick-camera="m-eq-image" class="flex items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 py-2 text-xs font-bold text-blue-800 transition active:scale-95"><span>Kamera</span></button>
                    </div>
                    <p data-file-name="m-eq-image" class="mt-1 text-[10px] text-slate-400"></p>
                </div>
                <button type="submit" class="w-full rounded-2xl py-3.5 text-sm font-bold text-white shadow-md" style="background:#1d4ed8; color:#ffffff;">Save Changes</button>
            </form>
        </div>
    </dialog>

    {{-- BOTTOM SHEET: EDIT CONSUMABLE --}}
    <dialog id="sheet-edit-cons" class="bottom-sheet">
        <div class="p-5 pb-8 overflow-y-auto max-h-[88vh]">
            <div class="mx-auto mb-3 h-1.5 w-12 rounded-full bg-slate-200"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p id="m-cons-series" class="text-[10px] font-bold uppercase tracking-widest text-red-700"></p>
                    <h2 id="m-cons-name" class="text-lg font-extrabold text-slate-900"></h2>
                </div>
                <form method="dialog"><button aria-label="Close" class="rounded-full px-2.5 py-1 text-xl text-slate-500">&times;</button></form>
            </div>
            <form id="m-form-cons" method="POST" enctype="multipart/form-data" action="{{ route('website-content.update', 'consumables') }}" class="mt-4 space-y-3">
                @csrf @method('PUT')
                <input type="hidden" name="heading" value="{{ $consumablesData['heading'] ?? '' }}">
                <input type="hidden" name="description" value="{{ $consumablesData['description'] ?? '' }}">
                @foreach($consumablesCatalog as $product)
                    <input type="hidden" id="m-cons-desc-hidden-{{ $product['code'] }}" name="products[{{ $product['code'] }}]" value="{{ $consumablesData['products'][$product['code']] ?? $product['description'] }}">
                    <input type="hidden" id="m-cons-price-hidden-{{ $product['code'] }}" name="product_prices[{{ $product['code'] }}]" value="{{ $consumablesData['product_prices'][$product['code']] ?? '' }}">
                    <input type="hidden" id="m-cons-stock-hidden-{{ $product['code'] }}" name="product_stocks[{{ $product['code'] }}]" value="{{ (int) ($consumablesData['product_stocks'][$product['code']] ?? 0) }}">
                @endforeach
                <div class="flex justify-center rounded-2xl border border-slate-200 bg-slate-50 p-2">
                    <img id="m-cons-preview" src="" alt="Preview" class="h-32 w-full object-contain hidden">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-semibold text-slate-700">Price (IDR)</label><input id="m-cons-price" maxlength="80" placeholder="Rp 350.000" data-idr-input class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                    <div><label class="block text-xs font-semibold text-slate-700">Stok</label><input id="m-cons-stock" type="number" min="0" value="0" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                </div>
                <div><label class="block text-xs font-semibold text-slate-700">Description</label><textarea id="m-cons-description" rows="3" required maxlength="1000" class="mt-1 w-full rounded-xl border-slate-300 text-sm"></textarea></div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Replace Photo</label>
                    <input id="m-cons-image" type="file" accept="image/*" class="sr-only">
                    <div class="mt-1.5 grid grid-cols-2 gap-2">
                        <button type="button" data-pick-gallery="m-cons-image" class="flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white py-2 text-xs font-bold text-slate-700 transition active:scale-95"><span>Galeri</span></button>
                        <button type="button" data-pick-camera="m-cons-image" class="flex items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 py-2 text-xs font-bold text-blue-800 transition active:scale-95"><span>Kamera</span></button>
                    </div>
                    <p data-file-name="m-cons-image" class="mt-1 text-[10px] text-slate-400"></p>
                </div>
                <button type="submit" class="w-full rounded-2xl py-3.5 text-sm font-bold text-white shadow-md" style="background:#1d4ed8; color:#ffffff;">Save Changes</button>
            </form>
        </div>
    </dialog>

    {{-- BOTTOM SHEET: SHOPPING CART & REAL-TIME STOCK CHECKOUT --}}
    <dialog id="sheet-cart" class="bottom-sheet">
        <div class="p-5 pb-8 overflow-y-auto max-h-[88vh]">
            <div class="mx-auto mb-3 h-1.5 w-12 rounded-full bg-slate-200"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-red-700">Real-Time Stock Monitor</p>
                    <h2 class="text-lg font-extrabold text-slate-900">Keranjang Belanja</h2>
                </div>
                <form method="dialog"><button aria-label="Close" class="rounded-full px-2.5 py-1 text-xl text-slate-500">&times;</button></form>
            </div>

            <div class="mt-4 space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Nama Customer / Perusahaan <span class="text-red-600">*</span></label>
                    <input id="cart-customer-name" type="text" placeholder="Contoh: PT Maju Jaya / Bpk. Budi" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Catatan (Opsional)</label>
                    <input id="cart-notes" type="text" placeholder="No. PO / Keterangan pengiriman" class="mt-1 w-full rounded-xl border-slate-300 py-2 text-xs">
                </div>

                <div id="cart-items-list" class="space-y-2"></div>

                <div id="cart-summary" hidden class="rounded-2xl bg-slate-50 p-3 ring-1 ring-slate-200">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-600">
                        <span>Total Item</span>
                        <span id="cart-total-items" class="font-extrabold text-slate-900">0</span>
                    </div>
                    <div class="mt-1 flex items-center justify-between text-xs font-semibold text-slate-600">
                        <span>Subtotal</span>
                        <span id="cart-subtotal-amount" class="font-bold text-slate-800">Rp 0</span>
                    </div>
                    <div class="mt-1 flex items-center justify-between text-xs font-semibold text-slate-600">
                        <span>PPN (11%)</span>
                        <span id="cart-ppn-amount" class="font-bold text-slate-800">Rp 0</span>
                    </div>
                    <div class="mt-1.5 flex items-center justify-between border-t border-slate-200 pt-1.5 text-sm font-extrabold text-[#1E324B]">
                        <span>Total (+ PPN 11%)</span>
                        <span id="cart-total-amount" class="text-emerald-700">Rp 0</span>
                    </div>
                    <button type="button" id="btn-cart-checkout" class="mt-3 w-full rounded-2xl bg-[#991B1B] py-3 text-sm font-bold text-white shadow-md transition active:scale-95">
                        Proses &amp; Kurangi Stok
                    </button>
                </div>

                <p id="cart-feedback" hidden class="rounded-xl px-3 py-2 text-xs font-semibold"></p>

                <div class="pt-2 border-t border-slate-200">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Riwayat Keluar Stok Terbaru</h3>
                    <div id="cart-orders-list" class="mt-2 space-y-2">
                        @forelse(array_slice($mobileOrders ?? [], 0, 5) as $ord)
                            <div class="rounded-xl bg-white p-2.5 ring-1 ring-slate-200/80 text-[11px]">
                                <div class="flex items-center justify-between font-bold text-slate-800">
                                    <span>{{ $ord['customer_name'] ?? 'Customer' }}</span>
                                    <span class="text-[10px] font-medium text-slate-400">{{ $ord['created_at'] ?? '' }}</span>
                                </div>
                                <p class="mt-0.5 text-[10px] text-slate-500">
                                    {{ collect($ord['items'] ?? [])->map(fn ($i) => ($i['name'] ?? $i['code']).' x'.$i['qty'])->implode(', ') }}
                                </p>
                            </div>
                        @empty
                            <p class="text-[11px] text-slate-400">Belum ada transaksi keluar stok.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </dialog>

    {{-- BOTTOM SHEET: RIWAYAT TRANSAKSI --}}
    <dialog id="sheet-orders" class="bottom-sheet">
        <div class="p-5 pb-8 overflow-y-auto max-h-[88vh]">
            <div class="mx-auto mb-3 h-1.5 w-12 rounded-full bg-slate-200"></div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-700">Stock &amp; Sales Log</p>
                    <h2 class="text-lg font-extrabold text-slate-900">Riwayat Transaksi</h2>
                </div>
                <form method="dialog"><button aria-label="Close" class="rounded-full px-2.5 py-1 text-xl text-slate-500">&times;</button></form>
            </div>
            <div id="orders-full-list" class="mt-4 space-y-2.5">
                @forelse($mobileOrders ?? [] as $ord)
                    <div class="rounded-2xl bg-[#F9F8F6] p-3 ring-1 ring-slate-200/80">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-extrabold text-[#1E324B]">{{ $ord['customer_name'] ?? 'Customer' }}</span>
                            <span class="text-[10px] font-medium text-slate-400">{{ $ord['created_at'] ?? '' }}</span>
                        </div>
                        <p class="mt-1 text-[11px] text-slate-600">
                            {{ collect($ord['items'] ?? [])->map(fn ($i) => ($i['name'] ?? $i['code']).' x'.$i['qty'])->implode(', ') }}
                        </p>
                        @if(!empty($ord['notes']))
                            <p class="mt-1 text-[10px] italic text-slate-400">{{ $ord['notes'] }}</p>
                        @endif
                        <div class="mt-1.5 flex items-center justify-between text-[10px] font-bold">
                            <span class="text-slate-500">{{ $ord['total_items'] ?? 0 }} item · oleh {{ $ord['created_by'] ?? 'Admin' }}</span>
                            <span class="text-emerald-700">{{ format_idr((string) ($ord['total_amount'] ?? 0)) ?: 'Rp 0' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-xs text-slate-500">Belum ada riwayat transaksi keluar stok.</div>
                @endforelse
            </div>
        </div>
    </dialog>

    {{-- BOTTOM SHEET: EDIT PAGE ITEM --}}
    <dialog id="sheet-edit-item" class="bottom-sheet">
        <div class="p-5 pb-8 overflow-y-auto max-h-[88vh]">
            <div class="mx-auto mb-3 h-1.5 w-12 rounded-full bg-slate-200"></div>
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold text-slate-900">Edit Item</h2>
                <form method="dialog"><button aria-label="Close" class="rounded-full px-2.5 py-1 text-xl text-slate-500">&times;</button></form>
            </div>
            <form id="m-form-item" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf @method('PUT')
                <div class="flex justify-center rounded-2xl border border-slate-200 bg-slate-50 p-2">
                    <img id="m-item-preview" src="" alt="Preview" class="h-32 w-full object-contain hidden">
                </div>
                <div><label class="block text-xs font-semibold text-slate-700">Title</label><input id="m-item-title" name="title" required maxlength="160" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-semibold text-slate-700">Badge</label><input id="m-item-badge" name="badge" maxlength="80" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                    <div><label class="block text-xs font-semibold text-slate-700">Price (IDR)</label><input id="m-item-price" name="price" maxlength="80" placeholder="Rp 5.000.000" data-idr-input class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                </div>
                <div><label class="block text-xs font-semibold text-slate-700">Description</label><textarea id="m-item-description" name="description" rows="3" required maxlength="1500" class="mt-1 w-full rounded-xl border-slate-300 text-sm"></textarea></div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Replace Photo</label>
                    <input id="m-item-image" type="file" name="image" accept="image/*" class="sr-only">
                    <div class="mt-1.5 grid grid-cols-2 gap-2">
                        <button type="button" data-pick-gallery="m-item-image" class="flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white py-2 text-xs font-bold text-slate-700 transition active:scale-95"><span>Galeri</span></button>
                        <button type="button" data-pick-camera="m-item-image" class="flex items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 py-2 text-xs font-bold text-blue-800 transition active:scale-95"><span>Kamera</span></button>
                    </div>
                    <p data-file-name="m-item-image" class="mt-1 text-[10px] text-slate-400"></p>
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="button" id="m-btn-delete-item" class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-700">Delete</button>
                    <button type="submit" class="flex-1 rounded-2xl py-3 text-sm font-bold text-white shadow-md" style="background:#1d4ed8; color:#ffffff;">Save Changes</button>
                </div>
            </form>
            <form id="m-form-delete-item" method="POST" class="hidden">@csrf @method('DELETE')</form>
        </div>
    </dialog>

    <script>
    (() => {
        const tabs = document.querySelectorAll('[data-mobile-tab]');
        const panels = document.querySelectorAll('[data-mobile-panel]');
        const search = document.getElementById('mobile-search');
        const emptySearch = document.getElementById('mobile-empty-search');

        const bottomNavBtns = document.querySelectorAll('[data-bottom-nav]');

        function selectTab(key) {
            sessionStorage.setItem('sqt_mobile_tab', key);
            tabs.forEach((t) => {
                const active = t.dataset.mobileTab === key;
                const box = t.querySelector('[data-tab-box]');
                const label = t.querySelector('[data-tab-label]');
                if (box) {
                    box.className = active
                        ? 'flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1E324B] text-white shadow-md transition-all duration-200'
                        : 'flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EFECE6] text-slate-700 transition-all duration-200';
                }
                if (label) {
                    label.className = active ? 'text-[11px] font-semibold text-[#1E324B]' : 'text-[11px] font-semibold text-slate-500';
                }
            });
            const navOrder = ['home', 'training', 'consumables', 'equipment'];
            const notchTrack = document.getElementById('nav-notch-track');
            const activeIdx = Math.max(0, navOrder.indexOf(key));
            if (notchTrack) {
                notchTrack.style.transform = `translate3d(${activeIdx * 100}%, 0, 0)`;
            }
            bottomNavBtns.forEach((b) => {
                const active = b.dataset.bottomNav === key;
                const circle = b.querySelector('[data-nav-circle]');
                const label = b.querySelector('[data-nav-label]');
                if (circle) {
                    circle.className = active
                        ? 'flex h-11 w-11 items-center justify-center rounded-full -translate-y-3 scale-105 bg-white text-[#1E324B] shadow-[0_8px_20px_rgba(15,23,42,0.16)] ring-1 ring-slate-100'
                        : 'flex h-11 w-11 items-center justify-center rounded-full translate-y-1 scale-95 bg-transparent text-slate-500';
                    circle.classList.remove('nav-icon-active');
                    if (active) {
                        requestAnimationFrame(() => circle.classList.add('nav-icon-active'));
                    }
                }
                if (label) {
                    label.className = active
                        ? 'mt-0.5 text-[10px] transition-colors duration-200 font-bold text-[#1E324B]'
                        : 'mt-0.5 text-[10px] transition-colors duration-200 font-medium text-slate-500';
                }
            });
            const topbarTitle = document.getElementById('topbar-title');
            if (topbarTitle) {
                const topTitles = {
                    home: 'Home',
                    training: 'Training',
                    consumables: 'Consumable',
                    equipment: 'Equipment',
                };
                topbarTitle.textContent = topTitles[key] || 'SaranaLink';
            }
            const floatingAddBtn = document.getElementById('btn-floating-add');
            const floatingAddLabel = document.getElementById('btn-floating-add-label');
            if (floatingAddLabel) {
                const addLabels = {
                    home: '+ Add item',
                    training: '+ Add alumni',
                    consumables: '+ Add catalogue',
                    equipment: '+ Add equipment',
                };
                floatingAddLabel.textContent = addLabels[key] || '+ Add item';
            }
            if (floatingAddBtn) {
                const addColors = {
                    home: '#0f172a',
                    training: '#1D4ED8',
                    consumables: '#991B1B',
                    equipment: '#334155',
                };
                floatingAddBtn.style.backgroundColor = addColors[key] || '#0f172a';
            }
            panels.forEach((p) => {
                const match = p.dataset.mobilePanel === key;
                p.hidden = !match;
                if (match) {
                    p.classList.remove('animate-panel');
                    void p.offsetWidth;
                    p.classList.add('animate-panel');
                    if (key === 'consumables' && typeof renderCoverflow === 'function') {
                        requestAnimationFrame(renderCoverflow);
                    }
                    if (key === 'equipment' && typeof eqCf !== 'undefined' && eqCf) {
                        requestAnimationFrame(eqCf.render);
                    }
                    if (key === 'training' && typeof trCf !== 'undefined' && trCf) {
                        requestAnimationFrame(trCf.render);
                    }
                }
            });
            applySearch();
        }

        function initHeroCarousel(containerId, slideSel, dotSel, activeDotClass, inactiveDotClass) {
            const root = document.getElementById(containerId);
            if (!root) return;
            const slides = [...root.querySelectorAll(slideSel)];
            const dots = [...root.querySelectorAll(dotSel)];
            let idx = 0, timer = null;
            const show = (n) => {
                idx = n;
                slides.forEach((s, i) => { s.hidden = i !== n; });
                dots.forEach((d, i) => {
                    d.className = 'h-1.5 w-1.5 rounded-full transition-colors ' + (i === n ? activeDotClass : inactiveDotClass);
                });
            };
            const start = () => {
                clearInterval(timer);
                if (slides.length > 1) timer = setInterval(() => show((idx + 1) % slides.length), 3000);
            };
            dots.forEach((d, i) => d.addEventListener('click', () => { show(i); start(); }));
            start();
        }
        initHeroCarousel('mobile-cons-hero-carousel', '[data-mobile-hero-slide]', '[data-mobile-hero-dot]', 'bg-red-800', 'bg-red-200');
        initHeroCarousel('mobile-eq-hero-carousel', '[data-eq-hero-slide]', '[data-eq-hero-dot]', 'bg-slate-800', 'bg-slate-300');
        initHeroCarousel('mobile-tr-hero-carousel', '[data-tr-hero-slide]', '[data-tr-hero-dot]', 'bg-blue-700', 'bg-blue-200');

        function createCoverflow(cfg) {
            const viewport = document.getElementById(cfg.viewportId);
            const track = document.getElementById(cfg.trackId);
            const items = [...document.querySelectorAll(cfg.itemSel)];
            const seriesBtns = [...document.querySelectorAll(cfg.seriesBtnSel)];
            const headingEl = document.getElementById(cfg.headingId);
            const seriesEl = document.getElementById(cfg.seriesElId);
            const titleEl = document.getElementById(cfg.titleElId);
            const descEl = document.getElementById(cfg.descElId);
            const priceEl = document.getElementById(cfg.priceElId);
            const counterEl = document.getElementById(cfg.counterId);
            let activeSeries = 'all';
            let idx = 0;

            const getVisible = () => items.filter((el) => el.style.display !== 'none');
            const render = () => {
                if (!viewport || !track) return;
                const visible = getVisible();
                if (!visible.length) return;
                if (idx >= visible.length) idx = 0;
                if (idx < 0) idx = visible.length - 1;
                const vw = viewport.clientWidth || 360;
                const offset = (vw / 2) - (idx * cfg.itemW + cfg.itemW / 2);
                track.style.transform = `translateX(${offset}px)`;
                visible.forEach((el, i) => {
                    const dist = Math.abs(i - idx);
                    el.style.transform = dist === 0 ? 'scale(1.04)' : (dist === 1 ? 'scale(0.82)' : 'scale(0.7)');
                    el.style.opacity = dist === 0 ? '1' : (dist === 1 ? '0.45' : '0.2');
                    el.style.zIndex = dist === 0 ? '20' : (dist === 1 ? '10' : '5');
                });
                const cur = visible[idx];
                if (cur) {
                    if (seriesEl) seriesEl.textContent = cur.dataset.seriesLabel || '';
                    if (titleEl) titleEl.textContent = cur.dataset.name || cur.dataset.method || '';
                    if (descEl) descEl.textContent = cur.dataset.description || '';
                    if (priceEl) {
                        if (cur.dataset.price) { priceEl.textContent = cur.dataset.price; priceEl.hidden = false; }
                        else { priceEl.hidden = true; }
                    }
                    if (counterEl) counterEl.textContent = `${idx + 1} / ${visible.length}`;
                }
            };
            const selectSeries = (series) => {
                activeSeries = (series === activeSeries && series !== 'all') ? 'all' : series;
                seriesBtns.forEach((btn) => {
                    const on = btn.dataset[cfg.seriesDataKey] === activeSeries;
                    btn.className = on
                        ? (cfg.activePillClass || 'shrink-0 rounded-full bg-slate-700 px-3.5 py-1.5 text-[11px] font-bold text-white shadow-sm transition-all duration-200 active:scale-95')
                        : (cfg.idlePillClass || 'shrink-0 rounded-full bg-white/80 px-3.5 py-1.5 text-[11px] font-semibold text-slate-700 ring-1 ring-slate-300/70 backdrop-blur-md transition-all duration-200 hover:bg-white active:scale-95');
                });
                if (headingEl) headingEl.textContent = cfg.labels[activeSeries] || cfg.labels.all;
                items.forEach((el) => {
                    const hasStockFilter = cfg.seriesDataKey === 'eqSeries';
                    const stockVal = parseInt(el.dataset.stock || '0', 10);
                    let show = (activeSeries === 'all' || el.dataset.series === activeSeries);
                    if (hasStockFilter) {
                        show = activeSeries === 'out-of-stock'
                            ? stockVal <= 0
                            : (stockVal > 0 && (activeSeries === 'all' || el.dataset.series === activeSeries));
                    }
                    el.style.display = show ? '' : 'none';
                });
                idx = 0;
                render();
            };

            seriesBtns.forEach((b) => b.addEventListener('click', () => selectSeries(b.dataset[cfg.seriesDataKey])));
            document.getElementById(cfg.viewAllId)?.addEventListener('click', () => selectSeries('all'));
            document.getElementById(cfg.prevId)?.addEventListener('click', () => {
                const v = getVisible(); if (!v.length) return;
                idx = (idx - 1 + v.length) % v.length; render();
            });
            document.getElementById(cfg.nextId)?.addEventListener('click', () => {
                const v = getVisible(); if (!v.length) return;
                idx = (idx + 1) % v.length; render();
            });
            document.getElementById(cfg.metaId)?.addEventListener('click', () => {
                const cur = getVisible()[idx];
                if (cur) openMobileCardModal(cur);
            });
            if (viewport) {
                let tx = 0;
                viewport.addEventListener('touchstart', (e) => { tx = e.touches[0].clientX; }, { passive: true });
                viewport.addEventListener('touchend', (e) => {
                    const dx = e.changedTouches[0].clientX - tx;
                    const v = getVisible();
                    if (!v.length || Math.abs(dx) < 30) return;
                    idx = dx < 0 ? (idx + 1) % v.length : (idx - 1 + v.length) % v.length;
                    render();
                }, { passive: true });
                window.addEventListener('resize', render);
            }
            items.forEach((card) => {
                card.addEventListener('click', () => {
                    const v = getVisible();
                    const ci = v.indexOf(card);
                    if (ci !== -1 && ci !== idx) { idx = ci; render(); return; }
                    openMobileCardModal(card);
                });
            });
            return { render, selectSeries };
        }

        const eqCf = createCoverflow({
            viewportId: 'eq-cf-viewport', trackId: 'eq-cf-track', itemSel: '[data-eq-cf-item]', itemW: 228,
            seriesBtnSel: '[data-eq-series]', seriesDataKey: 'eqSeries', headingId: 'eq-active-heading',
            viewAllId: 'btn-eq-view-all', prevId: 'eq-cf-prev', nextId: 'eq-cf-next', metaId: 'eq-cf-meta',
            seriesElId: 'eq-cf-series', titleElId: 'eq-cf-title', descElId: 'eq-cf-desc', priceElId: 'eq-cf-price',
            counterId: 'eq-cf-counter', iconBgClass: 'bg-slate-100 text-slate-700',
            labels: { all: 'All Equipment', ultrasonic: 'Ultrasonic Testing', 'magnetic-particle': 'Magnetic Particle', 'liquid-penetrant': 'Liquid Penetrant', 'out-of-stock': 'Out of Stock' },
        });
        eqCf.selectSeries('all');
        const trCf = createCoverflow({
            viewportId: 'tr-cf-viewport', trackId: 'tr-cf-track', itemSel: '[data-tr-cf-item]', itemW: 228,
            seriesBtnSel: '[data-tr-series]', seriesDataKey: 'trSeries', headingId: 'tr-active-heading',
            viewAllId: 'btn-tr-view-all', prevId: 'tr-cf-prev', nextId: 'tr-cf-next', metaId: 'tr-cf-meta',
            seriesElId: 'tr-cf-series', titleElId: 'tr-cf-title', descElId: 'tr-cf-desc', priceElId: 'tr-cf-price',
            counterId: 'tr-cf-counter', iconBgClass: 'bg-blue-50 text-blue-700',
            activePillClass: 'shrink-0 rounded-full bg-blue-700 px-3.5 py-1.5 text-[11px] font-bold text-white shadow-sm transition-all duration-200 active:scale-95',
            idlePillClass: 'shrink-0 rounded-full bg-white/85 px-3.5 py-1.5 text-[11px] font-semibold text-slate-700 ring-1 ring-blue-200/70 backdrop-blur-md transition-all duration-200 hover:bg-white active:scale-95',
            labels: { all: 'Alumni Gallery', ut: 'UT Alumni', 'pt-mt': 'MT & PT Alumni', utg: 'UTG (UT Thickness) Alumni' },
        });

        document.getElementById('btn-floating-add')?.addEventListener('click', () => {
            const cur = sessionStorage.getItem('sqt_mobile_tab') || 'home';
            if (typeof setAddMode === 'function') {
                if (cur === 'training') {
                    setAddMode('alumni');
                } else if (cur === 'consumables') {
                    setAddMode('page');
                    if (addPageSection) {
                        addPageSection.value = 'consumables';
                        addPageSection.dispatchEvent(new Event('change'));
                    }
                } else if (cur === 'equipment') {
                    setAddMode('equipment');
                } else {
                    setAddMode('page');
                }
            }
            document.getElementById('sheet-add')?.showModal();
        });

        let activeConsSeries = 'all';
        const consSeriesBtns = document.querySelectorAll('[data-cons-series]');
        const consHeading = document.getElementById('cons-active-heading');
        const consLabels = { 'all': 'All Consumables', 'premium-series': 'Premium Series', 'smartchoice': 'SmartChoice', 'high-temperature': 'High Temp', 'out-of-stock': 'Out of Stock' };

        function selectConsSeries(series) {
            activeConsSeries = (series === activeConsSeries && series !== 'all') ? 'all' : series;
            consSeriesBtns.forEach((btn) => {
                const active = btn.dataset.consSeries === activeConsSeries;
                btn.className = active
                    ? 'shrink-0 rounded-full bg-[#991B1B] px-3.5 py-1.5 text-[11px] font-bold text-white shadow-sm transition-all duration-200 active:scale-95'
                    : 'shrink-0 rounded-full bg-white/80 px-3.5 py-1.5 text-[11px] font-semibold text-slate-700 ring-1 ring-red-200/70 backdrop-blur-md transition-all duration-200 hover:bg-white active:scale-95';
            });
            if (consHeading) consHeading.textContent = consLabels[activeConsSeries] || 'All Consumables';
            applySearch();
        }
        consSeriesBtns.forEach((btn) => btn.addEventListener('click', () => selectConsSeries(btn.dataset.consSeries)));
        document.getElementById('btn-cons-view-all')?.addEventListener('click', () => selectConsSeries('all'));

        // Lookbook Coverflow Slider for Consumables
        const cfViewport = document.getElementById('cons-cf-viewport');
        const cfTrack = document.getElementById('cons-cf-track');
        const cfItems = [...document.querySelectorAll('[data-cf-item]')];
        const cfSeriesEl = document.getElementById('cons-cf-series');
        const cfTitleEl = document.getElementById('cons-cf-title');
        const cfDescEl = document.getElementById('cons-cf-desc');
        const cfPriceEl = document.getElementById('cons-cf-price');
        const cfCounterEl = document.getElementById('cons-cf-counter');
        let cfIndex = 0;

        function getVisibleCfItems() {
            return cfItems.filter((el) => el.style.display !== 'none');
        }

        function renderCoverflow() {
            if (!cfViewport || !cfTrack) return;
            const visible = getVisibleCfItems();
            if (!visible.length) return;
            if (cfIndex >= visible.length) cfIndex = 0;
            if (cfIndex < 0) cfIndex = visible.length - 1;

            const itemW = 228;
            const vw = cfViewport.clientWidth || 360;
            const offset = (vw / 2) - (cfIndex * itemW + itemW / 2);
            cfTrack.style.transform = `translateX(${offset}px)`;

            visible.forEach((el, i) => {
                const dist = Math.abs(i - cfIndex);
                if (dist === 0) {
                    el.style.transform = 'scale(1.04)';
                    el.style.opacity = '1';
                    el.style.zIndex = '20';
                } else if (dist === 1) {
                    el.style.transform = 'scale(0.82)';
                    el.style.opacity = '0.45';
                    el.style.zIndex = '10';
                } else {
                    el.style.transform = 'scale(0.7)';
                    el.style.opacity = '0.2';
                    el.style.zIndex = '5';
                }
            });

            const activeEl = visible[cfIndex];
            if (activeEl) {
                if (cfSeriesEl) cfSeriesEl.textContent = activeEl.dataset.seriesLabel || 'MR Chemie';
                if (cfTitleEl) cfTitleEl.textContent = activeEl.dataset.name || activeEl.dataset.code;
                if (cfDescEl) cfDescEl.textContent = activeEl.dataset.description || '';
                if (cfPriceEl) {
                    if (activeEl.dataset.price) {
                        cfPriceEl.textContent = activeEl.dataset.price;
                        cfPriceEl.hidden = false;
                    } else {
                        cfPriceEl.hidden = true;
                    }
                }
                if (cfCounterEl) cfCounterEl.textContent = `${cfIndex + 1} / ${visible.length}`;
            }
        }

        document.getElementById('cons-cf-prev')?.addEventListener('click', () => {
            const visible = getVisibleCfItems();
            if (!visible.length) return;
            cfIndex = (cfIndex - 1 + visible.length) % visible.length;
            renderCoverflow();
        });
        document.getElementById('cons-cf-next')?.addEventListener('click', () => {
            const visible = getVisibleCfItems();
            if (!visible.length) return;
            cfIndex = (cfIndex + 1) % visible.length;
            renderCoverflow();
        });
        document.getElementById('cons-cf-meta')?.addEventListener('click', () => {
            const activeEl = getVisibleCfItems()[cfIndex];
            if (activeEl) openMobileCardModal(activeEl);
        });
        if (cfViewport) {
            let touchStartX = 0;
            cfViewport.addEventListener('touchstart', (e) => { touchStartX = e.touches[0].clientX; }, { passive: true });
            cfViewport.addEventListener('touchend', (e) => {
                const dx = e.changedTouches[0].clientX - touchStartX;
                const visible = getVisibleCfItems();
                if (!visible.length || Math.abs(dx) < 30) return;
                cfIndex = dx < 0 ? (cfIndex + 1) % visible.length : (cfIndex - 1 + visible.length) % visible.length;
                renderCoverflow();
            }, { passive: true });
            window.addEventListener('resize', renderCoverflow);
        }

        function applySearch() {
            const q = (search?.value || '').trim().toLowerCase();
            const activePanel = [...panels].find((p) => !p.hidden);
            if (!activePanel) return;
            if (activePanel.dataset.mobilePanel === 'home') {
                emptySearch.hidden = true;
                return;
            }
            const isCons = activePanel.dataset.mobilePanel === 'consumables';
            let visibleCount = 0;
            activePanel.querySelectorAll('[data-mobile-card]').forEach((card) => {
                const matchSearch = !q || card.dataset.search.includes(q);
                let matchSeries = true;
                if (isCons) {
                    const stockVal = parseInt(card.dataset.stock || '0', 10);
                    matchSeries = activeConsSeries === 'out-of-stock'
                        ? stockVal <= 0
                        : (stockVal > 0 && (activeConsSeries === 'all' || card.dataset.series === activeConsSeries));
                }
                const show = matchSearch && matchSeries;
                card.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });
            if (isCons) {
                cfIndex = 0;
                renderCoverflow();
            }
            emptySearch.hidden = !((q || (isCons && activeConsSeries !== 'all')) && visibleCount === 0);
        }

        const savedTab = sessionStorage.getItem('sqt_mobile_tab') || 'home';
        selectTab(['home', 'training', 'consumables', 'equipment'].includes(savedTab) ? savedTab : 'home');
        tabs.forEach((t) => t.addEventListener('click', () => selectTab(t.dataset.mobileTab)));
        bottomNavBtns.forEach((b) => b.addEventListener('click', () => selectTab(b.dataset.bottomNav)));

        document.getElementById('btn-topbar-back')?.addEventListener('click', () => {
            const cur = sessionStorage.getItem('sqt_mobile_tab') || 'home';
            if (cur !== 'home') {
                selectTab('home');
            } else {
                window.location.href = '{{ url("/admin") }}';
            }
        });
        const topbarSearchWrap = document.getElementById('topbar-search-wrap');
        document.getElementById('btn-topbar-search')?.addEventListener('click', () => {
            if (!topbarSearchWrap) return;
            topbarSearchWrap.hidden = !topbarSearchWrap.hidden;
            if (!topbarSearchWrap.hidden) {
                search?.focus();
            } else if (search && search.value) {
                search.value = '';
                applySearch();
            }
        });
        document.getElementById('btn-topbar-filter')?.addEventListener('click', () => {
            const cur = sessionStorage.getItem('sqt_mobile_tab') || 'home';
            if (cur === 'consumables') {
                selectConsSeries('all');
            } else if (cur === 'equipment') {
                document.getElementById('btn-eq-view-all')?.click();
            } else if (topbarSearchWrap) {
                topbarSearchWrap.hidden = !topbarSearchWrap.hidden;
            }
        });
        document.querySelectorAll('[data-home-jump]').forEach((btn) => {
            btn.addEventListener('click', () => selectTab(btn.dataset.homeJump));
        });
        search?.addEventListener('input', applySearch);
        document.getElementById('btn-clear-search')?.addEventListener('click', () => {
            search.value = '';
            applySearch();
            search.focus();
        });

        function formatIdr(value) {
            const digits = String(value || '').replace(/\D/g, '');
            if (!digits) return '';
            return 'Rp ' + Number(digits).toLocaleString('id-ID');
        }
        document.querySelectorAll('[data-idr-input]').forEach((input) => {
            input.addEventListener('input', () => { input.value = formatIdr(input.value); });
            input.addEventListener('blur', () => { input.value = formatIdr(input.value); });
        });

        function bindPreview(input, img) {
            if (!input || !img) return;
            input.addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (ev) => { img.src = ev.target.result; img.classList.remove('hidden'); };
                reader.readAsDataURL(file);
            });
        }

        // Add Sheet
        const sheetAdd = document.getElementById('sheet-add');
        const formAddPage = document.getElementById('form-add-page');
        const formAddAlumni = document.getElementById('form-add-alumni');
        const formAddEq = document.getElementById('form-add-eq');
        const addPageSection = document.getElementById('add-page-section');
        const addModes = document.querySelectorAll('[data-add-mode]');

        function setAddMode(mode) {
            addModes.forEach((b) => {
                const active = b.dataset.addMode === mode;
                b.className = active ? 'rounded-xl bg-white py-2 text-xs font-bold text-slate-900 shadow-sm transition' : 'rounded-xl py-2 text-xs font-semibold text-slate-600 transition';
            });
            formAddPage.hidden = mode !== 'page';
            formAddAlumni.hidden = mode !== 'alumni';
            formAddEq.hidden = mode !== 'equipment';
        }
        addModes.forEach((b) => b.addEventListener('click', () => setAddMode(b.dataset.addMode)));
        addPageSection.addEventListener('change', () => {
            formAddPage.action = `/admin/website/${addPageSection.value}/items`;
        });
        [document.getElementById('btn-open-add-top'), document.getElementById('btn-home-add')].filter(Boolean).forEach((btn) => {
            btn.addEventListener('click', () => {
                const cur = sessionStorage.getItem('sqt_mobile_tab') || 'consumables';
                if (cur === 'training') {
                    setAddMode('alumni');
                } else {
                    setAddMode('equipment');
                }
                sheetAdd.showModal();
            });
        });

        // Edit Modals
        const sheetAlumni = document.getElementById('sheet-edit-alumni');
        const mAlPreview = document.getElementById('m-al-preview');
        bindPreview(document.getElementById('m-al-photo'), mAlPreview);

        const sheetEq = document.getElementById('sheet-edit-eq');
        const mEqPreview = document.getElementById('m-eq-preview');
        bindPreview(document.getElementById('m-eq-image'), mEqPreview);

        const sheetCons = document.getElementById('sheet-edit-cons');
        const mConsPreview = document.getElementById('m-cons-preview');
        const mConsFile = document.getElementById('m-cons-image');
        bindPreview(mConsFile, mConsPreview);
        let activeConsCode = null;

        const sheetItem = document.getElementById('sheet-edit-item');
        const mItemPreview = document.getElementById('m-item-preview');
        bindPreview(document.getElementById('m-item-image'), mItemPreview);

        bindPreview(document.getElementById('add-page-image'), document.getElementById('add-page-preview'));
        bindPreview(document.getElementById('add-al-photo'), document.getElementById('add-al-preview'));
        bindPreview(document.getElementById('add-eq-image'), document.getElementById('add-eq-preview'));

        document.querySelectorAll('[data-pick-gallery]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const inp = document.getElementById(btn.dataset.pickGallery);
                if (!inp) return;
                inp.removeAttribute('capture');
                inp.click();
            });
        });
        document.querySelectorAll('[data-pick-camera]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const inp = document.getElementById(btn.dataset.pickCamera);
                if (!inp) return;
                inp.setAttribute('capture', 'environment');
                inp.click();
            });
        });
        document.querySelectorAll('[data-file-name]').forEach((labelEl) => {
            const inp = document.getElementById(labelEl.dataset.fileName);
            inp?.addEventListener('change', () => {
                const f = inp.files && inp.files[0];
                if (f) {
                    labelEl.textContent = '✓ ' + f.name;
                    labelEl.className = 'mt-1 text-[10px] font-semibold text-emerald-700';
                }
            });
        });

        function openMobileCardModal(card) {
                const kind = card.dataset.kind;
                if (kind === 'alumni') {
                    document.getElementById('m-form-alumni').action = card.dataset.updateAction;
                    document.getElementById('m-form-delete-alumni').action = card.dataset.deleteAction;
                    document.getElementById('m-al-method').value = card.dataset.method || '';
                    document.getElementById('m-al-batch').value = card.dataset.batch || '';
                    document.getElementById('m-al-year').value = card.dataset.year || '';
                    document.getElementById('m-al-start').value = card.dataset.periodStart || '';
                    document.getElementById('m-al-end').value = card.dataset.periodEnd || '';
                    document.getElementById('m-al-photo').value = '';
                    mAlPreview.src = card.dataset.image || '';
                    sheetAlumni.showModal();
                } else if (kind === 'equipment') {
                    document.getElementById('m-form-eq').action = card.dataset.action;
                    document.getElementById('m-eq-name').value = card.dataset.name || '';
                    document.getElementById('m-eq-type').value = card.dataset.type || '';
                    document.getElementById('m-eq-price').value = card.dataset.price || '';
                    document.getElementById('m-eq-stock').value = card.dataset.stock || '0';
                    document.getElementById('m-eq-category').value = card.dataset.category || '';
                    document.getElementById('m-eq-description').value = card.dataset.description || '';
                    document.getElementById('m-eq-image').value = '';
                    if (card.dataset.image) { mEqPreview.src = card.dataset.image; mEqPreview.classList.remove('hidden'); }
                    else { mEqPreview.classList.add('hidden'); }
                    sheetEq.showModal();
                } else if (kind === 'consumable') {
                    activeConsCode = card.dataset.code;
                    document.getElementById('m-cons-series').textContent = card.dataset.seriesLabel || card.dataset.series || '';
                    document.getElementById('m-cons-name').textContent = card.dataset.name || '';
                    document.getElementById('m-cons-price').value = card.dataset.price || '';
                    document.getElementById('m-cons-stock').value = card.dataset.stock || '0';
                    document.getElementById('m-cons-description').value = card.dataset.description || '';
                    mConsFile.value = '';
                    mConsFile.name = `product_images[${activeConsCode}]`;
                    if (card.dataset.image) { mConsPreview.src = card.dataset.image; mConsPreview.classList.remove('hidden'); }
                    else { mConsPreview.classList.add('hidden'); }
                    sheetCons.showModal();
                } else {
                    document.getElementById('m-form-item').action = card.dataset.updateAction;
                    document.getElementById('m-form-delete-item').action = card.dataset.deleteAction;
                    document.getElementById('m-item-title').value = card.dataset.title || '';
                    document.getElementById('m-item-badge').value = card.dataset.badge || '';
                    document.getElementById('m-item-price').value = card.dataset.price || '';
                    document.getElementById('m-item-description').value = card.dataset.description || '';
                    document.getElementById('m-item-image').value = '';
                    if (card.dataset.image) { mItemPreview.src = card.dataset.image; mItemPreview.classList.remove('hidden'); }
                    else { mItemPreview.classList.add('hidden'); }
                    sheetItem.showModal();
                }
        }

        document.querySelectorAll('[data-mobile-card]:not([data-eq-cf-item]):not([data-tr-cf-item])').forEach((card) => {
            card.addEventListener('click', () => {
                if (card.hasAttribute('data-cf-item')) {
                    const visible = getVisibleCfItems();
                    const idx = visible.indexOf(card);
                    if (idx !== -1 && idx !== cfIndex) {
                        cfIndex = idx;
                        renderCoverflow();
                        return;
                    }
                }
                openMobileCardModal(card);
            });
        });

        document.getElementById('m-form-cons').addEventListener('submit', () => {
            if (!activeConsCode) return;
            const d = document.getElementById('m-cons-desc-hidden-' + activeConsCode);
            const p = document.getElementById('m-cons-price-hidden-' + activeConsCode);
            const s = document.getElementById('m-cons-stock-hidden-' + activeConsCode);
            if (d) d.value = document.getElementById('m-cons-description').value;
            if (p) p.value = document.getElementById('m-cons-price').value;
            if (s) s.value = document.getElementById('m-cons-stock').value || '0';
        });

        // Real-Time Stock & Shopping Cart
        const cart = [];
        const sheetCart = document.getElementById('sheet-cart');
        const cartBadge = document.getElementById('cart-badge-count');
        const cartListEl = document.getElementById('cart-items-list');
        const cartSummaryEl = document.getElementById('cart-summary');
        const cartTotalItemsEl = document.getElementById('cart-total-items');
        const cartSubtotalAmountEl = document.getElementById('cart-subtotal-amount');
        const cartPpnAmountEl = document.getElementById('cart-ppn-amount');
        const cartTotalAmountEl = document.getElementById('cart-total-amount');
        const cartFeedbackEl = document.getElementById('cart-feedback');
        const cartOrdersListEl = document.getElementById('cart-orders-list');

        function parsePriceInt(str) {
            const digits = String(str || '').replace(/\D+/g, '');
            return digits ? parseInt(digits, 10) : 0;
        }
        function formatIdrInt(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }
        function updateCardStockUI(card, newStock) {
            card.dataset.stock = String(newStock);
            const badge = card.querySelector('[data-stock-badge]');
            const btn = card.querySelector('[data-add-to-cart]');
            if (badge) {
                badge.textContent = newStock > 0 ? `Stok: ${newStock}` : 'Habis';
                badge.className = 'absolute right-1.5 top-1.5 rounded-full px-2 py-0.5 text-[9px] font-bold ring-1 ' + (newStock > 0 ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-rose-50 text-rose-700 ring-rose-200');
            }
            if (btn) {
                btn.disabled = newStock <= 0;
                btn.textContent = newStock > 0 ? '+ Keranjang' : 'Stok Habis';
                const activeBg = card.dataset.kind === 'equipment' ? 'bg-slate-700 text-white shadow-sm hover:bg-slate-800' : 'bg-[#991B1B] text-white shadow-sm hover:bg-red-800';
                btn.className = 'mt-1.5 w-full rounded-xl py-1.5 text-[10px] font-bold transition active:scale-95 ' + (newStock > 0 ? activeBg : 'bg-slate-200 text-slate-400 cursor-not-allowed');
            }
        }
        function renderCart() {
            const totalQty = cart.reduce((sum, i) => sum + i.qty, 0);
            if (cartBadge) {
                cartBadge.textContent = String(totalQty);
                cartBadge.hidden = totalQty === 0;
            }
            if (!cartListEl) return;
            if (!cart.length) {
                cartListEl.innerHTML = '<div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4 text-center text-xs text-slate-500">Keranjang masih kosong. Klik <strong>+ Keranjang</strong> pada kartu produk.</div>';
                if (cartSummaryEl) cartSummaryEl.hidden = true;
                return;
            }
            let totalAmount = 0;
            cartListEl.innerHTML = cart.map((item, idx) => {
                const sub = item.unitPrice * item.qty;
                totalAmount += sub;
                return `<div class="flex items-center justify-between gap-2 rounded-2xl bg-white p-2.5 ring-1 ring-slate-200">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-extrabold text-slate-900">${item.name}</p>
                        <p class="text-[10px] text-slate-500">${item.unitPrice ? formatIdrInt(item.unitPrice) : 'Harga belum diatur'} · Stok: ${item.maxStock}</p>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" data-cart-dec="${idx}" class="flex h-6 w-6 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-700">-</button>
                        <span class="w-5 text-center text-xs font-extrabold text-slate-900">${item.qty}</span>
                        <button type="button" data-cart-inc="${idx}" class="flex h-6 w-6 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-700">+</button>
                    </div>
                </div>`;
            }).join('');
            const ppnAmount = Math.round(totalAmount * 0.11);
            const grandTotal = totalAmount + ppnAmount;
            if (cartTotalItemsEl) cartTotalItemsEl.textContent = String(totalQty);
            if (cartSubtotalAmountEl) cartSubtotalAmountEl.textContent = formatIdrInt(totalAmount);
            if (cartPpnAmountEl) cartPpnAmountEl.textContent = formatIdrInt(ppnAmount);
            if (cartTotalAmountEl) cartTotalAmountEl.textContent = formatIdrInt(grandTotal);
            if (cartSummaryEl) cartSummaryEl.hidden = false;

            cartListEl.querySelectorAll('[data-cart-dec]').forEach((b) => b.addEventListener('click', () => {
                const i = Number(b.dataset.cartDec);
                if (cart[i].qty > 1) cart[i].qty--;
                else cart.splice(i, 1);
                renderCart();
            }));
            cartListEl.querySelectorAll('[data-cart-inc]').forEach((b) => b.addEventListener('click', () => {
                const i = Number(b.dataset.cartInc);
                if (cart[i].qty < cart[i].maxStock) cart[i].qty++;
                renderCart();
            }));
        }

        document.querySelectorAll('[data-add-to-cart]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const card = btn.closest('[data-mobile-card]');
                if (!card) return;
                const stock = parseInt(card.dataset.stock || '0', 10);
                if (stock <= 0) return;
                const kind = card.dataset.kind;
                const code = card.dataset.code;
                const existing = cart.find((i) => i.kind === kind && i.code === code);
                if (existing) {
                    if (existing.qty >= stock) {
                        btn.textContent = 'Maks Stok!';
                        setTimeout(() => { btn.textContent = '+ Keranjang'; }, 900);
                        return;
                    }
                    existing.qty++;
                } else {
                    cart.push({
                        kind,
                        code,
                        name: card.dataset.name || code,
                        unitPrice: parsePriceInt(card.dataset.price),
                        maxStock: stock,
                        qty: 1,
                    });
                }
                renderCart();
                btn.textContent = '✓ Ditambah';
                setTimeout(() => { btn.textContent = '+ Keranjang'; }, 700);
            });
        });

        const sheetOrders = document.getElementById('sheet-orders');
        const ordersFullListEl = document.getElementById('orders-full-list');
        function renderOrdersFull(orders) {
            if (!ordersFullListEl) return;
            if (!orders || !orders.length) {
                ordersFullListEl.innerHTML = '<div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-xs text-slate-500">Belum ada riwayat transaksi keluar stok.</div>';
                return;
            }
            ordersFullListEl.innerHTML = orders.map((ord) => `<div class="rounded-2xl bg-[#F9F8F6] p-3 ring-1 ring-slate-200/80"><div class="flex items-center justify-between gap-2"><span class="text-xs font-extrabold text-[#1E324B]">${ord.customer_name || 'Customer'}</span><span class="text-[10px] font-medium text-slate-400">${ord.created_at || ''}</span></div><p class="mt-1 text-[11px] text-slate-600">${(ord.items || []).map((it) => `${it.name || it.code} x${it.qty}`).join(', ')}</p>${ord.notes ? `<p class="mt-1 text-[10px] italic text-slate-400">${ord.notes}</p>` : ''}<div class="mt-1.5 flex items-center justify-between text-[10px] font-bold"><span class="text-slate-500">${ord.total_items || 0} item · oleh ${ord.created_by || 'Admin'}</span><span class="text-emerald-700">${formatIdrInt(ord.total_amount || 0)}</span></div></div>`).join('');
        }
        document.getElementById('btn-home-orders')?.addEventListener('click', async () => {
            sheetOrders?.showModal();
            try {
                const res = await fetch('{{ route("mobile-catalog.stocks") }}', { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const json = await res.json();
                    if (Array.isArray(json.orders)) renderOrdersFull(json.orders);
                }
            } catch (_) {}
        });

        document.getElementById('btn-topbar-cart')?.addEventListener('click', () => {
            if (cartFeedbackEl) cartFeedbackEl.hidden = true;
            renderCart();
            sheetCart?.showModal();
        });

        document.getElementById('btn-cart-checkout')?.addEventListener('click', async () => {
            const customerName = document.getElementById('cart-customer-name')?.value.trim() || '';
            const notes = document.getElementById('cart-notes')?.value.trim() || '';
            if (!customerName) {
                if (cartFeedbackEl) {
                    cartFeedbackEl.textContent = 'Masukkan nama customer terlebih dahulu.';
                    cartFeedbackEl.className = 'rounded-xl bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700';
                    cartFeedbackEl.hidden = false;
                }
                return;
            }
            if (!cart.length) return;
            const btn = document.getElementById('btn-cart-checkout');
            btn.disabled = true;
            btn.textContent = 'Memproses...';
            try {
                const res = await fetch('{{ route("mobile-catalog.checkout") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        customer_name: customerName,
                        notes,
                        items: cart.map((i) => ({ kind: i.kind, code: i.code, qty: i.qty })),
                    }),
                });
                const json = await res.json();
                if (!res.ok) {
                    throw new Error(json.message || 'Gagal memproses transaksi.');
                }
                Object.entries(json.updated_stocks || {}).forEach(([k, val]) => {
                    const [kind, ...rest] = k.split(':');
                    const code = rest.join(':');
                    document.querySelectorAll(`[data-mobile-card][data-kind="${kind}"][data-code="${CSS.escape(code)}"]`).forEach((c) => updateCardStockUI(c, val));
                });
                if (cartOrdersListEl && Array.isArray(json.orders)) {
                    cartOrdersListEl.innerHTML = json.orders.slice(0, 5).map((ord) => `<div class="rounded-xl bg-white p-2.5 ring-1 ring-slate-200/80 text-[11px]"><div class="flex items-center justify-between font-bold text-slate-800"><span>${ord.customer_name}</span><span class="text-[10px] font-medium text-slate-400">${ord.created_at}</span></div><p class="mt-0.5 text-[10px] text-slate-500">${(ord.items || []).map((it) => `${it.name} x${it.qty}`).join(', ')}</p></div>`).join('');
                }
                cart.length = 0;
                document.getElementById('cart-customer-name').value = '';
                document.getElementById('cart-notes').value = '';
                renderCart();
                if (cartFeedbackEl) {
                    cartFeedbackEl.textContent = `Berhasil! Stok untuk ${json.order?.customer_name || customerName} telah diperbarui real-time.`;
                    cartFeedbackEl.className = 'rounded-xl bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700';
                    cartFeedbackEl.hidden = false;
                }
            } catch (err) {
                if (cartFeedbackEl) {
                    cartFeedbackEl.textContent = err.message;
                    cartFeedbackEl.className = 'rounded-xl bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700';
                    cartFeedbackEl.hidden = false;
                }
            } finally {
                btn.disabled = false;
                btn.textContent = 'Proses & Kurangi Stok';
            }
        });

        setInterval(async () => {
            if (document.hidden) return;
            try {
                const res = await fetch('{{ route("mobile-catalog.stocks") }}', { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const json = await res.json();
                Object.entries(json.stocks || {}).forEach(([k, val]) => {
                    const [kind, ...rest] = k.split(':');
                    const code = rest.join(':');
                    document.querySelectorAll(`[data-mobile-card][data-kind="${kind}"][data-code="${CSS.escape(code)}"]`).forEach((c) => updateCardStockUI(c, val));
                });
            } catch (_) {}
        }, 15000);

        document.getElementById('m-btn-delete-item').addEventListener('click', () => {
            if (confirm('Delete this item?')) document.getElementById('m-form-delete-item').submit();
        });
        document.getElementById('m-btn-delete-alumni').addEventListener('click', () => {
            if (confirm('Delete this alumni photo?')) document.getElementById('m-form-delete-alumni').submit();
        });
    })();
    </script>
</body>
</html>
