<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>NDT ID Card - {{ $registration->participant->user->name }}</title>
    <style>
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            margin: 0; 
            padding: 20px;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
        }
        
        .card-container {
            width: 324px;   
            height: 204px;  
            background-color: #c8e3f5;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            border: 1px solid #777; /* Sesuai contoh ada border tipis */
        }

        .bg-pattern {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #c8e3f5;
            background-image: url('{{ asset('background_id.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: 0;
        }
        
        .content { position: relative; z-index: 1; height: 100%; box-sizing: border-box; }

        /* Posisi Logo */
        .logo-sqt { position: absolute; top: 12px; left: 30px; height: 42px; }
        .logo-mss { position: absolute; top: 12px; right: 105px; height: 38px; } 
        
        /* Foto */
        .photo-container {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 65px;
            height: 85px;
            background-color: #da251d;
            border: 1px solid #777;
        }
        .photo-container img { width: 100%; height: 100%; object-fit: cover; }
        
        /* Teks Nama & Level */
        .name {
            position: absolute;
            top: 60px;
            left: 20px;
            width: 215px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            color: #000;
        }
        .level {
            position: absolute;
            top: 78px;
            left: 20px;
            width: 215px;
            text-align: center;
            font-size: 11px;
            color: #000;
        }
        
        /* Visus */
        .vision {
            position: absolute;
            top: 95px;
            left: 25px;
            font-size: 10px;
            color: #000;
        }
        .vision table {
            border-collapse: collapse;
            font-size: 10px;
            line-height: 1.3;
        }
        .vision td { padding: 0; }

        /* Area Tanda Tangan */
        .signature-img-container {
            position: absolute;
            top: 110px;
            left: 15px;
        }
        .signature-img { 
            width: 60px; 
            display: block;
            mix-blend-mode: multiply; /* TTD transparan */
        }
        .signature-text {
            position: absolute;
            top: 140px;
            left: 20px;
            width: 75px;
            font-size: 7.5px;
            line-height: 1.2;
            color: #000;
        }

        /* Tabel Sertifikat */
        .cert-table {
            position: absolute;
            top: 140px;
            left: 80px;
            width: 225px;
            font-size: 9px;
            border-collapse: collapse;
            color: #000;
        }
        .cert-table th, .cert-table td {
            text-align: center;
            padding: 1px 2px;
            vertical-align: top;
        }
        .cert-table th { font-weight: bold; }
        
        @media print {
            body { 
                margin: 0; 
                padding: 0; 
                background-color: #fff;
            }
            .card-container {
                box-shadow: none;
                margin: 0;
            }
            @page {
                size: 86mm 54mm;
                margin: 0;
            }
        }
        
        .btn-print {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #0060ac;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            z-index: 1000;
        }
        @media print {
            .btn-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="card-container">
        <div class="bg-pattern"></div>
        <div class="content">
            
            <img src="{{ asset('logo.png') }}" alt="Logo SQT" class="logo-sqt">
            <img src="{{ asset('mss_logo.png') }}" alt="Logo MSS" class="logo-mss">
            
            <div class="photo-container">
                @if($registration->participant->photo_path)
                    <img src="{{ asset('storage/' . $registration->participant->photo_path) }}" onerror="this.style.display='none'">
                @else
                    <div style="line-height: 85px; text-align:center; color: white; font-size: 10px;">NO PHOTO</div>
                @endif
            </div>

            <div class="name">{{ $registration->participant->user->name }}</div>
            <div class="level">NDT Level {{ $registration->level === 'Level II' ? 'II' : ($registration->level === 'Level I' ? 'I' : $registration->level) }}</div>

            <div class="vision">
                <table>
                    <tr>
                        <td style="padding-right: 5px;">Near Vision</td>
                        <td>: Satisfactory</td>
                    </tr>
                    <tr>
                        <td>Color Vision</td>
                        <td>: Satisfactory</td>
                    </tr>
                </table>
            </div>

            <div class="signature-img-container">
                <img src="{{ asset('signature_adipadmo.png') }}" alt="TTD" class="signature-img">
            </div>
            
            <div class="signature-text">
                Certificated by :<br>
                Adipadmo<br>
                ASNT Level III<br>
                ID. 126596
            </div>

            <table class="cert-table">
                <tr>
                    <th style="width: 20%;">Method:</th>
                    <th style="width: 40%;">Cert No:</th>
                    <th style="width: 40%;">Expire :</th>
                </tr>
                @foreach($allRegistrations as $reg)
                    <tr>
                        <td style="font-weight: bold;">
                            @php
                                $method = $reg->method ?? ($reg->batch->method ?? '');
                            @endphp
                            {{ $method === 'Magnetic Particle' ? 'MT' : ($method === 'Liquid Penetrant' ? 'PT' : ($method === 'Ultrasonic' ? 'UT' : ($method === 'Radiography' ? 'RT' : $method))) }}
                        </td>
                        <td>{{ $reg->certificate_number ?: 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($reg->batch->end_date)->addYears(5)->format('d F Y') }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
    
    <button class="btn-print" onclick="window.print()">Print ID Card</button>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>
