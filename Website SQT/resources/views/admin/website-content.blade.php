@extends('layouts.dashboard')
@php
    $sectionLabels = [
        'home' => 'Home',
        'training' => 'Training',
        'consumables' => 'Consumables',
        'equipment' => 'Equipment',
        'calibration' => 'Calibration',
        'contact' => 'Contact Us',
    ];
    $sectionLabel = $sectionLabels[$section] ?? ucfirst($section);
    $publicRoutes = [
        'home' => route('home'),
        'training' => route('training'),
        'consumables' => route('consumables.index'),
        'equipment' => route('equipment'),
        'calibration' => route('calibration'),
        'contact' => route('contact'),
    ];
    $defaultImg = !empty($data['hero_image'])
        ? route('website-image', $section)
        : (!empty($data['default_image']) ? asset($data['default_image']) : '');
    $activeTab = session('active_tab', request('tab', 'hero'));
@endphp
@section('title', $sectionLabel.' dashboard')
@section('workspace', 'Website Management')
@section('workspace-navigation')
    <a href="{{ route('website-dashboard') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Website Management</a>
    @foreach($sectionLabels as $key => $label)
        <a href="{{ route('website-content.edit', $key) }}" @if($key === $section) aria-current="page" @endif class="block px-md py-sm rounded-lg {{ $key === $section ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">{{ $label }}</a>
    @endforeach
    @if($section === 'training' && auth()->user()->hasAnyRole(['Superadmin', 'Admin Training']))
        <a href="{{ route('admin.batches.index') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Training schedule</a>
        <a href="{{ route('admin.alumni-gallery.index') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Alumni gallery</a>
    @endif
    @if($section === 'equipment')
        <a href="{{ route('equipment-catalog.index') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Equipment catalogue</a>
    @endif
    @if($section === 'contact')
        <a href="{{ route('team.edit') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Team Directory</a>
    @endif
    <a href="{{ $publicRoutes[$section] ?? route('home') }}" target="_blank" class="block px-md py-sm rounded-lg hover:bg-white/10">View public page &nearr;</a>
@endsection
@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-widest font-semibold text-secondary">Website Management</p>
            <h1 class="mt-1 text-3xl font-bold text-primary">{{ $sectionLabel }} dashboard</h1>
        </div>
        <a href="{{ $publicRoutes[$section] ?? route('home') }}" target="_blank" class="rounded-lg border border-outline-variant bg-white px-4 py-2 text-sm font-semibold text-primary hover:bg-slate-50">View Public Page &nearr;</a>
    </div>

    @if(session('success'))<p role="status" class="mt-5 rounded-lg bg-green-100 p-4 text-green-800">{{ session('success') }}</p>@endif
    @if($errors->any())<div role="alert" class="mt-5 rounded-lg bg-red-100 p-4 text-red-800"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="mt-6 flex gap-2 border-b border-outline-variant pb-3">
        <button type="button" data-editor-tab="hero" class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ $activeTab === 'hero' ? 'bg-primary text-white' : 'bg-white text-slate-700 border border-outline-variant hover:bg-slate-50' }}">1. Hero Editor (Live Preview)</button>
        <button type="button" data-editor-tab="content" class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ $activeTab === 'content' ? 'bg-primary text-white' : 'bg-white text-slate-700 border border-outline-variant hover:bg-slate-50' }}">2. Content &amp; Catalog Editor</button>
    </div>

    {{-- TAB 1: HERO EDITOR --}}
    <section data-editor-panel="hero" class="mt-6 space-y-6" @if($activeTab !== 'hero') hidden @endif>
        <div id="hero-live-preview" class="overflow-hidden rounded-2xl border border-outline-variant shadow-sm transition-colors" style="background-color: {{ old('hero_bg_color', $data['hero_bg_color'] ?? '#eff6ff') }};">
            <div class="border-b border-black/10 bg-white/70 px-5 py-2 text-xs font-semibold uppercase tracking-wider text-slate-600 flex items-center justify-between">
                <span>Live Preview — {{ $sectionLabel }} Hero</span>
                <span>Public Appearance</span>
            </div>
            <div class="mx-auto grid max-w-6xl items-center gap-8 px-6 py-10 sm:px-10 lg:grid-cols-2">
                <div>
                    <p id="preview-eyebrow" class="text-xs font-bold uppercase tracking-widest" style="color: {{ old('hero_accent_color', $data['hero_accent_color'] ?? '#1d4ed8') }};">{{ old('eyebrow', $data['eyebrow'] ?? 'PT Sarana Quality Teknik') }}</p>
                    <h2 id="preview-heading" class="mt-4 text-3xl font-bold leading-tight tracking-tight sm:text-4xl" style="color: {{ old('hero_text_color', $data['hero_text_color'] ?? '#0f172a') }};">{{ old('heading', $data['heading'] ?? '') }}</h2>
                    <p id="preview-description" class="mt-4 text-base leading-relaxed opacity-80" style="color: {{ old('hero_text_color', $data['hero_text_color'] ?? '#0f172a') }};">{{ old('description', $data['description'] ?? '') }}</p>
                    <span id="preview-cta" class="mt-6 inline-flex rounded px-5 py-2.5 text-xs font-semibold uppercase tracking-wide text-white shadow-sm" style="background-color: {{ old('hero_accent_color', $data['hero_accent_color'] ?? '#1d4ed8') }};">{{ old('cta_text', $data['cta_text'] ?? 'Learn more') }} &rarr;</span>
                </div>
                <div class="flex items-center justify-center">
                    <img id="preview-hero-img" src="{{ $defaultImg }}" alt="Hero preview" class="max-h-64 w-full rounded-2xl object-contain {{ $defaultImg ? '' : 'hidden' }}">
                </div>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data" action="{{ route('website-content.update', $section) }}" class="space-y-6 rounded-2xl border border-outline-variant bg-white p-6 shadow-sm">
            @csrf @method('PUT')
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="eyebrow" class="block text-sm font-semibold">Eyebrow / Top Label</label>
                    <input id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $data['eyebrow'] ?? '') }}" maxlength="120" class="mt-1.5 w-full rounded-lg border-gray-300">
                </div>
                <div>
                    <label for="cta_text" class="block text-sm font-semibold">Primary Button Text</label>
                    <input id="cta_text" name="cta_text" value="{{ old('cta_text', $data['cta_text'] ?? '') }}" maxlength="80" class="mt-1.5 w-full rounded-lg border-gray-300">
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                <div class="md:col-span-2">
                    <label for="heading" class="block text-sm font-semibold">Page heading</label>
                    <input id="heading" name="heading" value="{{ old('heading', $data['heading'] ?? '') }}" maxlength="160" required class="mt-1.5 w-full rounded-lg border-gray-300">
                </div>
                <div>
                    <label for="highlight_word" class="block text-sm font-semibold">Highlighted Word</label>
                    <input id="highlight_word" name="highlight_word" value="{{ old('highlight_word', $data['highlight_word'] ?? '') }}" maxlength="80" placeholder="Optional" class="mt-1.5 w-full rounded-lg border-gray-300">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold">Page introduction</label>
                <textarea id="description" name="description" rows="3" maxlength="2000" required class="mt-1.5 w-full rounded-lg border-gray-300">{{ old('description', $data['description'] ?? '') }}</textarea>
            </div>

            <div class="grid gap-5 border-t border-gray-200 pt-5 sm:grid-cols-3">
                <div>
                    <label for="hero_bg_color" class="block text-sm font-semibold">Background Color</label>
                    <div class="mt-1.5 flex items-center gap-2">
                        <input id="hero_bg_color" type="color" name="hero_bg_color" value="{{ old('hero_bg_color', $data['hero_bg_color'] ?? '#eff6ff') }}" class="h-10 w-14 cursor-pointer rounded border border-gray-300 p-1">
                        <span id="hero_bg_color_hex" class="text-xs font-mono text-slate-600">{{ old('hero_bg_color', $data['hero_bg_color'] ?? '#eff6ff') }}</span>
                    </div>
                </div>
                <div>
                    <label for="hero_text_color" class="block text-sm font-semibold">Heading Text Color</label>
                    <div class="mt-1.5 flex items-center gap-2">
                        <input id="hero_text_color" type="color" name="hero_text_color" value="{{ old('hero_text_color', $data['hero_text_color'] ?? '#0f172a') }}" class="h-10 w-14 cursor-pointer rounded border border-gray-300 p-1">
                        <span id="hero_text_color_hex" class="text-xs font-mono text-slate-600">{{ old('hero_text_color', $data['hero_text_color'] ?? '#0f172a') }}</span>
                    </div>
                </div>
                <div>
                    <label for="hero_accent_color" class="block text-sm font-semibold">Accent &amp; Button Color</label>
                    <div class="mt-1.5 flex items-center gap-2">
                        <input id="hero_accent_color" type="color" name="hero_accent_color" value="{{ old('hero_accent_color', $data['hero_accent_color'] ?? '#1d4ed8') }}" class="h-10 w-14 cursor-pointer rounded border border-gray-300 p-1">
                        <span id="hero_accent_color_hex" class="text-xs font-mono text-slate-600">{{ old('hero_accent_color', $data['hero_accent_color'] ?? '#1d4ed8') }}</span>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-5">
                <label for="hero_image" class="block text-sm font-semibold">Hero image</label>
                <p class="mt-1 text-xs text-on-surface-variant">Upload a JPG, PNG, or WebP image up to 5 MB. Leave empty to keep the current image.</p>
                @if(!empty($data['hero_image']))
                    <label class="mt-3 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_hero_image" value="1"> Restore default illustration</label>
                @endif
                <input id="hero_image" type="file" name="hero_image" accept="image/jpeg,image/png,image/webp" class="mt-3 block w-full text-sm">
            </div>

            <button type="submit" class="rounded-lg bg-primary px-6 py-3 font-semibold text-white hover:opacity-90">Save Hero</button>
        </form>
    </section>

    {{-- TAB 2: CONTENT & CATALOG EDITOR --}}
    <section data-editor-panel="content" class="mt-6 space-y-6" @if($activeTab !== 'content') hidden @endif>
        @if($section === 'equipment')
            <div class="rounded-2xl border border-outline-variant bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-primary">NDT Equipment Catalog</h2>
                        <p class="text-sm text-on-surface-variant">Select any card to edit its text, photo, and internal price.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="document.getElementById('modal-add-equipment').showModal()" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:opacity-90">+ Add Equipment Product</button>
                        <button type="button" onclick="document.getElementById('modal-add-item').showModal()" class="rounded-lg border border-outline-variant px-4 py-2 text-sm font-semibold text-primary hover:bg-slate-50">+ Add Highlight</button>
                    </div>
                </div>
                @foreach($equipmentCategories as $slug => $cat)
                    <h3 class="mt-6 text-base font-bold text-slate-800">{{ $cat['title'] }} ({{ count($cat['products']) }})</h3>
                    <div class="mt-3 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($cat['products'] as $prod)
                            @php($prodImg = !empty($prod['image']) ? route('equipment-product-image', $prod['code']) : ($prod['source_image'] ?? ''))
                            <article role="button" tabindex="0" data-edit-equipment
                                data-action="{{ route('equipment-catalog.update', $prod['code']) }}"
                                data-name="{{ $prod['name'] }}"
                                data-type="{{ $prod['type'] ?? '' }}"
                                data-price="{{ format_idr($prod['price'] ?? '') }}"
                                data-category="{{ $slug }}"
                                data-description="{{ $prod['description'] }}"
                                data-image="{{ $prodImg }}"
                                class="group flex cursor-pointer flex-col overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/50 transition hover:border-primary hover:shadow-md">
                                <div class="flex h-44 items-center justify-center bg-white p-3 border-b border-slate-200">
                                    @if($prodImg)
                                        <img src="{{ $prodImg }}" alt="{{ $prod['name'] }}" class="h-full w-full object-contain rounded-lg">
                                    @else
                                        <span class="text-xs text-slate-400">No image</span>
                                    @endif
                                </div>
                                <div class="flex flex-1 flex-col p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-block w-fit rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-800">{{ $prod['type'] ?? $cat['title'] }}</span>
                                        @if(!empty($prod['price']))
                                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">{{ format_idr($prod['price']) }}</span>
                                        @endif
                                    </div>
                                    <h4 class="mt-2 font-bold text-slate-900 group-hover:text-primary">{{ $prod['name'] }}</h4>
                                    <p class="mt-1.5 text-sm text-slate-600 line-clamp-3">{{ $prod['description'] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endforeach
            </div>
        @elseif($section === 'consumables')
            <div class="rounded-2xl border border-outline-variant bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-primary">MR Chemie Catalog ({{ count($catalog) }} products)</h2>
                        <p class="text-sm text-on-surface-variant">Select any card to update its description, photo, and internal price.</p>
                    </div>
                    <button type="button" onclick="document.getElementById('modal-add-item').showModal()" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:opacity-90">+ Add Catalog Item</button>
                </div>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($catalog as $product)
                        @php($descVal = old('products.'.$product['code'], $data['products'][$product['code']] ?? $product['description']))
                        @php($priceVal = format_idr(old('product_prices.'.$product['code'], $data['product_prices'][$product['code']] ?? '')))
                        @php($imgVal = !empty($data['product_images'][$product['code']]) ? route('consumable-product-image', $product['code']) : (!empty($product['image']) ? asset('images/mr-chemie/'.$product['image']) : ''))
                        <article role="button" tabindex="0" data-edit-consumable
                            data-code="{{ $product['code'] }}"
                            data-name="{{ $product['name'] ?? $product['code'] }}"
                            data-series="{{ str_replace('-', ' ', ucfirst($product['series'] ?? 'MR Chemie')) }}"
                            data-price="{{ $priceVal }}"
                            data-description="{{ $descVal }}"
                            data-image="{{ $imgVal }}"
                            class="group flex cursor-pointer flex-col overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/50 transition hover:border-primary hover:shadow-md">
                            <div class="flex h-44 items-center justify-center bg-white p-3 border-b border-slate-200">
                                @if($imgVal)
                                    <img src="{{ $imgVal }}" alt="{{ $product['code'] }}" class="h-full w-full object-contain">
                                @else
                                    <span class="text-xs text-slate-400">No image</span>
                                @endif
                            </div>
                            <div class="flex flex-1 flex-col p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-block w-fit rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-900">{{ str_replace('-', ' ', ucfirst($product['series'] ?? 'MR Chemie')) }}</span>
                                    @if(!empty($priceVal))
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">{{ $priceVal }}</span>
                                    @endif
                                </div>
                                <h3 class="mt-2 font-bold text-slate-900 group-hover:text-primary">{{ $product['name'] ?? $product['code'] }}</h3>
                                <p class="mt-1.5 text-sm text-slate-600 line-clamp-3">{{ $descVal }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @elseif($section === 'training')
            <div class="rounded-2xl border border-outline-variant bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-primary">Alumni Gallery ({{ count($alumniEntries) }} photos)</h2>
                        <p class="text-sm text-on-surface-variant">Select any alumni photo card to edit its batch, method, year, or photo.</p>
                    </div>
                    <button type="button" onclick="document.getElementById('modal-add-alumni').showModal()" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:opacity-90">+ Add Alumni Photo</button>
                </div>
                @if(count($alumniEntries))
                    <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($alumniEntries as $entry)
                            <article role="button" tabindex="0" data-edit-alumni
                                data-update-action="{{ route('admin.alumni-gallery.update', $entry['id']) }}"
                                data-delete-action="{{ route('admin.alumni-gallery.destroy', $entry['id']) }}"
                                data-method="{{ $entry['method'] }}"
                                data-batch="{{ $entry['batch'] }}"
                                data-year="{{ $entry['year'] }}"
                                data-period-start="{{ $entry['period_start'] ?? '' }}"
                                data-period-end="{{ $entry['period_end'] ?? '' }}"
                                data-batch-id="{{ $entry['batch_id'] ?? '' }}"
                                data-image="{{ route('alumni-photo', $entry['id']) }}"
                                class="group flex cursor-pointer flex-col overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/50 transition hover:border-primary hover:shadow-md">
                                <div class="flex h-48 items-center justify-center bg-white p-2 border-b border-slate-200">
                                    <img src="{{ route('alumni-photo', $entry['id']) }}" alt="{{ $entry['method'] }} {{ $entry['batch'] }}" class="h-full w-full object-cover rounded-lg">
                                </div>
                                <div class="flex flex-1 flex-col p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-block w-fit rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-900">{{ $entry['year'] }}</span>
                                        <span class="text-xs font-semibold text-slate-500">{{ $entry['batch'] }}</span>
                                    </div>
                                    <h3 class="mt-2 font-bold text-slate-900 group-hover:text-primary">{{ $entry['method'] }}</h3>
                                    @if(!empty($entry['period_start']) && !empty($entry['period_end']))
                                        <p class="mt-1 text-xs text-slate-600">{{ $entry['period_start'] }} &ndash; {{ $entry['period_end'] }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="mt-5 rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">No alumni photos yet. Click <strong>+ Add Alumni Photo</strong> to upload one.</p>
                @endif
            </div>
        @endif

        @if(!in_array($section, ['equipment', 'consumables', 'training'], true))
            <div class="rounded-2xl border border-outline-variant bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-primary">Content &amp; Catalog Preview ({{ count($contentItems) }} items)</h2>
                        <p class="text-sm text-on-surface-variant">Select any card to edit its text, image, and internal price.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @if($section === 'contact')
                            <a href="{{ route('team.edit') }}" class="rounded-lg border border-outline-variant px-4 py-2 text-sm font-semibold text-primary hover:bg-slate-50">Manage Team Directory &rarr;</a>
                        @endif
                        <button type="button" onclick="document.getElementById('modal-add-item').showModal()" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:opacity-90">+ Add Catalog Item</button>
                    </div>
                </div>

                @if(count($contentItems))
                    <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($contentItems as $item)
                            @php($itemImg = !empty($item['image']) ? route('website-content-item-image', [$section, $item['id']]) : (!empty($item['default_image']) ? asset($item['default_image']) : ''))
                            <article role="button" tabindex="0" data-edit-item
                                data-update-action="{{ route('website-content.items.update', [$section, $item['id']]) }}"
                                data-delete-action="{{ route('website-content.items.destroy', [$section, $item['id']]) }}"
                                data-title="{{ $item['title'] }}"
                                data-badge="{{ $item['badge'] ?? '' }}"
                                data-price="{{ format_idr($item['price'] ?? '') }}"
                                data-description="{{ $item['description'] }}"
                                data-image="{{ $itemImg }}"
                                data-has-uploaded="{{ !empty($item['image']) ? '1' : '0' }}"
                                class="group flex cursor-pointer flex-col overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/50 transition hover:border-primary hover:shadow-md">
                                <div class="flex h-44 items-center justify-center bg-white p-3 border-b border-slate-200">
                                    @if($itemImg)
                                        <img src="{{ $itemImg }}" alt="{{ $item['title'] }}" class="h-full w-full object-contain rounded-lg">
                                    @else
                                        <span class="text-xs font-medium text-slate-400">No image</span>
                                    @endif
                                </div>
                                <div class="flex flex-1 flex-col p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        @if(!empty($item['badge']))
                                            <span class="inline-block w-fit rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-900">{{ $item['badge'] }}</span>
                                        @endif
                                        @if(!empty($item['price']))
                                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">{{ format_idr($item['price']) }}</span>
                                        @endif
                                    </div>
                                    <h3 class="mt-2 font-bold text-slate-900 group-hover:text-primary">{{ $item['title'] }}</h3>
                                    <p class="mt-1.5 text-sm text-slate-600 line-clamp-3">{{ $item['description'] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </section>

    {{-- MODAL: ADD CONTENT / CATALOG ITEM --}}
    <dialog id="modal-add-item" class="w-11/12 max-w-lg rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60">
        <div class="p-6 sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-secondary">{{ $sectionLabel }}</p>
                    <h3 class="mt-1 text-xl font-bold text-primary">+ Add Catalog / Content Item</h3>
                </div>
                <form method="dialog"><button aria-label="Close" class="rounded-full px-3 py-1 text-2xl text-slate-500 hover:bg-slate-100">&times;</button></form>
            </div>
            <form method="POST" enctype="multipart/form-data" action="{{ route('website-content.items.store', $section) }}" class="mt-5 space-y-4">
                @csrf
                <div><label class="block text-sm font-semibold">Title</label><input name="title" required maxlength="160" placeholder="Card title..." class="mt-1 w-full rounded-lg border-gray-300"></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="block text-sm font-semibold">Badge / Label (optional)</label><input name="badge" maxlength="80" placeholder="e.g. Featured / Service" class="mt-1 w-full rounded-lg border-gray-300"></div>
                    <div><label class="block text-sm font-semibold">Price in IDR (dashboard only)</label><input name="price" maxlength="80" placeholder="Rp 5.000.000" data-idr-input class="mt-1 w-full rounded-lg border-gray-300"></div>
                </div>
                <div><label class="block text-sm font-semibold">Description</label><textarea name="description" rows="3" required maxlength="1500" class="mt-1 w-full rounded-lg border-gray-300"></textarea></div>
                <div><label class="block text-sm font-semibold">Image (optional, max 5 MB)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm"></div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-add-item').close()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancel</button>
                    <button type="submit" class="rounded-lg bg-primary px-5 py-2 text-sm font-semibold text-white">Save Item</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL: EDIT CONTENT / CATALOG ITEM --}}
    <dialog id="modal-edit-item" class="w-11/12 max-w-lg rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60">
        <div class="p-6 sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-secondary">{{ $sectionLabel }}</p>
                    <h3 class="mt-1 text-xl font-bold text-primary">Edit Catalog / Content Item</h3>
                </div>
                <form method="dialog"><button aria-label="Close" class="rounded-full px-3 py-1 text-2xl text-slate-500 hover:bg-slate-100">&times;</button></form>
            </div>
            <form id="form-edit-item" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf @method('PUT')
                <div class="flex justify-center rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <img id="edit-item-preview" src="" alt="Preview" class="h-36 w-full object-contain hidden">
                    <span id="edit-item-no-img" class="py-10 text-xs text-slate-400">No image</span>
                </div>
                <div><label class="block text-sm font-semibold">Title</label><input id="edit-item-title" name="title" required maxlength="160" class="mt-1 w-full rounded-lg border-gray-300"></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="block text-sm font-semibold">Badge / Label</label><input id="edit-item-badge" name="badge" maxlength="80" class="mt-1 w-full rounded-lg border-gray-300"></div>
                    <div><label class="block text-sm font-semibold">Price in IDR (dashboard only)</label><input id="edit-item-price" name="price" maxlength="80" placeholder="Rp 5.000.000" data-idr-input class="mt-1 w-full rounded-lg border-gray-300"></div>
                </div>
                <div><label class="block text-sm font-semibold">Description</label><textarea id="edit-item-description" name="description" rows="3" required maxlength="1500" class="mt-1 w-full rounded-lg border-gray-300"></textarea></div>
                <div><label class="block text-sm font-semibold">Replace Image</label><input id="edit-item-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm"></div>
                <label id="edit-item-remove-wrap" class="flex items-center gap-2 text-sm hidden"><input id="edit-item-remove" type="checkbox" name="remove_image" value="1"> Remove uploaded image</label>
                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-200">
                    <button type="button" id="btn-delete-item" class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">Delete</button>
                    <div class="flex gap-2">
                        <button type="button" onclick="document.getElementById('modal-edit-item').close()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancel</button>
                        <button type="submit" class="rounded-lg bg-primary px-5 py-2 text-sm font-semibold text-white">Save Changes</button>
                    </div>
                </div>
            </form>
            <form id="form-delete-item" method="POST" class="hidden">@csrf @method('DELETE')</form>
        </div>
    </dialog>

    @if($section === 'equipment')
        {{-- MODAL: ADD EQUIPMENT PRODUCT --}}
        <dialog id="modal-add-equipment" class="w-11/12 max-w-xl rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60">
            <div class="p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-xl font-bold text-primary">+ Add Equipment Product</h3>
                    <form method="dialog"><button aria-label="Close" class="rounded-full px-3 py-1 text-2xl text-slate-500 hover:bg-slate-100">&times;</button></form>
                </div>
                <form method="POST" enctype="multipart/form-data" action="{{ route('equipment-catalog.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                    @csrf
                    <input type="hidden" name="return_to_content" value="1">
                    @include('admin.partials.equipment-product-fields', ['product' => null, 'categories' => $equipmentCategories])
                    <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" onclick="document.getElementById('modal-add-equipment').close()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancel</button>
                        <button type="submit" class="rounded-lg bg-primary px-5 py-2 text-sm font-semibold text-white">Add Product</button>
                    </div>
                </form>
            </div>
        </dialog>

        {{-- MODAL: EDIT EQUIPMENT PRODUCT --}}
        <dialog id="modal-edit-equipment" class="w-11/12 max-w-xl rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60">
            <div class="p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-xl font-bold text-primary">Edit Equipment Product</h3>
                    <form method="dialog"><button aria-label="Close" class="rounded-full px-3 py-1 text-2xl text-slate-500 hover:bg-slate-100">&times;</button></form>
                </div>
                <form id="form-edit-equipment" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf @method('PUT')
                    <input type="hidden" name="return_to_content" value="1">
                    <div class="flex justify-center rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <img id="edit-eq-preview" src="" alt="Preview" class="h-36 w-full object-contain hidden">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="block text-sm font-semibold">Product Name</label><input id="edit-eq-name" name="name" required maxlength="160" class="mt-1 w-full rounded-lg border-gray-300"></div>
                        <div><label class="block text-sm font-semibold">Product Type</label><input id="edit-eq-type" name="type" required maxlength="120" class="mt-1 w-full rounded-lg border-gray-300"></div>
                        <div><label class="block text-sm font-semibold">Category</label><select id="edit-eq-category" name="category" required class="mt-1 w-full rounded-lg border-gray-300">@foreach($equipmentCategories as $slug => $cat)<option value="{{ $slug }}">{{ $cat['title'] }}</option>@endforeach</select></div>
                        <div><label class="block text-sm font-semibold">Price in IDR (dashboard only)</label><input id="edit-eq-price" name="price" maxlength="80" placeholder="Rp 12.500.000" data-idr-input class="mt-1 w-full rounded-lg border-gray-300"></div>
                        <div class="sm:col-span-2"><label class="block text-sm font-semibold">Description</label><textarea id="edit-eq-description" name="description" rows="3" required maxlength="1000" class="mt-1 w-full rounded-lg border-gray-300"></textarea></div>
                        <div class="sm:col-span-2"><label class="block text-sm font-semibold">Replace Product Photo</label><input id="edit-eq-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm"></div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="document.getElementById('modal-edit-equipment').close()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancel</button>
                        <button type="submit" class="rounded-lg bg-primary px-5 py-2 text-sm font-semibold text-white">Save Product</button>
                    </div>
                </form>
            </div>
        </dialog>
    @elseif($section === 'consumables')
        {{-- MODAL: EDIT MR CHEMIE PRODUCT --}}
        <dialog id="modal-edit-consumable" class="w-11/12 max-w-lg rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60">
            <div class="p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p id="edit-cons-series" class="text-xs font-bold uppercase tracking-widest text-red-700"></p>
                        <h3 id="edit-cons-name" class="mt-1 text-xl font-bold text-primary"></h3>
                    </div>
                    <form method="dialog"><button aria-label="Close" class="rounded-full px-3 py-1 text-2xl text-slate-500 hover:bg-slate-100">&times;</button></form>
                </div>
                <form id="form-edit-consumable" method="POST" enctype="multipart/form-data" action="{{ route('website-content.update', $section) }}" class="mt-5 space-y-4">
                    @csrf @method('PUT')
                    <input type="hidden" name="from_content_tab" value="1">
                    <input type="hidden" name="heading" value="{{ $data['heading'] ?? '' }}">
                    <input type="hidden" name="description" value="{{ $data['description'] ?? '' }}">
                    @foreach($catalog as $product)
                        <input type="hidden" id="cons-hidden-{{ $product['code'] }}" name="products[{{ $product['code'] }}]" value="{{ old('products.'.$product['code'], $data['products'][$product['code']] ?? $product['description']) }}">
                        <input type="hidden" id="cons-price-hidden-{{ $product['code'] }}" name="product_prices[{{ $product['code'] }}]" value="{{ old('product_prices.'.$product['code'], $data['product_prices'][$product['code']] ?? '') }}">
                    @endforeach
                    <div class="flex justify-center rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <img id="edit-cons-preview" src="" alt="Preview" class="h-36 w-full object-contain hidden">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold">Price in IDR (dashboard only)</label>
                        <input id="edit-cons-price" maxlength="80" placeholder="Rp 350.000" data-idr-input class="mt-1 w-full rounded-lg border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold">Product Description</label>
                        <textarea id="edit-cons-description" rows="4" required maxlength="1000" class="mt-1 w-full rounded-lg border-gray-300"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold">Replace Product Photo</label>
                        <input id="edit-cons-image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="document.getElementById('modal-edit-consumable').close()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancel</button>
                        <button type="submit" class="rounded-lg bg-primary px-5 py-2 text-sm font-semibold text-white">Save Changes</button>
                    </div>
                </form>
            </div>
        </dialog>
    @elseif($section === 'training')
        {{-- MODAL: ADD ALUMNI PHOTO --}}
        <dialog id="modal-add-alumni" class="w-11/12 max-w-lg rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60">
            <div class="p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-xl font-bold text-primary">+ Add Alumni Photo</h3>
                    <form method="dialog"><button aria-label="Close" class="rounded-full px-3 py-1 text-2xl text-slate-500 hover:bg-slate-100">&times;</button></form>
                </div>
                <form method="POST" enctype="multipart/form-data" action="{{ route('admin.alumni-gallery.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div><label class="block text-sm font-semibold">NDT Method</label><input name="method" required maxlength="100" placeholder="e.g. UT Level II" class="mt-1 w-full rounded-lg border-gray-300"></div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="block text-sm font-semibold">Batch</label><input name="batch" required maxlength="100" placeholder="e.g. Batch #1" class="mt-1 w-full rounded-lg border-gray-300"></div>
                        <div><label class="block text-sm font-semibold">Year</label><input type="number" name="year" required min="1900" max="2100" value="{{ date('Y') }}" class="mt-1 w-full rounded-lg border-gray-300"></div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="block text-sm font-semibold">Period Start (optional)</label><input type="date" name="period_start" class="mt-1 w-full rounded-lg border-gray-300"></div>
                        <div><label class="block text-sm font-semibold">Period End (optional)</label><input type="date" name="period_end" class="mt-1 w-full rounded-lg border-gray-300"></div>
                    </div>
                    <div><label class="block text-sm font-semibold">Linked Batch (optional)</label><select name="batch_id" class="mt-1 w-full rounded-lg border-gray-300"><option value="">None</option>@foreach($batches as $b)<option value="{{ $b->id }}">{{ $b->method }} · Batch {{ $b->batch_number }} ({{ $b->start_date->format('d M Y') }})</option>@endforeach</select></div>
                    <div><label class="block text-sm font-semibold">Alumni Photo</label><input type="file" name="photo" required accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm"></div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="document.getElementById('modal-add-alumni').close()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancel</button>
                        <button type="submit" class="rounded-lg bg-primary px-5 py-2 text-sm font-semibold text-white">Upload Photo</button>
                    </div>
                </form>
            </div>
        </dialog>

        {{-- MODAL: EDIT ALUMNI PHOTO --}}
        <dialog id="modal-edit-alumni" class="w-11/12 max-w-lg rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60">
            <div class="p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-xl font-bold text-primary">Edit Alumni Photo</h3>
                    <form method="dialog"><button aria-label="Close" class="rounded-full px-3 py-1 text-2xl text-slate-500 hover:bg-slate-100">&times;</button></form>
                </div>
                <form id="form-edit-alumni" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf @method('PUT')
                    <div class="flex justify-center rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <img id="edit-alumni-preview" src="" alt="Preview" class="h-40 w-full object-contain">
                    </div>
                    <div><label class="block text-sm font-semibold">NDT Method</label><input id="edit-alumni-method" name="method" required maxlength="100" class="mt-1 w-full rounded-lg border-gray-300"></div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="block text-sm font-semibold">Batch</label><input id="edit-alumni-batch" name="batch" required maxlength="100" class="mt-1 w-full rounded-lg border-gray-300"></div>
                        <div><label class="block text-sm font-semibold">Year</label><input id="edit-alumni-year" type="number" name="year" required min="1900" max="2100" class="mt-1 w-full rounded-lg border-gray-300"></div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="block text-sm font-semibold">Period Start</label><input id="edit-alumni-start" type="date" name="period_start" class="mt-1 w-full rounded-lg border-gray-300"></div>
                        <div><label class="block text-sm font-semibold">Period End</label><input id="edit-alumni-end" type="date" name="period_end" class="mt-1 w-full rounded-lg border-gray-300"></div>
                    </div>
                    <div><label class="block text-sm font-semibold">Linked Batch</label><select id="edit-alumni-batch-id" name="batch_id" class="mt-1 w-full rounded-lg border-gray-300"><option value="">None</option>@foreach($batches as $b)<option value="{{ $b->id }}">{{ $b->method }} · Batch {{ $b->batch_number }} ({{ $b->start_date->format('d M Y') }})</option>@endforeach</select></div>
                    <div><label class="block text-sm font-semibold">Replace Photo</label><input id="edit-alumni-photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm"></div>
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-200">
                        <button type="button" id="btn-delete-alumni" class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">Delete</button>
                        <div class="flex gap-2">
                            <button type="button" onclick="document.getElementById('modal-edit-alumni').close()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Cancel</button>
                            <button type="submit" class="rounded-lg bg-primary px-5 py-2 text-sm font-semibold text-white">Save Changes</button>
                        </div>
                    </div>
                </form>
                <form id="form-delete-alumni" method="POST" class="hidden">@csrf @method('DELETE')</form>
            </div>
        </dialog>
    @endif
</div>

<script>
(() => {
    const tabButtons = document.querySelectorAll('[data-editor-tab]');
    const panels = document.querySelectorAll('[data-editor-panel]');
    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.editorTab;
            tabButtons.forEach((b) => {
                const active = b.dataset.editorTab === target;
                b.className = active
                    ? 'rounded-lg px-4 py-2 text-sm font-semibold transition bg-primary text-white'
                    : 'rounded-lg px-4 py-2 text-sm font-semibold transition bg-white text-slate-700 border border-outline-variant hover:bg-slate-50';
            });
            panels.forEach((p) => { p.hidden = p.dataset.editorPanel !== target; });
        });
    });

    const previewBox = document.getElementById('hero-live-preview');
    const previewEyebrow = document.getElementById('preview-eyebrow');
    const previewHeading = document.getElementById('preview-heading');
    const previewDesc = document.getElementById('preview-description');
    const previewCta = document.getElementById('preview-cta');
    const previewImg = document.getElementById('preview-hero-img');

    const eyebrowInput = document.getElementById('eyebrow');
    const headingInput = document.getElementById('heading');
    const highlightInput = document.getElementById('highlight_word');
    const descInput = document.getElementById('description');
    const ctaInput = document.getElementById('cta_text');
    const bgColorInput = document.getElementById('hero_bg_color');
    const textColorInput = document.getElementById('hero_text_color');
    const accentColorInput = document.getElementById('hero_accent_color');
    const imgInput = document.getElementById('hero_image');

    function escapeHtml(str) {
        return str.replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }

    function renderHeroPreview() {
        const bg = bgColorInput.value;
        const txt = textColorInput.value;
        const acc = accentColorInput.value;
        previewBox.style.backgroundColor = bg;
        previewEyebrow.style.color = acc;
        previewEyebrow.textContent = eyebrowInput.value || 'PT Sarana Quality Teknik';
        previewHeading.style.color = txt;
        previewDesc.style.color = txt;
        previewDesc.textContent = descInput.value;
        previewCta.style.backgroundColor = acc;
        previewCta.textContent = (ctaInput.value || 'Learn more') + ' →';

        document.getElementById('hero_bg_color_hex').textContent = bg;
        document.getElementById('hero_text_color_hex').textContent = txt;
        document.getElementById('hero_accent_color_hex').textContent = acc;

        const headingText = headingInput.value;
        const marker = highlightInput.value.trim();
        if (marker && headingText.toLowerCase().includes(marker.toLowerCase())) {
            const escapedMarker = marker.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const regex = new RegExp(`(${escapedMarker})`, 'i');
            previewHeading.innerHTML = escapeHtml(headingText).replace(regex, `<span style="color:${acc}; text-decoration:underline; text-decoration-thickness:4px; text-underline-offset:6px;">$1</span>`);
        } else {
            previewHeading.textContent = headingText;
        }
    }

    [eyebrowInput, headingInput, highlightInput, descInput, ctaInput, bgColorInput, textColorInput, accentColorInput]
        .forEach((el) => el && el.addEventListener('input', renderHeroPreview));

    function bindFilePreview(inputEl, previewEl, emptyEl) {
        if (!inputEl || !previewEl) return;
        inputEl.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                previewEl.src = ev.target.result;
                previewEl.classList.remove('hidden');
                if (emptyEl) emptyEl.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    }

    bindFilePreview(imgInput, previewImg, null);
    renderHeroPreview();

    function formatIdr(value) {
        const digits = String(value || '').replace(/\D/g, '');
        if (!digits) return '';
        return 'Rp ' + Number(digits).toLocaleString('id-ID');
    }
    document.querySelectorAll('[data-idr-input]').forEach((input) => {
        input.addEventListener('input', () => { input.value = formatIdr(input.value); });
        input.addEventListener('blur', () => { input.value = formatIdr(input.value); });
    });

    const editItemModal = document.getElementById('modal-edit-item');
    const editItemForm = document.getElementById('form-edit-item');
    const deleteItemForm = document.getElementById('form-delete-item');
    const editItemPreview = document.getElementById('edit-item-preview');
    const editItemNoImg = document.getElementById('edit-item-no-img');
    const editItemRemoveWrap = document.getElementById('edit-item-remove-wrap');
    const editItemRemove = document.getElementById('edit-item-remove');
    const editItemFile = document.getElementById('edit-item-image');
    bindFilePreview(editItemFile, editItemPreview, editItemNoImg);

    document.querySelectorAll('[data-edit-item]').forEach((card) => {
        const openModal = () => {
            editItemForm.action = card.dataset.updateAction;
            deleteItemForm.action = card.dataset.deleteAction;
            document.getElementById('edit-item-title').value = card.dataset.title || '';
            document.getElementById('edit-item-badge').value = card.dataset.badge || '';
            document.getElementById('edit-item-price').value = card.dataset.price || '';
            document.getElementById('edit-item-description').value = card.dataset.description || '';
            if (editItemFile) editItemFile.value = '';
            if (editItemRemove) editItemRemove.checked = false;
            if (editItemRemoveWrap) editItemRemoveWrap.classList.toggle('hidden', card.dataset.hasUploaded !== '1');
            if (card.dataset.image) {
                editItemPreview.src = card.dataset.image;
                editItemPreview.classList.remove('hidden');
                editItemNoImg.classList.add('hidden');
            } else {
                editItemPreview.classList.add('hidden');
                editItemNoImg.classList.remove('hidden');
            }
            editItemModal.showModal();
        };
        card.addEventListener('click', openModal);
        card.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openModal(); } });
    });

    const btnDeleteItem = document.getElementById('btn-delete-item');
    if (btnDeleteItem) {
        btnDeleteItem.addEventListener('click', () => {
            if (confirm('Delete this item?')) deleteItemForm.submit();
        });
    }

    const editEqModal = document.getElementById('modal-edit-equipment');
    const editEqForm = document.getElementById('form-edit-equipment');
    const editEqPreview = document.getElementById('edit-eq-preview');
    const editEqFile = document.getElementById('edit-eq-image');
    bindFilePreview(editEqFile, editEqPreview, null);
    if (editEqModal) {
        document.querySelectorAll('[data-edit-equipment]').forEach((card) => {
            const openModal = () => {
                editEqForm.action = card.dataset.action;
                document.getElementById('edit-eq-name').value = card.dataset.name || '';
                document.getElementById('edit-eq-type').value = card.dataset.type || '';
                document.getElementById('edit-eq-category').value = card.dataset.category || '';
                document.getElementById('edit-eq-price').value = card.dataset.price || '';
                document.getElementById('edit-eq-description').value = card.dataset.description || '';
                if (editEqFile) editEqFile.value = '';
                if (card.dataset.image) {
                    editEqPreview.src = card.dataset.image;
                    editEqPreview.classList.remove('hidden');
                } else {
                    editEqPreview.classList.add('hidden');
                }
                editEqModal.showModal();
            };
            card.addEventListener('click', openModal);
            card.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openModal(); } });
        });
    }

    const editConsModal = document.getElementById('modal-edit-consumable');
    const editConsForm = document.getElementById('form-edit-consumable');
    const editConsDesc = document.getElementById('edit-cons-description');
    const editConsPrice = document.getElementById('edit-cons-price');
    const editConsPreview = document.getElementById('edit-cons-preview');
    const editConsFile = document.getElementById('edit-cons-image');
    bindFilePreview(editConsFile, editConsPreview, null);
    let activeConsCode = null;
    if (editConsModal) {
        document.querySelectorAll('[data-edit-consumable]').forEach((card) => {
            const openModal = () => {
                activeConsCode = card.dataset.code;
                document.getElementById('edit-cons-series').textContent = card.dataset.series || '';
                document.getElementById('edit-cons-name').textContent = card.dataset.name || '';
                editConsDesc.value = card.dataset.description || '';
                editConsPrice.value = card.dataset.price || '';
                if (editConsFile) {
                    editConsFile.value = '';
                    editConsFile.name = `product_images[${activeConsCode}]`;
                }
                if (card.dataset.image) {
                    editConsPreview.src = card.dataset.image;
                    editConsPreview.classList.remove('hidden');
                } else {
                    editConsPreview.classList.add('hidden');
                }
                editConsModal.showModal();
            };
            card.addEventListener('click', openModal);
            card.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openModal(); } });
        });
        editConsForm.addEventListener('submit', () => {
            if (activeConsCode) {
                const hidden = document.getElementById('cons-hidden-' + activeConsCode);
                if (hidden) hidden.value = editConsDesc.value;
                const priceHidden = document.getElementById('cons-price-hidden-' + activeConsCode);
                if (priceHidden) priceHidden.value = editConsPrice.value;
            }
        });
    }

    const editAlumniModal = document.getElementById('modal-edit-alumni');
    const editAlumniPreview = document.getElementById('edit-alumni-preview');
    bindFilePreview(document.getElementById('edit-alumni-photo'), editAlumniPreview, null);
    if (editAlumniModal) {
        document.querySelectorAll('[data-edit-alumni]').forEach((card) => {
            const openModal = () => {
                document.getElementById('form-edit-alumni').action = card.dataset.updateAction;
                document.getElementById('form-delete-alumni').action = card.dataset.deleteAction;
                document.getElementById('edit-alumni-method').value = card.dataset.method || '';
                document.getElementById('edit-alumni-batch').value = card.dataset.batch || '';
                document.getElementById('edit-alumni-year').value = card.dataset.year || '';
                document.getElementById('edit-alumni-start').value = card.dataset.periodStart || '';
                document.getElementById('edit-alumni-end').value = card.dataset.periodEnd || '';
                document.getElementById('edit-alumni-batch-id').value = card.dataset.batchId || '';
                document.getElementById('edit-alumni-photo').value = '';
                editAlumniPreview.src = card.dataset.image || '';
                editAlumniModal.showModal();
            };
            card.addEventListener('click', openModal);
            card.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openModal(); } });
        });
        document.getElementById('btn-delete-alumni')?.addEventListener('click', () => {
            if (confirm('Delete this alumni photo?')) document.getElementById('form-delete-alumni').submit();
        });
    }
})();
</script>
@endsection
