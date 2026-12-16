@extends('layouts.dashboard')

@section('content')
    <div class="flex justify-between items-center mb-xl">
        <div>
            <h1 class="font-headline-md text-[32px] text-primary mb-2">Daftar Metode NDT</h1>
            <p class="text-on-surface-variant">Kelola daftar metode NDT dan kode sertifikatnya.</p>
        </div>
        <a href="{{ route('admin.ndt_methods.create') }}" class="px-xl py-3 bg-primary text-on-primary rounded-xl font-label-md uppercase tracking-wider flex items-center shadow-md hover:bg-primary/90 transition-colors">
            <span class="material-symbols-outlined mr-2 text-[20px]">add</span> Tambah Metode
        </a>
    </div>

    @if(session('success'))
        <div class="mb-lg p-4 bg-green-100 border border-green-200 text-green-800 rounded-xl flex items-center">
            <span class="material-symbols-outlined mr-2">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                        <th class="p-md font-medium">Nama Metode</th>
                        <th class="p-md font-medium">Kode Sertifikat</th>
                        <th class="p-md font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($methods as $method)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="p-md font-medium text-on-surface">{{ $method->name }}</td>
                            <td class="p-md font-medium text-primary">
                                <span class="bg-primary-container text-on-primary-container px-2 py-1 rounded-md font-bold">{{ $method->code }}</span>
                            </td>
                            <td class="p-md text-right flex justify-end space-x-2">
                                <a href="{{ route('admin.ndt_methods.edit', $method->id) }}" class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                </a>
                                <form action="{{ route('admin.ndt_methods.destroy', $method->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus metode ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-on-surface-variant hover:text-error transition-colors" title="Delete">
                                        <span class="material-symbols-outlined text-[20px]">delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-xl text-center text-on-surface-variant">Belum ada data metode.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 p-md">
            {{ $methods->links() }}
        </div>
    </div>
@endsection
