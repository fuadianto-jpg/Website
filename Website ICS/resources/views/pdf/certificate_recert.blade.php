<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - Recertification Match</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #525659;
            display: flex;
            justify-content: center;
        }
        
        .page {
            width: 210mm;
            height: 297mm;
            background-color: white;
            box-sizing: border-box;
            /* Padding atas tetap 65mm untuk area blanko berlogo */
            padding: 65mm 30mm 0 30mm; 
            margin: 20px 0;
            color: black;
            display: block; 
            position: relative;
        }

        @media print {
            body { background-color: white; margin: 0; }
            .page { margin: 0; box-shadow: none; padding-top: 65mm; }
        }

        p, div, td {
            font-size: 10pt;
            line-height: 1.2;
        }

        .title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .cert-no {
            text-align: center;
            font-size: 10pt;
            margin-bottom: 20px;
        }
        .intro {
            text-align: center;
            font-size: 10pt;
            margin-bottom: 6px;
        }
        .name {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 6px;
        }
        .company {
            text-align: center;
            font-size: 10pt;
            margin-bottom: 18px;
        }
        .statement {
            font-size: 10pt;
            margin-bottom: 10px;
            text-align: left;
            line-height: 1.2;
        }
        
        .info-table {
            width: 95%;
            border-collapse: collapse;
            font-size: 10pt;
            margin-bottom: 15px;
        }
        .info-table td {
            padding: 1.5px 0;
            vertical-align: top;
        }
        .info-table td:nth-child(1) { width: 38%; }
        .info-table td:nth-child(2) { width: 3%; text-align: center; }
        .info-table td:nth-child(3) { width: 59%; }
        
        .exam-title {
            text-align: center;
            font-size: 9.5pt;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .exam-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
            text-align: center;
            margin-bottom: 3px;
        }
        .exam-table th, .exam-table td {
            border: 1px solid black;
            padding: 3px 5px;
            vertical-align: middle;
        }
        .col-type { width: 7%; }
        .col-desc { text-align: center; width: 25%; }
        
        .reference {
            font-size: 9.5pt;
            margin-top: 4px;
            margin-bottom: 2px;
            text-align: left;
        }
        .note {
            font-size: 9.5pt;
            margin-bottom: 12px;
            text-align: left;
        }
        
        .dates-container {
            width: 100%;
            display: flex;
            margin-bottom: 20px;
            padding-left: 15%; 
        }
        .dates-table {
            font-size: 10pt;
            border-collapse: collapse;
        }
        .dates-table td {
            padding: 1px 0;
        }
        .dates-table td:nth-child(1) { width: 140px; }
        .dates-table td:nth-child(2) { width: 15px; text-align: center; }

        .signatures {
            display: flex;
            justify-content: space-between;
            width: 100%;
            font-size: 10pt;
            text-align: center;
            margin-top: 5px;
        }
        .sign-block {
            width: 45%;
        }
        .sign-space {
            height: 40px;
        }
        .sign-name {
            margin: 0;
        }
        
        .empty-line {
            height: 12px;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="title">CERTIFICATE OF QUALIFICATION</div>
        <div class="cert-no">No : {{ $registration->certificate_number ?? 'CERT/NDT/' . date('Y') . '/' . str_pad($registration->id, 3, '0', STR_PAD_LEFT) }}</div>
        
        <div class="intro">this is to certify that,</div>
        <div class="name">{{ $registration->participant->user->name }}</div>
        <div class="company">From : {{ $registration->participant->company_name ?? '-' }}</div>
        
        <div class="statement">
            has completed training and meet the qualification in accordance with the specified<br>
            statements below :
        </div>
        
        @php
            // Initial Training Date
            if ($registration->initial_training_start && $registration->initial_training_end) {
                $initialStart = \Carbon\Carbon::parse($registration->initial_training_start);
                $initialEnd = \Carbon\Carbon::parse($registration->initial_training_end);
    
                $initialDateStr = $initialStart->format('d') . ' - ' . $initialEnd->format('d F Y');
                if ($initialStart->format('M Y') !== $initialEnd->format('M Y')) {
                    $initialDateStr = $initialStart->format('d M') . ' - ' . $initialEnd->format('d M Y');
                }
            } else {
                $initialDateStr = '-';
            }
    
            // Refresher Date
            if ($registration->batch) {
                $methodName = $registration->method;
                $dates = $registration->batch->getTrainingDatesForMethod($methodName);
                $refresherDate = \Carbon\Carbon::parse($dates['start']);
                $levelName = $registration->batch->level;
            } else {
                $refresherDate = $registration->proposed_date ? \Carbon\Carbon::parse($registration->proposed_date) : now();
                $methodName = $registration->method;
                $levelName = $registration->level;
            }
            $refresherDateStr = $refresherDate->format('d F Y');
        @endphp
        <table class="info-table">
            <tr><td>Training Duration</td><td>:</td><td>{{ $initialDateStr }} (24 Hours)</td></tr>
            <tr><td>Refresher Date</td><td>:</td><td>{{ $refresherDateStr }}</td></tr>
            <tr><td>In accordance with</td><td>:</td><td>SNT-TC-1A, 2024 edition</td></tr>
            <tr><td>NDT Method</td><td>:</td><td>{{ $methodName }}</td></tr>
            <tr><td>Eligible to be certified Level</td><td>:</td><td>{{ str_replace('Level ', '', $levelName) }}</td></tr>
            <tr><td>SQT`s Written Practice no.</td><td>:</td><td>SQT-01, Revision no. 05</td></tr>
            <tr><td>Near vision / color vision</td><td>:</td><td>Satisfactory / Satisfactory</td></tr>
        </table>
        
        <div class="exam-title">EXAMINATION RESULTS</div>
        <table class="exam-table">
            <tr>
                <td colspan="2">Type of Examination</td>
                <td>Grade or Score</td>
                <td>Composite Grade</td>
                <td>Passing Grade</td>
            </tr>
            <tr>
                <td class="col-type">A</td>
                <td class="col-desc">General</td>
                <td>{{ number_format($registration->score_general, 2) }}</td>
                <td>(A+B+C)/3 =</td>
                <td>A & B &ge; 70</td>
            </tr>
            <tr>
                <td class="col-type">B</td>
                <td class="col-desc">Specific</td>
                <td>{{ number_format($registration->score_specific, 2) }}</td>
                @php
                    $average = ($registration->score_general + $registration->score_specific + $registration->score_practical) / 3;
                @endphp
                <td>{{ number_format($average, 2) }}</td>
                <td>C &ge; 80</td>
            </tr>
            <tr>
                <td class="col-type">C</td>
                <td class="col-desc">Practical</td>
                <td>{{ number_format($registration->score_practical, 2) }}</td>
                <td></td>
                <td>Composite &ge; 80</td>
            </tr>
        </table>
        
        @php
            $methodLower = strtolower($methodName);
            $astm = 'ASTM E 709'; // default
            if (str_contains($methodLower, 'penetrant')) $astm = 'ASTM E 165';
            if (str_contains($methodLower, 'ultrasonic')) $astm = 'ASTM E 114 / E 164';
            if (str_contains($methodLower, 'radiographic')) $astm = 'ASTM E 94';
            if (str_contains($methodLower, 'visual')) $astm = 'ASME Sect. V Article 9';
        @endphp
        <div class="reference">
            Reference Code / Standard : ASNT CP - 105, ASME Sect. V, Sect. I and {{ $astm }}
        </div>
        <div class="note">
            Note : &nbsp;{{ $registration->previous_training_note ?? '-' }}
        </div>
        
        <div class="dates-container">
            <table class="dates-table">
                <tr>
                    <td>Date of Certification</td>
                    <td>:</td>
                    <td>{{ $registration->updated_at->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Date of Expire</td>
                    <td>:</td>
                    <td>{{ $registration->updated_at->copy()->addYears(5)->subDay()->format('d F Y') }}</td>
                </tr>
            </table>
        </div>
        
        <div class="signatures">
            <!-- Blok Kiri -->
            <div class="sign-block">
                <div>Balikpapan, {{ $registration->updated_at ? $registration->updated_at->format('d F Y') : date('d F Y') }}</div>
                <div>Certified by</div>
                <div class="sign-space"></div>
                <div class="sign-name">Sumardi</div>
                <div>Director</div>
                <div>PT. Sarana Quality Teknik</div>
            </div>
            
            <!-- Blok Kanan -->
            <div class="sign-block">
                <div class="empty-line"></div>
                <div>Examiner</div>
                <div class="sign-space"></div>
                <div class="sign-name">Adipadmo, ST</div>
                <div>ASNT NDT Level III</div>
                <div>ID No. 126596 (RT,UT,MT,PT)</div>
            </div>
        </div>
        
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
