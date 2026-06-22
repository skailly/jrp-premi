<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detail JRP-ASDIR</title>
    <style>
        @page { margin: 18px 20px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2937;
            line-height: 1.45;
        }
        .header {
            text-align: center;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 2px solid #16a34a;
        }
        .logo {
            height: 60px;
            margin-bottom: 6px;
        }
        .title {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
            color: #0f172a;
        }
        .subtitle {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
        }
        .section-title {
            margin: 14px 0 8px;
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
            background: #eff6ff;
            padding: 7px 10px;
            border-left: 4px solid #2563eb;
        }
        table.detail {
            width: 100%;
            border-collapse: collapse;
        }
        table.detail td {
            border: 1px solid #dbe3ee;
            padding: 7px 8px;
            vertical-align: top;
        }
        .label {
            width: 28%;
            background: #f8fafc;
            font-weight: bold;
            color: #334155;
        }
        .value {
            width: 72%;
        }
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 999px;
            font-size: 8.5px;
            font-weight: bold;
        }
        .pkg-cerdas { background:#dbeafe; color:#1d4ed8; }
        .pkg-gemilang { background:#dcfce7; color:#15803d; }
        .pkg-unggul { background:#f3e8ff; color:#7e22ce; }
        .pkg-inspirasi { background:#ffedd5; color:#c2410c; }
        .pkg-prestasi { background:#fee2e2; color:#b91c1c; }
        .pkg-juara { background:#ede9fe; color:#6d28d9; }
        .benefit-box {
            border: 1px solid #dbe3ee;
            border-radius: 10px;
            padding: 8px 10px;
            margin-bottom: 8px;
            background: #fff;
        }
        .benefit-title {
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .small {
            font-size: 9px;
            color: #64748b;
        }
        .summary {
            margin-top: 12px;
            border: 1px dashed #22c55e;
            background: #f0fdf4;
            padding: 10px;
            border-radius: 10px;
        }
        .summary-title {
            font-weight: bold;
            color: #15803d;
            margin-bottom: 4px;
        }
        .summary-total {
            font-size: 13px;
            font-weight: bold;
            color: #16a34a;
        }
    </style>
</head>
<body>
@php
    $hasValue = fn($v) => !($v === null || $v === '' || $v === 0 || $v === '0');
    $money = fn($v) => $hasValue($v) ? 'Rp ' . number_format((float) $v, 0, ',', '.') : '';
    $dateText = fn($v) => $hasValue($v) ? \Carbon\Carbon::parse($v)->format('d-m-Y') : '';
    $pkgClass = [
        'cerdas' => 'pkg-cerdas',
        'gemilang' => 'pkg-gemilang',
        'unggul' => 'pkg-unggul',
        'inspirasi' => 'pkg-inspirasi',
        'prestasi' => 'pkg-prestasi',
        'juara' => 'pkg-juara',
    ];
    $packageLabels = [
        'cerdas' => 'Paket Cerdas',
        'gemilang' => 'Paket Gemilang',
        'unggul' => 'Paket Unggul',
        'inspirasi' => 'Paket Inspirasi',
        'prestasi' => 'Paket Prestasi',
        'juara' => 'Paket Juara',
    ];
    $jenjangLabels = [
        'tk' => 'TK',
        'sd' => 'SD',
        'smp' => 'SMP',
        'sma' => 'SMA/SMK/Sederajat',
        'pt' => 'Perguruan Tinggi',
        'bimbel' => 'Bimbel',
        'lainnya' => 'Lainnya',
    ];
    $paketKey = $jrpAsdirQuotation->paket ?? null;
    $paketNama = $packageLabels[$paketKey] ?? '-';
    $benefitsMap = [
        'cerdas' => [
            'Meninggal Dunia Sebab Kecelakaan: Rp 2.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 2.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 500.000',
            'Rawat Inap Sebab Kecelakaan: Rp 500.000',
            'Rawat Inap Sebab Penyakit: Rp 500.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 250.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 200.000',
            'Biaya Evakuasi Jenazah: Rp 500.000',
            'Biaya Pemakaman: Rp 250.000',
        ],
        'gemilang' => [
            'Meninggal Dunia Sebab Kecelakaan: Rp 5.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 5.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 1.000.000',
            'Rawat Inap Sebab Kecelakaan: Rp 1.000.000',
            'Rawat Inap Sebab Penyakit: Rp 1.000.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 500.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 250.000',
            'Biaya Evakuasi Jenazah: Rp 1.000.000',
            'Biaya Pemakaman: Rp 500.000',
        ],
        'unggul' => [
            'Meninggal Dunia Sebab Kecelakaan: Rp 10.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 10.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 2.000.000',
            'Rawat Inap Sebab Kecelakaan: Rp 2.000.000',
            'Rawat Inap Sebab Penyakit: Rp 2.000.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 1.000.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 500.000',
            'Biaya Evakuasi Jenazah: Rp 2.000.000',
            'Biaya Pemakaman: Rp 1.000.000',
        ],
        'inspirasi' => [
            'Meninggal Dunia Sebab Kecelakaan: Rp 15.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 15.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 3.000.000',
            'Rawat Inap Sebab Kecelakaan: Rp 3.000.000',
            'Rawat Inap Sebab Penyakit: Rp 3.000.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 1.500.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 750.000',
            'Biaya Evakuasi Jenazah: Rp 3.000.000',
            'Biaya Pemakaman: Rp 1.500.000',
        ],
        'prestasi' => [
            'Meninggal Dunia Sebab Kecelakaan: Rp 25.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 25.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 5.000.000',
            'Rawat Inap Sebab Kecelakaan: Rp 5.000.000',
            'Rawat Inap Sebab Penyakit: Rp 5.000.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 3.000.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 1.500.000',
            'Biaya Evakuasi Jenazah: Rp 5.000.000',
            'Biaya Pemakaman: Rp 3.000.000',
        ],
        'juara' => [
            'Meninggal Dunia Sebab Kecelakaan: Rp 50.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 50.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 10.000.000',
            'Rawat Inap Sebab Kecelakaan: Rp 10.000.000',
            'Rawat Inap Sebab Penyakit: Rp 10.000.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 5.000.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 3.000.000',
            'Biaya Evakuasi Jenazah: Rp 10.000.000',
            'Biaya Pemakaman: Rp 5.000.000',
        ],
    ];
    $benefits = $benefitsMap[$paketKey] ?? [];
    $premiPaket = (float) ($jrpAsdirQuotation->premi_paket ?? 0);
    $premiTotal = (float) ($jrpAsdirQuotation->premi_total ?? 0);
@endphp

<div class="header">
    <img class="logo" src="{{ public_path('images/logo-jrp.png') }}" alt="Logo JRP">
    <p class="title">Detail Premi JRP-ASDIR</p>
    <div class="subtitle">Ringkasan data instansi, perhitungan, dan benefit</div>
</div>

<div class="section-title">Data Instansi & PIC</div>
<table class="detail">
    <tr>
        <td class="label">Nama Instansi</td>
        <td class="value">{{ $jrpAsdirQuotation->nama_instansi ?? '-' }}</td>
    </tr>
    @if($hasValue($jrpAsdirQuotation->jenjang))
    <tr>
        <td class="label">Jenjang</td>
        <td class="value">{{ $jenjangLabels[$jrpAsdirQuotation->jenjang] ?? $jrpAsdirQuotation->jenjang }}</td>
    </tr>
    @endif
    @if($hasValue($jrpAsdirQuotation->alamat_instansi))
    <tr>
        <td class="label">Alamat Instansi</td>
        <td class="value">{{ $jrpAsdirQuotation->alamat_instansi }}</td>
    </tr>
    @endif
    @if($hasValue($jrpAsdirQuotation->no_telp_instansi))
    <tr>
        <td class="label">No. Telp Instansi</td>
        <td class="value">{{ $jrpAsdirQuotation->no_telp_instansi }}</td>
    </tr>
    @endif
    <tr>
        <td class="label">Nama PIC</td>
        <td class="value">{{ $jrpAsdirQuotation->nama_pic ?? '-' }}</td>
    </tr>
    @if($hasValue($jrpAsdirQuotation->jabatan_pic))
    <tr>
        <td class="label">Jabatan PIC</td>
        <td class="value">{{ $jrpAsdirQuotation->jabatan_pic }}</td>
    </tr>
    @endif
    @if($hasValue($jrpAsdirQuotation->no_telp_pic))
    <tr>
        <td class="label">No. Telp PIC</td>
        <td class="value">{{ $jrpAsdirQuotation->no_telp_pic }}</td>
    </tr>
    @endif
    @if($hasValue($jrpAsdirQuotation->email_pic))
    <tr>
        <td class="label">Email PIC</td>
        <td class="value">{{ $jrpAsdirQuotation->email_pic }}</td>
    </tr>
    @endif
    @if($hasValue($jrpAsdirQuotation->alamat_pic))
    <tr>
        <td class="label">Alamat PIC</td>
        <td class="value">{{ $jrpAsdirQuotation->alamat_pic }}</td>
    </tr>
    @endif
    @if($hasValue($jrpAsdirQuotation->keterangan))
    <tr>
        <td class="label">Keterangan</td>
        <td class="value">{{ $jrpAsdirQuotation->keterangan }}</td>
    </tr>
    @endif
</table>

<div class="section-title">Data Perhitungan</div>
<table class="detail">
    @if($hasValue($jrpAsdirQuotation->quotation_no))
    <tr>
        <td class="label">Quotation No</td>
        <td class="value">{{ $jrpAsdirQuotation->quotation_no }}</td>
    </tr>
    @endif
    @if($hasValue($paketKey))
    <tr>
        <td class="label">Paket</td>
        <td class="value">
            <span class="badge {{ $pkgClass[$paketKey] ?? '' }}">{{ $paketNama }}</span>
        </td>
    </tr>
    @endif
    @if($hasValue($jrpAsdirQuotation->periode_pertanggungan))
    <tr>
        <td class="label">Periode Pertanggungan</td>
        <td class="value">{{ $jrpAsdirQuotation->periode_pertanggungan }} bulan</td>
    </tr>
    @endif
    @if($hasValue($jrpAsdirQuotation->tanggal_mulai))
    <tr>
        <td class="label">Tanggal Mulai</td>
        <td class="value">{{ $dateText($jrpAsdirQuotation->tanggal_mulai) }}</td>
    </tr>
    @endif
    @if($hasValue($jrpAsdirQuotation->tanggal_selesai))
    <tr>
        <td class="label">Tanggal Selesai</td>
        <td class="value">{{ $dateText($jrpAsdirQuotation->tanggal_selesai) }}</td>
    </tr>
    @endif
    @if($hasValue($jrpAsdirQuotation->jumlah_tertanggung))
    <tr>
        <td class="label">Jumlah Tertanggung</td>
        <td class="value">{{ number_format((int) $jrpAsdirQuotation->jumlah_tertanggung, 0, ',', '.') }}</td>
    </tr>
    @endif
    @if($hasValue($premiPaket))
    <tr>
        <td class="label">Premi Paket</td>
        <td class="value">{{ $money($premiPaket) }}</td>
    </tr>
    @endif
    @if($hasValue($premiTotal))
    <tr>
        <td class="label">Premi Total</td>
        <td class="value">{{ $money($premiTotal) }}</td>
    </tr>
    @endif
</table>

@if(count($benefits))
<div class="section-title">Detail Benefit</div>
@foreach($benefits as $benefit)
    @if($hasValue($benefit))
        <div class="benefit-box">
            <div class="benefit-title">{{ $benefit }}</div>
        </div>
    @endif
@endforeach
@endif

@if($hasValue($premiTotal))
<div class="summary">
    <div class="summary-title">Total Premi</div>
    <div class="summary-total">{{ $money($premiTotal) }}</div>
</div>
@endif
</body>
</html>