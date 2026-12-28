<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SQT Catalog">
    <title>Mobile Catalog App | PT Sarana Quality Teknik</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sqt.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-sqt.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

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
    <div class="relative mx-auto min-h-screen max-w-md bg-[#F9F8F6] pb-28 shadow-2xl sm:my-4 sm:min-h-[calc(100vh-2rem)] sm:overflow-hidden sm:rounded-[2.25rem] sm:border sm:border-slate-200/80">
        {{-- UrbanFit-Style Clean Light Sticky Header --}}
        <header id="mobile-top-bar" class="sticky top-0 z-30 bg-[#F9F8F6]/90 px-4 pt-4 pb-3 backdrop-blur-xl transition-all">
            <div class="flex items-center justify-between gap-2">
                <a href="{{ route('website-dashboard') }}" aria-label="Back to Website Management" class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-slate-700 shadow-sm ring-1 ring-slate-200/70 transition active:scale-95">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo-sqt.png') }}" alt="SQT" class="h-7 w-7 rounded-lg object-contain">
                    <div class="text-left leading-tight">
                        <p class="text-[9px] font-bold uppercase tracking-[0.18em] text-slate-400">PT Sarana Quality Teknik</p>
                        <h1 class="text-sm font-extrabold tracking-tight text-[#1E324B]">SQT Catalog</h1>
                    </div>
                </div>
                <button type="button" id="btn-open-add-top" class="relative flex h-10 items-center gap-1 rounded-full bg-[#1E324B] px-3.5 text-xs font-bold text-white shadow-sm transition active:scale-95">
                    <span>+ Add</span>
                </button>
            </div>

            {{-- Pill Search Bar --}}
            <div class="mt-3 flex items-center gap-2">
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/></svg>
                    <input id="mobile-search" type="search" placeholder="Search products, equipment, alumni..." class="w-full rounded-full border border-slate-200/80 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-800 placeholder-slate-400 shadow-sm focus:border-[#1E324B] focus:outline-none">
                </div>
                <button type="button" id="btn-clear-search" aria-label="Clear search" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-slate-200/80 bg-white text-slate-600 shadow-sm transition active:scale-95">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M6 10h12M10 16h4"/></svg>
                </button>
            </div>

            {{-- UrbanFit Icon-Tile Category Tabs --}}
            <nav aria-label="Catalog sections" class="no-scrollbar mt-3.5 flex justify-around gap-3 overflow-x-auto pb-1">
                @foreach([
                    ['consumables', 'Consumables', 'M9 3h6v4l3 3v9a2 2 0 01-2 2H8a2 2 0 01-2-2v-9l3-3V3z'],
                    ['equipment', 'Equipment', 'M4 7a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7zm4 3h8m-8 4h5'],
                    ['training', 'Training', 'M12 14l9-5-9-5-9 5 9 5zm0 0v6'],
                ] as [$secKey, $secLabel, $iconPath])
                    <button type="button" data-mobile-tab="{{ $secKey }}" class="group flex shrink-0 flex-col items-center gap-1.5 transition active:scale-95">
                        <span data-tab-box class="flex h-12 w-12 items-center justify-center rounded-2xl transition-all duration-200 {{ $secKey === 'consumables' ? 'bg-[#1E324B] text-white shadow-md' : 'bg-[#EFECE6] text-slate-700' }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/></svg>
                        </span>
                        <span data-tab-label class="text-[11px] font-semibold {{ $secKey === 'consumables' ? 'text-[#1E324B]' : 'text-slate-500' }}">{{ $secLabel }}</span>
                    </button>
                @endforeach
            </nav>
        </header>

        {{-- Alerts --}}
        <div class="px-4 pt-3 space-y-2">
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
        <main class="px-4 pt-3 space-y-3">
            {{-- 1. CONSUMABLES PANEL (UrbanFit 2-Column Grid) --}}
            <section data-mobile-panel="consumables" class="animate-panel" hidden>
                <div class="grid grid-cols-2 gap-3">
                @foreach($consumablesCatalog as $product)
                    @php($descVal = $consumablesData['products'][$product['code']] ?? $product['description'])
                    @php($priceVal = format_idr($consumablesData['product_prices'][$product['code']] ?? ''))
                    @php($imgVal = !empty($consumablesData['product_images'][$product['code']]) ? route('consumable-product-image', $product['code']) : (!empty($product['image']) ? asset('images/mr-chemie/'.$product['image']) : ''))
                    @php($dispCode = preg_match('/^MR\s+(.+)$/', $product['code'], $m) ? 'MR®'.str_replace(' ', '', $m[1]) : $product['code'])
                    <button type="button" data-mobile-card data-search="{{ strtolower(($product['name'] ?? $product['code']).' '.$product['code'].' '.($product['series'] ?? '')) }}"
                        data-kind="consumable"
                        data-code="{{ $product['code'] }}"
                        data-name="{{ $product['name'] ?? $product['code'] }}"
                        data-series="{{ str_replace('-', ' ', ucfirst($product['series'] ?? 'MR Chemie')) }}"
                        data-price="{{ $priceVal }}"
                        data-description="{{ $descVal }}"
                        data-image="{{ $imgVal }}"
                        class="flex flex-col rounded-2xl bg-white p-3 text-left shadow-sm ring-1 ring-slate-200/70 transition-all duration-200 hover:shadow-md active:scale-[0.98]">
                        <div class="flex h-32 w-full items-center justify-center overflow-hidden rounded-xl bg-[#F5F4F0] p-2">
                            @if($imgVal)<img src="{{ $imgVal }}" alt="{{ $product['code'] }}" class="h-full w-full object-contain drop-shadow-sm">@else<span class="text-[10px] text-slate-400">No img</span>@endif
                        </div>
                        <span class="mt-2.5 inline-block w-fit rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-bold text-red-800">{{ str_replace('-', ' ', ucfirst($product['series'] ?? 'MR Chemie')) }}</span>
                        <p class="mt-1 truncate text-sm font-bold text-[#1E324B]">{{ $dispCode }}</p>
                        <p class="mt-0.5 line-clamp-2 text-[11px] text-slate-500">{{ $descVal }}</p>
                        @if(!empty($priceVal))<p class="mt-auto pt-2 text-xs font-extrabold text-emerald-700">{{ $priceVal }}</p>@endif
                    </button>
                @endforeach
                </div>
            </section>

            {{-- 4. EQUIPMENT PANEL (UrbanFit 2-Column Grid) --}}
            <section data-mobile-panel="equipment" class="animate-panel space-y-4" hidden>
                @foreach($equipmentCategories as $slug => $cat)
                    <div>
                        <p class="mb-2.5 px-1 text-xs font-bold uppercase tracking-wider text-slate-500">{{ $cat['title'] }}</p>
                        <div class="grid grid-cols-2 gap-3">
                        @foreach($cat['products'] as $prod)
                            @php($prodImg = !empty($prod['image']) ? route('equipment-product-image', $prod['code']) : ($prod['source_image'] ?? ''))
                            <button type="button" data-mobile-card data-search="{{ strtolower($prod['name'].' '.($prod['type'] ?? '').' '.$cat['title']) }}"
                                data-kind="equipment"
                                data-action="{{ route('equipment-catalog.update', $prod['code']) }}"
                                data-name="{{ $prod['name'] }}"
                                data-type="{{ $prod['type'] ?? '' }}"
                                data-category="{{ $slug }}"
                                data-price="{{ format_idr($prod['price'] ?? '') }}"
                                data-description="{{ $prod['description'] }}"
                                data-image="{{ $prodImg }}"
                                class="flex flex-col rounded-2xl bg-white p-3 text-left shadow-sm ring-1 ring-slate-200/70 transition-all duration-200 hover:shadow-md active:scale-[0.98]">
                                <div class="flex h-32 w-full items-center justify-center overflow-hidden rounded-xl bg-[#F5F4F0] p-2">
                                    @if($prodImg)<img src="{{ $prodImg }}" alt="{{ $prod['name'] }}" class="h-full w-full object-contain drop-shadow-sm">@else<span class="text-[10px] text-slate-400">No img</span>@endif
                                </div>
                                <span class="mt-2.5 inline-block w-fit rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">{{ $prod['type'] ?? $cat['title'] }}</span>
                                <p class="mt-1 line-clamp-2 text-xs font-bold text-[#1E324B]">{{ $prod['name'] }}</p>
                                @if(!empty($prod['price']))<p class="mt-auto pt-2 text-xs font-extrabold text-emerald-700">{{ format_idr($prod['price']) }}</p>@endif
                            </button>
                        @endforeach
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- 3. TRAINING PANEL (ALUMNI PHOTOS - WEBSITE STYLE PREVIEW) --}}
            <section data-mobile-panel="training" class="animate-panel space-y-3.5" hidden>
                <div class="flex items-center justify-between px-1 pt-1">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Alumni Gallery Preview ({{ count($alumniEntries) }})</p>
                </div>
                @forelse($alumniEntries as $entry)
                    <button type="button" data-mobile-card data-search="{{ strtolower($entry['method'].' '.$entry['batch'].' '.$entry['year']) }}"
                        data-kind="alumni"
                        data-update-action="{{ route('admin.alumni-gallery.update', $entry['id']) }}"
                        data-delete-action="{{ route('admin.alumni-gallery.destroy', $entry['id']) }}"
                        data-method="{{ $entry['method'] }}"
                        data-batch="{{ $entry['batch'] }}"
                        data-year="{{ $entry['year'] }}"
                        data-period-start="{{ $entry['period_start'] ?? '' }}"
                        data-period-end="{{ $entry['period_end'] ?? '' }}"
                        data-batch-id="{{ $entry['batch_id'] ?? '' }}"
                        data-image="{{ route('alumni-photo', $entry['id']) }}"
                        class="block w-full overflow-hidden rounded-2xl border border-slate-200/80 bg-white text-left shadow-sm transition-all duration-200 hover:border-blue-300 hover:shadow-md active:scale-[0.98]">
                        <div class="w-full overflow-hidden bg-slate-100" style="aspect-ratio: 16 / 10;">
                            <img src="{{ route('alumni-photo', $entry['id']) }}" alt="{{ $entry['method'] }}" class="h-full w-full object-cover">
                        </div>
                        <div class="p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded-full bg-blue-100 px-2.5 py-0.5 text-[11px] font-bold text-blue-800">{{ $entry['year'] }}</span>
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">{{ $entry['batch'] }}</span>
                                </div>
                                @if(!empty($entry['period_start']) && !empty($entry['period_end']))
                                    <span class="text-[11px] font-medium text-slate-500">{{ \Carbon\Carbon::parse($entry['period_start'])->format('d M') }} &ndash; {{ \Carbon\Carbon::parse($entry['period_end'])->format('d M Y') }}</span>
                                @endif
                            </div>
                            <p class="mt-2 text-sm font-bold text-slate-900">{{ $entry['method'] }}</p>
                        </div>
                    </button>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-xs text-slate-500">No alumni photos yet. Tap <strong>+ Add</strong> to upload.</div>
                @endforelse
            </section>

            <div id="mobile-empty-search" hidden class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-xs text-slate-500">
                No matching items found.
            </div>
        </main>

        {{-- Floating Bottom Navigation Dock (UrbanFit Style) --}}
        <nav aria-label="Bottom navigation" class="fixed inset-x-4 bottom-4 z-20 mx-auto flex max-w-[26rem] items-center justify-around rounded-full border border-slate-200/80 bg-white/90 px-2 py-2 shadow-xl backdrop-blur-xl">
            <button type="button" data-bottom-nav="consumables" class="flex flex-col items-center gap-0.5 rounded-full bg-[#EFECE6] px-3 py-1 text-[11px] font-bold text-[#1E324B]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6v4l3 3v9a2 2 0 01-2 2H8a2 2 0 01-2-2v-9l3-3V3z"/></svg>
                <span>Shop</span>
            </button>
            <button type="button" data-bottom-nav="equipment" class="flex flex-col items-center gap-0.5 rounded-full px-3 py-1 text-[11px] font-semibold text-slate-500">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7z"/></svg>
                <span>Tools</span>
            </button>
            <button type="button" data-bottom-nav="training" class="flex flex-col items-center gap-0.5 rounded-full px-3 py-1 text-[11px] font-semibold text-slate-500">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6"/></svg>
                <span>Training</span>
            </button>
            <button type="button" id="btn-open-add-bottom" class="flex items-center gap-1 rounded-full bg-[#1E324B] px-4 py-2 text-xs font-bold text-white shadow-md transition active:scale-95">
                <span>+ Add</span>
            </button>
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
                <div><label class="block text-xs font-semibold text-slate-700">Photo (Camera / Gallery)</label><input type="file" name="image" accept="image/*" class="mt-1 block w-full text-xs"></div>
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
                <div><label class="block text-xs font-semibold text-slate-700">Alumni Photo (Camera / Gallery)</label><input type="file" name="photo" required accept="image/*" class="mt-1 block w-full text-xs"></div>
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
                <div><label class="block text-xs font-semibold text-slate-700">Photo (Camera / Gallery)</label><input type="file" name="image" accept="image/*" class="mt-1 block w-full text-xs"></div>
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
                <div><label class="block text-xs font-semibold text-slate-700">Replace Photo</label><input id="m-al-photo" type="file" name="photo" accept="image/*" class="mt-1 block w-full text-xs"></div>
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
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs font-semibold text-slate-700">Type</label><input id="m-eq-type" name="type" required maxlength="120" class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                    <div><label class="block text-xs font-semibold text-slate-700">Price (IDR)</label><input id="m-eq-price" name="price" maxlength="80" placeholder="Rp 12.500.000" data-idr-input class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                </div>
                <div><label class="block text-xs font-semibold text-slate-700">Category</label><select id="m-eq-category" name="category" required class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm">@foreach($equipmentCategories as $slug => $cat)<option value="{{ $slug }}">{{ $cat['title'] }}</option>@endforeach</select></div>
                <div><label class="block text-xs font-semibold text-slate-700">Description</label><textarea id="m-eq-description" name="description" rows="3" required maxlength="1000" class="mt-1 w-full rounded-xl border-slate-300 text-sm"></textarea></div>
                <div><label class="block text-xs font-semibold text-slate-700">Replace Photo</label><input id="m-eq-image" type="file" name="image" accept="image/*" class="mt-1 block w-full text-xs"></div>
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
                @endforeach
                <div class="flex justify-center rounded-2xl border border-slate-200 bg-slate-50 p-2">
                    <img id="m-cons-preview" src="" alt="Preview" class="h-32 w-full object-contain hidden">
                </div>
                <div><label class="block text-xs font-semibold text-slate-700">Price (IDR)</label><input id="m-cons-price" maxlength="80" placeholder="Rp 350.000" data-idr-input class="mt-1 w-full rounded-xl border-slate-300 py-2.5 text-sm"></div>
                <div><label class="block text-xs font-semibold text-slate-700">Description</label><textarea id="m-cons-description" rows="3" required maxlength="1000" class="mt-1 w-full rounded-xl border-slate-300 text-sm"></textarea></div>
                <div><label class="block text-xs font-semibold text-slate-700">Replace Photo</label><input id="m-cons-image" type="file" accept="image/*" class="mt-1 block w-full text-xs"></div>
                <button type="submit" class="w-full rounded-2xl py-3.5 text-sm font-bold text-white shadow-md" style="background:#1d4ed8; color:#ffffff;">Save Changes</button>
            </form>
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
                <div><label class="block text-xs font-semibold text-slate-700">Replace Photo</label><input id="m-item-image" type="file" name="image" accept="image/*" class="mt-1 block w-full text-xs"></div>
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
            bottomNavBtns.forEach((b) => {
                const active = b.dataset.bottomNav === key;
                b.className = active
                    ? 'flex flex-col items-center gap-0.5 rounded-full bg-[#EFECE6] px-3 py-1 text-[11px] font-bold text-[#1E324B]'
                    : 'flex flex-col items-center gap-0.5 rounded-full px-3 py-1 text-[11px] font-semibold text-slate-500';
            });
            panels.forEach((p) => {
                const match = p.dataset.mobilePanel === key;
                p.hidden = !match;
                if (match) {
                    p.classList.remove('animate-panel');
                    void p.offsetWidth;
                    p.classList.add('animate-panel');
                }
            });
            applySearch();
        }

        function applySearch() {
            const q = search.value.trim().toLowerCase();
            const activePanel = [...panels].find((p) => !p.hidden);
            if (!activePanel) return;
            let visibleCount = 0;
            activePanel.querySelectorAll('[data-mobile-card]').forEach((card) => {
                const show = !q || card.dataset.search.includes(q);
                card.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });
            emptySearch.hidden = !(q && visibleCount === 0);
        }

        const savedTab = sessionStorage.getItem('sqt_mobile_tab') || 'consumables';
        selectTab(['consumables', 'equipment', 'training'].includes(savedTab) ? savedTab : 'consumables');
        tabs.forEach((t) => t.addEventListener('click', () => selectTab(t.dataset.mobileTab)));
        bottomNavBtns.forEach((b) => b.addEventListener('click', () => selectTab(b.dataset.bottomNav)));
        search.addEventListener('input', applySearch);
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
        [document.getElementById('btn-open-add-top'), document.getElementById('btn-open-add-bottom')].forEach((btn) => {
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

        document.querySelectorAll('[data-mobile-card]').forEach((card) => {
            card.addEventListener('click', () => {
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
                    document.getElementById('m-eq-category').value = card.dataset.category || '';
                    document.getElementById('m-eq-description').value = card.dataset.description || '';
                    document.getElementById('m-eq-image').value = '';
                    if (card.dataset.image) { mEqPreview.src = card.dataset.image; mEqPreview.classList.remove('hidden'); }
                    else { mEqPreview.classList.add('hidden'); }
                    sheetEq.showModal();
                } else if (kind === 'consumable') {
                    activeConsCode = card.dataset.code;
                    document.getElementById('m-cons-series').textContent = card.dataset.series || '';
                    document.getElementById('m-cons-name').textContent = card.dataset.name || '';
                    document.getElementById('m-cons-price').value = card.dataset.price || '';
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
            });
        });

        document.getElementById('m-form-cons').addEventListener('submit', () => {
            if (!activeConsCode) return;
            const d = document.getElementById('m-cons-desc-hidden-' + activeConsCode);
            const p = document.getElementById('m-cons-price-hidden-' + activeConsCode);
            if (d) d.value = document.getElementById('m-cons-description').value;
            if (p) p.value = document.getElementById('m-cons-price').value;
        });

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
