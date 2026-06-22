<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan JP-ASTOR</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 24px;
        }
        .header {
            display: table;
            width: 100%;
            margin-bottom: 18px;
            border-bottom: 1px solid #d1d5db;
            padding-bottom: 12px;
        }

        .header-left,
        .header-right {
            display: table-cell;
            vertical-align: middle;
        }

        .header-left {
            width: 30%;
            text-align: left;
        }

        .header-right {
            width: 70%;
            text-align: right;
            padding-right: 4px;
        }
        .logo {
            margin-bottom: 8px;
        }
        .logo img {
            max-height: 58px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #111827;
        }
        .header p {
            margin: 4px 0 0;
            color: #6b7280;
            font-size: 11px;
        }
        .meta {
            margin-bottom: 14px;
            font-size: 10px;
            color: #4b5563;
        }
        .meta table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta td {
            padding: 3px 0;
            vertical-align: top;
        }
        .section {
            margin-bottom: 14px;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #111827;
            background: #f3f4f6;
            padding: 6px 8px;
            border: 1px solid #e5e7eb;
        }
        table.report {
            width: 100%;
            border-collapse: collapse;
        }
        table.report th, table.report td {
            border: 1px solid #d1d5db;
            padding: 7px 6px;
            vertical-align: top;
        }
        table.report th {
            background: #f3f4f6;
            text-align: left;
            font-size: 10px;
        }
        table.report td {
            font-size: 10px;
        }
        .field-table {
            width: 100%;
            border-collapse: collapse;
        }
        .field-table td {
            border: 1px solid #e5e7eb;
            padding: 6px 7px;
            vertical-align: top;
        }
        .field-label {
            width: 28%;
            background: #f9fafb;
            font-weight: bold;
        }
        .field-value {
            width: 72%;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 14px;
            font-size: 10px;
            color: #6b7280;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="logo">
                <img src="{{ public_path('images/logo-jrp.png') }}" alt="Logo JRP">
            </div>
        </div>
        <div class="header-right">
            <h1>Laporan Premi JP-ASTOR</h1>
            <p>Daftar hasil perhitungan premi kendaraan</p>
        </div>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td style="width: 20%;">Tanggal cetak</td>
                <td>: {{ now()->format('d-m-Y H:i') }}</td>
            </tr>
            @if(request('search'))
                <tr>
                    <td>Keyword</td>
                    <td>: {{ request('search') }}</td>
                </tr>
            @endif
            @if(request('tanggal_awal') || request('tanggal_akhir'))
                <tr>
                    <td>Periode filter</td>
                    <td>:
                        {{ request('tanggal_awal') ? \Carbon\Carbon::parse(request('tanggal_awal'))->format('d-m-Y') : '-' }}
                        s/d
                        {{ request('tanggal_akhir') ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d-m-Y') : '-' }}
                    </td>
                </tr>
            @endif
        </table>
    </div>

    <table class="report">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 28%;">Nama Tertanggung</th>
                <th style="width: 25%;">Kendaraan</th>
                <th style="width: 15%;">Jenis</th>
                <th style="width: 14%;">Premi Akhir</th>
                <th style="width: 13%;">Tanggal Simpan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($quotations as $q)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>
                        {{ $q->nama_tertanggung ?? '-' }}
                    </td>
                    <td>
                        {{ $q->jenis_kendaraan ?? '-' }}
                        @if(!empty($q->merek_tipe))
                            <br><small>{{ $q->merek_tipe }}</small>
                        @endif
                    </td>
                    <td>
                        {{ $q->jenis_pertanggungan === 'comprehensive' ? 'Comprehensive' : ($q->jenis_pertanggungan === 'tlo' ? 'TLO' : ($q->jenis_pertanggungan ?? '-')) }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($q->premi_akhir ?? 0, 0, ',', '.') }}
                    </td>
                    <td>
                        {{ $q->saved_at ? $q->saved_at->format('d-m-Y H:i') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data untuk dicetak.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh sistem JP-ASTOR
    </div>
</body>
</html>