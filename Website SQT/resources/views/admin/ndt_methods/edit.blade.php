@extends('layouts.dashboard')

@section('content')
    <div class="mb-xl">
        <a href="{{ route('admin.ndt_methods.index') }}" class="inline-flex items-center text-sm text-on-surface-variant hover:text-primary mb-4">
            <span class="material-symbols-outlined text-[18px] mr-1">arrow_back</span> Kembali
        </a>
        <h1 class="font-headline-md text-[32px] text-primary mb-2">Edit Metode NDT</h1>
        <p class="text-on-surface-variant">Ubah nama metode NDT atau kode sertifikatnya.</p>
    </div>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden max-w-3xl">
        <div class="p-8 text-on-surface">
            <form action="{{ route('admin.ndt_methods.update', $method->id) }}" method="POST">
                @csrf
                @method('PUT')
                        
                        <div class="mb-6">
                            <label for="name" class="block font-label-md text-label-md text-on-surface-variant mb-2">Nama Metode <span class="text-error">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $method->name) }}" class="w-full rounded-xl border-outline-variant focus:border-primary focus:ring focus:ring-primary/20 bg-surface text-on-surface" required>
                            <p class="text-xs text-on-surface-variant mt-1">Gunakan nama yang jelas karena ini yang akan dipilih saat membuat Batch.</p>
                            @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-8">
                            <label for="code" class="block font-label-md text-label-md text-on-surface-variant mb-2">Kode Sertifikat <span class="text-error">*</span></label>
                            <input type="text" name="code" id="code" value="{{ old('code', $method->code) }}" class="w-full rounded-xl border-outline-variant focus:border-primary focus:ring focus:ring-primary/20 bg-surface text-on-surface" required>
                            <p class="text-xs text-on-surface-variant mt-1">Kode ini akan digunakan untuk men-generate nomor sertifikat (misal: 1234/<span class="font-bold text-primary">MT</span>/N/26).</p>
                            @error('code') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex justify-end space-x-3 pt-6 border-t border-outline-variant/30">
                            <a href="{{ route('admin.ndt_methods.index') }}" class="px-6 py-2.5 bg-surface-container hover:bg-surface-container-highest text-on-surface rounded-full font-medium transition-colors border border-outline-variant/50">Batal</a>
                            <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-primary/90 text-on-primary rounded-full font-medium transition-colors shadow-sm">Simpan Perubahan</button>
                        </div>
            </form>
        </div>
    </div>
@endsection
