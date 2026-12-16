@extends('layouts.dashboard')
@section('title', 'Equipment catalogue')
@section('workspace', 'Equipment website')
@section('workspace-navigation')
    <a href="{{ route('website-content.edit', 'equipment') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Website content</a>
    <a href="{{ route('equipment-catalog.index') }}" aria-current="page" class="block px-md py-sm rounded-lg bg-white/20 font-semibold">Equipment catalogue</a>
    <a href="{{ route('equipment') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">View public page</a>
@endsection
@section('content')
<div class="mx-auto max-w-5xl">
    <p class="text-xs font-semibold uppercase tracking-widest text-secondary">Equipment dashboard</p>
    <h1 class="mt-2 text-3xl font-bold text-primary">Equipment catalogue</h1>
    <p class="mt-2 text-on-surface-variant">Add products and update their details or photos. Changes appear on the Equipment page.</p>
    @if(session('success'))<p role="status" class="mt-5 rounded-lg bg-green-100 p-4 text-green-800">{{ session('success') }}</p>@endif
    @if($errors->any())<div role="alert" class="mt-5 rounded-lg bg-red-100 p-4 text-red-800"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <details class="mt-6 rounded-2xl border border-outline-variant bg-white p-6" @if($errors->any()) open @endif>
        <summary class="cursor-pointer text-xl font-bold text-primary">+ Add product</summary>
        <form method="POST" enctype="multipart/form-data" action="{{ route('equipment-catalog.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
            @csrf
            @include('admin.partials.equipment-product-fields', ['product' => null])
            <div class="sm:col-span-2"><button class="rounded-lg bg-primary px-5 py-3 font-semibold text-white">Add product</button></div>
        </form>
    </details>
    @foreach($categories as $slug => $category)
        <section class="mt-8"><h2 class="text-xl font-bold text-primary">{{ $category['title'] }}</h2>
        <div class="mt-4 space-y-3">
        @foreach($category['products'] as $product)
            <details class="rounded-xl border border-outline-variant bg-white p-5">
                <summary class="cursor-pointer font-semibold">{{ $product['name'] }} <span class="ml-2 text-sm font-normal text-on-surface-variant">Edit product</span></summary>
                <form method="POST" enctype="multipart/form-data" action="{{ route('equipment-catalog.update', $product['code']) }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                    @csrf @method('PUT')
                    @include('admin.partials.equipment-product-fields', ['product' => $product, 'selectedCategory' => $slug])
                    <div class="sm:col-span-2"><button class="rounded-lg bg-primary px-5 py-3 font-semibold text-white">Save product</button></div>
                </form>
            </details>
        @endforeach
        </div></section>
    @endforeach
</div>
@endsection
