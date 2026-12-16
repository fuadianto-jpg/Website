<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Hadir - {{ $batch->method }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        
        body {
            font-family: "Times New Roman", Times, Baskerville, Georgia, serif;
            color: #000;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            -webkit-font-smoothing: antialiased;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .page {
            width: 210mm;
            height: 290mm; /* Safe height to avoid triggering extra blank pages */
            background-color: #ffffff;
            box-sizing: border-box;
            padding: 15mm 15mm 20mm 15mm;
            position: relative;
            page-break-after: always;
            page-break-inside: avoid;
            display: flex;
            flex-direction: column;
        }

        .page:last-of-type {
            page-break-after: avoid;
        }

        /* HEADER KOP SURAT */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header-logo-cell {
            width: 70px;
            vertical-align: middle;
            padding-bottom: 10px;
        }
        .logo-graphic {
            width: 70px;
            height: auto;
            max-height: 70px;
            display: inline-block;
            object-fit: contain;
        }
        .header-text-cell {
            vertical-align: middle;
            padding-left: 15px;
            padding-bottom: 10px;
            text-align: left;
        }
        .company-title {
            font-size: 14pt;
            font-weight: 800;
            color: #E53E3E;
            margin: 0 0 3px 0;
            letter-spacing: 0.5px;
        }
        .company-subtitle {
            font-size: 8pt;
            color: #555;
            line-height: 1.3;
            margin: 0;
        }

        /* TITLE SECTION */
        .title-section {
            text-align: center;
            margin-bottom: 15px;
        }
        .main-title {
            font-size: 11pt;
            font-weight: 800;
            color: #000;
            margin: 0 0 4px 0;
            text-decoration: underline;
        }
        .sub-title {
            font-size: 10pt;
            font-weight: 700;
            color: #000;
            margin: 0 0 4px 0;
            text-transform: uppercase;
        }
        .date-title {
            font-size: 10pt;
            font-weight: 500;
            color: #000;
            margin: 0;
        }

        /* TABEL DATA */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .data-table th {
            border: 1px solid #000;
            color: #000;
            font-size: 8pt;
            font-weight: 700;
            padding: 8px 4px;
            vertical-align: middle;
            text-align: center;
            background-color: #f7f7f7;
        }
        .data-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 9.5pt;
            color: #000;
            vertical-align: middle;
            height: 35px;
            font-weight: normal;
        }
        
        .uppercase-text {
            text-transform: uppercase;
        }

        .col-no { width: 4%; text-align: center; }
        .col-nama { width: 36%; text-align: left; line-height: 1.4; }
        .col-sign { width: 10%; text-align: center; text-transform: uppercase; }

        /* INSTRUKTUR */
        .instructor-section {
            font-size: 10pt;
            font-weight: bold;
            margin-top: 10px;
            text-transform: uppercase;
        }

        /* BOTTOM FOOTER (Products and Services) */
        .bottom-footer {
            position: absolute;
            bottom: 20mm;
            left: 15mm;
            right: 15mm;
            border-top: 1px solid #000;
            padding-top: 8px;
        }
        .bottom-footer-title {
            font-size: 8.5pt;
            font-weight: 800;
            margin: 0 0 4px 0;
            color: #000;
        }
        .services-table {
            width: 100%;
            border-collapse: collapse;
        }
        .services-table td {
            vertical-align: top;
            width: 50%;
        }
        .services-table ul {
            margin: 0;
            padding-left: 15px;
            font-size: 8pt;
            color: #000;
        }
        .services-table li {
            font-style: italic;
            margin-bottom: 2px;
        }

        /* Hide interface styles on print */
        @media screen {
            body {
                background-color: #F3F4F6;
                padding: 20px;
            }
            .page {
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                margin: 0 auto 30px auto;
            }
        }
    </style>
</head>
<body>

    @php
        // Get all dates in the range
        $period = \Carbon\CarbonPeriod::create($batch->start_date, $batch->end_date);
        $dates = [];
        foreach ($period as $date) {
            $dates[] = $date;
        }
        // Chunk into groups of 3 dates for pagination (max 3 days per page)
        $dateChunks = array_chunk($dates, 3);
        
        // Filter out duplicate participants by using unique() on participant_id
        $uniqueRegistrations = $registrations->unique('participant_id')->values();

        // Encode logo to base64 to ensure it loads in browser print
        $logoPath = public_path('logo.png');
        $logoData = '';
        if (file_exists($logoPath)) {
            $logoData = base64_encode(file_get_contents($logoPath));
        }
    @endphp

    @foreach($dateChunks as $chunkIndex => $chunkDates)
    <div class="page">
        <!-- HEADER -->
        <table class="header-table">
            <tr>
                <td class="header-logo-cell">
                    @if($logoData)
                        <img src="data:image/png;base64,{{ $logoData }}" class="logo-graphic" alt="SQT Logo">
                    @else
                        <img src="{{ asset('logo.png') }}" class="logo-graphic" alt="SQT Logo">
                    @endif
                </td>
                <td class="header-text-cell">
                    <h1 class="company-title">PT. SARANA QUALITY TEKNIK</h1>
                    <p class="company-subtitle">
                        Jl. Asoka Raya Blok G5 No. 3A Pesona Country, Balikpapan Baru, Balikpapan 76114<br>
                        Mobile: +62 8115417034, Email: admin@saranaqt.web.id, Website: www.saranaqt.web.id
                    </p>
                </td>
            </tr>
        </table>

        <!-- TITLE / JUDUL -->
        <div class="title-section">
            <h2 class="main-title">DAFTAR HADIR / LIST OF ATTENDANCE</h2>
            <h3 class="sub-title">
                {{ trim(str_replace('LEVEL', '', strtoupper($batch->method))) }} LEVEL {{ trim(str_replace('LEVEL', '', strtoupper($batch->level))) }}
            </h3>
            <p class="date-title">Pelatihan dan Ujian, {{ \Carbon\Carbon::parse($batch->start_date)->format('d') }} s/d {{ \Carbon\Carbon::parse($batch->end_date)->translatedFormat('d F Y') }}</p>
        </div>

        <!-- TABEL -->
        <table class="data-table">
            <thead>
                <tr>
                    <th rowspan="2" class="uppercase-text">NO</th>
                    <th rowspan="2" class="uppercase-text">NAMA PESERTA</th>
                    @foreach($chunkDates as $date)
                        <th colspan="2">{{ $date->translatedFormat('d F Y') }}</th>
                    @endforeach
                    @for($i = count($chunkDates); $i < 3; $i++)
                        <th colspan="2">-</th>
                    @endfor
                </tr>
                <tr>
                    @for($i = 0; $i < 3; $i++)
                        <th class="col-sign">PAGI</th>
                        <th class="col-sign">SORE</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @foreach($uniqueRegistrations as $index => $registration)
                <tr>
                    <td class="col-no">{{ $index + 1 }}.</td>
                    <td class="col-nama">
                        <span>{{ $registration->participant->user->name ?? 'Unknown' }}</span>
                        @if($registration->participant->company_name)
                            <span>({{ $registration->participant->company_name }})</span>
                        @endif
                    </td>
                    @for($i = 0; $i < 3; $i++)
                        <td></td>
                        <td></td>
                    @endfor
                </tr>
                @endforeach
                
                @if($uniqueRegistrations->isEmpty())
                <tr>
                    <td colspan="8" style="text-align: center; padding: 20px;">Belum ada peserta yang mendaftar</td>
                </tr>
                @endif
            </tbody>
        </table>

        <!-- PENGAJAR -->
        <div class="instructor-section">
            PENGAJAR: {{ $batch->lecture ?? '.........................................' }}
        </div>

        <!-- FOOTER: PRODUCTS AND SERVICES -->
        <div class="bottom-footer">
            <h4 class="bottom-footer-title">OUR PRODUCTS AND SERVICES</h4>
            <table class="services-table">
                <tr>
                    <td>
                        <ul>
                            <li>NDT and Technical Equipment Supplier</li>
                            <li>Global Training Organizer</li>
                            <li>QMS ISO-9001, 14000, 17025 Consultancy</li>
                        </ul>
                    </td>
                    <td>
                        <ul>
                            <li>Instrument Testing and Calibration</li>
                            <li>Inspection & Testing of Fire Protection</li>
                            <li>Engineering and Technical Consultancy</li>
                        </ul>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    @endforeach

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
