@extends('layouts.dashboard')
@section('title', 'Alumni gallery')
@section('workspace', 'Training website')
@section('workspace-navigation')
    <a href="{{ route('dashboard') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Training dashboard</a>
    <a href="{{ route('website-content.edit', 'training') }}" class="block px-md py-sm rounded-lg hover:bg-white/10">Website content</a>
    <a href="{{ route('admin.alumni-gallery.index') }}" aria-current="page" class="block px-md py-sm rounded-lg bg-white/20 font-semibold">Alumni gallery</a>
@endsection
@section('content')
<div class="max-w-5xl mx-auto">
    <h1 class="text-3xl font-bold text-primary">Alumni gallery</h1>
    <p class="mt-2 text-on-surface-variant">Upload training photos and add the method, batch, and year. The public gallery automatically adds the SQT logo and details to each downloadable image.</p>
    @if(session('success'))<p role="status" class="mt-5 rounded-lg bg-green-100 p-4 text-green-800">{{ session('success') }}</p>@endif
    @if($errors->any())<div role="alert" class="mt-5 rounded-lg bg-red-100 p-4 text-red-800"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" action="{{ route('admin.alumni-gallery.store') }}" enctype="multipart/form-data" class="mt-6 space-y-4 rounded-2xl border border-outline-variant bg-white p-6">
        @csrf
        <h2 class="text-xl font-bold">Add alumni photo</h2>
        <div><label for="alumni-photo" class="block font-semibold">Photo</label><input id="alumni-photo" class="mt-2" type="file" name="photo" accept="image/jpeg,image/png,image/webp" required><p class="text-sm text-on-surface-variant">JPG, PNG or WebP, up to 10 MB.</p></div>
        @include('admin.alumni-batch-fields', ['entry' => []])
        <button class="rounded-lg bg-primary px-5 py-3 font-semibold text-white">Add photo</button>
    </form>
    <div class="mt-8 space-y-5">
        @forelse($entries as $entry)
            <div class="rounded-2xl border border-outline-variant bg-white p-6">
                <form method="post" action="{{ route('admin.alumni-gallery.update', $entry['id']) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf @method('PUT')
                    <img src="{{ route('alumni-photo', $entry['id']) }}" alt="Alumni training photo" class="h-40 max-w-full rounded-lg object-contain">
                    @include('admin.alumni-batch-fields', ['entry' => $entry])
                    <label class="block">Replace photo (optional)<input class="mt-2 block" type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
                    <button class="rounded-lg bg-primary px-5 py-2 font-semibold text-white">Save changes</button>
                </form>
                <form method="post" action="{{ route('admin.alumni-gallery.destroy', $entry['id']) }}" class="mt-4" onsubmit="return confirm('Remove this alumni photo?')">@csrf @method('DELETE')<button class="font-semibold text-red-700 underline">Remove photo</button></form>
            </div>
        @empty
            <p class="text-on-surface-variant">No alumni photos have been added yet.</p>
        @endforelse
    </div>
</div>
<script>
document.querySelectorAll('.alumni-batch-fields').forEach(fields => {
    fields.querySelector('.alumni-batch-select').addEventListener('change', event => {
        const option = event.target.selectedOptions[0];
        if (!option.value) return;
        ['method','batch','year','start','end'].forEach(key => { fields.querySelector('.alumni-'+key).value = option.dataset[key] || ''; });
    });
});
</script>
@endsection
