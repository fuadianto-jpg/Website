@extends('layouts.dashboard')

@section('content')
<div class="mb-xl">
    <a href="{{ route('admin.batches.index') }}" class="inline-flex items-center text-sm text-on-surface-variant hover:text-primary mb-4">
        <span class="material-symbols-outlined text-[16px] mr-1">arrow_back</span> Back to list
    </a>
    <h1 class="font-headline-md text-[32px] text-primary">Edit NDT Batch</h1>
    <p class="text-on-surface-variant">Update the schedule and details for this batch.</p>
</div>

<div class="max-w-3xl bg-surface-container-lowest border border-outline-variant rounded-2xl p-xl shadow-sm">
    <form action="{{ route('admin.batches.update', $batch->id) }}" method="POST" class="space-y-lg" x-data="{ batchType: '{{ old('batch_type', $batch->batch_type) }}' }">
        @csrf
        @method('PUT')
        
        <div class="mb-lg">
            <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Batch Type</label>
            <div class="flex space-x-4">
                <label class="flex items-center space-x-2">
                    <input type="radio" name="batch_type" value="certification" x-model="batchType" class="text-primary focus:ring-primary h-4 w-4">
                    <span class="text-on-surface">Certification (Regular Class)</span>
                </label>
                <label class="flex items-center space-x-2">
                    <input type="radio" name="batch_type" value="recertification" x-model="batchType" class="text-primary focus:ring-primary h-4 w-4">
                    <span class="text-on-surface">Re-Certification (Renewal)</span>
                </label>
            </div>
            @error('batch_type') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-lg" x-data="{ 
            mode: 'template', 
            method: {{ json_encode(old('method', $batch->method)) }},
            templates: {{ json_encode($templates) }},
            showManager: false,
            newTemplateName: '',
            editingId: null,
            editingName: '',
            init() {
                const templateNames = this.templates.map(t => t.name);
                if (this.method && !templateNames.includes(this.method)) {
                    this.mode = 'custom';
                }
            },
            async loadTemplates() {
                const res = await fetch('{{ route('admin.batch_templates.index') }}');
                this.templates = await res.json();
            },
            async addTemplate() {
                if (!this.newTemplateName.trim()) return;
                const res = await fetch('{{ route('admin.batch_templates.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ name: this.newTemplateName })
                });
                const data = await res.json();
                if (data.success) {
                    this.newTemplateName = '';
                    await this.loadTemplates();
                } else {
                    alert(data.message || 'Gagal menambahkan template.');
                }
            },
            startEdit(t) {
                this.editingId = t.id;
                this.editingName = t.name;
            },
            async saveEdit(id) {
                if (!this.editingName.trim()) return;
                const res = await fetch('{{ url('admin/batch-templates') }}/' + id, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ name: this.editingName })
                });
                const data = await res.json();
                if (data.success) {
                    this.editingId = null;
                    await this.loadTemplates();
                } else {
                    alert(data.message || 'Gagal memperbarui template.');
                }
            },
            async deleteTemplate(id) {
                if (!confirm('Apakah Anda yakin ingin menghapus template ini?')) return;
                const res = await fetch('{{ url('admin/batch-templates') }}/' + id, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    await this.loadTemplates();
                } else {
                    alert(data.message || 'Gagal menghapus template.');
                }
            }
        }">
            <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Batch Name</label>
            <input type="hidden" name="method" x-model="method">
            
            <div class="flex gap-2 items-center">
                <select x-model="mode" @change="if(mode === 'template') method = ''" class="w-1/4 rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3 text-sm">
                    <option value="template">From Template</option>
                    <option value="custom">Custom Name</option>
                </select>
                
                <div x-show="mode === 'template'" class="flex-grow flex gap-2 items-center">
                    <select x-model="method" class="flex-grow rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3 text-sm">
                        <option value="">Select a template...</option>
                        <template x-for="t in templates" :key="t.id">
                            <option :value="t.name" x-text="t.name" :selected="method === t.name"></option>
                        </template>
                    </select>
                    <button type="button" @click="showManager = true" class="p-3 bg-surface-container-high hover:bg-surface-container-highest border border-outline-variant/50 text-primary rounded-xl flex items-center justify-center transition-colors" title="Manage Templates">
                        <span class="material-symbols-outlined text-[20px]">settings</span>
                    </button>
                </div>
                
                <input x-show="mode === 'custom'" type="text" x-model="method" class="flex-grow rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3 text-sm" placeholder="Enter custom batch name">
            </div>
            @error('method') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror

            <!-- Template Manager Modal -->
            <div x-show="showManager" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" style="display: none;">
                <div class="bg-surface-container-lowest w-full max-w-md rounded-3xl shadow-2xl overflow-hidden flex flex-col border border-outline-variant animate-in fade-in zoom-in duration-200" @click.away="showManager = false">
                    <!-- Modal Header -->
                    <div class="px-6 py-4 bg-surface-container-low border-b border-outline-variant flex justify-between items-center">
                        <h3 class="font-headline-sm text-lg text-primary flex items-center">
                            <span class="material-symbols-outlined mr-2">settings</span> 
                            <span>Kelola Template Nama Batch</span>
                        </h3>
                        <button type="button" @click="showManager = false" class="w-8 h-8 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>
                    </div>
                    
                    <!-- Modal Body -->
                    <div class="p-6 space-y-4 max-h-[300px] overflow-y-auto">
                        <!-- Add New Template -->
                        <div class="flex gap-2">
                            <input type="text" x-model="newTemplateName" class="flex-grow rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-3 py-2 text-sm" placeholder="Tambah template baru...">
                            <button type="button" @click="addTemplate()" class="px-4 py-2 bg-primary text-on-primary hover:bg-primary-dark rounded-xl text-xs font-label-md uppercase tracking-wider shadow-sm transition-colors flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">add</span> Tambah
                            </button>
                        </div>
                        
                        <hr class="border-outline-variant">
                        
                        <!-- List of Templates -->
                        <div class="space-y-2">
                            <template x-for="t in templates" :key="t.id">
                                <div class="flex items-center justify-between bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/30">
                                    <!-- Display Mode -->
                                    <div x-show="editingId !== t.id" class="flex-grow text-sm text-on-surface font-medium" x-text="t.name"></div>
                                    <div x-show="editingId !== t.id" class="flex items-center gap-1">
                                        <button type="button" @click="startEdit(t)" class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors rounded-lg">
                                            <span class="material-symbols-outlined text-[16px]">edit</span>
                                        </button>
                                        <button type="button" @click="deleteTemplate(t.id)" class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error/10 transition-colors rounded-lg">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </div>
                                    
                                    <!-- Edit Mode -->
                                    <div x-show="editingId === t.id" class="flex-grow flex gap-2 items-center w-full">
                                        <input type="text" x-model="editingName" class="flex-grow rounded-lg border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-2 py-1 text-sm">
                                        <button type="button" @click="saveEdit(t.id)" class="p-1 text-green-600 hover:bg-green-50 rounded-lg">
                                            <span class="material-symbols-outlined text-[18px]">check</span>
                                        </button>
                                        <button type="button" @click="editingId = null" class="p-1 text-red-600 hover:bg-red-50 rounded-lg">
                                            <span class="material-symbols-outlined text-[18px]">close</span>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="px-6 py-4 bg-surface-container-low border-t border-outline-variant flex justify-end">
                        <button type="button" @click="showManager = false" class="px-4 py-2 bg-primary text-on-primary hover:bg-primary-dark rounded-xl text-xs font-label-md uppercase tracking-wider shadow-sm transition-colors">
                            Selesai
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-lg" x-data="{ selectedMethods: {{ json_encode(old('methods', $batch->bundle_methods ?: [$batch->method])) }} }">
            <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Included Methods & Training Dates</label>
            <p class="text-sm text-on-surface-variant mb-3">Pilih metode yang termasuk dalam batch ini. Untuk setiap metode yang dipilih, Anda dapat menentukan tanggal mulai dan selesai training spesifik (akan tercetak di sertifikat).</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @php
                    $availableMethods = \App\Models\NdtMethod::orderBy('name')->pluck('name')->toArray();
                    $oldMethods = old('methods', $batch->bundle_methods ?: [$batch->method]);
                    $oldDates = old('training_dates', $batch->training_dates ?: []);
                @endphp
                @foreach($availableMethods as $m)
                <div class="bg-surface-container-low p-4 rounded-xl border border-outline-variant/50 transition-colors" :class="selectedMethods.includes('{{ $m }}') ? 'border-primary ring-1 ring-primary/20' : ''">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" name="methods[]" value="{{ $m }}" x-model="selectedMethods" class="text-primary focus:ring-primary h-5 w-5 rounded border-outline-variant">
                        <span class="text-on-surface text-sm font-medium">{{ $m }}</span>
                    </label>
                    
                    <div x-show="selectedMethods.includes('{{ $m }}') && batchType === 'certification'" x-collapse class="mt-4 grid grid-cols-2 gap-3 pt-3 border-t border-outline-variant/30">
                        <div>
                            <label class="block text-xs text-on-surface-variant mb-1">Mulai Training</label>
                            <input type="date" name="training_dates[{{ $m }}][start]" x-bind:required="batchType === 'certification'" value="{{ $oldDates[$m]['start'] ?? '' }}" class="w-full rounded-lg border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs text-on-surface-variant mb-1">Selesai Training</label>
                            <input type="date" name="training_dates[{{ $m }}][end]" x-bind:required="batchType === 'certification'" value="{{ $oldDates[$m]['end'] ?? '' }}" class="w-full rounded-lg border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-3 py-2 text-xs">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @error('methods') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 gap-lg">
            <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Certification Level</label>
                <select name="level" required class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                    <option value="Level I" {{ $batch->level === 'Level I' ? 'selected' : '' }}>Level I</option>
                    <option value="Level II" {{ $batch->level === 'Level II' ? 'selected' : '' }}>Level II</option>
                    <option value="Level III" {{ $batch->level === 'Level III' ? 'selected' : '' }}>Level III</option>
                </select>
                @error('level') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-lg" x-show="batchType === 'certification'">
            <div><label class="block font-semibold mb-sm">Batch number</label><input name="batch_number" value="{{ old('batch_number', $batch->batch_number) }}" class="w-full rounded-xl border-outline-variant/50 px-4 py-3"></div>
            <div><label class="block font-semibold mb-sm">Training days</label><input name="training_days" type="number" min="1" max="365" value="{{ old('training_days', $batch->training_days) }}" class="w-full rounded-xl border-outline-variant/50 px-4 py-3"></div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-lg" x-show="batchType === 'certification'">
            <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Start Date</label>
                <input name="start_date" type="date" x-bind:required="batchType === 'certification'" value="{{ old('start_date', $batch->start_date->format('Y-m-d')) }}" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                @error('start_date') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">End Date</label>
                <input name="end_date" type="date" x-bind:required="batchType === 'certification'" value="{{ old('end_date', $batch->end_date->format('Y-m-d')) }}" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                @error('end_date') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-lg">
            <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Location</label>
                <input name="location" type="text" required value="{{ old('location', $batch->location) }}" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                @error('location') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div x-show="batchType === 'certification'">
                <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Lecture</label>
                <input name="lecture" type="text" value="{{ old('lecture', $batch->lecture) }}" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3" placeholder="Lecture Name">
                @error('lecture') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Quota (Seats)</label>
                <input name="quota" type="number" required value="{{ old('quota', $batch->quota) }}" min="1" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                @error('quota') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-lg">
            <div>
                <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Price (IDR)</label>
                <input name="price" type="number" required value="{{ old('price', $batch->price) }}" min="0" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                @error('price') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div x-show="batchType === 'certification'">
                <label class="block font-label-md text-label-md text-on-surface-variant mb-sm uppercase tracking-wider">Publish Status</label>
                <select name="status" class="w-full rounded-xl border-outline-variant/50 focus:border-secondary focus:ring-secondary bg-surface-container px-4 py-3">
                    <option value="active" {{ $batch->status === 'active' ? 'selected' : '' }}>Active / Open for Registrations</option>
                    <option value="inactive" {{ $batch->status === 'inactive' ? 'selected' : '' }}>On Schedule</option>
                    <option value="completed" {{ $batch->status === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
                @error('status') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <button type="submit" class="w-full py-4 rounded-xl bg-primary text-on-primary hover:bg-primary/90 transition-colors font-label-md text-label-md uppercase tracking-widest shadow-md hover:shadow-lg">
            Update Batch
        </button>
    </form>
</div>

<!-- Danger Zone -->
<div class="max-w-3xl mt-lg bg-red-50/50 border border-red-200 rounded-2xl p-xl shadow-sm">
    <h3 class="font-headline-sm text-red-800 mb-2">Danger Zone</h3>
    <p class="text-sm text-red-700/80 mb-lg">Deleting this batch will permanently remove it along with all related participant registrations. This action cannot be undone.</p>
    <form action="{{ route('admin.batches.destroy', $batch->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus batch ini beserta semua pendaftarannya?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-xl py-3 border border-red-300 text-red-700 rounded-xl hover:bg-red-100 transition-colors font-label-md uppercase tracking-wider text-xs">
            Delete Batch
        </button>
    </form>
</div>
@endsection
