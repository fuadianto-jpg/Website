<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Print ID Cards</title>
    <style>
    .a4-container {
        width: 200mm;
        height: 300mm;
        background: white;
        margin: 0 auto;
        padding: 30mm 10mm;
        box-sizing: border-box;
    }

    .id-card-grid {
        display: grid;
        grid-template-columns: repeat(2, 324px);
        gap: 8mm 6mm; 
        justify-content: center;
        align-content: start;
    }
    
    .grid-cell {
        width: 324px;
        height: 204px;
        border: 1px dashed #e5e7eb;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f9fafb;
    }

    .grid-cell.has-card {
        border: none;
        background: transparent;
    }
    
    .placeholder-text {
        color: #9ca3af;
        font-size: 14px;
        font-family: Arial, sans-serif;
    }

    /* CSS dari idcard.blade.php */
    .card-container {
        width: 324px;   
        height: 204px;  
        background-color: #c8e3f5;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        border: 1px solid #777;
        font-family: Arial, Helvetica, sans-serif !important;
        line-height: 1.2 !important;
        color: #000 !important;
        text-align: left;
    }
    .card-container * {
        box-sizing: border-box !important;
    }

    .bg-pattern {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #c8e3f5 !important;
        background-image: url('{{ asset('background_id.png') }}') !important;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        z-index: 0;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    .content { position: relative; z-index: 1; height: 100%; box-sizing: border-box; }

    /* Posisi Logo */
    .logo-sqt { position: absolute; top: 12px; left: 30px; height: 42px !important; width: auto !important; max-width: none !important; }
    .logo-mss { position: absolute; top: 12px; right: 105px; height: 38px !important; width: auto !important; max-width: none !important; }
    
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
        font-family: Arial, Helvetica, sans-serif;
    }
    .level {
        position: absolute;
        top: 78px;
        left: 20px;
        width: 215px;
        text-align: center;
        font-size: 11px;
        color: #000;
        font-family: Arial, Helvetica, sans-serif;
    }
    
    /* Visus */
    .vision {
        position: absolute;
        top: 95px;
        left: 25px;
        font-size: 10px;
        color: #000;
        font-family: Arial, Helvetica, sans-serif;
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
        width: 60px !important; 
        height: auto !important;
        max-width: none !important;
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
        font-family: Arial, Helvetica, sans-serif;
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
        font-family: Arial, Helvetica, sans-serif;
    }
    .cert-table th, .cert-table td {
        text-align: center;
        padding: 1px 2px;
        vertical-align: top;
        border: none;
    }
    .cert-table th { font-weight: bold; }

    @media print {
        body { background-color: #fff; }
        
        body * { visibility: hidden; }
        
        #print-wrapper, #print-wrapper * {
            visibility: visible;
        }
        
        #print-wrapper {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .no-print { display: none !important; }

        .a4-container {
            margin: 0;
            box-shadow: none;
            page-break-after: always;
        }

        .a4-container:last-child {
            page-break-after: auto;
        }

        .card-container {
            box-shadow: none;
        }
        
        .grid-cell:not(.has-card) {
            border: none;
        }
        .grid-cell:not(.has-card) .placeholder-text {
            display: none;
        }
        
        @page {
            size: 200mm 300mm;
            margin: 0;
        }
    }
</style>
</style>
</head>
<body style="background-color: #f0f0f0; margin: 0; padding: 20px; font-family: Arial, Helvetica, sans-serif;">

@php
    $side = request('side', 'front');
    $chunks = $registrations->chunk(8);
    if ($chunks->isEmpty()) {
        $chunks = collect([collect([])]); // Render at least 1 empty page
    }
@endphp

<div id="print-wrapper" style="display: flex; flex-direction: column; align-items: center;">
    @foreach($chunks as $pageIndex => $chunk)
        <div class="a4-container">
            <div class="id-card-grid">
                @for($i = 0; $i < 8; $i++)
                    @php
                        // For back side, mirror the indices horizontally (0 <-> 1, 2 <-> 3, etc.)
                        $mirrorIndex = $side === 'back' ? ($i % 2 === 0 ? $i + 1 : $i - 1) : $i;
                        $registration = $chunk->values()->get($mirrorIndex);
                        $hasCard = $registration ? true : false;
                    @endphp
                    
                    <div class="grid-cell {{ $hasCard ? 'has-card' : '' }}" style="{{ $side === 'back' && $hasCard ? 'background: white;' : '' }}">
                        @if($hasCard)
                            @if($side === 'front')
                            @php
                                $participant = $registration->participant;
                                // Get all passed registrations for this participant to show all methods
                                $allRegs = $participant->registrations->where('passing_status', 'lulus');
                            @endphp
                            <!-- CARD CONTENT -->
                            <div class="card-container">
                                <div class="bg-pattern"></div>
                                <div class="content">
                                    <img src="{{ asset('logo.png') }}" alt="Logo SQT" class="logo-sqt">
                                    <img src="{{ asset('mss_logo.png') }}" alt="Logo MSS" class="logo-mss">
                                    
                                    <div class="photo-container">
                                        @if($participant->photo_path)
                                            <img src="{{ asset('storage/' . $participant->photo_path) }}" onerror="this.style.display='none'">
                                        @else
                                            <div style="line-height: 85px; text-align:center; color: white; font-size: 10px;">NO PHOTO</div>
                                        @endif
                                    </div>

                                    <div class="name">{{ $participant->user->name }}</div>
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
                                        @foreach($allRegs as $reg)
                                            <tr>
                                                <td style="font-weight: bold;">
                                                    @php
                                                        $methodStr = $reg->method ?? ($reg->batch->method ?? '');
                                                        $methodCode = $methodStr === 'Magnetic Particle' ? 'MT' : ($methodStr === 'Liquid Penetrant' ? 'PT' : ($methodStr === 'Ultrasonic' ? 'UT' : ($methodStr === 'Radiography' ? 'RT' : $methodStr)));
                                                    @endphp
                                                    {{ $methodCode }}
                                                </td>
                                                <td>{{ $reg->certificate_number ?: 'N/A' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($reg->batch->end_date)->addYears(5)->format('d F Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
                            </div>
                            <!-- END CARD CONTENT -->
                            @else
                            <!-- BACK SIDE CONTENT -->
                            <div class="card-container" style="background: white; border: none; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 15px;">
                                <div style="font-size: 13px; font-weight: bold; margin-bottom: 5px; color: #000;">PT. Sarana Quality Teknik</div>
                                <div style="line-height: 1.3; font-size: 10px; color: #000;">
                                    Jl. Asoka Raya Blok G5 No. 3A Pesona Country,<br>
                                    Balikpapan Baru, Balikpapan 76114<br>
                                    Phone/Fax: (0542) 878631<br>
                                    <span style="color: blue; text-decoration: underline;">www.saranaqt.web.id</span>
                                </div>
                                <div style="margin-top: 5px; font-style: italic; line-height: 1.2; font-size: 10px; color: #000;">
                                    This card is the property of PT. Sarana Quality Teknik and<br>
                                    must be surrendered on demand.
                                </div>
                                
                                <div style="display: flex; justify-content: space-between; width: 100%; margin-top: 15px; text-align: left; font-size: 9px; line-height: 1.8; color: #000; padding: 0 10px;">
                                    <div style="width: 50%;">
                                        <b>PT</b> &nbsp;&nbsp;: Liquid Penetrant Testing<br>
                                        <b>RT</b> &nbsp;&nbsp;: Radiographic Testing<br>
                                        <b>MT</b> &nbsp;&nbsp;: Magnetic Particle Testing<br>
                                        <b>RI</b> &nbsp;&nbsp;&nbsp;: Radiographic Interpreter
                                    </div>
                                    <div style="width: 50%;">
                                        <b>UT</b> &nbsp;&nbsp;: Ultrasonic Testing<br>
                                        <b>VT</b> &nbsp;&nbsp;: Visual Testing<br>
                                        <b>UTG</b> : Ultrasonic Thickness Gauging
                                    </div>
                                </div>
                            </div>
                            <!-- END BACK SIDE CONTENT -->
                            @endif
                        @else
                            <div class="placeholder-text">ID Card {{ ($pageIndex * 8) + $i + 1 }}</div>
                        @endif
                    </div>
                @endfor
            </div>
        </div>
    @endforeach
</div>

</body>
</html>
