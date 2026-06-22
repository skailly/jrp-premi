@extends('layouts.app')

@section('title', 'Detail Premi JP-ASTOR')

@section('content')
<style>
:root{
    --primary:#2563eb;
    --primary-dark:#1d4ed8;
    --success:#16a34a;
    --bg:#f1f5f9;
    --card:#ffffff;
    --text:#0f172a;
    --muted:#64748b;
    --border:#e2e8f0;
}

body{
    background:
        radial-gradient(circle at top right,#dbeafe 0%,transparent 25%),
        linear-gradient(180deg,#f8fafc,#eef2f7);
}

/* ==========================
   HEADER
========================== */

.page-title{
    font-weight:800;
    color:var(--text);
    letter-spacing:-0.5px;
}

.subtitle{
    color:var(--muted);
    font-size:.92rem;
}

/* ==========================
   ACCORDION
========================== */

.accordion-item{
    border:none;
    border-radius:22px !important;
    overflow:hidden;
    margin-bottom:18px;
    background:#fff;
    box-shadow:
        0 10px 30px rgba(15,23,42,.06),
        0 2px 8px rgba(15,23,42,.04);
}

.accordion-button{
    background:#fff;
    color:var(--text);
    font-weight:700;
    font-size:.96rem;
    padding:1rem 1.25rem;
}

.accordion-button i{
    font-size:1rem;
}

.accordion-button:not(.collapsed){
    color:#fff;
    background:
        linear-gradient(
            135deg,
            #2563eb,
            #1d4ed8
        );
}

.accordion-button::after{
    transform:scale(.85);
}

.accordion-button:focus{
    box-shadow:none;
}

.accordion-body{
    background:#fff;
    padding:1.4rem;
}

/* ==========================
   INFO BOX
========================== */

.info-box{
    background:#fff;
    border:1px solid #edf2f7;
    border-radius:18px;
    padding:1rem;
    height:100%;
    transition:.25s;
}

.info-box:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(37,99,235,.08);
    border-color:#bfdbfe;
}

.badge-soft{
    display:inline-flex;
    align-items:center;
    gap:.4rem;

    background:#eff6ff;
    color:#2563eb;

    padding:.45rem .8rem;
    border-radius:999px;

    font-size:.75rem;
    font-weight:700;

    letter-spacing:.2px;
}

.info-box .fw-semibold{
    margin-top:.6rem;
    font-size:1rem;
    font-weight:700 !important;
    color:#0f172a;
    line-height:1.5;
}

/* ==========================
   PERLUASAN
========================== */

.perluasan-item{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:18px;
    padding:1rem;
    transition:.25s;
}

.perluasan-item:hover{
    border-color:#93c5fd;
    box-shadow:0 8px 18px rgba(37,99,235,.08);
}

.perluasan-item .fw-semibold{
    color:#1e293b;
}

.perluasan-title{
    font-size:.95rem;
    font-weight:700;
    color:#1e293b;
    line-height:1.5;

    display:-webkit-box;
    /* -webkit-line-clamp:2; */
    -webkit-box-orient:vertical;

    overflow:hidden;
    text-overflow:ellipsis;
    word-break:break-word;
}

/* ==========================
   BUTTON
========================== */

.btn{
    border-radius:14px;
    font-weight:600;
    padding:.7rem 1rem;
}

.btn-primary{
    border:none;
    background:
        linear-gradient(
            135deg,
            #2563eb,
            #1d4ed8
        );
}

.btn-success{
    border:none;
    background:
        linear-gradient(
            135deg,
            #16a34a,
            #15803d
        );
}

.btn-warning{
    border:none;
    color:#fff;
    background:
        linear-gradient(
            135deg,
            #f59e0b,
            #d97706
        );
}

.btn:hover{
    transform:translateY(-1px);
}

/* ==========================
   SUMMARY
========================== */

.sticky-summary{
    position:sticky;
    top:75px;
    height:fit-content;
}

.summary-card{
    border:none;
    border-radius:18px;
    overflow:hidden;
    background:#fff;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
}

.summary-header{
    background:linear-gradient(135deg,#16a34a,#15803d);
    padding:.85rem 1rem;
    color:#fff;
}

.summary-title{
    font-size:.95rem;
    font-weight:700;
    margin-bottom:0;
}

.summary-subtitle{
    font-size:.75rem;
    color:rgba(255,255,255,.85);
}

.summary-body{
    padding:.85rem 1rem;
}

.summary-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:.45rem 0;
    border-bottom:1px dashed #e2e8f0;
}

.summary-item:last-child{
    border-bottom:none;
}

.summary-label{
    display:flex;
    align-items:center;
    gap:.45rem;
    color:#475569;
    font-size:.84rem;
    font-weight:500;
}

.summary-label i{
    width:22px;
    height:22px;
    border-radius:7px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:.7rem;
}

.summary-value{
    font-size:.84rem;
    font-weight:700;
    color:#1e293b;
    white-space:nowrap;
}

.summary-total{
    margin-top:.75rem;
    background:#f0fdf4;
    border:1px dashed #22c55e;
    border-radius:14px;
    padding:.8rem;
}

.summary-total-title{
    color:#15803d;
    font-size:.82rem;
    font-weight:700;
}

.summary-total small{
    font-size:.7rem;
    color:#64748b;
}

.summary-total .amount{
    font-size:1.2rem;
    font-weight:800;
    color:#16a34a;
}

.summary-action .btn{
    width:100%;
    margin-bottom:.5rem;
}

.summary-card{
    width:100%;
    max-width:100%;
}

.icon-blue{
    background:#dbeafe;
    color:#2563eb;
}

.icon-green{
    background:#dcfce7;
    color:#16a34a;
}

.icon-purple{
    background:#f3e8ff;
    color:#9333ea;
}

.icon-orange{
    background:#ffedd5;
    color:#ea580c;
}

/* ==========================
   EMPTY STATE
========================== */

.empty-summary{
    padding:2rem 1rem;
}

.empty-summary i{
    font-size:2.5rem !important;
}

.empty-summary h6{
    font-weight:700;
    color:#1e293b;
}

.empty-summary p{
    color:#64748b;
    font-size:.82rem;
}

.modern-field{
    background:#fff;
    border:1px solid #e2e8f0;
    border-radius:16px;
    padding:1rem;
}

.field-label{
    font-size:.72rem;
    font-weight:700;
    color:#64748b;
    text-transform:uppercase;
    letter-spacing:.7px;
    margin-bottom:.45rem;
}

.field-value{
    font-size:1rem;
    font-weight:700;
    color:#0f172a;
    line-height:1.4;
}

/* ==========================
   MOBILE
========================== */

@media(max-width:992px){

    .sticky-summary{
        position:relative;
        top:0;
    }

    .summary-card{
        margin-top:10px;
    }

    .accordion-body{
        padding:1rem;
    }

    .info-box{
        padding:.9rem;
    }
}
</style>

@php
    $hasValue = function ($v) {
        return !($v === null || $v === '' || $v === 0 || $v === '0');
    };

    $money = function ($v) use ($hasValue) {
        return $hasValue($v) ? 'Rp ' . number_format((float) $v, 0, ',', '.') : '-';
    };

    $num = function ($v, $dec = 0) use ($hasValue) {
        return $hasValue($v) ? number_format((float) $v, $dec, ',', '.') : '-';
    };

    $text = function ($v) use ($hasValue) {
        return $hasValue($v) ? $v : '-';
    };

    $dateText = function ($v) use ($hasValue) {
        if (!$hasValue($v)) return '-';
        try {
            return \Carbon\Carbon::parse($v)->format('d-m-Y');
        } catch (\Throwable $e) {
            return '-';
        }
    };

    $boolText = function ($v) {
        return !empty($v) ? 'Ya' : 'Tidak';
    };

    $perluasanDetail = is_array($jpAstorQuotation->perluasan_detail) ? $jpAstorQuotation->perluasan_detail : [];
    $q = $jpAstorQuotation->toArray();
    $rateUsed = $q['rate_input_used'] ?? $q['rate_akhir'] ?? null;
@endphp

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>Detail Premi JP-ASTOR
            </h3>
            <p class="subtitle mb-0">Ringkasan data nasabah, kendaraan, pertanggungan, perluasan, dan hasil perhitungan.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('jp-astor.kelola-premi.edit', $jpAstorQuotation) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i> Edit
            </a>
            <a href="{{ route('jp-astor.kelola-premi.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    @if(session('store_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('store_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="accordion" id="jpAstorAccordionShow">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button">
                            <i class="bi bi-person-vcard me-2"></i>Data Tertanggung
                        </button>
                    </h2>
                    <div class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row g-3">
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Nama Tertanggung</div><div class="field-value">{{ $text($jpAstorQuotation->nama_tertanggung) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Nama pada STNK</div><div class="field-value">{{ $text($jpAstorQuotation->nama_stnk) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Alamat Tertanggung</div><div class="field-value">{{ $text($jpAstorQuotation->alamat_tertanggung) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Alamat pada STNK</div><div class="field-value">{{ $text($jpAstorQuotation->alamat_stnk) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Nomor KTP</div><div class="field-value">{{ $text($jpAstorQuotation->no_ktp) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Nomor SIM</div><div class="field-value">{{ $text($jpAstorQuotation->no_sim) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Nomor Telepon/HP</div><div class="field-value">{{ $text($jpAstorQuotation->no_hp) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">E-mail</div><div class="field-value">{{ $text($jpAstorQuotation->email) }}</div></div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button">
                            <i class="bi bi-car-front me-2"></i>Data Kendaraan / Objek Pertanggungan
                        </button>
                    </h2>
                    <div class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row g-3">
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Jenis Kendaraan</div><div class="field-value">{{ $text($jpAstorQuotation->jenis_kendaraan) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Merek dan Tipe</div><div class="field-value">{{ $text($jpAstorQuotation->merek_tipe) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Nomor Polisi</div><div class="field-value">{{ $text($jpAstorQuotation->no_polisi) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Tahun Pembuatan</div><div class="field-value">{{ $text($jpAstorQuotation->tahun_pembuatan) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Nomor Rangka</div><div class="field-value">{{ $text($jpAstorQuotation->no_rangka) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Nomor Mesin</div><div class="field-value">{{ $text($jpAstorQuotation->no_mesin) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Jumlah Tempat Duduk</div><div class="field-value">{{ $text($jpAstorQuotation->jumlah_tempat_duduk) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Daya Angkut</div><div class="field-value">{{ $hasValue($jpAstorQuotation->daya_angkut) ? $num($jpAstorQuotation->daya_angkut, 2) : '-' }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Usia Kendaraan</div><div class="field-value">{{ $hasValue($jpAstorQuotation->usia_kendaraan) ? $jpAstorQuotation->usia_kendaraan . ' tahun' : '-' }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Usia Pengemudi</div><div class="field-value">{{ $hasValue($jpAstorQuotation->usia_pengemudi) ? $jpAstorQuotation->usia_pengemudi . ' tahun' : '-' }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Penggunaan Kendaraan</div><div class="field-value">{{ $text($jpAstorQuotation->penggunaan_kendaraan) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Kondisi Kendaraan</div><div class="field-value">{{ $text($jpAstorQuotation->kondisi_kendaraan) }}</div></div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button">
                            <i class="bi bi-clipboard-data me-2"></i>Data Perhitungan
                        </button>
                    </h2>
                    <div class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row g-3">
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Jenis Pertanggungan</div><div class="field-value">{{ $text(strtoupper($jpAstorQuotation->jenis_pertanggungan)) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Wilayah</div><div class="field-value">{{ $hasValue($jpAstorQuotation->wilayah) ? 'Wilayah ' . $jpAstorQuotation->wilayah : '-' }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Uang Pertanggungan</div><div class="field-value">{{ $money($jpAstorQuotation->uang_pertanggungan) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Periode Pertanggungan</div><div class="field-value">{{ $hasValue($jpAstorQuotation->periode_pertanggungan) ? $jpAstorQuotation->periode_pertanggungan . ' bulan' : '-' }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Tanggal Mulai</div><div class="field-value">{{ $dateText($jpAstorQuotation->tanggal_mulai) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Tanggal Selesai</div><div class="field-value">{{ $dateText($jpAstorQuotation->tanggal_selesai) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">MOU</div><div class="field-value">{{ $boolText($jpAstorQuotation->mou) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Riwayat Klaim</div><div class="field-value">{{ $hasValue($jpAstorQuotation->riwayat_klaim) ? ucfirst($jpAstorQuotation->riwayat_klaim) : '-' }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Rate Digunakan</div><div class="field-value">{{ $hasValue($rateUsed) ? number_format((float) $rateUsed, 6, ',', '.') : '-' }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Diskon</div><div class="field-value">{{ $hasValue($jpAstorQuotation->diskon_persen) ? number_format((float) $jpAstorQuotation->diskon_persen, 2, ',', '.') . '%' : '-' }}</div></div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button">
                            <i class="bi bi-plus-circle me-2"></i>Perluasan Jaminan
                        </button>
                    </h2>
                    <div class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row g-3">
                                @php
                                $formatPerluasan = function ($text) {

                                    $mapping = [
                                        'angin_topan_badai_hujan_es_banjir_tanah_longsor'
                                            => 'Angin Topan, Badai, Hujan Es, Banjir, Tanah Longsor',
                                        'kecelakaan_diri_pengemudi'
                                            => 'Kecelakaan Diri Pengemudi',
                                        'kecelakaan_diri_penumpang'
                                            => 'Kecelakaan Diri Penumpang',
                                        'tanggung_jawab_hukum_pihak_ketiga'
                                            => 'Tanggung Jawab Hukum Pihak Ketiga',
                                        'kerusuhan_pemogokan_penghalangan_bekerja'
                                            => 'Kerusuhan, Pemogokan, Penghalangan Bekerja',
                                        'terorisme_sabotase'
                                            => 'Terorisme & Sabotase',
                                    ];

                                    if(isset($mapping[$text])) {
                                        return $mapping[$text];
                                    }

                                    return ucwords(str_replace('_', ' ', $text));
                                };
                                @endphp
                                @forelse($perluasanDetail as $item)
                                    @php
                                        $up = $item['uang_pertanggungan'] ?? 0;
                                        $rate = $item['rate'] ?? 0;
                                        $premi = $item['premi'] ?? 0;
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="perluasan-item">
                                            <div class="fw-semibold perluasan-title"> {{ $formatPerluasan($item['label'] ?? $item['jenis'] ?? '-') }} </div>
                                            @if($hasValue($up))
                                                <div class="small text-muted mb-1">UP: {{ $money($up) }}</div>
                                            @endif
                                            @if($hasValue($rate))
                                                <div class="small text-muted mb-1">Rate: {{ number_format((float) $rate, 6, ',', '.') }}%</div>
                                            @endif
                                            @if($hasValue($premi))
                                                <div class="small text-muted">Premi: {{ $money($premi) }}</div>
                                            @endif
                                            @if(!$hasValue($up) && !$hasValue($rate) && !$hasValue($premi))
                                                <div class="small text-muted">Tidak ada nilai perluasan.</div>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="info-box text-center">
                                            <div class="field-value">Tidak ada perluasan jaminan.</div>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button">
                            <i class="bi bi-list-check me-2"></i>Data Tambahan
                        </button>
                    </h2>
                    <div class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row g-3">
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Perlengkapan Tambahan</div><div class="field-value">{{ $text($jpAstorQuotation->perlengkapan_tambahan) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Harga Perlengkapan Tambahan</div><div class="field-value">{{ $money($jpAstorQuotation->harga_perlengkapan_tambahan) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Biaya Polis</div><div class="field-value">{{ $money($jpAstorQuotation->biaya_polis) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Biaya Klaim</div><div class="field-value">{{ $money($jpAstorQuotation->biaya_riwayat_klaim) }}</div></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sticky-summary">
                <div class="summary-card">
                    <div class="summary-header bg-success">
                        <div class="d-flex align-items-center">
                            <div class="summary-icon me-2">
                                <i class="bi bi-calculator"></i>
                            </div>
                            <div>
                                <h5 class="summary-title">Hasil Perhitungan</h5>
                                <small class="summary-subtitle">Ringkasan estimasi premi kendaraan</small>
                            </div>
                        </div>
                    </div>

                    @php
                        $q = $jpAstorQuotation->toArray();
                        $rateUsed = $q['rate_input_used'] ?? $q['rate_akhir'] ?? null;

                        $hasText = fn($v) => trim((string) $v) !== '';
                        $hasMoney = fn($v) => isset($v) && is_numeric($v) && (float) $v > 0;
                        $hasRate = fn($v) => isset($v) && is_numeric($v) && (float) $v > 0;
                    @endphp

                    <div class="summary-body">
                        @if(!empty($q))

                            @if($hasText($q['jenis_pertanggungan'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-shield-check icon-orange"></i>Jenis Pertanggungan</div>
                                    <div class="summary-value">
                                        {{ $q['jenis_pertanggungan'] === 'comprehensive' ? 'Comprehensive' : ($q['jenis_pertanggungan'] === 'tlo' ? 'TLO' : $q['jenis_pertanggungan']) }}
                                    </div>
                                </div>
                            @endif

                            @if($hasMoney($q['uang_pertanggungan'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-cash-stack icon-blue"></i>Uang Pertanggungan</div>
                                    <div class="summary-value">Rp {{ number_format((float) $q['uang_pertanggungan'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($hasMoney($q['harga_perlengkapan_tambahan'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-wallet2 icon-green"></i>Harga Perlengkapan Tambahan</div>
                                    <div class="summary-value">Rp {{ number_format((float) $q['harga_perlengkapan_tambahan'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($hasRate($rateUsed))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-percent icon-purple"></i>Rate digunakan</div>
                                    <div class="summary-value">{{ number_format((float) $rateUsed, 6, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($hasMoney($q['premi_pokok'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-receipt icon-orange"></i>Premi pokok</div>
                                    <div class="summary-value">Rp {{ number_format((float) $q['premi_pokok'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($hasMoney($q['premi_perluasan'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-shield-plus icon-blue"></i>Premi perluasan</div>
                                    <div class="summary-value">Rp {{ number_format((float) $q['premi_perluasan'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($hasMoney($q['loading'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-speedometer2 icon-green"></i>Loading</div>
                                    <div class="summary-value">Rp {{ number_format((float) $q['loading'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($hasMoney($q['diskon'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-tag icon-purple"></i>Diskon</div>
                                    <div class="summary-value">Rp {{ number_format((float) $q['diskon'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($hasMoney($q['biaya_riwayat_klaim'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-exclamation-circle icon-orange"></i>Riwayat klaim</div>
                                    <div class="summary-value">Rp {{ number_format((float) $q['biaya_riwayat_klaim'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($hasMoney($q['biaya_materai'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-file-earmark-text icon-blue"></i>Biaya materai</div>
                                    <div class="summary-value">Rp {{ number_format((float) $q['biaya_materai'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($hasMoney($q['biaya_polis'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-wallet2 icon-green"></i>Biaya polis</div>
                                    <div class="summary-value">Rp {{ number_format((float) $q['biaya_polis'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($hasMoney($q['premi_akhir'] ?? null))
                                <div class="summary-total">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="summary-total-title">
                                                <i class="bi bi-patch-check-fill me-1"></i>Total Premi
                                            </div>
                                            <small>Estimasi premi kendaraan</small>
                                        </div>
                                        <div class="amount">Rp {{ number_format((float) $q['premi_akhir'], 0, ',', '.') }}</div>
                                    </div>
                                </div>
                            @endif

                            @if(
                                !$hasText($q['jenis_pertanggungan'] ?? null) &&
                                !$hasMoney($q['uang_pertanggungan'] ?? null) &&
                                !$hasMoney($q['harga_perlengkapan_tambahan'] ?? null) &&
                                !$hasRate($rateUsed) &&
                                !$hasMoney($q['premi_pokok'] ?? null) &&
                                !$hasMoney($q['premi_perluasan'] ?? null) &&
                                !$hasMoney($q['loading'] ?? null) &&
                                !$hasMoney($q['diskon'] ?? null) &&
                                !$hasMoney($q['biaya_riwayat_klaim'] ?? null) &&
                                !$hasMoney($q['biaya_materai'] ?? null) &&
                                !$hasMoney($q['biaya_polis'] ?? null) &&
                                !$hasMoney($q['premi_akhir'] ?? null)
                            )
                                <div class="empty-summary">
                                    <i class="bi bi-calculator display-5 text-muted"></i>
                                    <h6 class="mt-3">Belum Ada Perhitungan</h6>
                                    <p class="mb-0">Hasil simulasi premi akan muncul di sini setelah proses hitung ulang dilakukan.</p>
                                </div>
                            @endif

                        @else
                            <div class="empty-summary">
                                <i class="bi bi-calculator display-5 text-muted"></i>
                                <h6 class="mt-3">Belum Ada Perhitungan</h6>
                                <p class="mb-0">Hasil simulasi premi akan muncul di sini setelah proses hitung ulang dilakukan.</p>
                            </div>
                        @endif
                    </div>

                    <div class="summary-body border-top">
                        <div class="summary-action">
                            <a href="{{ route('jp-astor.kelola-premi.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-gear me-2"></i>Kelola Premi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection