<div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-sm font-semibold text-red-800">
    @foreach (['specification' => 'Product specification', 'sds' => 'MSDS / SDS'] as $type => $label)
        <a href="{{ asset('documents/mr-chemie/'.$sku.'-'.$type.'.pdf') }}" download
           aria-label="Download {{ $product['code'] }} {{ $label }} (English PDF)"
           class="inline-flex items-center gap-1.5 py-2 hover:underline focus-visible:underline">
            <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/></svg>
            {{ $label }}
        </a>
    @endforeach
</div>
