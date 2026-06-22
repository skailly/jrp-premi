<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Dashboard</title>

    <style>
        body{
            font-family: DejaVu Sans;
            font-size:12px;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        .info{
            margin-bottom:15px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th,
        table td{
            border:1px solid #000;
            padding:6px;
        }

        table th{
            background:#f2f2f2;
        }

        .text-right{
            text-align:right;
        }

        .summary{
            margin-bottom:20px;
        }
    </style>
</head>
<body>

<h2>LAPORAN DASHBOARD PREMI</h2>

<div class="info">
    <strong>Tanggal Cetak :</strong>
    {{ now()->format('d/m/Y H:i') }}
</div>

<div class="info">
    <strong>Periode :</strong>

    @if($tanggalAwal && $tanggalAkhir)
        {{ $tanggalAwal->format('d/m/Y') }}
        s/d
        {{ $tanggalAkhir->format('d/m/Y') }}
    @else
        Semua Data
    @endif
</div>

@php
    $totalPremi = $items->sum('premi');
    $jumlahData = $items->count();
    $jumlahNasabah = $items->pluck('nama')->unique()->count();
@endphp

<table class="summary">
    <tr>
        <td>Total Data</td>
        <td>{{ $jumlahData }}</td>

        <td>Total Nasabah</td>
        <td>{{ $jumlahNasabah }}</td>

        <td>Total Premi</td>
        <td>Rp {{ number_format($totalPremi,0,',','.') }}</td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>No Quotation</th>
            <th>Produk</th>
            <th>Nama Tertanggung</th>
            <th>PIC</th>
            <th>Jenis</th>
            <th>Keterangan</th>
            <th>Premi</th>
            <th>Tanggal</th>
        </tr>
    </thead>

    <tbody>
        @forelse($items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item['quotation_no'] }}</td>
                <td>{{ $item['source_label'] }}</td>
                <td>{{ $item['nama'] }}</td>
                <td>{{ $item['pic'] }}</td>
                <td>{{ $item['jenis'] }}</td>
                <td>{{ $item['keterangan'] }}</td>

                <td class="text-right">
                    Rp {{ number_format($item['premi'],0,',','.') }}
                </td>

                <td>
                    {{ $item['saved_at']
                        ? \Carbon\Carbon::parse($item['saved_at'])->format('d/m/Y')
                        : '-' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" align="center">
                    Tidak ada data
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@php
    $astor = $items->where('source','jp-astor')->count();
    $aspri = $items->where('source','jp-aspriplus')->count();
    $asdir = $items->where('source','jrp-asdir')->count();
@endphp

<table class="summary">
    <tr>
        <td>Total JP-ASTOR</td>
        <td>{{ $astor }}</td>

        <td>Total JP-ASPRI Plus</td>
        <td>{{ $aspri }}</td>

        <td>Total JRP-ASDIR</td>
        <td>{{ $asdir }}</td>
    </tr>
</table>

</body>
</html>