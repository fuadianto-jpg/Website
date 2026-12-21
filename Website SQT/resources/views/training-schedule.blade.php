@php
    $schedule2027 = $batches->filter(fn ($batch) => $batch->start_date->year === 2027);
    $upcomingSchedule = $batches->filter(fn ($batch) => $batch->start_date->toDateString() >= today('Asia/Makassar')->toDateString() && $batch->status !== 'completed')->take(3);
    $statusLabels = ['active' => 'Open Registration', 'inactive' => 'On Schedule', 'completed' => 'Completed'];
@endphp
<section id="schedule" class="my-10 scroll-mt-40 rounded-2xl border border-blue-100 bg-blue-50 px-6 py-10 sm:p-10 md:scroll-mt-24">
    <p class="text-xs font-bold uppercase tracking-widest text-brand-700">NDT Training</p>
    <h2 class="mt-3 text-3xl font-bold text-slate-900">Training Schedule</h2>
    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($upcomingSchedule as $batch)
            @php($remainingSeats = max(0, 18 - $batch->requestedSeatsCount()))
            <article class="flex h-full flex-col rounded-xl border border-blue-100 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-semibold"><span class="uppercase tracking-wider text-blue-700">{{ $batch->batch_number ? 'Batch #'.$batch->batch_number : 'NDT Training' }}</span><span class="rounded-full bg-blue-50 px-3 py-1 text-blue-800">{{ $statusLabels[$batch->status] }}</span></div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $batch->method }}</h3>
                <p class="mt-2 text-base font-medium text-slate-700">{{ $batch->start_date->format('d M Y') }} – {{ $batch->end_date->format('d M Y') }}</p>
                <p class="mt-2 text-sm text-slate-600">Balikpapan @if($batch->training_days) · {{ $batch->training_days }} days @endif · Rp {{ number_format($batch->price, 0, ',', '.') }}</p>
                @if($batch->registration_deadline)<p class="mt-1 text-xs text-slate-500">Registration deadline: {{ $batch->registration_deadline->format('d M Y') }}</p>@endif
                <div class="mt-auto border-t border-blue-100 pt-4"><p class="text-sm font-semibold text-blue-900">{{ $remainingSeats }} of 18 seats remaining</p><p class="mt-1 text-xs text-slate-500">Including registration requests, subject to confirmation.</p></div>
            </article>
        @empty
            <p class="col-span-full text-sm text-slate-600">Contact our team for upcoming training dates and availability.</p>
        @endforelse
    </div>
    <p class="mt-4 text-sm text-slate-600">Schedules and availability may change. Contact our team to confirm.</p>
    @if(session('online_registration_success'))
        <p role="status" class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('online_registration_success') }}</p>
    @endif
    <button type="button" onclick="document.getElementById('schedule-2027').showModal()" aria-haspopup="dialog" class="mt-6 inline-block font-semibold text-brand-700 underline underline-offset-4 hover:text-brand-800">View Schedule 2027 &rarr;</button>
</section>
<dialog id="schedule-2027" aria-labelledby="schedule-2027-title" class="w-11/12 max-w-5xl rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60" style="max-height: 90vh;">
    <div class="border-b border-blue-100 bg-blue-50 px-6 py-5 sm:px-8"><div class="flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-widest text-brand-700">NDT Training</p><h2 id="schedule-2027-title" class="mt-2 text-2xl font-bold text-slate-900">Training Schedule 2027</h2></div><form method="dialog"><button aria-label="Close schedule" class="flex h-10 w-10 items-center justify-center rounded-full border border-blue-200 bg-white text-2xl leading-none text-blue-900 hover:bg-blue-100">&times;</button></form></div></div>
    <div class="p-6 sm:p-8">
        <p class="text-sm leading-relaxed text-slate-600">Training and examinations take place from 08:00 to 17:00 WITA in Balikpapan. Dates may change due to operational needs or customer requests.</p>
        <div class="mt-6 overflow-x-auto rounded-xl border border-blue-100"><table class="w-full text-left text-sm"><thead class="bg-blue-50 text-blue-900"><tr><th scope="col" class="px-4 py-3 font-semibold">Batch</th><th scope="col" class="px-4 py-3 font-semibold">Training</th><th scope="col" class="px-4 py-3 font-semibold">Dates</th><th scope="col" class="px-4 py-3 font-semibold">Days</th><th scope="col" class="px-4 py-3 font-semibold">Reg. Deadline</th><th scope="col" class="px-4 py-3 font-semibold">Fee (Initial)</th><th scope="col" class="px-4 py-3 font-semibold">Status</th></tr></thead><tbody class="divide-y divide-blue-100 text-slate-700">
            @foreach ($schedule2027 as $batch)
                <tr><td class="px-4 py-4">{{ $batch->batch_number ? '#'.$batch->batch_number : '—' }}</td><th scope="row" class="px-4 py-4 font-semibold text-slate-900">{{ $batch->method }}</th><td class="px-4 py-4 whitespace-nowrap">{{ $batch->start_date->format('d M Y') }} – {{ $batch->end_date->format('d M Y') }}</td><td class="px-4 py-4">{{ $batch->training_days ?? '—' }}</td><td class="px-4 py-4 whitespace-nowrap">{{ $batch->registration_deadline ? $batch->registration_deadline->format('d M Y') : '—' }}</td><td class="px-4 py-4 whitespace-nowrap">Rp {{ number_format($batch->price, 0, ',', '.') }}</td><td class="px-4 py-4" style="white-space: nowrap">@if($batch->status === 'active' && $enrollmentBatches->contains('id', $batch->id) && in_array($batch->method, ['PT & MT Level II', 'UT Level II', 'UT Thickness Gauging'], true))<button type="button" data-register-batch="{{ $batch->id }}" data-register-method="{{ $batch->method }}" class="font-semibold text-blue-700 underline underline-offset-4 hover:text-blue-900" style="white-space: nowrap">Open Registration</button>@else{{ $statusLabels[$batch->status] }}@endif</td></tr>
            @endforeach
        </tbody></table></div>
        <p class="mt-5 text-sm leading-relaxed text-slate-600">UT participants bringing their own equipment for practical training and examination receive a Rp 500.000 discount. Contact us for recertification arrangements and further details.</p>
        <div class="mt-6 flex flex-wrap items-center gap-4"><a href="{{ route('contact') }}" class="font-semibold text-blue-800 underline underline-offset-4">Contact SQT &rarr;</a><form method="dialog" class="sm:ml-auto"><button class="rounded border border-blue-200 px-5 py-2.5 font-semibold text-blue-900 hover:bg-blue-50">Close</button></form></div>
    </div>
</dialog>
<dialog id="online-registration" aria-labelledby="online-registration-title" class="w-11/12 max-w-xl rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60" style="max-height: 90vh;">
    <div lang="en" class="p-6 sm:p-8">
        <div class="flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-widest text-brand-700">NDT Training</p><h2 id="online-registration-title" class="mt-2 text-2xl font-bold text-slate-900">Training Registration</h2></div><form method="dialog"><button aria-label="Close form" class="rounded-full px-3 py-1 text-2xl text-slate-600 hover:bg-slate-100">&times;</button></form></div>
        <p class="mt-3 text-sm leading-relaxed text-slate-600">Complete the form without creating an account. The SQT team will contact you to confirm the schedule and availability.</p>
        @if($errors->onlineRegistration->any())<div role="alert" class="mt-4 rounded-lg bg-red-50 p-4 text-sm text-red-800"><p>Please check your information and select your documents again before submitting.</p><ul class="list-disc pl-5">@foreach($errors->onlineRegistration->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form id="online-registration-form" method="POST" enctype="multipart/form-data" novalidate action="{{ route('online-training-requests.store') }}" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="return_page" value="{{ request()->routeIs('training') ? 'training' : 'home' }}">
            <div class="flex flex-wrap gap-2 text-sm font-semibold" aria-label="Registration sections"><button type="button" data-step-label="0" class="rounded-full bg-blue-100 px-3 py-2 text-blue-900">1. Personal details</button><button type="button" data-step-label="1" class="rounded-full bg-slate-100 px-3 py-2 text-slate-600">2. Training</button><button type="button" data-step-label="2" class="rounded-full bg-slate-100 px-3 py-2 text-slate-600">3. Documents</button></div>
            <section data-online-step="0" class="space-y-4" aria-label="Personal details">
                <div><label for="online-applicant-type" class="block text-sm font-semibold text-slate-800">Registering as</label><select id="online-applicant-type" name="applicant_type" required class="mt-1 w-full rounded-lg border-slate-300"><option value="individual" @selected(old('applicant_type', 'individual') === 'individual')>Individual</option><option value="company" @selected(old('applicant_type') === 'company')>Company</option></select></div>
                <div><label for="online-name" class="block text-sm font-semibold text-slate-800">Full name</label><input id="online-name" name="name" value="{{ old('name') }}" required maxlength="150" autocomplete="name" class="mt-1 w-full rounded-lg border-slate-300"></div>
                <div><label for="online-phone" class="block text-sm font-semibold text-slate-800">WhatsApp / phone number</label><input id="online-phone" type="tel" name="phone" value="{{ old('phone') }}" required maxlength="15" autocomplete="tel" class="mt-1 w-full rounded-lg border-slate-300"></div>
                <div id="online-email-wrap"><label for="online-email" class="block text-sm font-semibold text-slate-800">Email address</label><input id="online-email" type="email" name="email" value="{{ old('email') }}" required maxlength="254" autocomplete="email" class="mt-1 w-full rounded-lg border-slate-300"><p class="mt-1 text-xs text-slate-500">Registration confirmation will be sent to this email.</p></div>
                <div id="online-company-details" class="space-y-4 rounded-xl border border-blue-100 bg-blue-50 p-4" hidden>
                    <p class="text-sm font-semibold text-blue-900">Company contact</p>
                    <div><label for="online-company" class="block text-sm font-semibold text-slate-800">Company name</label><input id="online-company" name="company" value="{{ old('company') }}" maxlength="100" autocomplete="organization" class="mt-1 w-full rounded-lg border-slate-300" disabled></div>
                    <div><label for="online-contact-name" class="block text-sm font-semibold text-slate-800">Person in charge</label><input id="online-contact-name" name="contact_name" value="{{ old('contact_name') }}" maxlength="150" class="mt-1 w-full rounded-lg border-slate-300" disabled></div>
                    <div class="grid gap-4 sm:grid-cols-2"><div><label for="online-contact-phone" class="block text-sm font-semibold text-slate-800">Contact WhatsApp / phone</label><input id="online-contact-phone" type="tel" name="contact_phone" value="{{ old('contact_phone') }}" maxlength="30" class="mt-1 w-full rounded-lg border-slate-300" disabled></div><div><label for="online-contact-email" class="block text-sm font-semibold text-slate-800">Contact email</label><input id="online-contact-email" type="email" name="contact_email" value="{{ old('contact_email') }}" maxlength="254" class="mt-1 w-full rounded-lg border-slate-300" disabled></div></div>
                    <p class="text-xs leading-relaxed text-slate-600">Certificates for company registrations are provided through the company's designated contact.</p>
                </div>
            </section>
            <section data-online-step="1" class="space-y-4" aria-label="Training selection" hidden>
                <div><label for="online-type" class="block text-sm font-semibold text-slate-800">Registration type</label><select id="online-type" name="registration_type" required class="mt-1 w-full rounded-lg border-slate-300"><option value="certification" @selected(old('registration_type', 'certification') === 'certification')>Initial certification</option><option value="recertification" @selected(old('registration_type') === 'recertification')>Renewal / recertification</option></select></div>
                <div><label for="online-training" class="block text-sm font-semibold text-slate-800">Training of interest</label><select id="online-training" name="training" required class="mt-1 w-full rounded-lg border-slate-300"><option value="">Select training</option>@foreach(['PT & MT Level II', 'UT Level II', 'UT Thickness Gauging'] as $option)<option value="{{ $option }}" @selected(old('training') === $option)>{{ $option }}</option>@endforeach<option disabled>Eddy Current — not yet available</option><option disabled>Radiography — not yet available</option></select></div>
                <div><label for="online-batch" class="block text-sm font-semibold text-slate-800">Training schedule</label><select id="online-batch" name="batch_id" class="mt-1 w-full rounded-lg border-slate-300"><option value="">Select an open schedule</option>@foreach($enrollmentBatches as $batch)<option value="{{ $batch->id }}" data-type="{{ $batch->batch_type }}" data-method="{{ $batch->method }}" @selected((string) old('batch_id') === (string) $batch->id)>{{ $batch->method }} @if($batch->batch_number) · Batch {{ $batch->batch_number }} @endif · {{ $batch->start_date->format('d M Y') }} – {{ $batch->end_date->format('d M Y') }}</option>@endforeach</select><p class="mt-1 text-xs text-slate-500">Initial registration is available for open schedules only.</p></div>
                <div id="online-date-wrap" hidden><label for="online-date" class="block text-sm font-semibold text-slate-800">Preferred recertification date</label><input id="online-date" type="date" name="proposed_date" value="{{ old('proposed_date') }}" class="mt-1 w-full rounded-lg border-slate-300"></div>
                <div><label for="online-notes" class="block text-sm font-semibold text-slate-800">Notes or preferred schedule (optional)</label><textarea id="online-notes" name="notes" rows="3" maxlength="2000" class="mt-1 w-full rounded-lg border-slate-300">{{ old('notes') }}</textarea></div>
            </section>
            <section data-online-step="2" class="space-y-4" aria-label="Documents" hidden>
                <p class="text-sm leading-relaxed text-slate-600">Upload files up to 2 MB each. Only authorized training administrators can access them.</p>
                <div><label for="online-cv" class="block text-sm font-semibold text-slate-800">CV</label><input id="online-cv" type="file" name="cv" accept=".pdf,.doc,.docx" required aria-describedby="online-cv-hint" class="online-file mt-1 block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-700"><p id="online-cv-hint" class="mt-1 text-xs text-slate-500">PDF, DOC or DOCX · Maximum 2 MB</p></div>
                <div><label for="online-ijazah" class="block text-sm font-semibold text-slate-800">Diploma</label><input id="online-ijazah" type="file" name="ijazah" accept=".pdf,.jpg,.jpeg,.png" required aria-describedby="online-ijazah-hint" class="online-file mt-1 block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-700"><p id="online-ijazah-hint" class="mt-1 text-xs text-slate-500">PDF, JPG or PNG · Maximum 2 MB</p></div>
                <div><label for="online-photo" class="block text-sm font-semibold text-slate-800">Colour photo, 3 × 4 cm</label><input id="online-photo" type="file" name="photo" accept=".jpg,.jpeg,.png" required aria-describedby="online-photo-hint" class="online-file mt-1 block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-700"><p id="online-photo-hint" class="mt-1 text-xs text-slate-500">JPG or PNG · Maximum 2 MB</p></div>
            </section>
            <div class="flex justify-between gap-3 border-t border-blue-100 pt-4"><button type="button" id="online-back" class="rounded border border-blue-200 px-5 py-3 font-semibold text-blue-800" hidden>Back</button><button type="button" id="online-next" class="ml-auto rounded bg-brand-700 px-6 py-3 font-semibold text-white hover:bg-brand-800">Next</button><button type="submit" id="online-submit" class="ml-auto rounded bg-brand-700 px-6 py-3 font-semibold text-white hover:bg-brand-800" hidden>Submit registration</button></div>
        </form>
        <script>
        (() => {
            const form = document.getElementById('online-registration-form'), steps = [...form.querySelectorAll('[data-online-step]')], labels = [...form.querySelectorAll('[data-step-label]')];
            const back = document.getElementById('online-back'), next = document.getElementById('online-next'), submit = document.getElementById('online-submit'), type = document.getElementById('online-type'), batch = document.getElementById('online-batch'), dateWrap = document.getElementById('online-date-wrap'), date = document.getElementById('online-date');
            let current = 0;
            const applicantType = document.getElementById('online-applicant-type'), companyDetails = document.getElementById('online-company-details'), emailWrap = document.getElementById('online-email-wrap'), emailField = document.getElementById('online-email');
            function updateApplicantType() { const company = applicantType.value === 'company'; companyDetails.hidden = !company; companyDetails.querySelectorAll('input').forEach(field => { field.disabled = !company; field.required = company; }); emailWrap.hidden = company; emailField.disabled = company; emailField.required = !company; }
            applicantType.addEventListener('change', updateApplicantType); updateApplicantType();
            function update() { steps.forEach((step, i) => { step.hidden = i !== current; }); labels.forEach((label, i) => { label.className = i === current ? 'rounded-full bg-blue-100 px-3 py-2 text-blue-900' : 'rounded-full bg-slate-100 px-3 py-2 text-slate-600'; if (i === current) label.setAttribute('aria-current', 'step'); else label.removeAttribute('aria-current'); }); back.hidden = current === 0; next.hidden = current === 2; submit.hidden = current !== 2; }
            function updateType() { const renewal = type.value === 'recertification'; const training = document.getElementById('online-training').value; dateWrap.hidden = !renewal; date.required = renewal; batch.required = !renewal; if (!renewal) date.value = ''; [...batch.options].forEach(option => { if (option.value) { const unavailable = option.dataset.type !== type.value || (!renewal && option.dataset.method !== training); option.hidden = unavailable; option.disabled = unavailable; } }); if (batch.selectedOptions[0]?.disabled) batch.value = ''; }
            labels.forEach((label, i) => label.addEventListener('click', () => { current = i; update(); }));
            next.addEventListener('click', () => { current++; update(); });
            form.addEventListener('submit', event => { for (let i = 0; i < steps.length; i++) { for (const field of steps[i].querySelectorAll('input, select, textarea')) { if (!field.checkValidity()) { event.preventDefault(); current = i; update(); field.reportValidity(); return; } } } });
            back.addEventListener('click', () => { current--; update(); });
            type.addEventListener('change', updateType); document.getElementById('online-training').addEventListener('change', updateType); updateType(); update();
            document.querySelectorAll('[data-register-batch]').forEach(button => button.addEventListener('click', () => {
                type.value = 'certification';
                document.getElementById('online-training').value = button.dataset.registerMethod;
                updateType();
                batch.value = button.dataset.registerBatch;
                current = 0;
                update();
                document.getElementById('schedule-2027').close();
                document.getElementById('online-registration').showModal();
            }));
        })();
        </script>
    </div>
</dialog>
@if($errors->onlineRegistration->any())<script>document.getElementById('online-registration').showModal();</script>@endif
@if(session('online_registration_success'))
@php($regSummary = session('online_registration_summary', []))
<dialog id="online-registration-success-modal" aria-labelledby="online-registration-success-title" class="w-11/12 max-w-md rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60">
    <div lang="en" class="p-6 sm:p-8 text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-100 text-green-700">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
        </div>
        <h2 id="online-registration-success-title" class="mt-4 text-2xl font-bold text-slate-900">Registration Submitted!</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ session('online_registration_success') }}</p>
        @if(!empty($regSummary))
            <div class="mt-4 rounded-xl border border-blue-100 bg-blue-50 p-4 text-left text-sm text-slate-700 space-y-1">
                @if(!empty($regSummary['name']))<p><span class="font-semibold text-slate-900">Name:</span> {{ $regSummary['name'] }}</p>@endif
                @if(!empty($regSummary['training']))<p><span class="font-semibold text-slate-900">Training:</span> {{ $regSummary['training'] }}</p>@endif
                @if(!empty($regSummary['email']))<p><span class="font-semibold text-slate-900">Confirmation email sent to:</span> {{ $regSummary['email'] }}</p>@endif
            </div>
        @endif
        <form method="dialog" class="mt-6">
            <button class="w-full rounded-lg bg-brand-700 px-6 py-3 font-semibold text-white hover:bg-brand-800">Done</button>
        </form>
    </div>
</dialog>
<script>document.getElementById('online-registration-success-modal').showModal();</script>
@endif
