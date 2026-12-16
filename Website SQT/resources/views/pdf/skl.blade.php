<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Keterangan</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 20mm 30mm 20mm; /* Decreased margins */
        }
        body { 
            font-family: 'Arial', Helvetica, sans-serif; 
            font-size: 13px; 
            line-height: 1.4; /* Slightly tighter line height */
            color: #000; 
            margin: 0; 
            padding: 0;
        }
        .header-table { 
            width: 100%;
            border-collapse: collapse;
            border-bottom: 4px double #000;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .logo-col {
            width: 15%;
            vertical-align: middle;
            text-align: left;
        }
        .text-col {
            width: 85%;
            text-align: center;
            vertical-align: middle;
            padding-right: 60px;
        }
        .company-name { 
            font-size: 20px; 
            font-weight: bold; 
            color: #FF0000; 
            margin: 0;
            padding: 0;
            font-family: 'Arial Black', Gadget, sans-serif;
        }
        .company-address {
            font-size: 9.5px;
            margin-top: 2px;
            line-height: 1.2;
        }
        .doc-meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px; /* Reduced margin */
            font-size: 11.5px;
        }
        .doc-meta-table td {
            width: 50%;
        }
        .doc-meta-table td.right {
            text-align: right;
        }
        .title { 
            text-align: center; 
            font-size: 14.5px; 
            font-weight: bold; 
            margin-bottom: 10px; 
            letter-spacing: 0.5px;
        }
        .subtitle { 
            text-align: center; 
            font-size: 12.5px; 
            font-weight: bold; 
            margin-bottom: 20px; /* Reduced margin */
            line-height: 1.3;
        }
        .paragraph { 
            margin-bottom: 15px; /* Reduced margin */
            text-align: justify; 
            text-indent: 0;
            line-height: 1.4;
        }
        .result-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; /* Reduced margin */
            margin-bottom: 15px; /* Reduced margin */
        }
        .result-table th, .result-table td { 
            border: 1px solid #000; 
            padding: 6px; /* Reduced padding */
            text-align: center; 
            font-size: 11px;
        }
        .result-table th {
            font-weight: bold;
        }
        .signature-block { 
            margin-top: 25px; /* Reduced margin */
            font-size: 12px;
        }
        .signature-space { 
            height: 50px; /* Reduced height */
        }
        .signee { 
            font-weight: bold; 
            text-decoration: underline; 
            letter-spacing: 1.5px;
        }
        .footer {
            position: fixed;
            bottom: 0px;
            left: 0;
            right: 0;
            height: 60px;
            font-size: 10px;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
        .footer-title {
            font-weight: bold;
            margin-bottom: 3px;
            color: #333;
        }
        .footer-cols {
            width: 100%;
            border-collapse: collapse;
        }
        .footer-cols td {
            width: 50%;
            vertical-align: top;
            font-size: 9.5px;
            line-height: 1.3;
        }
        .footer-cols ul {
            margin: 0;
            padding-left: 12px;
        }
        .footer-cols li {
            margin-bottom: 1px;
            font-style: italic;
        }
    </style>
</head>
<body>

@php
    // Logo loaded via blade include below

    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    
    $dateObj = now();
    $indonesianDate = $dateObj->format('d') . ' ' . $months[(int)$dateObj->format('m')] . ' ' . $dateObj->format('Y');
    
    $romanMonths = [
        1=>'I', 2=>'II', 3=>'III', 4=>'IV', 5=>'V', 6=>'VI',
        7=>'VII', 8=>'VIII', 9=>'IX', 10=>'X', 11=>'XI', 12=>'XII'
    ];
    $romanMonth = $romanMonths[(int)$dateObj->format('m')];
    
    if ($registration->batch) {
        $startDate = $registration->batch->start_date;
        $endDate = $registration->batch->end_date;
        $methodName = $registration->batch->method;
        $levelName = $registration->batch->level;
    } else {
        $startDate = $registration->proposed_date ?? now();
        $endDate = $registration->proposed_date ?? now();
        $methodName = $registration->method;
        $levelName = $registration->level;
    }
    
    $startStr = $startDate->format('d');
    $endStr = $endDate->format('d') . ' ' . $months[(int)$endDate->format('m')] . ' ' . $endDate->format('Y');
    if ($startDate->format('m') !== $endDate->format('m')) {
        $startStr = $startDate->format('d') . ' ' . $months[(int)$startDate->format('m')];
    }
    $periodStr = $startStr . ' s/d ' . $endStr;

    $levelName = str_replace(['Level III', 'Level II', 'Level I'], ['Level 3', 'Level 2', 'Level 1'], $levelName);

    // Company and Status
    $company = $registration->participant->company_name ?: 'PRIVATE';
    $status = strtoupper($registration->passing_status) == 'PASS' ? 'LULUS' : strtoupper($registration->passing_status);
    if($status == 'PENDING') $status = 'PROSES';

    // Acronym for Method Result column
    $acronym = '';
    if (str_contains(strtolower($methodName), 'magnetic')) $acronym = 'MT';
    elseif (str_contains(strtolower($methodName), 'penetrant')) $acronym = 'PT';
    elseif (str_contains(strtolower($methodName), 'ultrasonic')) $acronym = 'UT';
    elseif (str_contains(strtolower($methodName), 'radiographic')) $acronym = 'RT';
    elseif (str_contains(strtolower($methodName), 'visual')) $acronym = 'VT';
    else $acronym = 'NDT';
@endphp

<table class="header-table">
    <tr>
        <td class="logo-col">
            <img src="{{ asset('logo.png') }}" style="width: 72px; height: auto;">
        </td>
        <td class="text-col">
            <div class="company-name">PT. SARANA QUALITY TEKNIK</div>
            <div class="company-address">
                Jl. Asoka Raya Blok G5 No. 3A Pesona Country, Balikpapan Baru, Balikpapan 76114<br>
                Phone : +6285103026372 Fax : +62542 878631, website : saranaqt.web.id
            </div>
        </td>
    </tr>
</table>

<table class="doc-meta-table">
    <tr>
        <td>No. {{ str_pad($registration->id, 3, '0', STR_PAD_LEFT) }}/SQT-DOC/{{ $romanMonth }}/{{ date('Y') }}</td>
        <td class="right">Balikpapan, {{ $indonesianDate }}</td>
    </tr>
</table>

<div class="title">SURAT KETERANGAN</div>

<div class="subtitle">
    Hasil Ujian Kualifikasi NDT ASNT<br>
    {{ $methodName }} {{ $levelName }}
</div>

<div class="paragraph">
    Sehubungan dengan pelaksanaan pelatihan dan sertifikasi NDT ASNT {{ $methodName }} {{ $levelName }} periode tanggal {{ $periodStr }}, dengan ini kami memberitahukan hasil ujiannya sebagai berikut:
</div>

<table class="result-table">
    <thead>
        <tr>
            <th style="width: 8%;">No.</th>
            <th style="width: 42%;">NAME</th>
            <th style="width: 30%;">COMPANY</th>
            <th style="width: 20%;">RESULT {{ $acronym }}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1.</td>
            <td style="text-transform: uppercase; text-align: left; padding-left: 15px;">{{ $registration->participant->user->name }}</td>
            <td style="text-transform: uppercase;">{{ $company }}</td>
            <td style="font-weight: bold;">{{ $status }}</td>
        </tr>
    </tbody>
</table>

<div class="paragraph">
    Sertifikat Kualifikasi saat ini masih dalam proses tanda tangan Bapak Adipadmo, Level III NDT ASNT, ID No. 126596.
</div>

<div class="paragraph">
    Demikian Surat Keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.
</div>

<div class="signature-block">
    <div style="margin-bottom: 2px;">PT. SARANA QUALITY TEKNIK</div>
    <div class="signature-space"></div>
    <div class="signee">S U M A R D I</div>
    <div style="margin-top: 2px;">Direktur</div>
</div>

<div class="footer">
    <div class="footer-title">OUR PRODUCTS AND SERVICES</div>
    <table class="footer-cols">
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

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
