@extends('layouts.dashboard')

@section('content')
<div class="mb-xl flex justify-between items-end">
    <div>
        <h1 class="font-headline-md text-[32px] text-primary">Participant Management</h1>
        <p class="text-on-surface-variant">Monitor logins, manage passwords, and participant accounts.</p>
    </div>
    <div>
        <button type="button" onclick="openRegisterModal()" class="px-xl py-3 bg-primary text-on-primary rounded-xl font-label-md uppercase tracking-wider flex items-center shadow-md hover:bg-primary/90 transition-colors">
            <span class="material-symbols-outlined mr-2 text-[20px]">person_add</span> Manual Registration
        </button>
    </div>
</div>

@if(session('success'))
    <div class="mb-lg p-4 bg-green-100 border border-green-200 text-green-800 rounded-xl flex items-center">
        <span class="material-symbols-outlined mr-2">check_circle</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-lg p-4 bg-red-100 border border-red-200 text-red-800 rounded-xl">
        <ul class="list-disc list-inside text-sm space-y-1 pl-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="mb-xl bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
    <div class="p-lg border-b border-outline-variant"><h2 class="text-xl font-semibold text-primary">Online registration requests</h2><p class="mt-1 text-sm text-on-surface-variant">Requests are awaiting follow-up and do not reserve a place automatically.</p></div>
    <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-surface-container-low"><tr><th class="p-md">Received</th><th class="p-md">Name</th><th class="p-md">Contact</th><th class="p-md">Company</th><th class="p-md">Training</th><th class="p-md">Notes</th></tr></thead><tbody class="divide-y divide-outline-variant">
        @forelse($onlineRequests as $onlineRequest)<tr><td class="p-md whitespace-nowrap">{{ \Carbon\Carbon::parse($onlineRequest->created_at)->format('d M Y H:i') }}</td><td class="p-md"><a class="font-semibold text-secondary underline" href="{{ route('admin.online-registrations.show', $onlineRequest->id) }}">{{ $onlineRequest->name }}</a></td><td class="p-md">{{ $onlineRequest->email }}<br>{{ $onlineRequest->phone }}</td><td class="p-md">{{ $onlineRequest->company ?: '—' }}</td><td class="p-md">{{ $onlineRequest->training }}</td><td class="p-md whitespace-pre-wrap">{{ $onlineRequest->notes ?: '—' }}</td></tr>@empty<tr><td colspan="6" class="p-md text-center text-on-surface-variant">No online registration requests yet.</td></tr>@endforelse
    </tbody></table></div>
    @if($onlineRequests->hasPages())<div class="p-md border-t border-outline-variant">{{ $onlineRequests->links() }}</div>@endif
</section>
<div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low text-on-surface-variant font-label-md text-[11px] uppercase tracking-wider">
                    <th class="p-md font-medium">Name</th>
                    <th class="p-md font-medium">Email</th>
                    <th class="p-md font-medium">Last Login</th>
                    <th class="p-md font-medium">IP Address</th>
                    <th class="p-md font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($participants as $user)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-md font-medium text-on-surface">
                            <a href="{{ route('admin.participants.show', $user->id) }}" class="hover:text-secondary hover:underline transition-colors flex items-center">
                                {{ $user->name }}
                                <span class="material-symbols-outlined text-[14px] ml-1 text-on-surface-variant">open_in_new</span>
                            </a>
                        </td>
                        <td class="p-md text-on-surface-variant text-sm">
                            {{ $user->email }}
                        </td>
                        <td class="p-md text-on-surface-variant text-sm">
                            @if($user->loginLogs->isNotEmpty())
                                {{ $user->loginLogs->first()->created_at->format('d M Y, H:i') }}
                            @else
                                <span class="text-xs text-outline italic">Never logged in</span>
                            @endif
                        </td>
                        <td class="p-md text-on-surface-variant text-sm">
                            @if($user->loginLogs->isNotEmpty())
                                {{ $user->loginLogs->first()->ip_address ?? '-' }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="p-md text-right">
                            <button type="button" onclick="openPasswordModal({{ $user->id }}, '{{ $user->name }}')" class="text-sm font-label-md uppercase text-secondary hover:text-secondary/80 mr-3">
                                Change Password
                            </button>
                            <form action="{{ route('admin.participants.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus participant ini? Semua data pendaftaran terkait akan ikut terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-label-md uppercase text-red-600 hover:text-red-800">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-md text-center text-on-surface-variant py-8">
                            No participants found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($participants->hasPages())
        <div class="p-md border-t border-outline-variant">
            {{ $participants->links() }}
        </div>
    @endif
</div>

<!-- Password Modal -->
<div id="passwordModal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center">
    <div class="bg-surface-container-lowest w-full max-w-md rounded-2xl p-xl shadow-lg relative">
        <button onclick="closePasswordModal()" class="absolute top-4 right-4 text-on-surface-variant hover:text-primary">
            <span class="material-symbols-outlined">close</span>
        </button>
        <h3 class="font-headline-sm text-primary mb-4">Change Password</h3>
        <p class="text-sm text-on-surface-variant mb-6">Set a new password for <strong id="modalUserName"></strong>.</p>
        
        <form id="passwordForm" action="" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">New Password</label>
                <div class="relative flex items-center">
                    <input id="newPassword" type="password" name="password" required minlength="8" class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface pl-4 pr-10 py-2 text-sm">
                    <button type="button" onclick="togglePasswordVisibility('newPassword', 'eyeIconNew')" class="absolute right-3 text-on-surface-variant hover:text-primary">
                        <span id="eyeIconNew" class="material-symbols-outlined text-[20px] select-none">visibility</span>
                    </button>
                </div>
            </div>
            
            <div>
                <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">Confirm Password</label>
                <div class="relative flex items-center">
                    <input id="confirmPassword" type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface pl-4 pr-10 py-2 text-sm">
                    <button type="button" onclick="togglePasswordVisibility('confirmPassword', 'eyeIconConfirm')" class="absolute right-3 text-on-surface-variant hover:text-primary">
                        <span id="eyeIconConfirm" class="material-symbols-outlined text-[20px] select-none">visibility</span>
                    </button>
                </div>
            </div>
            
            <div class="pt-4 flex justify-end">
                <button type="button" onclick="closePasswordModal()" class="mr-4 text-on-surface-variant hover:text-primary font-label-md uppercase text-sm">Cancel</button>
                <button type="submit" class="px-6 py-2 bg-secondary text-on-secondary rounded-xl font-label-md uppercase text-sm shadow hover:bg-secondary/90 transition-colors">Save Password</button>
            </div>
        </form>
    </div>
</div>

<!-- Manual Register Modal -->
<div id="registerModal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center">
    <div class="bg-surface-container-lowest w-full max-w-lg rounded-2xl p-xl shadow-lg relative max-h-[95vh] overflow-y-auto">
        <button onclick="closeRegisterModal()" class="absolute top-4 right-4 text-on-surface-variant hover:text-primary">
            <span class="material-symbols-outlined">close</span>
        </button>
        <h3 class="font-headline-sm text-primary mb-4">Manual Registration</h3>
        <p class="text-sm text-on-surface-variant mb-6">Mendaftarkan peserta baru dan pendaftarannya ke sistem secara manual.</p>
        
        <form action="{{ route('admin.participants.store_manual') }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface px-4 py-2 text-sm" placeholder="Nama Peserta">
                </div>
                <div>
                    <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">Nomor WhatsApp</label>
                    <input type="text" name="phone" required class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface px-4 py-2 text-sm" placeholder="08xxxxxxxx">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">Email</label>
                    <input type="email" name="email" required class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface px-4 py-2 text-sm" placeholder="email@domain.com">
                </div>
                <div>
                    <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">Password (Opsional)</label>
                    <div class="relative flex items-center">
                        <input id="registerPassword" type="password" name="password" class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface pl-4 pr-10 py-2 text-sm" placeholder="Default: password">
                        <button type="button" onclick="togglePasswordVisibility('registerPassword', 'eyeIconRegister')" class="absolute right-3 text-on-surface-variant hover:text-primary">
                            <span id="eyeIconRegister" class="material-symbols-outlined text-[20px] select-none">visibility</span>
                        </button>
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">Perusahaan (Opsional)</label>
                <input type="text" name="company_name" class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface px-4 py-2 text-sm" placeholder="Nama Perusahaan">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">Jenis Registrasi</label>
                    <select name="registration_type" id="adminRegType" required onchange="toggleAdminRegFields()" class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface px-4 py-2 text-sm">
                        <option value="certification">Initial (Sertifikasi)</option>
                        <option value="recertification">Renewal (Re-Sertifikasi)</option>
                    </select>
                </div>
                
                <div id="adminCertFields">
                    <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">Pilih Pelatihan / Batch</label>
                    <select name="batch_id" id="adminBatchId" class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface px-4 py-2 text-sm">
                        <option value="">-- Pilih Batch --</option>
                        @isset($certificationBatches)
                        @foreach($certificationBatches as $b)
                            <option value="{{ $b->id }}">{{ $b->method }} ({{ $b->level }}) - {{ \Carbon\Carbon::parse($b->start_date)->format('d M Y') }}</option>
                        @endforeach
                        @endisset
                    </select>
                </div>
            </div>

            <div id="adminRecertFields" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 bg-surface-container p-3 rounded-xl">
                <div>
                    <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">Pilih Batch Renewal</label>
                    <select name="batch_id" id="adminRecertBatchId" disabled class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface px-4 py-2 text-sm">
                        <option value="">-- Pilih Batch --</option>
                        @isset($recertificationBatches)
                        @foreach($recertificationBatches as $b)
                            <option value="{{ $b->id }}">{{ $b->method }} ({{ $b->level }}) - {{ \Carbon\Carbon::parse($b->start_date)->format('M Y') }}</option>
                        @endforeach
                        @endisset
                    </select>
                </div>
                <div>
                    <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">Target Date</label>
                    <input type="date" name="recert_date" id="adminRecertDate" class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface px-4 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block font-label-md text-label-sm text-on-surface-variant mb-1">Status Pendaftaran & Pembayaran</label>
                <select name="status" required class="w-full rounded-xl border border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface px-4 py-2 text-sm">
                    <option value="menunggu_verifikasi">Menunggu Verifikasi (Dokumen & Tagihan Baru)</option>
                    <option value="menunggu_pembayaran">Menunggu Pembayaran (Tagihan Terbit, Belum Bayar)</option>
                    <option value="lunas">Lunas (Selesai Verifikasi, Siap Training)</option>
                </select>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="button" onclick="closeRegisterModal()" class="mr-4 text-on-surface-variant hover:text-primary font-label-md uppercase text-sm">Cancel</button>
                <button type="submit" class="px-6 py-2.5 bg-primary text-on-primary rounded-xl font-label-md uppercase text-sm shadow hover:bg-primary/90 transition-colors">Daftarkan Peserta</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openPasswordModal(userId, userName) {
        document.getElementById('modalUserName').innerText = userName;
        document.getElementById('passwordForm').action = '/admin/participants/' + userId + '/password';
        document.getElementById('passwordModal').classList.remove('hidden');
    }
    
    function closePasswordModal() {
        document.getElementById('passwordModal').classList.add('hidden');
    }

    function openRegisterModal() {
        document.getElementById('registerModal').classList.remove('hidden');
    }
    
    function closeRegisterModal() {
        document.getElementById('registerModal').classList.add('hidden');
    }

    function togglePasswordVisibility(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = document.getElementById(iconId);
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.textContent = 'visibility_off';
        } else {
            passwordInput.type = 'password';
            eyeIcon.textContent = 'visibility';
        }
    }

    function toggleAdminRegFields() {
        const type = document.getElementById('adminRegType').value;
        const certFields = document.getElementById('adminCertFields');
        const recertFields = document.getElementById('adminRecertFields');
        const batchId = document.getElementById('adminBatchId');
        const recertBatchId = document.getElementById('adminRecertBatchId');
        const recertDate = document.getElementById('adminRecertDate');

        if (type === 'certification') {
            certFields.classList.remove('hidden');
            recertFields.classList.add('hidden');
            batchId.required = true;
            batchId.disabled = false;
            recertBatchId.required = false;
            recertBatchId.disabled = true;
            recertDate.required = false;
        } else {
            certFields.classList.add('hidden');
            recertFields.classList.remove('hidden');
            batchId.required = false;
            batchId.disabled = true;
            recertBatchId.required = true;
            recertBatchId.disabled = false;
            recertDate.required = true;
        }
    }

    // Initialize state on load
    document.addEventListener('DOMContentLoaded', function() {
        toggleAdminRegFields();
    });
</script>
@endsection
