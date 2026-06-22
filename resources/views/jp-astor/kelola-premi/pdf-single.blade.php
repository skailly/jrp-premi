<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Quotation JP-ASTOR</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 24px;
            line-height: 1.4;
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

        .logo img {
            max-height: 55px;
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

        .section {
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #111827;
            background: #f3f4f6;
            padding: 6px 8px;
            border: 1px solid #e5e7eb;
        }

        table.info {
            width: 100%;
            border-collapse: collapse;
        }

        table.info td {
            padding: 6px 7px;
            border: 1px solid #e5e7eb;
            vertical-align: top;
        }

        table.info td.label {
            width: 28%;
            background: #f9fafb;
            font-weight: bold;
        }

        table.summary {
            width: 100%;
            border-collapse: collapse;
        }

        table.summary th,
        table.summary td {
            border: 1px solid #d1d5db;
            padding: 7px 6px;
        }

        table.summary th {
            background: #f3f4f6;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 18px;
            font-size: 10px;
            color: #6b7280;
            text-align: right;
        }

        .muted {
            color: #6b7280;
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
            <h1>Quotation JP-ASTOR</h1>
            <p>Detail hasil perhitungan premi kendaraan</p>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Informasi Tertanggung</div>
        <table class="info">
            @if(!empty($jpAstorQuotation->nama_tertanggung))
                <tr>
                    <td class="label">Nama Tertanggung</td>
                    <td>{{ $jpAstorQuotation->nama_tertanggung }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->nama_stnk))
                <tr>
                    <td class="label">Nama STNK</td>
                    <td>{{ $jpAstorQuotation->nama_stnk }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->email))
                <tr>
                    <td class="label">Email</td>
                    <td>{{ $jpAstorQuotation->email }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->no_hp))
                <tr>
                    <td class="label">No. HP</td>
                    <td>{{ $jpAstorQuotation->no_hp }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->no_ktp))
                <tr>
                    <td class="label">No. KTP</td>
                    <td>{{ $jpAstorQuotation->no_ktp }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->alamat_tertanggung))
                <tr>
                    <td class="label">Alamat Tertanggung</td>
                    <td>{{ $jpAstorQuotation->alamat_tertanggung }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->alamat_stnk))
                <tr>
                    <td class="label">Alamat STNK</td>
                    <td>{{ $jpAstorQuotation->alamat_stnk }}</td>
                </tr>
            @endif
        </table>
    </div>

    <div class="section">
        <div class="section-title">Informasi Kendaraan</div>
        <table class="info">
            @if(!empty($jpAstorQuotation->jenis_kendaraan))
                <tr>
                    <td class="label">Jenis Kendaraan</td>
                    <td>{{ $jpAstorQuotation->jenis_kendaraan }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->merek_tipe))
                <tr>
                    <td class="label">Merek/Tipe</td>
                    <td>{{ $jpAstorQuotation->merek_tipe }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->no_polisi))
                <tr>
                    <td class="label">No. Polisi</td>
                    <td>{{ $jpAstorQuotation->no_polisi }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->tahun_pembuatan))
                <tr>
                    <td class="label">Tahun Pembuatan</td>
                    <td>{{ $jpAstorQuotation->tahun_pembuatan }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->no_rangka))
                <tr>
                    <td class="label">No. Rangka</td>
                    <td>{{ $jpAstorQuotation->no_rangka }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->no_mesin))
                <tr>
                    <td class="label">No. Mesin</td>
                    <td>{{ $jpAstorQuotation->no_mesin }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->jumlah_tempat_duduk))
                <tr>
                    <td class="label">Jumlah Tempat Duduk</td>
                    <td>{{ $jpAstorQuotation->jumlah_tempat_duduk }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->daya_angkut) && (float) $jpAstorQuotation->daya_angkut > 0)
                <tr>
                    <td class="label">Daya Angkut</td>
                    <td>{{ number_format($jpAstorQuotation->daya_angkut, 2, ',', '.') }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->penggunaan_kendaraan))
                <tr>
                    <td class="label">Penggunaan</td>
                    <td>{{ $jpAstorQuotation->penggunaan_kendaraan }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->kondisi_kendaraan))
                <tr>
                    <td class="label">Kondisi</td>
                    <td>{{ $jpAstorQuotation->kondisi_kendaraan }}</td>
                </tr>
            @endif
        </table>
    </div>

    <div class="section">
        <div class="section-title">Informasi Pertanggungan</div>
        <table class="info">
            @if(!empty($jpAstorQuotation->jenis_pertanggungan))
                <tr>
                    <td class="label">Jenis Pertanggungan</td>
                    <td>{{ $jpAstorQuotation->jenis_pertanggungan === 'comprehensive' ? 'Comprehensive' : ($jpAstorQuotation->jenis_pertanggungan === 'tlo' ? 'TLO' : $jpAstorQuotation->jenis_pertanggungan) }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->wilayah))
                <tr>
                    <td class="label">Wilayah</td>
                    <td>{{ $jpAstorQuotation->wilayah }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->uang_pertanggungan))
                <tr>
                    <td class="label">Uang Pertanggungan</td>
                    <td>Rp {{ number_format($jpAstorQuotation->uang_pertanggungan ?? 0, 0, ',', '.') }}</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->periode_pertanggungan))
                <tr>
                    <td class="label">Periode</td>
                    <td>{{ $jpAstorQuotation->periode_pertanggungan }} bulan</td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->tanggal_mulai) || !empty($jpAstorQuotation->tanggal_selesai))
                <tr>
                    <td class="label">Periode Tanggal</td>
                    <td>
                        {{ !empty($jpAstorQuotation->tanggal_mulai) ? $jpAstorQuotation->tanggal_mulai->format('d-m-Y') : '-' }}
                        s/d
                        {{ !empty($jpAstorQuotation->tanggal_selesai) ? $jpAstorQuotation->tanggal_selesai->format('d-m-Y') : '-' }}
                    </td>
                </tr>
            @endif

            @if(!empty($jpAstorQuotation->mou))
                <tr>
                    <td class="label">MOU</td>
                    <td>{{ $jpAstorQuotation->mou ? 'Ya' : 'Tidak' }}</td>
                </tr>
            @endif
        </table>
    </div>

    @if(!empty($jpAstorQuotation->perluasan_detail))
        <div class="section">
            <div class="section-title">Detail Perluasan</div>
            <table class="summary">
                <thead>
                    <tr>
                        <th>Jenis</th>
                        <th class="text-right">UP</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $perluasanLabels = [
                            'kecelakaan_diri_pengemudi' => 'Kecelakaan Diri Pengemudi',
                            'kecelakaan_diri_penumpang' => 'Kecelakaan Diri Penumpang',
                            'tjh_terhadap_penumpang' => 'TJH Terhadap Penumpang',
                            'kerusuhan_huru_hara_terorisme_sabotase' => 'Kerusuhan, Huru Hara, Terorisme, dan Sabotase',
                            'gempa_bumi_tsunami_letusan_gunung_berapi' => 'Gempa Bumi, Tsunami, Letusan Gunung Berapi',
                            'angin_topan_badai_hujan_es_banjir_tanah_longsor' => 'Angin Topan, Badai, Hujan Es, Banjir, Tanah Longsor',
                        ];
                    @endphp
                    @foreach($jpAstorQuotation->perluasan_detail as $item)
                        <tr>
                            <td>
                                {{ $perluasanLabels[$item['jenis']] ?? Str::headline(str_replace('_', ' ', $item['jenis'] ?? '-')) }}
                            </td>
                            <td class="text-right">Rp {{ number_format($item['uang_pertanggungan'] ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="section">
        <div class="section-title">Ringkasan Perhitungan</div>
        <table class="summary">
            <thead>
                <tr>
                    <th>Komponen</th>
                    <th class="text-right">Nilai</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Premi Pokok</td>
                    <td class="text-right">Rp {{ number_format($jpAstorQuotation->premi_pokok ?? 0, 0, ',', '.') }}</td>
                </tr>
                @if(($jpAstorQuotation->premi_perluasan ?? 0) > 0)
                <tr>
                    <td>Premi Perluasan</td>
                    <td class="text-right">Rp {{ number_format($jpAstorQuotation->premi_perluasan, 0, ',', '.') }}</td>
                </tr>
                @endif
                @if(($jpAstorQuotation->loading ?? 0) > 0)
                <tr>
                    <td>Loading</td>
                    <td class="text-right">Rp {{ number_format($jpAstorQuotation->loading, 0, ',', '.') }}</td>
                </tr>
                @endif
                @if(($jpAstorQuotation->diskon ?? 0) > 0)
                <tr>
                    <td>Diskon</td>
                    <td class="text-right">Rp {{ number_format($jpAstorQuotation->diskon, 0, ',', '.') }}</td>
                </tr>
                @endif
                @if(($jpAstorQuotation->biaya_riwayat_klaim ?? 0) > 0)
                <tr>
                    <td>Biaya Riwayat Klaim</td>
                    <td class="text-right">Rp {{ number_format($jpAstorQuotation->biaya_riwayat_klaim, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr>
                    <td>Biaya Polis</td>
                    <td class="text-right">Rp {{ number_format($jpAstorQuotation->biaya_polis ?? 0, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Biaya Materai</td>
                    <td class="text-right">Rp {{ number_format($jpAstorQuotation->biaya_materai ?? 0, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Premi Akhir</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($jpAstorQuotation->premi_akhir ?? 0, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="footer">
        Dicetak pada {{ now()->format('d-m-Y H:i') }}
    </div>
</body>
</html>