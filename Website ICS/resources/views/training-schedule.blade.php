<section id="schedule" class="my-10 scroll-mt-40 rounded-2xl border border-blue-100 bg-blue-50 px-6 py-10 sm:p-10 md:scroll-mt-24">
    <p class="text-xs font-bold uppercase tracking-widest text-brand-700">NDT Training</p>
    <h2 class="mt-3 text-3xl font-bold text-slate-900">Training Schedule</h2>
    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($batches as $batch)
            @php($seats = $batch->quota - $batch->activeParticipantsCount())
            <article class="rounded-lg border border-blue-100 bg-white p-6">
                <h3 class="font-bold text-blue-900">{{ $batch->method }}</h3>
                <p class="my-2">{{ $batch->start_date->format('d M Y') }} – {{ $batch->end_date->format('d M Y') }}</p>
                <p>{{ $batch->location }}</p>
                @if ($seats > 0)
                    <p class="mt-3 text-sm text-blue-800">{{ $seats }} {{ Str::plural('seat', $seats) }} available for confirmation</p>
                @else
                    <p class="mt-3">Fully booked</p>
                @endif
            </article>
        @empty
            @foreach ([
                ['UT Level II · Flaw Detector', '3–17 November 2026', '27 October 2026', '2026-11-17'],
                ['PT & MT Level II', '1–9 December 2026', '24 November 2026', '2026-12-09'],
            ] as [$method, $dates, $deadline, $end])
                @if (today('Asia/Makassar')->toDateString() <= $end)
                    <article class="rounded-lg border border-blue-100 bg-white p-6">
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-700">SQT calendar · Balikpapan</p>
                        <h3 class="mt-3 font-bold">{{ $method }}</h3>
                        <p class="mt-2 text-lg">{{ $dates }}</p>
                        <p class="mt-2 text-sm text-slate-600">Registration deadline: {{ $deadline }}</p>
                    </article>
                @endif
            @endforeach
            <p class="col-span-full text-sm text-slate-600">Contact our team to confirm upcoming training dates and availability.</p>
        @endforelse
    </div>
    @if(session('online_registration_success'))
        <p role="status" class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('online_registration_success') }}</p>
    @endif
    <button type="button" onclick="document.getElementById('schedule-2027').showModal()" aria-haspopup="dialog" class="mt-6 inline-block font-semibold text-brand-700 underline underline-offset-4 hover:text-brand-800">View Schedule 2027 &rarr;</button>
</section>
<dialog id="schedule-2027" aria-labelledby="schedule-2027-title" class="w-11/12 max-w-3xl rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60" style="max-height: 90vh;">
    <div class="border-b border-blue-100 bg-blue-50 px-6 py-5 sm:px-8"><div class="flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-widest text-brand-700">NDT Training</p><h2 id="schedule-2027-title" class="mt-2 text-2xl font-bold text-slate-900">Training Schedule 2027</h2></div><form method="dialog"><button aria-label="Close schedule" class="flex h-10 w-10 items-center justify-center rounded-full border border-blue-200 bg-white text-2xl leading-none text-blue-900 hover:bg-blue-100">&times;</button></form></div></div>
    <div class="p-6 sm:p-8">
        <p class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-relaxed text-amber-900"><strong>Sample schedule:</strong> These dates are placeholders, not confirmed training dates. Please contact SQT for the official schedule.</p>
        <div class="mt-6 overflow-x-auto rounded-xl border border-blue-100"><table class="w-full text-left text-sm"><thead class="bg-blue-50 text-blue-900"><tr><th scope="col" class="px-4 py-3 font-semibold">Training</th><th scope="col" class="px-4 py-3 font-semibold">Example dates</th><th scope="col" class="px-4 py-3 font-semibold">Location</th></tr></thead><tbody class="divide-y divide-blue-100 text-slate-700">
            <tr><th scope="row" class="px-4 py-4 font-semibold text-slate-900">PT &amp; MT Level II</th><td class="px-4 py-4">11–16 January 2027</td><td class="px-4 py-4">Balikpapan</td></tr>
            <tr><th scope="row" class="px-4 py-4 font-semibold text-slate-900">UT Level II · Flaw Detector</th><td class="px-4 py-4">1–13 February 2027</td><td class="px-4 py-4">Balikpapan</td></tr>
            <tr><th scope="row" class="px-4 py-4 font-semibold text-slate-900">UT Thickness Gauging</th><td class="px-4 py-4">8–10 March 2027</td><td class="px-4 py-4">Balikpapan</td></tr>
        </tbody></table></div>
        <div class="mt-6 flex flex-wrap items-center gap-4"><a href="{{ route('contact') }}" class="font-semibold text-blue-800 underline underline-offset-4">Contact SQT for the official schedule &rarr;</a><form method="dialog" class="sm:ml-auto"><button class="rounded border border-blue-200 px-5 py-2.5 font-semibold text-blue-900 hover:bg-blue-50">Close</button></form></div>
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
                <div><label for="online-name" class="block text-sm font-semibold text-slate-800">Full name</label><input id="online-name" name="name" value="{{ old('name') }}" required maxlength="150" autocomplete="name" class="mt-1 w-full rounded-lg border-slate-300"></div>
                <div class="grid gap-4 sm:grid-cols-2"><div><label for="online-email" class="block text-sm font-semibold text-slate-800">Email</label><input id="online-email" type="email" name="email" value="{{ old('email') }}" required maxlength="254" autocomplete="email" class="mt-1 w-full rounded-lg border-slate-300"></div><div><label for="online-phone" class="block text-sm font-semibold text-slate-800">WhatsApp / phone number</label><input id="online-phone" type="tel" name="phone" value="{{ old('phone') }}" required maxlength="15" autocomplete="tel" class="mt-1 w-full rounded-lg border-slate-300"></div></div>
                <div><label for="online-company" class="block text-sm font-semibold text-slate-800">Company (optional)</label><input id="online-company" name="company" value="{{ old('company') }}" maxlength="100" autocomplete="organization" class="mt-1 w-full rounded-lg border-slate-300"></div>
            </section>
            <section data-online-step="1" class="space-y-4" aria-label="Training selection" hidden>
                <div><label for="online-type" class="block text-sm font-semibold text-slate-800">Registration type</label><select id="online-type" name="registration_type" required class="mt-1 w-full rounded-lg border-slate-300"><option value="certification" @selected(old('registration_type', 'certification') === 'certification')>Initial certification</option><option value="recertification" @selected(old('registration_type') === 'recertification')>Renewal / recertification</option></select></div>
                <div><label for="online-training" class="block text-sm font-semibold text-slate-800">Training of interest</label><select id="online-training" name="training" required class="mt-1 w-full rounded-lg border-slate-300"><option value="">Select training</option>@foreach(['PT & MT Level II', 'UT Level II', 'UT Thickness Gauging'] as $option)<option value="{{ $option }}" @selected(old('training') === $option)>{{ $option }}</option>@endforeach<option disabled>Eddy Current — not yet available</option><option disabled>Radiography — not yet available</option></select></div>
                <div><label for="online-batch" class="block text-sm font-semibold text-slate-800">Batch (optional, subject to confirmation)</label><select id="online-batch" name="batch_id" class="mt-1 w-full rounded-lg border-slate-300"><option value="">No batch selected</option>@foreach($enrollmentBatches as $batch)<option value="{{ $batch->id }}" data-type="{{ $batch->batch_type }}" @selected((string) old('batch_id') === (string) $batch->id)>{{ $batch->method }} · {{ $batch->start_date->format('d M Y') }} · {{ $batch->location }}</option>@endforeach</select></div>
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
            function update() { steps.forEach((step, i) => { step.hidden = i !== current; }); labels.forEach((label, i) => { label.className = i === current ? 'rounded-full bg-blue-100 px-3 py-2 text-blue-900' : 'rounded-full bg-slate-100 px-3 py-2 text-slate-600'; if (i === current) label.setAttribute('aria-current', 'step'); else label.removeAttribute('aria-current'); }); back.hidden = current === 0; next.hidden = current === 2; submit.hidden = current !== 2; }
            function updateType() { const renewal = type.value === 'recertification'; dateWrap.hidden = !renewal; date.required = renewal; if (!renewal) date.value = ''; [...batch.options].forEach(option => { if (option.value) { option.hidden = option.dataset.type !== type.value; option.disabled = option.dataset.type !== type.value; } }); if (batch.selectedOptions[0]?.disabled) batch.value = ''; }
            labels.forEach((label, i) => label.addEventListener('click', () => { current = i; update(); }));
            next.addEventListener('click', () => { current++; update(); });
            form.addEventListener('submit', event => { for (let i = 0; i < steps.length; i++) { for (const field of steps[i].querySelectorAll('input, select, textarea')) { if (!field.checkValidity()) { event.preventDefault(); current = i; update(); field.reportValidity(); return; } } } });
            back.addEventListener('click', () => { current--; update(); });
            type.addEventListener('change', updateType); updateType(); update();
        })();
        </script>
    </div>
</dialog>
@if($errors->onlineRegistration->any())<script>document.getElementById('online-registration').showModal();</script>@endif
