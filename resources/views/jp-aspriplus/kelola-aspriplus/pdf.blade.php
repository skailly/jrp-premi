<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan JP-ASPRI Plus</title>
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

        h2 {
            margin: 0 0 6px 0;
        }

        .meta {
            margin-bottom: 14px;
            color: #6b7280;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 8px;
            vertical-align: top;
        }

        th {
            background: #eff6ff;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .muted {
            color: #6b7280;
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
        <h2>Laporan Premi JP-ASPRI Plus</h2>
        <div class="meta">
            Dicetak pada: {{ now()->format('d-m-Y H:i') }}
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tertanggung</th>
                    <th>Jenis</th>
                    <th>Paket / Benefit</th>
                    <th class="text-right">Premi Akhir</th>
                    <th>Tanggal Simpan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($quotations as $q)
                    @php
                        $jenis = strtolower($q->jenis_produk ?? '-');
                        $paketBenefit = '-';

                        if ($jenis === 'custom') {
                            $selectedBenefits = $q->selected_benefits ?? [];
                            if (is_string($selectedBenefits)) {
                                $selectedBenefits = json_decode($selectedBenefits, true) ?: [];
                            }
                            $countBenefits = is_array($selectedBenefits) ? count($selectedBenefits) : 0;
                            $paketBenefit = $countBenefits . ' benefit dipilih';
                        } else {
                            $paketBenefit = $q->paket_nama ?? ($q->paket_group ?? '-');
                        }
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $q->nama_tertanggung ?? '-' }}</strong><br>
                            <!-- <span class="muted">{{ $q->email ?? '-' }}</span><br>
                            <span class="muted">{{ $q->no_hp ?? '-' }}</span> -->
                        </td>
                        <td>{{ strtoupper($q->jenis_produk ?? '-') }}</td>
                        <td>{{ $paketBenefit }}</td>
                        <td class="text-right">Rp {{ number_format((float) ($q->premi_akhir ?? 0), 0, ',', '.') }}</td>
                        <td>{{ $q->saved_at ? $q->saved_at->format('d-m-Y H:i') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</body>
</html>