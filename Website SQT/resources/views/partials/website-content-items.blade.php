@php($customItems = website_hero_stored($section, 'content_items', []))
@if(is_array($customItems) && count($customItems))
<section class="mx-auto max-w-7xl px-6 py-10 sm:px-8">
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($customItems as $item)
            @php($itemImg = !empty($item['image']) ? route('website-content-item-image', [$section, $item['id']]) : (!empty($item['default_image']) ? asset($item['default_image']) : ''))
            <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                @if($itemImg)
                    <div class="flex h-48 items-center justify-center bg-slate-50 p-4 border-b border-slate-100">
                        <img src="{{ $itemImg }}" alt="{{ $item['title'] }}" class="h-full w-full object-contain">
                    </div>
                @endif
                <div class="flex flex-1 flex-col p-5">
                    @if(!empty($item['badge']))
                        <span class="inline-block w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-brand-700">{{ $item['badge'] }}</span>
                    @endif
                    <h3 class="mt-2 text-lg font-bold text-slate-900">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['description'] }}</p>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif
