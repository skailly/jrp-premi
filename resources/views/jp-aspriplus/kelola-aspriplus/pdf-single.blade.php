<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>JP-ASPRI Plus {{ $jpAspriplusQuotation->quotation_no ?? $jpAspriplusQuotation->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111827;
            margin: 0;
            padding: 0;
        }

        @page {
            margin: 120px 30px 40px 30px;
        }

        header {
            position: fixed;
            top: -90px;
            left: 0;
            right: 0;
            height: 80px;
        }

        .kop-surat {
            width: 100%;
            border-bottom: 2px solid #1d4ed8;
            padding-bottom: 8px;
            margin-bottom: 14px;
            text-align: center;
        }

        .kop-surat img {
            height: 60px;
        }

        h2, h3 {
            margin: 0 0 8px 0;
        }

        .section {
            margin-bottom: 14px;
        }

        .label {
            font-weight: bold;
            width: 180px;
            display: inline-block;
            vertical-align: top;
        }

        .value {
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 8px;
        }

        th {
            background: #eff6ff;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .content {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <header>
        <div class="kop-surat">
            <img src="{{ public_path('images/logo-jrp.png') }}" alt="Logo JRP">
        </div>
    </header>

    <main class="content">
        <h2>Detail Premi JP-ASPRI Plus</h2>

        <div class="section">
            <div><span class="label">Quotation No</span><span class="value">{{ $jpAspriplusQuotation->quotation_no ?? '-' }}</span></div>
            <div><span class="label">Nama Tertanggung</span><span class="value">{{ $jpAspriplusQuotation->nama_tertanggung ?? '-' }}</span></div>
            <div><span class="label">Email</span><span class="value">{{ $jpAspriplusQuotation->email ?? '-' }}</span></div>
            <div><span class="label">No. HP</span><span class="value">{{ $jpAspriplusQuotation->no_hp ?? '-' }}</span></div>
            <div><span class="label">Jenis Produk</span><span class="value">{{ strtoupper($jpAspriplusQuotation->jenis_produk ?? '-') }}</span></div>
            <div><span class="label">Paket</span><span class="value">{{ $jpAspriplusQuotation->paket_nama ?? '-' }}</span></div>
            <div><span class="label">Premi Akhir</span><span class="value">Rp {{ number_format((float) ($jpAspriplusQuotation->premi_akhir ?? 0), 0, ',', '.') }}</span></div>
        </div>

        <h3>Benefit / Komponen</h3>
        <table>
            <thead>
                <tr>
                    <th>Benefit</th>
                    <th class="text-right">Nilai Pertanggungan</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $items = $jpAspriplusQuotation->items ?? [];
                @endphp

                @forelse($items as $item)
                    <tr>
                        <td>{{ $item['benefit_name'] ?? '-' }}</td>
                        <td class="text-right">Rp {{ number_format((float) ($item['sum_insured'] ?? 0), 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">Tidak ada detail benefit.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</body>
</html>