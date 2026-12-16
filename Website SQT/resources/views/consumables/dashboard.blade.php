@extends('layouts.dashboard')

@section('title', 'Consumables dashboard')
@section('workspace', 'NDT Consumables')

@section('workspace-navigation')
    <a href="{{ route('consumables.dashboard') }}" aria-current="page" class="block px-md py-sm rounded-lg bg-white/20 font-semibold">Consumables overview</a>
    <a href="{{ route('consumables.index') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Public catalogue</a>
    <a href="{{ route('dashboard') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Training dashboard</a>
@endsection

@section('content')
    <a href="{{ route('website-content.edit', 'consumables') }}" class="inline-block mb-4 font-semibold text-secondary hover:underline">Edit consumables website content &rarr;</a>
    @php($products = collect(config('consumables')))
    <div class="flex flex-wrap items-center justify-between gap-md mb-xl">
        <div>
            <p class="text-xs uppercase tracking-widest font-semibold text-secondary">MR Chemie</p>
            <h1 class="font-headline-md text-[32px] text-primary mt-2">Consumables overview</h1>
            <p class="text-on-surface-variant mt-2">Sample inventory for the aerosol catalogue. Quantities are shown in cans.</p>
        </div>
        <div class="flex flex-wrap gap-md text-sm font-semibold text-secondary">
            <a href="{{ route('dashboard') }}" class="hover:underline">Training dashboard</a>
            <a href="{{ route('consumables.index') }}" class="hover:underline">View catalogue &rarr;</a>
        </div>
    </div>
    <dl class="grid gap-lg sm:grid-cols-3 mb-xl">
        @foreach (['Product lines' => $products->count(), 'Inspection methods' => $products->pluck('method')->unique()->count(), 'Sample stock (cans)' => $products->sum('sample_stock')] as $label => $value)
            <div class="p-lg bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm">
                <dt class="uppercase text-xs tracking-wider text-on-surface-variant">{{ $label }}</dt>
                <dd class="mt-3 text-[32px] text-primary">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>
    <section class="bg-surface-container-lowest border border-outline-variant rounded-2xl overflow-hidden">
        <h2 class="px-lg py-md text-xl font-semibold border-b border-outline-variant">Product inventory</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-surface-container-low text-on-surface-variant">
                    <tr><th class="px-lg py-3">Product</th><th class="px-md py-3">Method</th><th class="px-md py-3 text-right">Cans</th><th class="px-lg py-3">Documents</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($products as $sku => $product)
                        <tr>
                            <th scope="row" class="px-lg py-md"><span class="block whitespace-nowrap">{{ $product['code'] }}</span><span class="text-on-surface-variant font-normal">{{ $product['name'] }}</span></th>
                            <td class="px-md py-md">{{ $product['method'] }}</td>
                            <td class="px-md py-md text-right tabular-nums">{{ $product['sample_stock'] }}</td>
                            <td class="px-lg py-md">@include('consumables.downloads')</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
