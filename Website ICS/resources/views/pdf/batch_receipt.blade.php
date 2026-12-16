<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tanda Terima - {{ $batch->method }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm;
        }
        body { 
            font-family: 'Arial', Helvetica, sans-serif; 
            color: #1e1e1e; 
            margin: 0; 
            padding: 0;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 14px;
        }
        .batch-info {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .batch-info td {
            padding: 4px 8px;
            vertical-align: top;
        }
        .batch-info .label {
            font-weight: bold;
            width: 150px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .table .center {
            text-align: center;
        }
        .signature-col {
            width: 80px;
            height: 40px;
        }
        .footer {
            margin-top: 40px;
        }
        .footer table {
            width: 100%;
        }
        .footer td {
            width: 50%;
            text-align: center;
        }
        .signature-line {
            display: inline-block;
            width: 200px;
            border-bottom: 1px solid #333;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>TANDA TERIMA SERTIFIKAT & ID CARD</h2>
    <p>PT. SARANA QUALITY TEKNIK</p>
</div>

<table class="batch-info">
    <tr>
        <td class="label">Program / Metode</td>
        <td>: {{ $batch->method }} {{ $batch->level }}</td>
    </tr>
    <tr>
        <td class="label">Tanggal Pelaksanaan</td>
        <td>: {{ $batch->start_date->format('d F Y') }} - {{ $batch->end_date->format('d F Y') }}</td>
    </tr>
    <tr>
        <td class="label">Lokasi</td>
        <td>: {{ $batch->location }}</td>
    </tr>
</table>

<table class="table">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="35%">Nama Lengkap</th>
            <th width="30%">Perusahaan</th>
            <th width="30%">Tanda Tangan Penerima</th>
        </tr>
    </thead>
    <tbody>
        @forelse($registrations as $index => $registration)
            <tr>
                <td class="center">{{ $index + 1 }}</td>
                <td>{{ $registration->participant->user->name }}</td>
                <td>{{ $registration->participant->company_name ?? '-' }}</td>
                <td class="signature-col">{{ ($index % 2 == 0) ? ($index + 1) . '.' : '      ' . ($index + 1) . '.' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="center">Belum ada peserta terdaftar di batch ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    <table>
        <tr>
            <td>
                Diserahkan Oleh,<br>
                <div class="signature-line"></div><br>
                ( PT. Sarana Quality Teknik )
            </td>
            <td>
                Mengetahui,<br>
                <div class="signature-line"></div><br>
                ( Admin Training )
            </td>
        </tr>
    </table>
</div>

</body>
</html>
