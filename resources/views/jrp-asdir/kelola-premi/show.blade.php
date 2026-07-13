@extends('layouts.app')

@section('title', 'Detail Premi JRP-ASDIR')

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

    .page-title{
        font-weight:800;
        color:var(--text);
        letter-spacing:-0.5px;
    }

    .subtitle{
        color:var(--muted);
        font-size:.92rem;
    }

    .accordion-item{
        border:none;
        border-radius:22px !important;
        overflow:hidden;
        margin-bottom:18px;
        background:#fff;
        box-shadow:0 10px 30px rgba(15,23,42,.06), 0 2px 8px rgba(15,23,42,.04);
    }

    .accordion-button{
        background:#fff;
        color:var(--text);
        font-weight:700;
        font-size:.96rem;
        padding:1rem 1.25rem;
    }

    .accordion-button i{ font-size:1rem; }

    .accordion-button:not(.collapsed){
        color:#fff;
        background:linear-gradient(135deg,#2563eb,#1d4ed8);
    }

    .accordion-button::after{ transform:scale(.85); }

    .accordion-button:focus{ box-shadow:none; }

    .accordion-body{
        background:#fff;
        padding:1.4rem;
    }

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

    .perluasan-title{
        font-size:.95rem;
        font-weight:700;
        color:#1e293b;
        line-height:1.5;
        overflow:hidden;
        text-overflow:ellipsis;
        word-break:break-word;
    }

    .btn{
        border-radius:14px;
        font-weight:600;
        padding:.7rem 1rem;
    }

    .btn-warning{
        border:none;
        color:#fff;
        background:linear-gradient(135deg,#f59e0b,#d97706);
    }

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
        width:100%;
        max-width:100%;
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

    .summary-body{ padding:.85rem 1rem; }

    .summary-item{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:.45rem 0;
        border-bottom:1px dashed #e2e8f0;
    }

    .summary-item:last-child{ border-bottom:none; }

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

    .icon-blue{ background:#dbeafe; color:#2563eb; }
    .icon-green{ background:#dcfce7; color:#16a34a; }
    .icon-purple{ background:#f3e8ff; color:#9333ea; }
    .icon-orange{ background:#ffedd5; color:#ea580c; }

    .empty-summary{
        padding:2rem 1rem;
    }

    .empty-summary i{ font-size:2.5rem !important; }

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

    @media(max-width:992px){
        .sticky-summary{ position:relative; top:0; }
        .summary-card{ margin-top:10px; }
        .accordion-body{ padding:1rem; }
        .info-box{ padding:.9rem; }
    }
</style>

@php
    $quotation = $quotation ?? $jrpAsdirQuotation ?? null;

    $hasValue = fn($v) => !($v === null || $v === '' || $v === 0 || $v === '0');

    $money = fn($v) => $hasValue($v) ? 'Rp ' . number_format((float) $v, 0, ',', '.') : '-';
    $num = fn($v, $dec = 0) => $hasValue($v) ? number_format((float) $v, $dec, ',', '.') : '-';
    $text = fn($v) => $hasValue($v) ? $v : '-';

    $dateText = function ($v) use ($hasValue) {
        if (!$hasValue($v)) return '-';
        try {
            return \Carbon\Carbon::parse($v)->format('d-m-Y');
        } catch (\Throwable $e) {
            return '-';
        }
    };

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

    $paketKey = $quotation->paket ?? null;
    $paketNama = $packageLabels[$paketKey] ?? '-';
    $premiPaket = (float) ($quotation->premi_paket ?? 0);
    $jumlahTertanggung = (int) ($quotation->jumlah_tertanggung ?? 0);
    $premiTotal = (float) ($quotation->premi_total ?? 0);
    $period = $quotation->periode_pertanggungan ?? null;
    $tanggalMulai = $quotation->tanggal_mulai ?? null;
    $tanggalSelesai = $quotation->tanggal_selesai ?? null;
    $selectedBenefits = $benefitsMap[$paketKey] ?? [];
@endphp

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>Detail Premi JRP-ASDIR
            </h3>
            <p class="subtitle mb-0">Ringkasan data instansi, data perhitungan, detail benefit, dan hasil premi.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('jrp-asdir.premi.edit', $quotation->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i> Edit
            </a>
            <a href="{{ route('jrp-asdir.premi.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="accordion" id="jrpAsdirAccordionShow">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button">
                            <i class="bi bi-building me-2"></i>Data Instansi & PIC
                        </button>
                    </h2>
                    <div class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Nama Instansi</div>
                                        <div class="field-value">{{ $text($quotation->nama_instansi) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Jenjang</div>
                                        <div class="field-value">{{ $jenjangLabels[$quotation->jenjang ?? ''] ?? '-' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Alamat Instansi</div>
                                        <div class="field-value">{{ $text($quotation->alamat_instansi) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">No. Telp Instansi</div>
                                        <div class="field-value">{{ $text($quotation->no_telp_instansi) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Nama PIC</div>
                                        <div class="field-value">{{ $text($quotation->nama_pic) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Jabatan PIC</div>
                                        <div class="field-value">{{ $text($quotation->jabatan_pic) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">No. Telp PIC</div>
                                        <div class="field-value">{{ $text($quotation->no_telp_pic) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Email PIC</div>
                                        <div class="field-value">{{ $text($quotation->email_pic) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Alamat PIC</div>
                                        <div class="field-value">{{ $text($quotation->alamat_pic) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Keterangan</div>
                                        <div class="field-value">{{ $text($quotation->keterangan) }}</div>
                                    </div>
                                </div>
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
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Quotation No</div>
                                        <div class="field-value">{{ $text($quotation->quotation_no) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Paket</div>
                                        <div class="field-value">{{ $paketNama }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Periode Pertanggungan</div>
                                        <div class="field-value">{{ $hasValue($period) ? $period . ' bulan' : '-' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Tanggal Mulai</div>
                                        <div class="field-value">{{ $dateText($tanggalMulai) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Tanggal Selesai</div>
                                        <div class="field-value">{{ $dateText($tanggalSelesai) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Jumlah Tertanggung</div>
                                        <div class="field-value">{{ $hasValue($jumlahTertanggung) ? number_format($jumlahTertanggung, 0, ',', '.') : '-' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Premi Paket</div>
                                        <div class="field-value">{{ $money($premiPaket) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box modern-field">
                                        <div class="field-label">Premi Total</div>
                                        <div class="field-value">{{ $money($premiTotal) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button">
                            <i class="bi bi-shield-check me-2"></i>Detail Benefit
                        </button>
                    </h2>
                    <div class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row g-3">
                                @forelse($selectedBenefits as $benefit)
                                    <div class="col-md-12">
                                        <div class="perluasan-item">
                                            <div class="fw-semibold perluasan-title">{{ $benefit }}</div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="info-box text-center">
                                            <div class="field-value">Tidak ada detail benefit.</div>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sticky-summary">
                <div class="summary-card">
                    <div class="summary-header">
                        <div class="d-flex align-items-center">
                            <div class="summary-icon me-2">
                                <i class="bi bi-calculator"></i>
                            </div>
                            <div>
                                <h5 class="summary-title">Hasil Perhitungan</h5>
                                <small class="summary-subtitle">Ringkasan premi JRP-ASDIR</small>
                            </div>
                        </div>
                    </div>

                    <div class="summary-body">
                        <div class="summary-item">
                            <div class="summary-label"><i class="bi bi-building icon-orange"></i>Nama Instansi</div>
                            <div class="summary-value">{{ $text($quotation->nama_instansi) }}</div>
                        </div>

                        <div class="summary-item">
                            <div class="summary-label"><i class="bi bi-briefcase icon-green"></i>Jenjang</div>
                            <div class="summary-value">{{ $jenjangLabels[$quotation->jenjang ?? ''] ?? '-' }}</div>
                        </div>

                        <div class="summary-item">
                            <div class="summary-label"><i class="bi bi-person-badge icon-blue"></i>PIC</div>
                            <div class="summary-value">{{ $text($quotation->nama_pic) }}</div>
                        </div>

                        <div class="summary-item">
                            <div class="summary-label"><i class="bi bi-tags icon-purple"></i>Paket</div>
                            <div class="summary-value">{{ $paketNama }}</div>
                        </div>

                        <div class="summary-item">
                            <div class="summary-label"><i class="bi bi-cash-coin icon-orange"></i>Premi Paket</div>
                            <div class="summary-value">{{ $money($premiPaket) }}</div>
                        </div>

                        <div class="summary-item">
                            <div class="summary-label"><i class="bi bi-people icon-green"></i>Jumlah Tertanggung</div>
                            <div class="summary-value">{{ $hasValue($jumlahTertanggung) ? number_format($jumlahTertanggung, 0, ',', '.') : '-' }}</div>
                        </div>

                        <div class="summary-total">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="summary-total-title">
                                        <i class="bi bi-patch-check-fill me-1"></i>Total Premi
                                    </div>
                                    <small>Estimasi premi JRP-ASDIR</small>
                                </div>
                                <div class="amount">{{ $money($premiTotal) }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="summary-action p-3 pt-0">
                        <a href="{{ route('jrp-asdir.premi.edit', $quotation->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>
                        <a href="{{ route('jrp-asdir.premi.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection