@extends('layouts.dashboard')

@section('content')
<div class="mb-xl">
    <h1 class="font-headline-md text-[32px] text-primary mb-2">Application Settings</h1>
    <p class="text-on-surface-variant">Customize the name and branding logo of the CertiNDT application.</p>
</div>

@if(session('success'))
    <div class="mb-lg p-4 bg-green-100 border border-green-200 text-green-800 rounded-xl flex items-center">
        <span class="material-symbols-outlined mr-2">check_circle</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden max-w-2xl">
    <div class="p-6 border-b border-outline-variant bg-surface-container-low">
        <h2 class="font-headline-sm text-primary text-xl">App Branding</h2>
    </div>
    
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf
        
        <div>
            <label for="app_name" class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Application Name</label>
            <input type="text" name="app_name" id="app_name" value="{{ old('app_name', settings('app_name', 'CertiNDT')) }}" required 
                   class="w-full rounded-xl border-outline-variant bg-surface-container-lowest focus:ring-primary focus:border-primary text-base py-3 px-4 text-on-surface shadow-sm">
            @error('app_name')
                <p class="text-xs text-error mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Application Logo</label>
            
            <div class="flex items-center space-x-6">
                <!-- Current Logo Preview -->
                <div class="w-20 h-20 bg-surface-container rounded-xl flex items-center justify-center border border-outline-variant overflow-hidden shadow-inner">
                    @if(settings('app_logo'))
                        <img src="{{ asset('storage/' . settings('app_logo')) }}" alt="Logo" class="w-full h-full object-contain">
                    @else
                        <span class="material-symbols-outlined text-[40px] text-on-surface-variant/40">image</span>
                    @endif
                </div>
                
                <!-- Upload Input -->
                <div class="flex-grow">
                    <input type="file" name="app_logo" id="app_logo" accept="image/*" class="hidden" onchange="previewImage(this)">
                    <button type="button" onclick="document.getElementById('app_logo').click()" 
                            class="px-xl py-3 bg-surface-container text-on-surface-variant border border-outline-variant rounded-xl font-label-md uppercase tracking-wider flex items-center shadow-sm hover:bg-surface-container-high transition-colors cursor-pointer">
                        <span class="material-symbols-outlined mr-2 text-[20px]">cloud_upload</span> Choose New Logo
                    </button>
                    <p class="text-xs text-on-surface-variant mt-2">Recommended: Square image (PNG, JPG, SVG, WebP), max 2MB.</p>
                </div>
            </div>
            @error('app_logo')
                <p class="text-xs text-error mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Live Preview Modal-like area if new file selected -->
        <div id="new-preview-container" class="hidden border border-dashed border-primary/40 rounded-xl p-4 bg-primary/5 flex items-center space-x-4">
            <div class="w-16 h-16 bg-white rounded-xl flex items-center justify-center border border-outline-variant overflow-hidden shadow-sm">
                <img id="new-logo-preview" src="#" alt="New Logo Preview" class="w-full h-full object-contain">
            </div>
            <div>
                <h4 class="font-label-md text-primary font-semibold">New Logo Selected</h4>
                <p class="text-xs text-on-surface-variant">Save changes to update branding across the app.</p>
            </div>
        </div>

        <div class="pt-4 border-t border-outline-variant flex justify-end">
            <button type="submit" class="px-xl py-3 bg-primary text-on-primary rounded-xl font-label-md uppercase tracking-wider flex items-center shadow-md hover:bg-primary/90 transition-colors">
                <span class="material-symbols-outlined mr-2 text-[20px]">save</span> Save Changes
            </button>
        </div>
    </form>
</div>

<!-- Backup & Restore Section -->
<div class="mt-8 bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden max-w-2xl">
    <div class="p-6 border-b border-outline-variant bg-surface-container-low">
        <h2 class="font-headline-sm text-primary text-xl">Backup & Restore Data</h2>
    </div>
    
    <div class="p-6 space-y-6">
        @if(session('error'))
            <div class="p-4 bg-red-100 border border-red-200 text-red-800 rounded-xl flex items-center">
                <span class="material-symbols-outlined mr-2">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Backup Form -->
        <div class="pb-6 border-b border-outline-variant">
            <h3 class="font-title-md text-on-surface mb-2 font-semibold">Backup Database & Files</h3>
            <p class="text-sm text-on-surface-variant mb-4">Export database records and uploaded files (photos, PDFs, and proof of payments) into a single zip archive.</p>
            
            <form id="backupForm" action="{{ route('admin.settings.backup') }}" method="GET" class="flex items-end space-x-4">
                <div class="flex-grow">
                    <label for="backup_year" class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">File Backup Scope (Year)</label>
                    <select name="year" id="backup_year" class="w-full rounded-xl border-outline-variant bg-surface-container-lowest focus:ring-primary focus:border-primary text-base py-3 px-4 text-on-surface shadow-sm">
                        <option value="all">All Years (Full Backup)</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}">{{ $year }} Only</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-xl py-3 bg-primary text-on-primary rounded-xl font-label-md uppercase tracking-wider flex items-center shadow-md hover:bg-primary/90 transition-colors cursor-pointer h-[50px]">
                    <span class="material-symbols-outlined mr-2 text-[20px]">download_for_offline</span> Download Backup
                </button>
            </form>
        </div>

        <!-- Restore Form -->
        <div>
            <h3 class="font-title-md text-on-surface mb-2 font-semibold">Restore Data</h3>
            <p class="text-sm text-on-surface-variant mb-4">Upload a previously downloaded backup zip file to restore database and files.</p>
            
            <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl flex items-start mb-4">
                <span class="material-symbols-outlined mr-2 mt-0.5 text-[20px]">warning</span>
                <div class="text-xs">
                    <strong>Peringatan!</strong> Tindakan ini akan menghapus database saat ini dan menimpanya dengan data dari file backup. Pastikan Anda mengunggah file backup yang tepat.
                </div>
            </div>

            <form action="{{ route('admin.settings.restore') }}" method="POST" enctype="multipart/form-data" class="flex items-end space-x-4">
                @csrf
                <div class="flex-grow">
                    <label for="backup_file" class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Upload Backup (.zip)</label>
                    <input type="file" name="backup_file" id="backup_file" accept=".zip" required
                           class="w-full rounded-xl border border-outline-variant bg-surface-container-lowest focus:ring-primary focus:border-primary text-base py-2 px-4 text-on-surface shadow-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-surface-container file:text-on-surface file:cursor-pointer">
                    @error('backup_file')
                        <p class="text-xs text-error mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit"
                        class="px-xl py-3 bg-red-600 text-white rounded-xl font-label-md uppercase tracking-wider flex items-center shadow-md hover:bg-red-700 transition-colors cursor-pointer h-[50px]">
                    <span class="material-symbols-outlined mr-2 text-[20px]">restore</span> Restore Data
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Backup Files List -->
@if($backupFiles->count() > 0)
<div class="mt-8 bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden max-w-2xl">
    <div class="p-6 border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
        <h2 class="font-headline-sm text-primary text-xl">File Backup Tersedia</h2>
        <span class="text-sm text-on-surface-variant">{{ $backupFiles->count() }} file</span>
    </div>
    <div class="p-6">
        <p class="text-sm text-on-surface-variant mb-4">Klik tombol <strong>Download</strong> di bawah untuk mengunduh file backup ke komputer Anda.</p>
        <div class="space-y-3">
            @foreach($backupFiles as $backup)
            <div class="flex items-center justify-between p-4 bg-surface-container rounded-xl border border-outline-variant">
                <div class="flex items-center space-x-3">
                    <span class="material-symbols-outlined text-primary text-[24px]">folder_zip</span>
                    <div>
                        <p class="font-medium text-on-surface text-sm">{{ $backup['name'] }}</p>
                        <p class="text-xs text-on-surface-variant">{{ $backup['size'] }} MB &bull; {{ $backup['created_at'] }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('admin.settings.backup.download', ['filename' => $backup['name']]) }}"
                       class="px-4 py-2 bg-primary text-on-primary rounded-xl text-xs font-semibold flex items-center hover:bg-primary/90 transition-colors shadow-sm">
                        <span class="material-symbols-outlined mr-1 text-[16px]">download</span> Download
                    </a>
                    <form action="{{ route('admin.settings.backup.delete', ['filename' => $backup['name']]) }}" method="POST" onsubmit="return confirm('Hapus file backup ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-2 bg-red-100 text-red-700 rounded-xl text-xs font-semibold flex items-center hover:bg-red-200 transition-colors">
                            <span class="material-symbols-outlined text-[16px]">delete</span>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<script>
function previewImage(input) {
    const container = document.getElementById('new-preview-container');
    const preview = document.getElementById('new-logo-preview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        container.classList.add('hidden');
    }
}
</script>
@endsection
