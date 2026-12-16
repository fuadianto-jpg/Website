@extends('layouts.dashboard')
@section('title', ucfirst($section).' website content')
@section('workspace', ucfirst($section).' website')
@section('workspace-navigation')
    <a href="{{ route('website-content.edit', $section) }}" aria-current="page" class="block px-md py-sm rounded-lg bg-white/20 font-semibold">Website content</a>
    @if($section === 'training')<a href="{{ route('dashboard') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Training dashboard</a><a href="{{ route('admin.batches.index') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Training schedule</a><a href="{{ route('admin.alumni-gallery.index') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Alumni gallery</a>@endif
    @if($section === 'consumables')<a href="{{ route('consumables.dashboard') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Consumables overview</a>@endif
    @if($section === 'equipment')<a href="{{ route('equipment-catalog.index') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Equipment catalogue</a>@endif
    <a href="{{ $section === 'consumables' ? route('consumables.index') : route($section) }}" class="block px-md py-sm rounded-lg hover:bg-white/10">View public page</a>
@endsection
@section('content')
<div class="max-w-4xl mx-auto">
    <p class="text-xs uppercase tracking-widest font-semibold text-secondary">Website content</p>
    <h1 class="mt-2 text-3xl font-bold text-primary">{{ ucfirst($section) }} dashboard</h1>
    <p class="mt-2 text-on-surface-variant">Edit the text shown on the public {{ $section }} page. Changes appear after saving.</p>
    @if(session('success'))<p role="status" class="mt-5 rounded-lg bg-green-100 p-4 text-green-800">{{ session('success') }}</p>@endif
    @if($errors->any())<div role="alert" class="mt-5 rounded-lg bg-red-100 p-4 text-red-800"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" enctype="multipart/form-data" action="{{ route('website-content.update', $section) }}" class="mt-6 space-y-6 rounded-2xl border border-outline-variant bg-white p-6 shadow-sm">
        @csrf @method('PUT')
        <div><label for="heading" class="block font-semibold">Page heading</label><input id="heading" name="heading" value="{{ old('heading', $data['heading']) }}" maxlength="160" required class="mt-2 w-full rounded-lg border-gray-300"></div>
        <div><label for="description" class="block font-semibold">Page introduction</label><textarea id="description" name="description" rows="4" maxlength="2000" required class="mt-2 w-full rounded-lg border-gray-300">{{ old('description', $data['description']) }}</textarea></div>
        <div class="border-t border-gray-200 pt-6"><label for="hero_image" class="block font-semibold">Hero image</label><p class="mt-1 text-sm text-on-surface-variant">Upload a JPG, PNG, or WebP image up to 5 MB. Leave empty to keep the current image.</p>
            @if(!empty($data['hero_image']))<img src="{{ route('website-image', $section) }}" alt="Current {{ $section }} hero image" class="mt-3 h-40 max-w-full rounded-lg object-contain"><label class="mt-3 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_hero_image" value="1"> Restore the default image</label>@else<p class="mt-2 text-sm text-on-surface-variant">Using the default illustration.</p>@endif
            <input id="hero_image" type="file" name="hero_image" accept="image/jpeg,image/png,image/webp" class="mt-3 block w-full text-sm">
        </div>
        @if($section === 'consumables')
            <fieldset class="space-y-4 border-t border-gray-200 pt-6"><legend class="text-xl font-semibold">Product descriptions</legend><p class="text-sm text-on-surface-variant">These descriptions appear in the catalogue and product pop-ups.</p>
            @foreach($catalog as $product)
                <div><label for="product-{{ $loop->index }}" class="block font-semibold">{{ $product['name'] ?? $product['code'] }}</label><textarea id="product-{{ $loop->index }}" name="products[{{ $product['code'] }}]" rows="2" maxlength="1000" required class="mt-2 w-full rounded-lg border-gray-300">{{ old('products.'.$product['code'], $data['products'][$product['code']] ?? $product['description']) }}</textarea>
                @if($section === 'equipment')
                    @if(!empty($data['product_images'][$product['code']]))<img src="{{ route('equipment-product-image', $product['code']) }}" alt="Current photo of {{ $product['name'] }}" class="mt-3 h-28 max-w-full object-contain">@endif
                    <label for="product-image-{{ $loop->index }}" class="mt-3 block text-sm font-semibold">Product photo</label>
                    <input id="product-image-{{ $loop->index }}" type="file" name="product_images[{{ $product['code'] }}]" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm">
                    <p class="mt-1 text-sm text-on-surface-variant">JPG, PNG or WebP, up to 5 MB. Leave empty to keep the current photo.</p>
                @endif
                </div>
            @endforeach
            </fieldset>
        @endif
        <button type="submit" class="rounded-lg bg-primary px-5 py-3 font-semibold text-white hover:opacity-90">Save changes</button>
    </form>
</div>
@endsection
