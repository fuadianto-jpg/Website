@php($entry = $entry ?? [])
<div class="alumni-batch-fields space-y-4">
    <label class="block">Choose an existing batch (optional)
        <select name="batch_id" class="alumni-batch-select mt-1 w-full rounded-lg border-gray-300">
            <option value="">Enter details manually</option>
            @foreach($batches as $batch)
                <option value="{{ $batch->id }}" @selected(($entry['batch_id'] ?? old('batch_id')) == $batch->id)
                    data-method="{{ implode(' & ', $batch->getIndividualMethods()) }} {{ $batch->level }}"
                    data-batch="{{ $batch->method }}"
                    data-start="{{ $batch->start_date?->format('Y-m-d') }}"
                    data-end="{{ $batch->end_date?->format('Y-m-d') }}"
                    data-year="{{ $batch->start_date?->format('Y') }}">
                    {{ $batch->method }} · {{ $batch->start_date?->format('d M Y') }} – {{ $batch->end_date?->format('d M Y') }}
                </option>
            @endforeach
        </select>
    </label>
    <p class="text-sm text-on-surface-variant">Selecting a batch fills the details below. You can adjust them before saving.</p>
    <div class="grid gap-4 sm:grid-cols-3"><label>Training method<input class="alumni-method mt-1 w-full rounded-lg border-gray-300" name="method" maxlength="100" required value="{{ $entry['method'] ?? old('method') }}" placeholder="e.g. PT & MT Level II"></label><label>Batch<input class="alumni-batch mt-1 w-full rounded-lg border-gray-300" name="batch" maxlength="100" required value="{{ $entry['batch'] ?? old('batch') }}" placeholder="e.g. 01"></label><label>Year<input class="alumni-year mt-1 w-full rounded-lg border-gray-300" name="year" type="number" min="1900" max="2100" required value="{{ $entry['year'] ?? old('year', date('Y')) }}"></label></div>
    <div class="grid gap-4 sm:grid-cols-2"><label>Period start<input class="alumni-start mt-1 w-full rounded-lg border-gray-300" name="period_start" type="date" value="{{ $entry['period_start'] ?? old('period_start') }}"></label><label>Period end<input class="alumni-end mt-1 w-full rounded-lg border-gray-300" name="period_end" type="date" value="{{ $entry['period_end'] ?? old('period_end') }}"></label></div>
</div>
