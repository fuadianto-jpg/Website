@php
    $isVerified = in_array($activeReg->status, ['menunggu_pembayaran', 'menunggu_verifikasi_pembayaran', 'lunas']);
    $isPaid = $activeReg->status === 'lunas';
    $uploadedCount = ($participant->ktp_path ? 1 : 0) + ($participant->document_path ? 1 : 0) + ($participant->photo_path ? 1 : 0);
@endphp



<!-- Certification Lifecycle Tabs Menu -->
@if ($errors->any())
    <div class="bg-error-container text-error p-4 rounded-2xl mb-xl shadow-sm">
        <div class="font-headline-sm flex items-center mb-2">
            <span class="material-symbols-outlined mr-2">error</span> Validasi Gagal
        </div>
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-lg shadow-sm mb-xl">
    <h3 class="font-label-md uppercase tracking-wider text-on-surface-variant mb-xl">Certification Lifecycle</h3>
    
    <div class="relative flex overflow-x-auto sm:grid sm:grid-cols-6 w-full px-4 sm:px-8 gap-6 sm:gap-0 pb-4 sm:pb-0 snap-x hide-scrollbar items-start">
        <div class="hidden sm:block absolute left-[8.33%] right-[8.33%] top-5 h-[2px] bg-outline-variant z-0"></div>
        
        <!-- Tab 1: Account -->
        <button type="button" onclick="switchLifecycleTab('account')" class="relative z-10 flex flex-col items-center group cursor-pointer focus:outline-none text-center min-w-[80px] snap-start">
            <div id="icon-account" class="w-10 h-10 rounded-xl bg-primary text-on-primary flex items-center justify-center mb-2 shadow-md transition-all ring-4 ring-primary/20">
                <span class="material-symbols-outlined text-[20px]">person</span>
            </div>
            <span id="text-account" class="font-label-md text-primary text-xs">Account</span>
            <span class="text-[10px] text-on-surface-variant">Registered {{ $activeReg->created_at->format('M d') }}</span>
        </button>
        
        <!-- Tab 2: Required Document -->
        <button type="button" onclick="switchLifecycleTab('document')" class="relative z-10 flex flex-col items-center group cursor-pointer focus:outline-none text-center min-w-[80px] snap-start">
            <div id="icon-document" class="w-10 h-10 rounded-xl {{ $isVerified ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant border border-outline-variant' }} flex items-center justify-center mb-2 shadow-sm transition-all group-hover:border-primary">
                <span class="material-symbols-outlined text-[20px]">fact_check</span>
            </div>
            <span id="text-document" class="font-label-md {{ $isVerified ? 'text-primary' : 'text-on-surface-variant' }} text-xs group-hover:text-primary transition-colors">Document</span>
            <span class="text-[10px] {{ $isVerified ? 'text-primary' : 'text-on-surface-variant' }}">{{ $isVerified ? 'Verified ' . $activeReg->updated_at->format('M d') : 'Pending' }}</span>
        </button>
        
        <!-- Tab 3: Payment -->
        <button type="button" onclick="switchLifecycleTab('payment')" class="relative z-10 flex flex-col items-center group cursor-pointer focus:outline-none text-center min-w-[80px] snap-start">
            <div id="icon-payment" class="w-10 h-10 rounded-xl {{ $isPaid ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant border border-outline-variant' }} flex items-center justify-center mb-2 shadow-sm transition-all group-hover:border-primary">
                <span class="material-symbols-outlined text-[20px]">payments</span>
            </div>
            <span id="text-payment" class="font-label-md {{ $isPaid ? 'text-primary' : 'text-on-surface-variant' }} text-xs group-hover:text-primary transition-colors">Payment</span>
            <span class="text-[10px] {{ $isPaid ? 'text-primary' : 'text-on-surface-variant' }}">{{ $isPaid ? 'Verified ' . ($activeReg->invoice ? $activeReg->invoice->updated_at->format('M d') : '') : 'Pending' }}</span>
        </button>
        
        <!-- Step 4: Training -->
        <button type="button" onclick="switchLifecycleTab('training')" class="relative z-10 flex flex-col items-center group cursor-pointer focus:outline-none text-center min-w-[80px] snap-start">
            <div id="icon-training" class="w-10 h-10 rounded-xl {{ $activeReg->attendance_completed ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant border border-outline-variant' }} flex items-center justify-center mb-2 shadow-sm transition-all group-hover:border-primary">
                <span class="material-symbols-outlined text-[20px]">school</span>
            </div>
            <span id="text-training" class="font-label-md {{ $activeReg->attendance_completed ? 'text-primary' : 'text-on-surface-variant' }} text-xs group-hover:text-primary transition-colors">Training</span>
            <span class="text-[10px] {{ $activeReg->attendance_completed ? 'text-primary' : 'text-on-surface-variant' }}">{{ $activeReg->attendance_completed ? 'Verified' : 'In Progress' }}</span>
        </button>
        
        <!-- Step 5: Exam -->
        <button type="button" onclick="switchLifecycleTab('exam')" class="relative z-10 flex flex-col items-center group cursor-pointer focus:outline-none text-center min-w-[80px] snap-start">
            <div id="icon-exam" class="w-10 h-10 rounded-xl {{ $activeReg->theory_score !== null || $activeReg->shade_of_grey_score !== null || $activeReg->color_blindness_score !== null || $activeReg->near_vision_score !== null ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant border border-outline-variant' }} flex items-center justify-center mb-2 shadow-sm transition-all group-hover:border-primary">
                <span class="material-symbols-outlined text-[20px]">assignment</span>
            </div>
            <span id="text-exam" class="font-label-md {{ $activeReg->theory_score !== null || $activeReg->shade_of_grey_score !== null || $activeReg->color_blindness_score !== null || $activeReg->near_vision_score !== null ? 'text-primary' : 'text-on-surface-variant' }} text-xs group-hover:text-primary transition-colors">Exam</span>
            <span class="text-[10px] {{ $activeReg->theory_score !== null || $activeReg->shade_of_grey_score !== null || $activeReg->color_blindness_score !== null || $activeReg->near_vision_score !== null ? 'text-primary' : 'text-on-surface-variant' }}">{{ $activeReg->theory_score !== null || $activeReg->shade_of_grey_score !== null || $activeReg->color_blindness_score !== null || $activeReg->near_vision_score !== null ? 'Completed' : 'Pending' }}</span>
        </button>
        
        <!-- Step 6: Certificate -->
        @php
            $isGraduated = $activeReg->status === 'completed' && $activeReg->passing_status === 'lulus';
        @endphp
        <button type="button" onclick="switchLifecycleTab('certificate')" class="relative z-10 flex flex-col items-center group cursor-pointer focus:outline-none text-center min-w-[80px] snap-start">
            <div id="icon-certificate" class="w-10 h-10 rounded-xl {{ $isGraduated ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant border border-outline-variant' }} flex items-center justify-center mb-2 shadow-sm transition-all group-hover:border-primary">
                <span class="material-symbols-outlined text-[20px]">workspace_premium</span>
            </div>
            <span id="text-certificate" class="font-label-md {{ $isGraduated ? 'text-primary' : 'text-on-surface-variant' }} text-xs group-hover:text-primary transition-colors">Certificate</span>
            <span class="text-[10px] {{ $isGraduated ? 'text-primary' : 'text-on-surface-variant' }}">{{ $isGraduated ? 'Issued' : 'Pending' }}</span>
        </button>
    </div>
</div>

<!-- Tab Contents -->
<div class="mt-8 mb-xl">
    
    <!-- Tab Account -->
    <div id="tab-content-account" class="tab-pane block">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-lg border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                <h2 class="font-headline-sm text-primary flex items-center">
                    <span class="material-symbols-outlined mr-2">manage_accounts</span> Pengaturan Akun
                </h2>
            </div>
            
            <div class="p-lg pb-0">
                <div class="p-4 bg-green-100 text-green-800 rounded-xl flex items-start">
                    <span class="material-symbols-outlined mr-3 text-green-700">check_circle</span>
                    <div>
                        <p class="font-medium">Akun Terdaftar</p>
                        <p class="text-sm mt-1">Akun Anda telah aktif dan siap digunakan. Anda dapat memperbarui data profil atau mengubah kata sandi di bawah ini.</p>
                    </div>
                </div>
            </div>
            
            <form action="{{ route('participant.update_account') }}" method="POST" class="p-lg space-y-4 max-w-sm">
                @csrf
                <input type="hidden" name="participant_id" value="{{ $participant->id ?? '' }}">
                
                <h4 class="font-label-md uppercase tracking-wider text-on-surface-variant text-xs mb-2">Informasi Dasar</h4>
                <div>
                    <label class="block font-label-md text-[11px] text-on-surface-variant uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input name="name" type="text" value="{{ old('name', $participant->name ?? $dashboardUser->name) }}" required class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-2" placeholder="Nama Lengkap">
                </div>
                <div>
                    <label class="block font-label-md text-[11px] text-on-surface-variant uppercase tracking-wider mb-1">No. WhatsApp / Telepon</label>
                    <input name="phone" type="text" value="{{ old('phone', $participant->phone ?? '') }}" required class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-2" placeholder="08xxxx">
                </div>
                <div class="mb-6">
                    <label class="block font-label-md text-[11px] text-on-surface-variant uppercase tracking-wider mb-1">Perusahaan (Opsional)</label>
                    <input name="company_name" type="text" value="{{ old('company_name', $participant->company_name ?? '') }}" autocomplete="organization" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-2" placeholder="Nama Perusahaan">
                </div>

                <hr class="border-outline-variant my-4">

                <h4 class="font-label-md uppercase tracking-wider text-on-surface-variant text-xs mb-2">Keamanan (Ubah Password)</h4>
                <p class="text-[11px] text-on-surface-variant mb-2">Biarkan kosong jika tidak ingin mengubah password.</p>
                <div>
                    <label class="block font-label-md text-[11px] text-on-surface-variant uppercase tracking-wider mb-1">Password Baru</label>
                    <input name="password" type="password" autocomplete="new-password" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-2" placeholder="Masukkan password baru">
                </div>
                <div class="mb-6">
                    <label class="block font-label-md text-[11px] text-on-surface-variant uppercase tracking-wider mb-1">Konfirmasi Password</label>
                    <input name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-2" placeholder="Ulangi password baru">
                </div>
                
                <button type="submit" class="w-full py-3 bg-primary text-on-primary rounded-xl font-label-md uppercase tracking-wider shadow hover:bg-primary/90 transition-colors flex items-center justify-center">
                    <span class="material-symbols-outlined mr-2">save</span> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <!-- Tab Required Document -->
    <div id="tab-content-document" class="tab-pane hidden">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-lg border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                <h2 class="font-headline-sm text-primary flex items-center">
                    <span class="material-symbols-outlined mr-2">fact_check</span> Documents & Data
                </h2>
                <div class="px-3 py-1 bg-surface-container text-on-surface-variant rounded-full text-xs font-label-md">{{ $uploadedCount }}/3 Uploaded</div>
            </div>
            
            @if($isVerified)
                <div class="p-lg pb-4">
                    <div class="p-4 bg-green-100 text-green-800 rounded-xl flex items-start">
                        <span class="material-symbols-outlined mr-3 text-green-700">check_circle</span>
                        <div>
                            <p class="font-medium">Dokumen Terverifikasi</p>
                            <p class="text-sm mt-1">Terima kasih, berkas pendaftaran Anda telah diverifikasi dan disetujui oleh admin.</p>
                        </div>
                    </div>
                </div>
            @endif
            
            <form action="{{ route('participant.upload_documents') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="participant_id" value="{{ $participant->id ?? '' }}">
                
                <div class="overflow-x-auto w-full">
                    <table class="w-full min-w-[600px] text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                                <th class="p-md font-medium">Document Type</th>
                                <th class="p-md font-medium">Status</th>
                                <th class="p-md font-medium">Upload File</th>
                                <th class="p-md font-medium text-right">Preview</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <!-- CV -->
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-md font-medium text-on-surface flex items-center whitespace-nowrap">
                                    <span class="material-symbols-outlined mr-2 text-on-surface-variant text-[20px]">description</span> Curriculum Vitae
                                </td>
                                <td class="p-md whitespace-nowrap">
                                    @if($participant->ktp_path)
                                        <span class="inline-flex items-center text-green-700 bg-green-100 px-2 py-1 rounded text-[10px] font-label-md uppercase">Uploaded</span>
                                    @else
                                        <span class="inline-flex items-center text-red-700 bg-red-100 px-2 py-1 rounded text-[10px] font-label-md uppercase">Belum Diunggah</span>
                                    @endif
                                </td>
                                <td class="p-md">
                                    <input name="cv" type="file" {{ !$participant->ktp_path ? 'required' : '' }} class="w-full text-xs text-on-surface-variant file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                                </td>
                                <td class="p-md text-right">
                                    @if($participant->ktp_path)
                                        <a href="{{ asset('storage/' . $participant->ktp_path) }}" target="_blank" class="text-on-surface-variant hover:text-primary">
                                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                                        </a>
                                    @else
                                        <span class="text-on-surface-variant/30">-</span>
                                    @endif
                                </td>
                            </tr>
                            <!-- Ijazah -->
                            <tr class="hover:bg-surface-container-low transition-colors bg-surface-bright">
                                <td class="p-md font-medium text-on-surface flex items-center whitespace-nowrap">
                                    <span class="material-symbols-outlined mr-2 text-on-surface-variant text-[20px]">school</span> Ijazah Terakhir
                                </td>
                                <td class="p-md whitespace-nowrap">
                                    @if($participant->document_path)
                                        <span class="inline-flex items-center text-green-700 bg-green-100 px-2 py-1 rounded text-[10px] font-label-md uppercase">Uploaded</span>
                                    @else
                                        <span class="inline-flex items-center text-red-700 bg-red-100 px-2 py-1 rounded text-[10px] font-label-md uppercase">Belum Diunggah</span>
                                    @endif
                                </td>
                                <td class="p-md">
                                    <input name="ijazah" type="file" {{ !$participant->document_path ? 'required' : '' }} class="w-full text-xs text-on-surface-variant file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                                </td>
                                <td class="p-md text-right">
                                    @if($participant->document_path)
                                        <a href="{{ asset('storage/' . $participant->document_path) }}" target="_blank" class="text-on-surface-variant hover:text-primary">
                                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                                        </a>
                                    @else
                                        <span class="text-on-surface-variant/30">-</span>
                                    @endif
                                </td>
                            </tr>
                            <!-- Photo -->
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-md font-medium text-on-surface flex items-center whitespace-nowrap">
                                    <span class="material-symbols-outlined mr-2 text-on-surface-variant text-[20px]">badge</span> ID Photo 3x4
                                </td>
                                <td class="p-md whitespace-nowrap">
                                    @if($participant->photo_path)
                                        <span class="inline-flex items-center text-green-700 bg-green-100 px-2 py-1 rounded text-[10px] font-label-md uppercase">Uploaded</span>
                                    @else
                                        <span class="inline-flex items-center text-red-700 bg-red-100 px-2 py-1 rounded text-[10px] font-label-md uppercase">Belum Diunggah</span>
                                    @endif
                                </td>
                                <td class="p-md">
                                    <input name="photo" type="file" {{ !$participant->photo_path ? 'required' : '' }} class="w-full text-xs text-on-surface-variant file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                                </td>
                                <td class="p-md text-right">
                                    @if($participant->photo_path)
                                        <a href="{{ asset('storage/' . $participant->photo_path) }}" target="_blank" class="text-on-surface-variant hover:text-primary">
                                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                                        </a>
                                    @else
                                        <span class="text-on-surface-variant/30">-</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="p-lg bg-surface-container-low border-t border-outline-variant flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-secondary text-on-secondary rounded-xl font-label-md uppercase tracking-wider shadow-md hover:bg-secondary/90 transition-colors">
                        Simpan Berkas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab Payment -->
    <div id="tab-content-payment" class="tab-pane hidden">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-lg border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                <h2 class="font-headline-sm text-primary flex items-center">
                    <span class="material-symbols-outlined mr-2">payments</span> Status Pembayaran
                </h2>
                @if($activeReg->invoice)
                    <div class="px-3 py-1 bg-surface-container text-on-surface-variant rounded-full text-xs font-label-md uppercase">
                        {{ $activeReg->invoice->status }}
                    </div>
                @endif
            </div>
            
            <div class="p-lg">
                @if(!$activeReg->invoice)
                    <div class="p-4 bg-surface-container rounded-xl flex items-start">
                        <span class="material-symbols-outlined text-on-surface-variant mr-3">info</span>
                        <div>
                            <p class="font-medium text-on-surface">Belum Ada Tagihan</p>
                            <p class="text-sm text-on-surface-variant">Admin belum menerbitkan tagihan untuk registrasi ini.</p>
                        </div>
                    </div>
                @elseif($activeReg->invoice->status === 'unpaid')
                    <div class="p-4 bg-error-container text-error rounded-xl flex items-start mb-6">
                        <span class="material-symbols-outlined mr-3">receipt_long</span>
                        <div>
                            <p class="font-medium">Menunggu Pembayaran</p>
                            <p class="text-sm mt-1">Silakan lihat rincian invoice di panel sebelah kanan dan segera unggah bukti transfer.</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('participant.upload_proof', $activeReg->invoice->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 max-w-sm">
                        @csrf
                        <div>
                            <label class="block font-label-md text-[11px] text-on-surface-variant uppercase tracking-wider mb-2">Upload Proof of Payment</label>
                            <input name="payment_proof" type="file" required class="w-full text-xs text-on-surface-variant file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                        </div>
                        <button type="submit" class="w-full py-3 bg-primary text-on-primary rounded-xl font-label-md uppercase tracking-wider flex items-center justify-center shadow-md hover:bg-primary/90 transition-colors">
                            <span class="material-symbols-outlined mr-2 text-[20px]">upload_file</span> Upload Proof
                        </button>
                    </form>
                @elseif($activeReg->invoice->status === 'pending')
                    <div class="p-4 bg-yellow-100 text-yellow-800 rounded-xl flex items-start mb-6">
                        <span class="material-symbols-outlined mr-3">hourglass_empty</span>
                        <div>
                            <p class="font-medium">Menunggu Verifikasi</p>
                            <p class="text-sm mt-1">Bukti transfer Anda sedang diperiksa oleh admin. Proses ini biasanya memakan waktu 1-2 jam kerja.</p>
                        </div>
                    </div>
                    
                    @if($activeReg->invoice->proof_of_payment_path)
                    <div class="max-w-sm">
                        <h4 class="font-label-md text-[11px] text-on-surface-variant uppercase tracking-wider mb-2">Bukti Pembayaran Terunggah</h4>
                        <a href="{{ asset('storage/' . $activeReg->invoice->proof_of_payment_path) }}" target="_blank" class="flex items-center p-3 rounded-xl bg-surface-container border border-outline-variant hover:border-primary transition-colors">
                            <span class="material-symbols-outlined text-primary mr-3 text-[20px]">visibility</span>
                            <span class="text-sm font-medium text-on-surface flex-grow">Lihat Bukti Transfer</span>
                            <span class="material-symbols-outlined text-on-surface-variant text-[16px]">open_in_new</span>
                        </a>
                    </div>
                    
                    <form action="{{ route('participant.upload_proof', $activeReg->invoice->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 max-w-sm mt-6">
                        @csrf
                        <div>
                            <label class="block font-label-md text-[11px] text-on-surface-variant uppercase tracking-wider mb-2">Perbarui Bukti Pembayaran (Opsional)</label>
                            <input name="payment_proof" type="file" required class="w-full text-xs text-on-surface-variant file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                        </div>
                        <button type="submit" class="w-full py-2 bg-surface-container-highest text-on-surface rounded-xl font-label-md uppercase tracking-wider flex items-center justify-center shadow-sm hover:bg-surface-container transition-colors">
                            Unggah Ulang
                        </button>
                    </form>
                    @endif
                    
                @elseif($activeReg->invoice->status === 'paid')
                    <div class="p-4 bg-green-100 text-green-800 rounded-xl flex items-start mb-6">
                        <span class="material-symbols-outlined mr-3">check_circle</span>
                        <div>
                            <p class="font-medium">Pembayaran Lunas</p>
                            <p class="text-sm mt-1">Terima kasih, pembayaran Anda telah diverifikasi. Anda sudah siap untuk mengikuti sesi training.</p>
                        </div>
                    </div>
                    
                    @if($activeReg->invoice->proof_of_payment_path)
                    <div class="max-w-sm">
                        <h4 class="font-label-md text-[11px] text-on-surface-variant uppercase tracking-wider mb-2">Bukti Pembayaran Terunggah</h4>
                        <a href="{{ asset('storage/' . $activeReg->invoice->proof_of_payment_path) }}" target="_blank" class="flex items-center p-3 rounded-xl bg-surface-container border border-outline-variant hover:border-primary transition-colors">
                            <span class="material-symbols-outlined text-primary mr-3 text-[20px]">visibility</span>
                            <span class="text-sm font-medium text-on-surface flex-grow">Lihat Bukti Transfer</span>
                            <span class="material-symbols-outlined text-on-surface-variant text-[16px]">open_in_new</span>
                        </a>
                    </div>
                    @endif
                    
                @endif
            </div>
        </div>
    </div>

    <!-- Tab Training -->
    <div id="tab-content-training" class="tab-pane hidden">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-lg border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                <h2 class="font-headline-sm text-primary flex items-center">
                    <span class="material-symbols-outlined mr-2">school</span> Sesi Pelatihan (Training Session)
                </h2>
                <div class="px-3 py-1 bg-surface-container text-on-surface-variant rounded-full text-xs font-label-md">
                    {{ $activeReg->attendance_completed ? 'Selesai' : 'Sedang Berlangsung' }}
                </div>
            </div>
            
            <div class="p-lg space-y-6">
                @if($activeReg->attendance_completed)
                    <div class="p-4 bg-green-100 text-green-800 rounded-xl flex items-start mb-6">
                        <span class="material-symbols-outlined mr-3 text-green-700">check_circle</span>
                        <div>
                            <p class="font-medium">Pelatihan Selesai & Kehadiran Terverifikasi</p>
                            <p class="text-sm mt-1">Anda telah menyelesaikan sesi pelatihan dengan kehadiran penuh. Silakan unduh Sertifikat Kehadiran (Attendance Certificate) Anda di bawah ini.</p>
                        </div>
                    </div>
                    
                    <div class="max-w-sm">
                        <h4 class="font-label-md text-[11px] text-on-surface-variant uppercase tracking-wider mb-2">Dokumen Kelulusan & Kehadiran</h4>
                        <a href="{{ route('participant.download_attendance', $activeReg->id) }}" target="_blank" class="flex items-center p-3 rounded-xl bg-surface-container border border-outline-variant hover:border-primary transition-colors">
                            <span class="material-symbols-outlined text-primary mr-3 text-[20px]">download</span>
                            <span class="text-sm font-medium text-on-surface flex-grow">Download Attendance Certificate</span>
                            <span class="material-symbols-outlined text-on-surface-variant text-[16px]">picture_as_pdf</span>
                        </a>
                    </div>
                @else
                    <div class="p-4 bg-surface-container rounded-xl flex items-start">
                        <span class="material-symbols-outlined text-on-surface-variant mr-3">hourglass_empty</span>
                        <div>
                            <p class="font-medium text-on-surface">Sesi Pelatihan Sedang Berjalan</p>
                            <p class="text-sm text-on-surface-variant mt-1">Status kehadiran pelatihan Anda belum ditandai lengkap oleh admin. Sertifikat kehadiran akan tersedia setelah admin melakukan verifikasi kehadiran Anda.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tab Exam -->
    <div id="tab-content-exam" class="tab-pane hidden">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-lg border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                <h2 class="font-headline-sm text-primary flex items-center">
                    <span class="material-symbols-outlined mr-2">assignment</span> Ujian & Penilaian
                </h2>
            </div>
            
            <div class="p-lg space-y-6">
                @php
                    $allPhysicalDone = $activeReg->shade_of_grey_score !== null && $activeReg->color_blindness_score !== null && $activeReg->near_vision_score !== null;
                @endphp
                @if($allPhysicalDone)
                    <div class="p-4 bg-green-100 text-green-800 rounded-xl flex items-start">
                        <span class="material-symbols-outlined mr-3 text-green-700">check_circle</span>
                        <div>
                            <p class="font-medium">Seluruh Ujian &amp; Tes Fisik Selesai</p>
                            <p class="text-sm mt-1">
                                @if($activeReg->theory_score !== null)
                                    Anda telah menyelesaikan seluruh ujian teori dan tes fisik (Near Vision, Ishihara, Kontras). Hasil kelulusan Anda telah dievaluasi oleh evaluator.
                                @else
                                    Anda telah menyelesaikan tes ketajaman penglihatan dekat (Near Vision), buta warna (Ishihara), dan sensitivitas kontras (Shade of Grey). Hasil ujian teori Anda sedang diproses oleh admin.
                                @endif
                            </p>
                        </div>
                    </div>
                @endif
                
                <p class="text-sm text-on-surface-variant">Selesaikan ujian di bawah ini untuk melanjutkan ke tahap sertifikasi.</p>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <!-- Card Tes Mata -->
                    <div class="border border-outline-variant rounded-xl p-4 flex flex-col justify-between bg-surface-container-lowest hover:border-primary transition-colors">
                        <div>
                            <div class="flex items-center mb-2">
                                <span class="material-symbols-outlined text-primary mr-2">visibility</span>
                                <h3 class="font-label-md text-on-surface">Test Mata (Shade of Grey)</h3>
                            </div>
                            <p class="text-xs text-on-surface-variant mb-4">Tes ini bertujuan untuk mengukur sensitivitas kontras mata dengan membaca nilai di dalam kotak.</p>
                        </div>
                        
                        <div>
                            @if($activeReg->shade_of_grey_score !== null)
                                <div class="p-3 bg-primary-container text-on-primary-container rounded-lg text-sm mb-2 flex items-center">
                                    <span class="material-symbols-outlined mr-2 text-[18px]">check_circle</span>
                                    <span>Tes Selesai: <strong class="ml-1">{{ $activeReg->shade_of_grey_score }}</strong> Poin</span>
                                </div>
                                <button type="button" onclick="openEyeTestModal()" class="w-full mt-2 text-center py-2 px-4 border border-primary text-primary hover:bg-primary-container rounded-full text-sm font-medium transition-colors">
                                    Ulangi Tes
                                </button>
                            @else
                                <button type="button" onclick="openEyeTestModal()" class="w-full text-center py-2 px-4 bg-primary text-on-primary hover:bg-primary/90 rounded-full text-sm font-medium shadow-sm transition-colors">
                                    Mulai Tes
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Card Tes Buta Warna -->
                    <div class="border border-outline-variant rounded-xl p-4 flex flex-col justify-between bg-surface-container-lowest hover:border-primary transition-colors">
                        <div>
                            <div class="flex items-center mb-2">
                                <span class="material-symbols-outlined text-primary mr-2">palette</span>
                                <h3 class="font-label-md text-on-surface">Test Buta Warna (Ishihara)</h3>
                            </div>
                            <p class="text-xs text-on-surface-variant mb-4">Tes ini bertujuan untuk memeriksa kemampuan mengenali warna melalui pelat Ishihara.</p>
                        </div>
                        
                        <div>
                            @if($activeReg->color_blindness_score !== null)
                                <div class="p-3 bg-primary-container text-on-primary-container rounded-lg text-sm mb-2 flex items-center">
                                    <span class="material-symbols-outlined mr-2 text-[18px]">check_circle</span>
                                    <span>Tes Selesai: <strong class="ml-1">{{ $activeReg->color_blindness_score }}</strong> Poin</span>
                                </div>
                                <button type="button" onclick="openColorTestModal()" class="w-full mt-2 text-center py-2 px-4 border border-primary text-primary hover:bg-primary-container rounded-full text-sm font-medium transition-colors">
                                    Ulangi Tes
                                </button>
                            @else
                                <button type="button" onclick="openColorTestModal()" class="w-full text-center py-2 px-4 bg-primary text-on-primary hover:bg-primary/90 rounded-full text-sm font-medium shadow-sm transition-colors">
                                    Mulai Tes
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Card Tes Near Vision -->
                    <div class="border border-outline-variant rounded-xl p-4 flex flex-col justify-between bg-surface-container-lowest hover:border-primary transition-colors">
                        <div>
                            <div class="flex items-center mb-2">
                                <span class="material-symbols-outlined text-primary mr-2">menu_book</span>
                                <h3 class="font-label-md text-on-surface">Test Near Vision</h3>
                            </div>
                            <p class="text-xs text-on-surface-variant mb-4">Tes ini bertujuan untuk mengukur ketajaman penglihatan dekat membaca teks J-1 dari jarak 30 cm.</p>
                        </div>
                        
                        <div>
                            @if($activeReg->near_vision_score !== null)
                                <div class="p-3 bg-primary-container text-on-primary-container rounded-lg text-sm mb-2 flex items-center">
                                    <span class="material-symbols-outlined mr-2 text-[18px]">check_circle</span>
                                    <span>
                                        Lulus @if($activeReg->near_vision_corrected)(Menggunakan Kacamata)@else(Tanpa Kacamata)@endif
                                    </span>
                                </div>
                                <button type="button" onclick="openNearVisionModal()" class="w-full mt-2 text-center py-2 px-4 border border-primary text-primary hover:bg-primary-container rounded-full text-sm font-medium transition-colors">
                                    Ulangi Tes
                                </button>
                            @else
                                <button type="button" onclick="openNearVisionModal()" class="w-full text-center py-2 px-4 bg-primary text-on-primary hover:bg-primary/90 rounded-full text-sm font-medium shadow-sm transition-colors">
                                    Mulai Tes
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Certificate -->
    <div id="tab-content-certificate" class="tab-pane hidden">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-lg border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                <h2 class="font-headline-sm text-primary flex items-center">
                    <span class="material-symbols-outlined mr-2">workspace_premium</span> Sertifikat & Kelulusan
                </h2>
            </div>
            
            <div class="p-lg space-y-6">
                @if($isGraduated)
                    <div class="p-4 bg-green-100 text-green-800 rounded-xl flex items-start mb-6">
                        <span class="material-symbols-outlined mr-3 text-green-700">stars</span>
                        <div>
                            <p class="font-medium">Selamat! Anda Telah Dinyatakan Lulus</p>
                            <p class="text-sm mt-1">Anda telah memenuhi seluruh kriteria kelulusan pelatihan dan ujian sertifikasi NDT. Silakan unduh dokumen sertifikasi Anda di bawah ini.</p>
                        </div>
                    </div>
                    
                    <div class="max-w-md">
                        <!-- Surat Keterangan Lulus (SKL) -->
                        <div class="border border-outline-variant rounded-xl p-6 flex flex-col justify-between bg-surface-container-lowest hover:border-primary transition-colors shadow-sm">
                            <div>
                                <div class="flex items-center mb-3">
                                    <span class="material-symbols-outlined text-primary mr-2 text-[28px]">description</span>
                                    <h3 class="font-headline-sm text-on-surface">Surat Keterangan Lulus (SKL)</h3>
                                </div>
                                <p class="text-sm text-on-surface-variant mb-6 leading-relaxed">Dokumen resmi pengganti sertifikat sementara yang menyatakan kelulusan Anda pada pelatihan dan ujian sertifikasi NDT.</p>
                            </div>
                            <a href="{{ route('participant.download_skl', $activeReg->id) }}" target="_blank" class="w-full text-center py-3 px-4 bg-primary text-on-primary hover:bg-primary/90 rounded-xl text-sm font-medium shadow-sm transition-colors flex items-center justify-center font-label-md uppercase tracking-wider">
                                <span class="material-symbols-outlined mr-2 text-[20px]">download</span> Unduh SKL (PDF)
                            </a>
                        </div>
                    </div>
                @elseif($activeReg->status === 'completed' && $activeReg->passing_status === 'tidak_lulus')
                    <div class="p-4 bg-red-100 text-red-800 rounded-xl flex items-start">
                        <span class="material-symbols-outlined mr-3 text-red-700">cancel</span>
                        <div>
                            <p class="font-medium">Status Kelulusan: Tidak Lulus</p>
                            <p class="text-sm mt-1">Kami menyayangkan bahwa Anda belum berhasil memenuhi kriteria nilai kelulusan minimum pada ujian kali ini. Silakan hubungi koordinator pelatihan untuk opsi remedial atau pendaftaran ulang batch selanjutnya.</p>
                        </div>
                    </div>
                @else
                    <div class="p-4 bg-surface-container rounded-xl flex items-start">
                        <span class="material-symbols-outlined text-on-surface-variant mr-3">hourglass_empty</span>
                        <div>
                            <p class="font-medium text-on-surface">Sertifikat Belum Diterbitkan</p>
                            <p class="text-sm text-on-surface-variant mt-1">Sertifikat Anda akan diterbitkan setelah Anda menyelesaikan semua tahapan pelatihan, verifikasi administrasi, dan lulus semua ujian kompetensi yang disyaratkan.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Eye Test Modal -->
<div id="eye-test-modal" class="fixed inset-0 z-[100] hidden items-center justify-center">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeEyeTestModal()"></div>
    <div class="relative bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-3xl mx-4 flex flex-col overflow-hidden animate-in fade-in zoom-in duration-200">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
            <h3 class="font-headline-sm text-primary flex items-center">
                <span class="material-symbols-outlined mr-2">visibility</span> Test Mata (Shade of Grey)
            </h3>
            <button type="button" onclick="closeEyeTestModal()" class="text-on-surface-variant hover:text-error transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        
        <!-- Body -->
        <div class="p-6">
            <div id="eye-test-intro" class="text-center">
                <p class="text-sm text-on-surface-variant mb-4">Uji kemampuan mata Anda dalam membedakan kontras abu-abu. Akan ditampilkan 25 kotak abu-abu dengan sebuah angka di dalamnya.</p>
                <p class="text-xs text-on-surface-variant mb-6">Baca angka di kotak yang ditandai garis biru, ketik angkanya, dan tekan Enter. Jika tak terlihat, kosongkan saja lalu tekan Enter.</p>
                <button type="button" onclick="startEyeTest()" class="py-2 px-6 bg-primary text-on-primary hover:bg-primary/90 rounded-full font-medium shadow-sm transition-colors">
                    Mulai
                </button>
            </div>

            <div id="eye-test-game" class="hidden flex-col items-center w-full">
                <!-- The 5x5 Grid -->
                <div id="eye-test-grid" class="grid grid-cols-5 w-full max-w-full sm:max-w-2xl mx-auto mb-6">
                    <!-- Boxes will be generated by JS -->
                </div>
                
                <div class="w-full max-w-xs mx-auto">
                    <label class="block text-xs font-label-md text-on-surface-variant uppercase tracking-wider mb-2 text-center">Masukkan Angka (Kotak <span id="eye-test-current-box-label">1</span>/25)</label>
                    <input type="text" id="eye-test-input" class="w-full rounded-xl border border-outline bg-surface-container-lowest px-4 py-2 text-center text-lg focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" autocomplete="off" onkeypress="handleEyeTestEnter(event)">
                </div>
                
                <button type="button" onclick="submitEyeTestGridAnswer()" class="mt-3 w-full max-w-xs py-2 px-6 bg-primary text-on-primary hover:bg-primary/90 rounded-full font-medium shadow-sm transition-colors">
                    Lanjut (Enter)
                </button>
            </div>

            <div id="eye-test-result" class="hidden text-center">
                <div class="w-20 h-20 bg-primary-container text-on-primary-container rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-[40px]">emoji_events</span>
                </div>
                <h4 class="font-headline-sm text-on-surface mb-2">Tes Selesai!</h4>
                <p class="text-sm text-on-surface-variant mb-6">Skor akhir Anda: <strong class="text-primary text-lg" id="eye-test-final-score">0</strong></p>
                <button type="button" onclick="saveEyeTestResult()" class="py-2 px-6 bg-primary text-on-primary hover:bg-primary/90 rounded-full font-medium shadow-sm transition-colors w-full" id="btn-save-eye-test">
                    Simpan Nilai
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Color Blindness Test Modal -->
<div id="color-test-modal" class="fixed inset-0 z-[100] hidden items-center justify-center">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeColorTestModal()"></div>
    <div class="relative bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-3xl mx-4 flex flex-col overflow-hidden animate-in fade-in zoom-in duration-200">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
            <h3 class="font-headline-sm text-primary flex items-center">
                <span class="material-symbols-outlined mr-2">palette</span> Test Buta Warna (Ishihara)
            </h3>
            <button type="button" onclick="closeColorTestModal()" class="text-on-surface-variant hover:text-error transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        
        <!-- Body -->
        <div class="p-6">
            <div id="color-test-intro" class="text-center">
                <p class="text-sm text-on-surface-variant mb-4">Uji kemampuan penglihatan warna Anda. Akan ditampilkan 12 gambar pelat Ishihara secara berurutan.</p>
                <p class="text-xs text-on-surface-variant mb-6">Ketik angka yang Anda lihat di dalam lingkaran, lalu tekan Enter. Jika Anda tidak melihat angka apa pun, biarkan kosong dan tekan Enter.</p>
                <button type="button" onclick="startColorTest()" class="py-2 px-6 bg-primary text-on-primary hover:bg-primary/90 rounded-full font-medium shadow-sm transition-colors">
                    Mulai
                </button>
            </div>

            <div id="color-test-game" class="hidden flex-col items-center w-full">
                <div class="mb-4 text-sm font-medium text-on-surface-variant">
                    Gambar: <span id="color-test-current-label">1</span>/12
                </div>
                
                <div class="w-72 h-72 sm:w-[450px] sm:h-[450px] md:w-[500px] md:h-[500px] mb-6 flex items-center justify-center bg-white rounded-2xl overflow-hidden border border-outline-variant shadow-sm">
                    <img id="color-test-image" src="" alt="Ishihara Plate" class="w-full h-full object-contain p-2">
                </div>
                
                <div class="w-full max-w-xs mx-auto">
                    <label class="block text-xs font-label-md text-on-surface-variant uppercase tracking-wider mb-2 text-center">Masukkan Angka</label>
                    <input type="number" id="color-test-input" class="w-full rounded-xl border border-outline bg-surface-container-lowest px-4 py-3 text-center text-lg focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all" autocomplete="off" onkeypress="handleColorTestEnter(event)">
                </div>
                
                <button type="button" onclick="submitColorTestAnswer()" class="mt-4 w-full max-w-xs py-3 px-6 bg-primary text-on-primary hover:bg-primary/90 rounded-full font-medium shadow-sm transition-colors">
                    Lanjut (Enter)
                </button>
            </div>

            <div id="color-test-result" class="hidden text-center">
                <div class="w-20 h-20 bg-primary-container text-on-primary-container rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-[40px]">palette</span>
                </div>
                <h4 class="font-headline-sm text-on-surface mb-2">Tes Selesai!</h4>
                <p class="text-sm text-on-surface-variant mb-6">Skor akhir Anda: <strong class="text-primary text-lg" id="color-test-final-score">0</strong> / 100 (<span id="color-test-correct-count" class="font-medium">0</span> / 12 Pelat)</p>
                <button type="button" onclick="saveColorTestResult()" class="py-2 px-6 bg-primary text-on-primary hover:bg-primary/90 rounded-full font-medium shadow-sm transition-colors w-full" id="btn-save-color-test">
                    Simpan Nilai
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Near Vision Test Modal -->
<div id="near-vision-modal" class="fixed inset-0 z-[100] hidden items-center justify-center">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeNearVisionModal()"></div>
    <div class="relative bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-3xl mx-4 flex flex-col overflow-hidden animate-in fade-in zoom-in duration-200">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
            <h3 class="font-headline-sm text-primary flex items-center">
                <span class="material-symbols-outlined mr-2">menu_book</span> Test Near Vision
            </h3>
            <button type="button" onclick="closeNearVisionModal()" class="text-on-surface-variant hover:text-error transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        
        <!-- Body -->
        <div class="p-6">
            <!-- Setup & Glasses Check Step -->
            <div id="nv-intro" class="text-center">
                <p class="text-sm text-on-surface-variant mb-6">Tes ini menguji ketajaman penglihatan dekat Anda dengan membaca baris teks terkecil (Jaeger J-1) dari jarak 30 cm.</p>
                
                <div class="bg-surface-container-low p-4 rounded-2xl max-w-md mx-auto mb-6 text-left border border-outline-variant">
                    <span class="block font-label-md text-xs uppercase tracking-wider text-primary mb-3">Persiapan Tes:</span>
                    <label class="block text-sm font-medium text-on-surface mb-2">Apakah Anda memerlukan kacamata baca / lensa korektif untuk membaca jarak dekat?</label>
                    <div class="flex gap-4 mt-2">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="nv_glasses" value="no" checked class="mr-2 text-primary focus:ring-primary">
                            <span class="text-sm text-on-surface">Tidak (Tanpa Kacamata)</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="nv_glasses" value="yes" class="mr-2 text-primary focus:ring-primary">
                            <span class="text-sm text-on-surface">Ya (Menggunakan Kacamata)</span>
                        </label>
                    </div>
                </div>

                <p class="text-xs text-on-surface-variant mb-6"><strong class="text-warning">Penting:</strong> Tempatkan mata Anda sejauh sekitar 30 cm dari layar saat tes berlangsung.</p>
                
                <button type="button" onclick="startNearVisionTest()" class="py-2.5 px-8 bg-primary text-on-primary hover:bg-primary/90 rounded-full font-medium shadow-sm transition-colors">
                    Mulai Ujian
                </button>
            </div>

            <!-- Reading Game Step -->
            <div id="nv-game" class="hidden flex-col items-center w-full">
                <div class="mb-4 text-sm font-semibold text-primary">
                    Membaca Pelat Jaeger: <span id="nv-current-step-label">J-3</span>
                </div>
                <p class="text-xs text-on-surface-variant mb-4 text-center">Pegang layar sejauh 30 cm dari mata Anda dan bacalah paragraf di bawah ini:</p>
                
                <!-- Jaeger Reading Box -->
                <div class="w-full bg-white text-black p-6 rounded-2xl border border-outline-variant mb-6 shadow-inner select-none font-sans" style="max-width: 550px;">
                    <div id="nv-text-container" class="text-left leading-normal font-medium tracking-wide" style="font-size: 12px; line-height: 1.3; text-align: justify; font-family: 'Times New Roman', Times, serif;">
                        <span id="nv-text-before">Text before</span>
                        <span id="nv-verification-highlight" class="bg-yellow-200 px-1 py-0.5 rounded text-primary font-bold inline-block" style="line-height: 1.0; font-family: monospace;">[KODE: XXXX]</span>
                        <span id="nv-text-after">Text after</span>
                    </div>
                </div>
                
                <div class="w-full max-w-xs mx-auto mb-4">
                    <label class="block text-xs font-label-md text-on-surface-variant uppercase tracking-wider mb-2 text-center">Masukkan Kode di Atas</label>
                    <input type="text" id="nv-input" class="w-full rounded-xl border border-outline bg-surface-container-lowest px-4 py-3 text-center text-lg focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all uppercase" autocomplete="off" onkeypress="handleNearVisionEnter(event)" placeholder="KODE">
                </div>
                
                <div class="flex flex-col gap-2 w-full max-w-xs mx-auto">
                    <button type="button" onclick="submitNearVisionAnswer()" class="w-full py-3 px-6 bg-primary text-on-primary hover:bg-primary/90 rounded-full font-medium shadow-sm transition-colors">
                        Lanjut (Enter)
                    </button>
                    <button type="button" id="nv-fail-trigger" onclick="handleNearVisionFail()" class="w-full py-2 px-6 border border-outline text-on-surface-variant hover:bg-surface-container-low rounded-full text-xs font-medium transition-colors">
                        Teks tidak terbaca jelas
                    </button>
                </div>
            </div>

            <!-- Result Step -->
            <div id="nv-result" class="hidden text-center">
                <div class="w-20 h-20 bg-primary-container text-on-primary-container rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-[40px] text-primary">check_circle</span>
                </div>
                <h4 class="font-headline-sm text-on-surface mb-2">Tes Selesai!</h4>
                <p class="text-sm text-on-surface-variant mb-6" id="nv-result-text">Hasil: Lulus (Tanpa Kacamata)</p>
                <button type="button" onclick="saveNearVisionResult()" class="py-2.5 px-6 bg-primary text-on-primary hover:bg-primary/90 rounded-full font-medium shadow-sm transition-colors w-full" id="btn-save-nv">
                    Simpan Nilai
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function switchLifecycleTab(tabId) {
        // Hide all tabs
        document.querySelectorAll('.tab-pane').forEach(el => {
            el.classList.add('hidden');
            el.classList.remove('block');
        });
        
        // Show selected tab
        const target = document.getElementById('tab-content-' + tabId);
        if(target) {
            target.classList.remove('hidden');
            target.classList.add('block');
        }

        // Reset all icons ring
        ['account', 'document', 'payment', 'training', 'exam', 'certificate'].forEach(id => {
            const icon = document.getElementById('icon-' + id);
            if(icon) {
                icon.classList.remove('ring-4', 'ring-primary/20');
            }
        });

        // Add ring to selected icon
        const activeIcon = document.getElementById('icon-' + tabId);
        if(activeIcon) {
            activeIcon.classList.add('ring-4', 'ring-primary/20');
        }
    }

    // --- Eye Test Logic ---
    const gridBoxes = [
        // Row 1 (bg: #e5e5e5)
        { val: '2', bg: '#e5e5e5', color: '#999999' },
        { val: '7', bg: '#e5e5e5', color: '#a3a3a3' },
        { val: '8', bg: '#e5e5e5', color: '#b3b3b3' },
        { val: '2', bg: '#e5e5e5', color: '#d9d9d9' }, 
        { val: '1', bg: '#e5e5e5', color: '#ffffff' },

        // Row 2 (bg: #cccccc)
        { val: '23', bg: '#cccccc', color: '#8c8c8c' },
        { val: '6',  bg: '#cccccc', color: '#a6a6a6' },
        { val: '4',  bg: '#cccccc', color: '#c0c0c0' }, 
        { val: '32', bg: '#cccccc', color: '#e6e6e6' },
        { val: '5',  bg: '#cccccc', color: '#ffffff' },

        // Row 3 (bg: #8c8c8c)
        { val: '5',  bg: '#8c8c8c', color: '#333333' },
        { val: '4',  bg: '#8c8c8c', color: '#808080' }, 
        { val: '65', bg: '#8c8c8c', color: '#999999' },
        { val: '65', bg: '#8c8c8c', color: '#d9d9d9' },
        { val: '46', bg: '#8c8c8c', color: '#ffffff' },

        // Row 4 (bg: #595959)
        { val: '1',   bg: '#595959', color: '#1a1a1a' },
        { val: '64',  bg: '#595959', color: '#4d4d4d' }, 
        { val: '32',  bg: '#595959', color: '#808080' },
        { val: '542', bg: '#595959', color: '#a6a6a6' },
        { val: '64',  bg: '#595959', color: '#cccccc' },

        // Row 5 (bg: #333333)
        { val: '46', bg: '#333333', color: '#000000' },
        { val: '6',  bg: '#333333', color: '#262626' }, 
        { val: '35', bg: '#333333', color: '#737373' },
        { val: '46', bg: '#333333', color: '#999999' },
        { val: '63', bg: '#333333', color: '#cccccc' }
    ];

    let currentEyeTestIndex = 0;
    let eyeTestAnswers = [];
    let eyeTestScore = 0;

    function openEyeTestModal() {
        document.getElementById('eye-test-modal').classList.remove('hidden');
        document.getElementById('eye-test-modal').classList.add('flex');
        
        document.getElementById('eye-test-intro').classList.remove('hidden');
        document.getElementById('eye-test-game').classList.add('hidden');
        document.getElementById('eye-test-game').classList.remove('flex');
        document.getElementById('eye-test-result').classList.add('hidden');
    }

    function closeEyeTestModal() {
        document.getElementById('eye-test-modal').classList.add('hidden');
        document.getElementById('eye-test-modal').classList.remove('flex');
    }

    function startEyeTest() {
        document.getElementById('eye-test-intro').classList.add('hidden');
        document.getElementById('eye-test-game').classList.remove('hidden');
        document.getElementById('eye-test-game').classList.add('flex');
        
        currentEyeTestIndex = 0;
        eyeTestAnswers = [];
        eyeTestScore = 0;
        
        renderEyeTestGrid();
        highlightCurrentBox();
    }

    function renderEyeTestGrid() {
        const grid = document.getElementById('eye-test-grid');
        grid.innerHTML = '';
        
        gridBoxes.forEach((box, index) => {
            const div = document.createElement('div');
            div.id = 'eye-box-' + index;
            div.className = 'flex items-center justify-center font-bold text-2xl sm:text-4xl md:text-5xl h-16 sm:h-24 md:h-28 select-none transition-all border border-transparent';
            div.style.backgroundColor = box.bg;
            div.style.color = box.color;
            div.innerText = box.val;
            grid.appendChild(div);
        });
    }

    function highlightCurrentBox() {
        if (currentEyeTestIndex >= gridBoxes.length) {
            endEyeTest();
            return;
        }
        
        for(let i=0; i<gridBoxes.length; i++) {
            const box = document.getElementById('eye-box-' + i);
            if(box) {
                box.classList.remove('ring-4', 'ring-primary', 'z-10', 'relative', 'border-transparent');
                if (i !== currentEyeTestIndex) {
                    box.classList.add('border-black/10');
                }
            }
        }
        
        const currentBox = document.getElementById('eye-box-' + currentEyeTestIndex);
        if(currentBox) {
            currentBox.classList.remove('border-black/10');
            currentBox.classList.add('ring-4', 'ring-primary', 'z-10', 'relative');
        }
        
        document.getElementById('eye-test-current-box-label').innerText = (currentEyeTestIndex + 1);
        const input = document.getElementById('eye-test-input');
        input.value = '';
        input.focus();
    }

    function handleEyeTestEnter(e) {
        if (e.key === 'Enter') {
            submitEyeTestGridAnswer();
        }
    }

    function submitEyeTestGridAnswer() {
        const input = document.getElementById('eye-test-input').value.trim();
        eyeTestAnswers[currentEyeTestIndex] = input;
        
        currentEyeTestIndex++;
        highlightCurrentBox();
    }

    function endEyeTest() {
        document.getElementById('eye-test-game').classList.add('hidden');
        document.getElementById('eye-test-game').classList.remove('flex');
        
        let correctCount = 0;
        for(let i=0; i<gridBoxes.length; i++) {
            if(eyeTestAnswers[i] === gridBoxes[i].val) {
                correctCount++;
            }
        }
        
        eyeTestScore = correctCount;
        
        document.getElementById('eye-test-result').classList.remove('hidden');
        document.getElementById('eye-test-final-score').innerText = correctCount;
    }

    function saveEyeTestResult() {
        const btn = document.getElementById('btn-save-eye-test');
        btn.innerText = 'Menyimpan...';
        btn.disabled = true;
        
        fetch('{{ route('participant.save_eye_test', $activeReg->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                score: eyeTestScore
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                // If currently on exam tab, just reload with exam tab active
                window.location.href = window.location.pathname + '?tab=exam';
            } else {
                alert('Gagal menyimpan nilai.');
                btn.innerText = 'Simpan Nilai';
                btn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan jaringan.');
            btn.innerText = 'Simpan Nilai';
            btn.disabled = false;
        });
    }

    // --- Color Blindness Logic ---
    const colorTestPlates = [
        { url: "{{ asset('images/ishihara/1.jpg') }}", answer: '12' },
        { url: "{{ asset('images/ishihara/2.jpg') }}", answer: '8' },
        { url: "{{ asset('images/ishihara/3.jpg') }}", answer: '6' },
        { url: "{{ asset('images/ishihara/4.jpg') }}", answer: '29' },
        { url: "{{ asset('images/ishihara/5.jpg') }}", answer: '57' },
        { url: "{{ asset('images/ishihara/6.jpg') }}", answer: '5' },
        { url: "{{ asset('images/ishihara/7.jpg') }}", answer: '3' },
        { url: "{{ asset('images/ishihara/8.jpg') }}", answer: '15' },
        { url: "{{ asset('images/ishihara/9.jpg') }}", answer: '74' },
        { url: "{{ asset('images/ishihara/10.jpg') }}", answer: '2' },
        { url: "{{ asset('images/ishihara/11.jpg') }}", answer: '6' },
        { url: "{{ asset('images/ishihara/12.jpg') }}", answer: '97' }
    ];

    let currentColorTestIndex = 0;
    let colorTestCorrectCount = 0;
    let colorTestScore = 0;

    function openColorTestModal() {
        document.getElementById('color-test-modal').classList.remove('hidden');
        document.getElementById('color-test-modal').classList.add('flex');
        
        document.getElementById('color-test-intro').classList.remove('hidden');
        document.getElementById('color-test-game').classList.add('hidden');
        document.getElementById('color-test-game').classList.remove('flex');
        document.getElementById('color-test-result').classList.add('hidden');
    }

    function closeColorTestModal() {
        document.getElementById('color-test-modal').classList.add('hidden');
        document.getElementById('color-test-modal').classList.remove('flex');
    }

    function startColorTest() {
        document.getElementById('color-test-intro').classList.add('hidden');
        document.getElementById('color-test-game').classList.remove('hidden');
        document.getElementById('color-test-game').classList.add('flex');
        
        currentColorTestIndex = 0;
        colorTestCorrectCount = 0;
        colorTestScore = 0;
        
        loadColorTestImage();
    }

    function loadColorTestImage() {
        if (currentColorTestIndex >= colorTestPlates.length) {
            endColorTest();
            return;
        }
        
        document.getElementById('color-test-current-label').innerText = (currentColorTestIndex + 1);
        const img = document.getElementById('color-test-image');
        
        // Reset element in case error state overrode it
        img.style.display = 'block';
        const container = img.parentElement;
        if (!container.contains(img)) {
            container.innerHTML = '';
            container.appendChild(img);
        }

        // Handle error by showing alt text prominently
        img.onerror = function() {
            img.style.display = 'none';
            container.innerHTML = '<div class="text-center p-4 text-on-surface-variant">Gambar Pelat ' + (currentColorTestIndex + 1) + ' gagal dimuat. Kosongkan isian lalu lanjut.</div>';
        };
        img.src = colorTestPlates[currentColorTestIndex].url;
        
        const input = document.getElementById('color-test-input');
        input.value = '';
        input.focus();
    }

    function handleColorTestEnter(e) {
        if (e.key === 'Enter') {
            submitColorTestAnswer();
        }
    }

    function submitColorTestAnswer() {
        const input = document.getElementById('color-test-input').value.trim();
        const correctAnswer = colorTestPlates[currentColorTestIndex].answer;
        
        if (input === correctAnswer) {
            colorTestCorrectCount++;
        }
        
        currentColorTestIndex++;
        loadColorTestImage();
    }

    function endColorTest() {
        colorTestScore = Math.round((colorTestCorrectCount / colorTestPlates.length) * 100);

        document.getElementById('color-test-game').classList.add('hidden');
        document.getElementById('color-test-game').classList.remove('flex');
        
        document.getElementById('color-test-result').classList.remove('hidden');
        document.getElementById('color-test-final-score').innerText = colorTestScore;
        document.getElementById('color-test-correct-count').innerText = colorTestCorrectCount;
    }

    function saveColorTestResult() {
        const btn = document.getElementById('btn-save-color-test');
        btn.innerText = 'Menyimpan...';
        btn.disabled = true;
        
        fetch('{{ route('participant.save_color_blindness', $activeReg->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                score: colorTestScore
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                window.location.href = window.location.pathname + '?tab=exam';
            } else {
                alert('Gagal menyimpan nilai.');
                btn.innerText = 'Simpan Nilai';
                btn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan jaringan.');
            btn.innerText = 'Simpan Nilai';
            btn.disabled = false;
        });
    }

    // --- Near Vision Logic ---
    let nvGlassesUsed = false;
    let nvGeneratedCode = '';
    let nvResultStatus = 1; // 1 = Pass, 0 = Fail
    let nvCurrentStepIndex = 0;

    const nvSteps = [
        {
            name: 'J-3',
            fontSize: '12px',
            textBefore: 'She saw me and thought I made a most awkward appearance. Then I turned and went down Chestnut Street and a part of Walnut Street, eating my roll all ',
            textAfter: ' the way, and found myself again at Market Street wharf near the boat I came in. Being filled with of my rolls, I gave the other two to a woman and her children.'
        },
        {
            name: 'J-2',
            fontSize: '10px',
            textBefore: 'Not knowing the different of money and the greater cheapness, I bade him give me three penny worth of any sort. He gave me three puffy rolls. I was surprised at the quantity but ',
            textAfter: ' took it, and having no room in my pockets, I walked off with a roll under each arm. Thus I went up Market Street as far as Fourth Street, passing by the house of Mr. Reed, my future wife\'s father.'
        },
        {
            name: 'J-1',
            fontSize: '8.5px',
            textBefore: 'I was dirty from my journey, and I know no soul nor where to look for lodging. I was very hungry, and my whole stock of cash consisted of a Dutch dollar, and about a shilling. ',
            textAfter: ' market house I met a boy with bread. I had made many a meal on bread, and asked him where he got it. I then went to the baker\'s and asked for biscuit such we have in Boston.'
        }
    ];

    function openNearVisionModal() {
        document.getElementById('near-vision-modal').classList.remove('hidden');
        document.getElementById('near-vision-modal').classList.add('flex');
        
        document.getElementById('nv-intro').classList.remove('hidden');
        document.getElementById('nv-game').classList.add('hidden');
        document.getElementById('nv-game').classList.remove('flex');
        document.getElementById('nv-result').classList.add('hidden');
    }

    function closeNearVisionModal() {
        document.getElementById('near-vision-modal').classList.add('hidden');
        document.getElementById('near-vision-modal').classList.remove('flex');
    }

    function generateRandomNVCode() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        let code = '';
        for (let i = 0; i < 4; i++) {
            code += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return code;
    }

    function startNearVisionTest() {
        const glassesRadio = document.querySelector('input[name="nv_glasses"]:checked');
        nvGlassesUsed = glassesRadio && glassesRadio.value === 'yes';
        
        document.getElementById('nv-intro').classList.add('hidden');
        document.getElementById('nv-game').classList.remove('hidden');
        document.getElementById('nv-game').classList.add('flex');
        
        nvCurrentStepIndex = 0;
        loadNVStep();
    }

    function loadNVStep() {
        const step = nvSteps[nvCurrentStepIndex];
        
        document.getElementById('nv-current-step-label').innerText = step.name;
        
        const container = document.getElementById('nv-text-container');
        container.style.fontSize = step.fontSize;
        
        document.getElementById('nv-text-before').innerText = step.textBefore;
        document.getElementById('nv-text-after').innerText = step.textAfter;
        
        nvGeneratedCode = generateRandomNVCode();
        
        const highlight = document.getElementById('nv-verification-highlight');
        highlight.innerText = '[' + nvGeneratedCode + ']';
        highlight.style.fontSize = step.fontSize;
        
        const input = document.getElementById('nv-input');
        input.value = '';
        
        // Show/hide the wear glasses suggestion trigger if they aren't wearing glasses yet
        const failBtn = document.getElementById('nv-fail-trigger');
        if (nvGlassesUsed) {
            failBtn.innerText = "Teks tidak terbaca bahkan dengan kacamata";
        } else {
            failBtn.innerText = "Teks tidak terbaca (Butuh kacamata baca)";
        }
        
        setTimeout(() => {
            input.focus();
        }, 100);
    }

    function handleNearVisionEnter(e) {
        if (e.key === 'Enter') {
            submitNearVisionAnswer();
        }
    }

    function submitNearVisionAnswer() {
        const input = document.getElementById('nv-input').value.trim().toUpperCase();
        
        if (input === nvGeneratedCode) {
            if (nvCurrentStepIndex < nvSteps.length - 1) {
                // Move to next Jaeger level (e.g. J-3 -> J-2 -> J-1)
                nvCurrentStepIndex++;
                loadNVStep();
            } else {
                nvResultStatus = 1; // Passed J-1
                endNearVisionTest();
            }
        } else {
            alert('Kode tidak cocok. Silakan periksa kembali ketajaman membaca Anda.');
        }
    }

    function handleNearVisionFail() {
        if (!nvGlassesUsed) {
            // Suggest corrective lenses
            alert('Anda disarankan menggunakan kacamata baca / lensa korektif untuk melanjutkan tes Near Vision J-1 ini.');
            document.querySelector('input[name="nv_glasses"][value="yes"]').checked = true;
            nvGlassesUsed = true;
            nvCurrentStepIndex = 0; // Restart from J-3 with glasses
            loadNVStep();
        } else {
            // Fails even with glasses
            if(confirm('Apakah Anda ingin membatalkan tes karena tidak dapat membaca teks Jaeger? (Peserta harus bisa membaca J-1 dengan/tanpa alat bantu untuk lulus sertifikasi).')) {
                closeNearVisionModal();
            }
        }
    }

    function endNearVisionTest() {
        document.getElementById('nv-game').classList.add('hidden');
        document.getElementById('nv-game').classList.remove('flex');
        
        document.getElementById('nv-result').classList.remove('hidden');
        
        const textEl = document.getElementById('nv-result-text');
        if (nvGlassesUsed) {
            textEl.innerHTML = 'Hasil: <strong class="text-primary">Lulus dengan Alat Bantu (Correction Lens)</strong>';
        } else {
            textEl.innerHTML = 'Hasil: <strong class="text-primary">Lulus Tanpa Alat Bantu</strong>';
        }
    }

    function saveNearVisionResult() {
        const btn = document.getElementById('btn-save-nv');
        btn.innerText = 'Menyimpan...';
        btn.disabled = true;
        
        fetch('{{ route('participant.save_near_vision', $activeReg->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                score: nvResultStatus,
                corrected: nvGlassesUsed ? 1 : 0
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                window.location.href = window.location.pathname + '?tab=exam';
            } else {
                alert('Gagal menyimpan nilai.');
                btn.innerText = 'Simpan Nilai';
                btn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan jaringan.');
            btn.innerText = 'Simpan Nilai';
            btn.disabled = false;
        });
    }

    // Automatically switch to a tab based on query param or validation errors
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        let activeTab = urlParams.get('tab');
        
        @if($errors->any())
            activeTab = 'document';
        @endif

        if (activeTab) {
            switchLifecycleTab(activeTab);
        }
    });
</script>