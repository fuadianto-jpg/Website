@php
    $calendarHolidays = collect(json_decode(file_get_contents(resource_path('data/calendar-2027-holidays.json')), true, flags: JSON_THROW_ON_ERROR)['events'])->keyBy('date');
    $trainingImage = website_content('training', 'hero_image') ? route('website-image', 'training') : asset('images/training-ikhwan-uniform.png');
    $calibrationImage = website_content('calibration', 'hero_image') ? route('website-image', 'calibration') : asset('images/calibration-indra-smartor-facing.png');
    $equipmentImage = website_content('equipment', 'hero_image') ? route('website-image', 'equipment') : asset('images/equipment-toha-selected.png');
    $calendarPalette = [
        ['#eff6ff', '#0056b3'], ['#eef2ff', '#4338ca'], ['#fef2f2', '#b91c1c'],
        ['#f7fee7', '#4d7c0f'], ['#f0fdfa', '#0f766e'], ['#fdf2f8', '#be185d'],
        ['#f0f9ff', '#0369a1'], ['#fffbeb', '#b45309'], ['#f0fdf4', '#15803d'],
        ['#f5f3ff', '#6d28d9'], ['#fff1f2', '#be123c'], ['#fff7ed', '#c2410c'],
    ];
    $calendarMonths = [
        ['Januari', asset('images/hero-arif-team-siui.png'), 'Learn with confidence', 'NDT training'],
        ['Februari', $trainingImage, 'Building skills through practice', 'NDT training'],
        ['Maret', asset('images/mr-chemie/hero/penetrant-trio.png'), 'Make the invisible visible', 'Penetrant testing'],
        ['April', $calibrationImage, 'Precision in every measurement', 'Calibration'],
        ['Mei', $equipmentImage, 'Tools for every inspection', 'NDT equipment'],
        ['Juni', asset('images/mr-chemie/hero/magnetic-enhanced.png'), 'See beyond the surface', 'Magnetic particle testing'],
        ['Juli', asset('images/training-arif-mt-cans-v2.png'), 'Build skills that last', 'NDT training'],
        ['Agustus', asset('images/mr-chemie/hero/smartchoice-premium-caps.png'), 'Choose with confidence', 'SmartChoice'],
        ['September', $calibrationImage, 'Confidence through precision', 'Calibration'],
        ['Oktober', $equipmentImage, 'Ready for the next challenge', 'NDT equipment'],
        ['November', asset('images/mr-chemie/hero/high-temp-enhanced.png'), 'Perform under pressure', 'High temperature inspection'],
        ['Desember', asset('images/contact-ninik-grey-hijab.png'), 'Quality, together', 'PT Sarana Quality Teknik'],
    ];
@endphp
<dialog id="sqt-calendar-2027" class="sqt-calendar" aria-labelledby="sqt-calendar-title">
    <header class="sqt-calendar-header">
        <div>
            <p class="sqt-calendar-eyebrow">PT Sarana Quality Teknik</p>
            <h2 id="sqt-calendar-title">Calendar <span>2027</span></h2>
            <a href="{{ asset('documents/calendar/SQT-Calendar-2027-A5-Print-ID-v5.pdf') }}" download class="mt-2 inline-flex items-center gap-2 text-xs font-semibold text-orange-800 underline underline-offset-4">Download print PDF <span class="font-normal text-slate-500">A5 portrait · 16 pages</span></a>
        </div>
        <form method="dialog"><button class="sqt-calendar-close" aria-label="Close calendar" autofocus>&times;</button></form>
    </header>
    <nav class="sqt-calendar-months" aria-label="Choose a month">
        @foreach ($calendarMonths as [$month])
            <button type="button" data-calendar-month="{{ $loop->index }}" aria-controls="calendar-panel-{{ $loop->index }}" @if($loop->first) aria-current="date" @endif>{{ substr($month, 0, 3) }}</button>
        @endforeach
    </nav>
    @foreach ($calendarMonths as [$month, $image, $caption, $service])
        @php
            $firstDay = new DateTimeImmutable(sprintf('2027-%02d-01', $loop->iteration));
            $offset = (int) $firstDay->format('w');
            $days = (int) $firstDay->format('t');
            $monthHolidays = $calendarHolidays->filter(fn ($event) => str_starts_with($event['date'], $firstDay->format('Y-m')))->sortBy('date');
            [$background, $accent] = $calendarPalette[$loop->index];
            $heroSection = match ($service) {
                'NDT training' => 'training',
                'Calibration' => 'calibration',
                'NDT equipment' => 'equipment',
                'PT Sarana Quality Teknik' => 'contact',
                default => 'consumables',
            };
            $heroHeading = website_content($heroSection, 'heading');
            $heroDescription = website_content($heroSection, 'description', 'Get in touch with our team about training, consumables, equipment, or calibration.');
        @endphp
        <section id="calendar-panel-{{ $loop->index }}" data-calendar-panel="{{ $loop->index }}" class="sqt-calendar-panel" style="--calendar-background: {{ $background }}; --calendar-accent: {{ $accent }}; --marker-color: {{ $background }};" aria-label="{{ $month }} 2027" @if(!$loop->first) hidden @endif>
            <figure class="sqt-calendar-art bg-dots">
                <div class="sqt-calendar-art-heading"><p>{{ $service }}</p></div>
                @if($service === 'NDT training')
                    <div class="sqt-calendar-partner"><span>Collaborated with</span><img src="{{ asset('images/logo-multi-spec-sinergindo.png') }}" alt="PT Multi Spec Sinergindo"></div>
                @elseif(in_array($service, ['Penetrant testing', 'Magnetic particle testing', 'SmartChoice', 'High temperature inspection']))
                    <div class="sqt-calendar-brand mr-chemie-logo"><img src="{{ asset('images/mr-chemie-logo.png') }}" alt="MR Chemie NDT Materials"></div>
                @endif
                <div class="sqt-calendar-hero-content">
                    <div class="sqt-calendar-hero-copy">
                        <h3><span class="hero-marker">{{ $heroHeading }}</span></h3>
                        <p data-calendar-description>{{ $heroDescription }}</p>
                    </div>
                    <img class="sqt-calendar-hero-image" src="{{ $image }}" alt="{{ $service }} illustration from the SQT website" @if(!$loop->first) loading="lazy" @endif width="600" height="400">
                </div>
                <figcaption>NDT Precision You Can Trust</figcaption>
            </figure>
            <div class="sqt-calendar-dates">
                <div class="sqt-calendar-date-heading"><h3>{{ $month }}</h3><span>2027</span></div>
                <table aria-label="{{ $month }} 2027 calendar">
                    <thead><tr>
                        @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $day)
                            <th scope="col">{{ $day }}</th>
                        @endforeach
                    </tr></thead>
                    <tbody>
                        @for ($week = 0; $week < (int) ceil(($offset + $days) / 7); $week++)
                            <tr>
                                @for ($weekday = 0; $weekday < 7; $weekday++)
                                    @php
                                        $date = $week * 7 + $weekday - $offset + 1;
                                    @endphp
                                    <td>@if($date > 0 && $date <= $days)
                                        @php
                                            $isoDate = sprintf('2027-%02d-%02d', $loop->iteration, $date);
                                            $holiday = $calendarHolidays->get($isoDate);
                                        @endphp
                                        <time datetime="{{ $isoDate }}" @if($holiday) class="calendar-holiday-{{ $holiday['type'] }}" title="{{ ($holiday['type'] === 'collective' ? 'Cuti bersama: ' : '') . $holiday['name'] }}" @endif>{{ $date }}</time>
                                    @endif</td>
                                @endfor
                            </tr>
                        @endfor
                    </tbody>
                </table>
                <p class="sqt-calendar-note">Merah: Minggu, libur nasional &amp; cuti bersama</p>
                <ul class="sqt-calendar-holidays">
                    @foreach($monthHolidays as $event)
                        <li class="calendar-holiday-{{ $event['type'] }}"><strong>{{ (int) substr($event['date'], 8) }} {{ $month }}</strong> · {{ $event['type'] === 'collective' ? 'Cuti bersama: ' : '' }}{{ $event['name'] }}</li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endforeach
    <footer class="sqt-calendar-footer">
        <button type="button" data-calendar-step="-1" aria-label="Previous month" disabled>&larr; Previous</button>
        <p data-calendar-status aria-live="polite">Januari 2027 · 1 / 12</p>
        <button type="button" data-calendar-step="1" aria-label="Next month">Next &rarr;</button>
    </footer>
</dialog>
<script>
(() => {
    const calendar = document.getElementById('sqt-calendar-2027');
    const monthButtons = [...calendar.querySelectorAll('[data-calendar-month]')];
    const panels = [...calendar.querySelectorAll('[data-calendar-panel]')];
    const previous = calendar.querySelector('[data-calendar-step="-1"]');
    const next = calendar.querySelector('[data-calendar-step="1"]');
    let selected = 0;

    const showMonth = (index) => {
        selected = Math.max(0, Math.min(11, index));
        panels.forEach((panel, i) => { panel.hidden = i !== selected; });
        monthButtons.forEach((button, i) => {
            if (i === selected) button.setAttribute('aria-current', 'date');
            else button.removeAttribute('aria-current');
        });
        previous.disabled = selected === 0;
        next.disabled = selected === 11;
        calendar.querySelector('[data-calendar-status]').textContent = panels[selected].getAttribute('aria-label') + ' · ' + (selected + 1) + ' / 12';
    };

    monthButtons.forEach((button, index) => button.addEventListener('click', () => showMonth(index)));
    previous.addEventListener('click', () => showMonth(selected - 1));
    next.addEventListener('click', () => showMonth(selected + 1));
    calendar.addEventListener('click', (event) => {
        const bounds = calendar.getBoundingClientRect();
        if (event.target === calendar && (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom)) calendar.close();
    });
})();
</script>
