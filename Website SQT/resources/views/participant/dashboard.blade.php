@extends('layouts.dashboard')

@section('content')

@if(isset($isAdminView) && $isAdminView)
    <div class="mb-lg p-4 bg-yellow-100 border border-yellow-200 text-yellow-800 rounded-xl flex items-center shadow-sm">
        <span class="material-symbols-outlined mr-2">admin_panel_settings</span>
        <div>
            <strong>Admin View Mode.</strong> Anda sedang melihat dashboard milik peserta <strong>{{ $dashboardUser->name }}</strong>. Segala bentuk form/input pada halaman ini hanya sebagai *preview* dan tidak disarankan untuk disubmit oleh admin.
            <a href="{{ route('admin.participants.index') }}" class="ml-2 underline hover:text-yellow-900 font-semibold">Kembali ke daftar participants</a>
        </div>
    </div>
@endif

@if(session('success'))
    <div class="mb-lg p-4 bg-green-100 border border-green-200 text-green-800 rounded-xl flex items-center">
        <span class="material-symbols-outlined mr-2">check_circle</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="mb-lg p-4 bg-red-100 border border-red-200 text-red-800 rounded-xl flex items-center">
        <span class="material-symbols-outlined mr-2">error</span>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if(!$participant)
    <!-- Profile Completion Form / Program Selection -->
    <div class="max-w-3xl mx-auto bg-surface-container-lowest border border-outline-variant rounded-3xl p-xl shadow-lg">
        <div class="text-center mb-xl">
            <div class="inline-flex items-center justify-center p-4 bg-secondary/10 rounded-full mb-md">
                <span class="material-symbols-outlined text-[40px] text-secondary">assignment_ind</span>
            </div>
            <h1 class="font-headline-md text-[28px] text-primary">Complete Your NDT Profile</h1>
            <p class="text-on-surface-variant mt-2">Provide your details and upload the required documents to register for NDT training batches.</p>
        </div>

        @if ($errors->any())
            <div class="mb-lg p-4 bg-red-100 border border-red-200 text-red-800 rounded-xl">
                <div class="flex items-center mb-2 font-semibold">
                    <span class="material-symbols-outlined mr-2">error_outline</span>
                    <span>Pendaftaran Gagal. Silakan periksa kembali berkas/data Anda:</span>
                </div>
                <ul class="list-disc list-inside text-sm space-y-1 pl-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('participant.store') }}" method="POST" class="space-y-lg">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-lg">
                <div>
                    <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Full Name</label>
                    <input name="name" type="text" required value="{{ old('name', $dashboardUser->name) }}"
                           class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3 @error('name') border-error @enderror"
                           placeholder="Your Full Name">
                    @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">WhatsApp/Phone Number</label>
                    <input name="phone" type="text" required value="{{ old('phone') }}"
                           class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3 @error('phone') border-error @enderror"
                           placeholder="e.g. 08123456789">
                    @error('phone') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-lg">
                <div>
                    <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Company (Optional)</label>
                    <input name="company" type="text" value="{{ old('company') }}"
                           class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3"
                           placeholder="Company Name">
                </div>
                <div>
                    <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Registration Type</label>
                    <select name="registration_type" id="registration_type" 
                            onchange="
                                document.getElementById('certification_fields').classList.toggle('hidden', this.value !== 'certification');
                                document.getElementById('recertification_fields').classList.toggle('hidden', this.value !== 'recertification');
                            " required
                            class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                        <option value="certification" {{ old('registration_type') === 'certification' ? 'selected' : '' }}>Initial</option>
                        <option value="recertification" {{ old('registration_type') === 'recertification' ? 'selected' : '' }}>Renewal</option>
                    </select>
                </div>
            </div>

            <!-- Certification fields -->
            <div id="certification_fields" class="space-y-lg">
                <div>
                    <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Select Training Batch(es)</label>
                    <div class="space-y-3 bg-surface-container rounded-xl p-4 @error('batch_ids') border border-error @enderror">
                        <div class="space-y-2 pl-2">
                            @foreach($certificationBatches as $batch)
                                <label class="flex items-center space-x-3 cursor-pointer">
                                    <input type="checkbox" name="batch_ids[]" value="{{ $batch->id }}" class="batch-checkbox w-5 h-5 rounded text-secondary focus:ring-secondary border-outline-variant/50" data-method="{{ strtolower($batch->method) }}">
                                    <span class="text-on-surface">{{ $batch->method }} - {{ $batch->level }} ({{ $batch->start_date->format('d M Y') }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    @error('batch_ids') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Re-certification fields -->
            <div id="recertification_fields" class="hidden space-y-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Select Batch for Renewal</label>
                        <div class="space-y-3 bg-surface-container rounded-xl p-4 @error('recert_batch_ids') border border-error @enderror">
                            @foreach($recertificationBatches as $batch)
                                <label class="flex items-center space-x-3 cursor-pointer">
                                    <input type="checkbox" name="recert_batch_ids[]" value="{{ $batch->id }}" class="w-5 h-5 rounded text-secondary focus:ring-secondary border-outline-variant/50">
                                    <span class="text-on-surface font-medium">{{ $batch->method }} ({{ $batch->level }})</span>
                                    <span class="text-on-surface-variant text-sm ml-2">- {{ \Carbon\Carbon::parse($batch->start_date)->format('M Y') }}</span>
                                </label>
                            @endforeach
                            @if($recertificationBatches->isEmpty())
                                <p class="text-on-surface-variant text-sm italic">No renewal batches available at the moment.</p>
                            @endif
                        </div>
                        @error('recert_batch_ids') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Preferred Date</label>
                        <input type="date" name="recert_date" required class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                        <p class="text-xs text-on-surface-variant mt-2">Tentukan tanggal mulai yang Anda inginkan.</p>
                        @error('recert_date') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-4 rounded-xl bg-primary text-on-primary hover:bg-primary/90 transition-colors font-label-md text-label-md uppercase tracking-widest shadow-md hover:shadow-lg">
                Submit Registration
            </button>
        </form>
    </div>
@else
    @php
        $activeReg = $registrations->first();
    @endphp

    @if(!$activeReg)
        <div class="text-center py-12">
            <span class="material-symbols-outlined text-[48px] text-on-surface-variant mb-4">school</span>
            <h2 class="text-xl font-medium text-primary">No Active Programs</h2>
            <p class="text-on-surface-variant mt-2">You are registered as a participant, but haven't enrolled in a batch yet.</p>
            <a href="{{ route('home') }}#schedule" class="mt-4 inline-block px-lg py-sm bg-primary text-on-primary rounded-xl font-label-md">Browse Batches</a>
        </div>
    @else
        <div class="mb-xl flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="font-headline-md text-[32px] text-primary mb-2">Welcome back, {{ $dashboardUser->name }}.</h1>
                <p class="text-on-surface-variant text-lg">You are currently enrolled in: 
                    <strong>
                        {{ $registrations->pluck('method')->unique()->implode(' & ') }}
                        ({{ $activeReg->registration_type === 'recertification' ? 'Renewal' : 'Initial' }})
                    </strong>.
                </p>
            </div>
            <div>
                <button onclick="document.getElementById('addMethodModal').classList.remove('hidden')" class="px-6 py-3 bg-secondary text-on-secondary rounded-xl font-label-md uppercase tracking-wider shadow-md hover:bg-secondary/90 transition-colors flex items-center">
                    <span class="material-symbols-outlined mr-2">add_circle</span> Tambah Batch Baru
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-xl mb-xl">
            <!-- Profile Info Block -->
            <div class="lg:col-span-2 bg-surface-container-lowest border border-outline-variant rounded-2xl p-lg shadow-sm">
                <h2 class="font-headline-sm text-primary mb-4 flex items-center">
                    <span class="material-symbols-outlined mr-2">person</span> Informasi Profil
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-on-surface-variant text-xs uppercase tracking-wider mb-1">Nama Lengkap</p>
                        <p class="font-medium text-on-surface">{{ $dashboardUser->name }}</p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant text-xs uppercase tracking-wider mb-1">Email</p>
                        <p class="font-medium text-on-surface">{{ $dashboardUser->email }}</p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant text-xs uppercase tracking-wider mb-1">No. WhatsApp/Telepon</p>
                        <p class="font-medium text-on-surface">{{ $participant->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant text-xs uppercase tracking-wider mb-1">Perusahaan</p>
                        <p class="font-medium text-on-surface">{{ $participant->company ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Need Assistance Block -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-lg shadow-sm">
                <h2 class="font-headline-sm text-primary mb-3">Need Assistance?</h2>
                <p class="text-sm text-on-surface-variant mb-6">Our training coordinators are here to help you with any issues.</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-surface-container-high rounded-full mr-4 flex items-center justify-center text-on-surface-variant">
                        <span class="material-symbols-outlined">support_agent</span>
                    </div>
                    <div>
                        <p class="font-medium text-on-surface text-sm">Sarah Jenkins</p>
                        <p class="text-secondary text-sm">support@certindt.com</p>
                    </div>
                </div>
            </div>
        </div>

        <h3 class="font-headline-sm text-primary mb-3 mt-8 border-t border-outline-variant pt-6">Log Program / Batch</h3>
        <div class="space-y-3 mb-8">
            @foreach($groupedRegistrations as $batchId => $regs)
                @php
                    $firstReg = $regs->first();
                    $isVerified = in_array($firstReg->status, ['menunggu_pembayaran', 'menunggu_verifikasi_pembayaran', 'lunas']);
                    $isPaid = $firstReg->status === 'lunas';
                    $isActive = isset($activeReg) && $activeReg->batch_id == $batchId;
                    
                    $statusColor = 'bg-surface-container text-on-surface-variant';
                    $statusText = 'Registered';
                    
                    if ($isVerified && !$isPaid) {
                        $statusColor = 'bg-yellow-100 text-yellow-800';
                        $statusText = 'Pending Payment';
                    } elseif ($isPaid) {
                        $statusColor = 'bg-green-100 text-green-800';
                        $statusText = 'Paid / Training Ready';
                    }
                    
                    $batchName = $firstReg->batch ? ($firstReg->batch->method . ' ' . $firstReg->batch->level) : ('Batch ' . $firstReg->batch_id);
                    $methodsList = $regs->pluck('method')->implode(', ');
                @endphp

                @if($isActive)
                <div class="flex items-center justify-between bg-primary/5 border border-primary rounded-xl p-4 shadow-sm group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-primary text-on-primary rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-[24px]">history_edu</span>
                        </div>
                        <div>
                            <h3 class="font-headline-sm text-primary mb-1">{{ $batchName }} <span class="text-xs bg-primary text-white px-2 py-1 rounded ml-2">Menampilkan Detail</span></h3>
                            <p class="text-on-surface-variant text-sm">
                                @if($firstReg->batch)
                                    Periode: {{ $firstReg->batch->start_date->format('d M Y') }} - {{ $firstReg->batch->end_date->format('d M Y') }} &bull; 
                                @endif
                                Metode: {{ $methodsList }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 text-right">
                        <div class="hidden sm:block">
                            <span class="inline-block px-2 py-1 rounded text-[10px] font-label-md uppercase mb-1 {{ $statusColor }}">
                                {{ $statusText }}
                            </span>
                            <p class="text-on-surface-variant text-xs">{{ $firstReg->created_at->format('d M Y') }}</p>
                        </div>
                        <span class="material-symbols-outlined text-primary">check_circle</span>
                    </div>
                </div>
                @else
                <a href="{{ route('participant.registration.show', $firstReg->id) }}" class="flex items-center justify-between bg-surface-container-lowest border border-outline-variant hover:border-primary rounded-xl p-4 shadow-sm hover:shadow-md transition-all group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-primary/10 text-primary rounded-full flex items-center justify-center group-hover:bg-primary group-hover:text-on-primary transition-colors flex-shrink-0">
                            <span class="material-symbols-outlined text-[24px]">history_edu</span>
                        </div>
                        <div>
                            <h3 class="font-headline-sm text-primary mb-1">{{ $batchName }}</h3>
                            <p class="text-on-surface-variant text-sm">
                                @if($firstReg->batch)
                                    Periode: {{ $firstReg->batch->start_date->format('d M Y') }} - {{ $firstReg->batch->end_date->format('d M Y') }} &bull; 
                                @endif
                                Metode: {{ $methodsList }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 text-right">
                        <div class="hidden sm:block">
                            <span class="inline-block px-2 py-1 rounded text-[10px] font-label-md uppercase mb-1 {{ $statusColor }}">
                                {{ $statusText }}
                            </span>
                            <p class="text-on-surface-variant text-xs">{{ $firstReg->created_at->format('d M Y') }}</p>
                        </div>
                        <span class="material-symbols-outlined text-secondary group-hover:translate-x-1 transition-transform">arrow_forward_ios</span>
                    </div>
                </a>
                @endif
            @endforeach
        </div>

        @if(isset($activeReg))
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-xl mb-xl border-t border-outline-variant pt-6 mt-8">
                <!-- Main Column -->
                <div class="lg:col-span-2 space-y-xl">
                    @include('participant.partials.lifecycle_docs')
                </div>
                <!-- Right Sidebar -->
                <div class="space-y-xl" id="payment-section">
                    @include('participant.partials.invoice_details')
                </div>
            </div>
        @endif
    @endif
@endif



<!-- Add Method Modal -->
<div id="addMethodModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
    <div class="bg-surface-container-lowest w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        <div class="p-lg border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
            <h2 class="font-headline-sm text-primary">Form Registrasi Batch Baru</h2>
            <button onclick="document.getElementById('addMethodModal').classList.add('hidden')" class="text-on-surface-variant hover:text-error transition-colors">
                <span class="material-symbols-outlined text-[28px]">close</span>
            </button>
        </div>
        <div class="p-lg overflow-y-auto">
            <form action="{{ route('participant.add_registration') }}" method="POST" id="addMethodForm" class="space-y-lg">
                @csrf
                
                <div>
                    <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Registration Type</label>
                    <select name="registration_type" id="modal_registration_type" 
                            onchange="
                                document.getElementById('modal_certification_fields').classList.toggle('hidden', this.value !== 'certification');
                                document.getElementById('modal_recertification_fields').classList.toggle('hidden', this.value !== 'recertification');
                            " required
                            class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                        <option value="certification">Initial</option>
                        <option value="recertification">Renewal</option>
                    </select>
                </div>

                <!-- Certification fields (Modal) -->
                <div id="modal_certification_fields" class="space-y-lg">
                    <div>
                        <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Select Training Batch(es)</label>
                        <div class="space-y-3 bg-surface-container rounded-xl p-4">
                            <div class="space-y-2 pl-2">
                                @isset($certificationBatches)
                                @foreach($certificationBatches as $batch)
                                    <label class="flex items-center space-x-3 cursor-pointer">
                                        <input type="checkbox" name="batch_ids[]" value="{{ $batch->id }}" class="batch-checkbox w-5 h-5 rounded text-secondary focus:ring-secondary border-outline-variant/50" data-method="{{ strtolower($batch->method) }}">
                                        <span class="text-on-surface">{{ $batch->method }} - {{ $batch->level }} ({{ $batch->start_date->format('d M Y') }})</span>
                                    </label>
                                @endforeach
                                @endisset
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Re-certification fields (Modal) -->
                <div id="modal_recertification_fields" class="hidden space-y-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Select Methods for Renewal</label>
                            <div class="space-y-3 bg-surface-container rounded-xl p-4">
                                <div class="grid grid-cols-2 gap-2 pl-2">
                                    @foreach(\App\Models\NdtMethod::orderBy('name')->pluck('name') as $m)
                                        <label class="flex items-center space-x-3 cursor-pointer">
                                            <input type="checkbox" name="recert_methods[]" value="{{ $m }}" class="w-5 h-5 rounded text-secondary focus:ring-secondary border-outline-variant/50">
                                            <span class="text-on-surface">{{ $m }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Target Level</label>
                                <select name="recert_level" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                                    <option value="Level I">Level I</option>
                                    <option value="Level II" selected>Level II</option>
                                    <option value="Level III">Level III</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Target Date</label>
                                <input type="date" name="recert_date" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="p-lg border-t border-outline-variant bg-surface-container-low flex justify-end">
            <button type="button" onclick="document.getElementById('addMethodModal').classList.add('hidden')" class="px-6 py-3 mr-4 text-on-surface-variant font-label-md uppercase tracking-wider hover:text-primary transition-colors">
                Cancel
            </button>
            <button type="submit" form="addMethodForm" class="px-6 py-3 bg-primary text-on-primary rounded-xl font-label-md uppercase tracking-wider shadow-md hover:bg-primary/90 transition-colors">
                Submit Form Registrasi
            </button>
        </div>
    </div>
</div>

<script>
function initBundleCheckbox(formScope = document) {
    const bundleCb = formScope.querySelector('#bundle_mt_pt');
    if (!bundleCb) return;

    const checkboxes = formScope.querySelectorAll('.batch-checkbox');
    
    bundleCb.addEventListener('change', function() {
        const isChecked = this.checked;
        checkboxes.forEach(cb => {
            const method = cb.getAttribute('data-method');
            if (method && (method.includes('magnetic') || method.includes('penetrant'))) {
                cb.checked = isChecked;
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Init bundle checkbox for main form if exists
    initBundleCheckbox(document);
    
    // Init bundle checkbox for modal
    const addModal = document.getElementById('addMethodModal');
    if (addModal) {
        initBundleCheckbox(addModal);
    }

    // Set initial state for main form registration type
    const regTypeEl = document.getElementById('registration_type');
    if (regTypeEl) {
        document.getElementById('certification_fields').classList.toggle('hidden', regTypeEl.value !== 'certification');
        document.getElementById('recertification_fields').classList.toggle('hidden', regTypeEl.value !== 'recertification');
    }

    // Set initial state for modal registration type
    const modalRegTypeEl = document.getElementById('modal_registration_type');
    if (modalRegTypeEl) {
        document.getElementById('modal_certification_fields').classList.toggle('hidden', modalRegTypeEl.value !== 'certification');
        document.getElementById('modal_recertification_fields').classList.toggle('hidden', modalRegTypeEl.value !== 'recertification');
    }
});
</script>

@endsection
