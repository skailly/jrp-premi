<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan JRP-ASDIR</title>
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
        .meta {
            margin: 10px 0 14px;
            font-size: 9.5px;
            color: #475569;
        }
        .meta-row {
            margin-bottom: 3px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead th {
            background: #eaf4ff;
            color: #1e3a8a;
            padding: 8px 6px;
            border: 1px solid #cbd5e1;
            font-size: 9px;
            text-align: left;
        }
        tbody td {
            border: 1px solid #dbe3ee;
            padding: 7px 6px;
            vertical-align: top;
        }
        tbody tr:nth-child(even) {
            background: #f8fbff;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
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
        .small { font-size: 9px; color: #64748b; }
        .nowrap { white-space: nowrap; }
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
@endphp

<div class="header">
    <img class="logo" src="{{ public_path('images/logo-jrp.png') }}" alt="Logo JRP">
    <p class="title">Laporan Premi JRP-ASDIR</p>
    <div class="subtitle">Daftar hasil perhitungan premi yang tersimpan</div>
</div>

<div class="meta">
    <div class="meta-row"><strong>Tanggal cetak:</strong> {{ now()->format('d-m-Y H:i') }}</div>
    <div class="meta-row"><strong>Total data:</strong> {{ $quotations->count() }}</div>
</div>

<table>
    <thead>
        <tr>
            <th style="width:4%;">No</th>
            <th style="width:22%;">Instansi</th>
            <th style="width:16%;">PIC</th>
            <th style="width:12%;">Paket</th>
            <th style="width:14%;">Premi Paket</th>
            <th style="width:12%;">Jumlah</th>
            <th style="width:10%;">Tanggal</th>
            <th style="width:10%;">Total Premi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($quotations as $item)
            <tr>
                <td class="text-center nowrap">{{ $loop->iteration }}</td>
                <td>
                    <div><strong>{{ $item->nama_instansi ?? '-' }}</strong></div>
                    @if(!empty($item->keterangan))
                        <div class="small">{{ $item->keterangan }}</div>
                    @endif
                    @if(!empty($item->quotation_no))
                        <div class="small">{{ $item->quotation_no }}</div>
                    @endif
                </td>
                <td>
                    <div><strong>{{ $item->nama_pic ?? '-' }}</strong></div>
                    @if(!empty($item->email_pic))
                        <div class="small">{{ $item->email_pic }}</div>
                    @endif
                </td>
                <td>
                    @php $label = $packageLabels[$item->paket] ?? ($item->paket ?? ''); @endphp
                    <span class="badge {{ $pkgClass[$item->paket] ?? '' }}">{{ $label }}</span>
                </td>
                <td class="text-right nowrap">
                    @if($hasValue($item->premi_paket))
                        {{ $money($item->premi_paket) }}
                    @endif
                </td>
                <td class="text-center nowrap">
                    @if($hasValue($item->jumlah_tertanggung))
                        {{ number_format((int) $item->jumlah_tertanggung, 0, ',', '.') }}
                    @endif
                </td>
                <td class="nowrap">
                    @if($hasValue($item->saved_at))
                        {{ $dateText($item->saved_at) }}
                    @endif
                </td>
                <td class="text-right nowrap">
                    @if($hasValue($item->premi_total))
                        <strong>{{ $money($item->premi_total) }}</strong>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data premi.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</body>
</html>