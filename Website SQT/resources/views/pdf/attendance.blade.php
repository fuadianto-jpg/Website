<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate of Attendance</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        * { box-sizing: border-box; }
        body { 
            font-family: 'Arial', Helvetica, sans-serif; 
            color: #1e1e1e; 
            margin: 0; 
            padding: 0;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .page {
            width: 210mm;
            height: 297mm;
            background-color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .bg-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10;
        }

        /* Content Area */
        .content {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: 20;
            padding: 340px 65px 0 65px; /* Pushed further down, increased side padding */
        }

        /* Certificate Number */
        .cert-number {
            text-align: center;
            font-size: 15px;
            color: #4b4b4b;
            margin-bottom: 35px;
            font-weight: bold;
        }

        /* Presented To */
        .presented-block {
            text-align: center;
            margin-bottom: 35px;
        }
        .presented-label {
            font-size: 16px;
            color: #555;
            font-style: italic;
            margin-bottom: 12px;
        }
        .participant-name {
            font-size: 32px;
            font-weight: bold;
            color: #333333;
            margin-bottom: 5px;
            white-space: nowrap;
        }
        .participant-company {
            font-size: 16px;
            color: #555;
            font-style: italic;
            white-space: nowrap;
        }

        /* Description */
        .desc-block {
            font-size: 15px;
            line-height: 1.7;
            text-align: justify;
            color: #4b4b4b;
            margin-bottom: 40px;
            padding: 0 10px;
        }
        .desc-block p {
            margin: 0 0 15px 0;
        }

        /* Signature Texts (Positioned around the background stamp) */
        .sig-top {
            position: absolute;
            right: 80px;
            bottom: 340px; /* Shifted higher up */
            text-align: center;
            width: 240px;
            z-index: 20;
        }
        
        .sig-location, .sig-company {
            font-size: 15px;
            color: #4b4b4b;
            margin-bottom: 4px;
            white-space: nowrap;
        }
        
        @media print {
            body {
                background: none;
            }
            .page {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

@php
    $months = [
        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
    ];
    
    $dateObj = now();
    $englishDate = $dateObj->format('d') . ' ' . $months[(int)$dateObj->format('m')] . ' ' . $dateObj->format('Y');
    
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
    
    $startStr = $startDate->format('d') . ' ' . $months[(int)$startDate->format('m')] . ' ' . $startDate->format('Y');
    $endStr = $endDate->format('d') . ' ' . $months[(int)$endDate->format('m')] . ' ' . $endDate->format('Y');

    // Remove ' Testing' append
    $levelName = str_replace(['Level III', 'Level II', 'Level I'], ['Level 3', 'Level 2', 'Level 1'], $levelName);
    
    $fullMethod = $methodName . ' ' . $levelName;
    $company = $registration->participant->company_name ?: 'PRIVATE';
@endphp

<div class="page">
    <img src="{{ asset('bg_attendance.png') }}" class="bg-image">
    
    <div class="content">

        <!-- Certificate Number -->
        <div class="cert-number">No. : {{ str_pad($registration->id, 3, '0', STR_PAD_LEFT) }}/SQT-CA/{{ $romanMonth }}/{{ date('Y') }}</div>

        <!-- Presented To -->
        <div class="presented-block">
            <div class="presented-label">Proudly Presented to :</div>
            <div class="participant-name">{{ $registration->participant->user->name }}</div>
            <div class="participant-company">{{ $company }}</div>
        </div>

        <!-- Description -->
        <div class="desc-block">
            <p>has successfully attended and completed the NDT training program on method <b>{{ $fullMethod }}</b> conducted by <b>PT. Sarana Quality Teknik</b>. The training was held from <b>{{ $startStr }}</b> to <b>{{ $endStr }}</b> at <b>PT. Sarana Quality Teknik</b> Office in Balikpapan.</p>
            
            <p>By completing this training, Participant has demonstrated the necessary knowledge and skills required for effective performance in <b>{{ $fullMethod }}</b>.</p>
        </div>

    </div>

    <!-- Signature Block (Only the top part since stamp, name, and title are in the background) -->
    <div class="sig-top">
        <div class="sig-location">Balikpapan, {{ $englishDate }}</div>
        <div class="sig-company">PT Sarana Quality Teknik</div>
    </div>
</div>

<script>
    window.onload = function() {
        window.print();
    };
</script>
</body>
</html>
