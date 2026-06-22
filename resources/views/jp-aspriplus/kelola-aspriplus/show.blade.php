@extends('layouts.app')

@section('title', 'Detail Premi JP-ASPRI Plus')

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

    $preview = $quotationPreview ?? [];
    $header = $preview['header'] ?? [];
    $items = collect($preview['items'] ?? []);
    $selectedBenefits = $header['selected_benefits'] ?? [];
    if (!is_array($selectedBenefits)) {
        $selectedBenefits = json_decode($selectedBenefits, true) ?: [];
    }
@endphp

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>Detail Premi JP-ASPRI Plus
            </h3>
            <p class="subtitle mb-0">Ringkasan data tertanggung, data perhitungan, detail benefit, dan hasil premi.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('jp-aspriplus.kelola-premi.edit', $jpAspriQuotation) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i> Edit
            </a>
            <a href="{{ route('jp-aspriplus.premi.index') }}" class="btn btn-outline-secondary">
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
            <div class="accordion" id="jpAspriAccordionShow">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button">
                            <i class="bi bi-person-vcard me-2"></i>Data Tertanggung
                        </button>
                    </h2>
                    <div class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row g-3">
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Nama Tertanggung</div><div class="field-value">{{ $text($jpAspriQuotation->nama_tertanggung) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">No. KTP</div><div class="field-value">{{ $text($jpAspriQuotation->no_ktp) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Jenis Kelamin</div><div class="field-value">{{ $jpAspriQuotation->jenis_kelamin === 'L' ? 'Laki-laki' : ($jpAspriQuotation->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Tempat Lahir</div><div class="field-value">{{ $text($jpAspriQuotation->tempat_lahir) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Tanggal Lahir</div><div class="field-value">{{ $dateText($jpAspriQuotation->tgl_lahir) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Usia Tertanggung</div><div class="field-value">{{ $hasValue($jpAspriQuotation->usia_tertanggung) ? $jpAspriQuotation->usia_tertanggung . ' tahun' : '-' }}</div></div></div>
                                <div class="col-md-12"><div class="info-box modern-field"><div class="field-label">Alamat</div><div class="field-value">{{ $text($jpAspriQuotation->alamat) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">No. HP</div><div class="field-value">{{ $text($jpAspriQuotation->no_hp) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Email</div><div class="field-value">{{ $text($jpAspriQuotation->email) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Jabatan/Posisi</div><div class="field-value">{{ $text($jpAspriQuotation->jabatan_posisi) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Kelas Risiko</div><div class="field-value">{{ $text($jpAspriQuotation->kelas_risiko) }}</div></div></div>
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
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Jenis Produk</div><div class="field-value">{{ strtoupper($jpAspriQuotation->jenis_produk ?? 'paket') }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Periode Pertanggungan</div><div class="field-value">{{ $hasValue($jpAspriQuotation->periode_pertanggungan) ? $jpAspriQuotation->periode_pertanggungan . ' bulan' : '-' }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Tanggal Mulai</div><div class="field-value">{{ $dateText($jpAspriQuotation->tanggal_mulai) }}</div></div></div>
                                <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Tanggal Selesai</div><div class="field-value">{{ $dateText($jpAspriQuotation->tanggal_selesai) }}</div></div></div>
                                @if($jpAspriQuotation->jenis_produk === 'paket')
                                    @php
                                        $paketGroupText = strtoupper(str_replace('_', ' ', $jpAspriQuotation->paket_group ?? '-'));
                                    @endphp
                                    <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Group Paket</div><div class="field-value">{{ $paketGroupText }}</div></div></div>
                                    <div class="col-md-6"><div class="info-box modern-field"><div class="field-label">Nama Paket</div><div class="field-value">{{ $text($jpAspriQuotation->paket_nama) }}</div></div></div>
                                @endif
                                @if(($jpAspriQuotation->jenis_produk ?? '') === 'custom')
                                    @php
                                        $selectedBenefits = $quotationPreview['header']['selected_benefits'] ?? [];
                                        if (!is_array($selectedBenefits)) {
                                            $selectedBenefits = json_decode($selectedBenefits, true) ?: [];
                                        }

                                        $customBenefitMap = [
                                            'A' => ['label' => 'Jaminan A (Meninggal Dunia Akibat Kecelakaan)', 'value' => $jpAspriQuotation->jaminan_a],
                                            'B' => ['label' => 'Jaminan B (Cacat Tetap Akibat Kecelakaan)', 'value' => $jpAspriQuotation->jaminan_b],
                                            'C' => ['label' => 'Jaminan C (Biaya Perawatan Akibat Kecelakaan)', 'value' => $jpAspriQuotation->jaminan_c],
                                            'D' => ['label' => 'Santunan Rawat Inap', 'value' => $jpAspriQuotation->rawat_inap],
                                            'E' => ['label' => 'Santunan Biaya Evakuasi', 'value' => $jpAspriQuotation->evakuasi],
                                        ];
                                    @endphp

                                    @foreach($customBenefitMap as $code => $benefit)
                                        @php
                                            $value = (float) ($benefit['value'] ?? 0);
                                        @endphp

                                        @if(in_array($code, $selectedBenefits, true) && $value > 0)
                                            <div class="col-md-6    ">
                                                <div class="info-box modern-field">
                                                    <div class="field-label">{{ $benefit['label'] }}</div>
                                                    <div class="field-value">{{ $money($value) }}</div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                @php
                    $benefitLabels = [
                        'A' => 'Jaminan A (Meninggal Dunia Akibat Kecelakaan)',
                        'B' => 'Jaminan B (Cacat Tetap Akibat Kecelakaan)',
                        'C' => 'Jaminan C (Biaya Perawatan Akibat Kecelakaan)',
                    ];

                    $get = function ($item, $key, $default = null) {
                        return data_get($item, $key, $default);
                    };

                    $selectedBenefits = $selectedBenefits ?? [];
                    if (!is_array($selectedBenefits)) {
                        $selectedBenefits = json_decode($selectedBenefits, true) ?: [];
                    }

                    $items = collect($items ?? []);
                @endphp

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button">
                            <i class="bi bi-shield-check me-2"></i>Detail Benefit
                        </button>
                    </h2>

                    <div class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="row g-3">
                                @if(($header['jenis_produk'] ?? 'paket') === 'paket')
                                    @forelse($items as $item)
                                        @php
                                            $sum = (float) $get($item, 'sum_insured', 0);
                                            $code = (string) $get($item, 'benefit_code', '');
                                            $rawName = trim((string) $get($item, 'benefit_name', '-'));
                                            $label = $benefitLabels[$code] ?? $rawName;
                                        @endphp

                                        @if($sum > 0)
                                            <div class="col-md-12">
                                                <div class="perluasan-item">
                                                    <div class="fw-semibold perluasan-title">{{ $label }}</div>
                                                    <div class="small text-muted">Uang Pertanggungan : {{ $money($sum) }}</div>
                                                </div>
                                            </div>
                                        @endif
                                    @empty
                                        <div class="col-12">
                                            <div class="info-box text-center">
                                                <div class="field-value">Tidak ada detail benefit.</div>
                                            </div>
                                        </div>
                                    @endforelse
                                @else
                                    @php
                                        $filteredItems = $items->filter(function ($item) use ($selectedBenefits, $get) {
                                            $code = (string) $get($item, 'benefit_code', '');
                                            return !$code || in_array($code, $selectedBenefits, true);
                                        })->values();
                                    @endphp

                                    @forelse($filteredItems as $item)
                                        @php
                                            $sum = (float) $get($item, 'sum_insured', 0);
                                            $rate = (float) $get($item, 'rate_per_mille', $get($item, 'rate', 0));
                                            $premium = (float) $get($item, 'premium', 0);
                                            $code = (string) $get($item, 'benefit_code', '');
                                            $rawName = trim((string) $get($item, 'benefit_name', '-'));
                                            $label = $benefitLabels[$code] ?? $rawName;
                                        @endphp

                                        @if($sum > 0)
                                            <div class="col-md-12">
                                                <div class="perluasan-item">
                                                    <div class="fw-semibold perluasan-title">{{ $label }}</div>
                                                    <div class="small text-muted mb-1">Uang Pertanggungan : {{ $money($sum) }}</div>
                                                    <!-- <div class="small text-muted mb-1">Rate: {{ $num($rate, 6) }}</div>
                                                    <div class="small text-muted mb-1">Rumus: {{ $money($sum) }} x {{ $num($rate, 6) }} / 1000</div> -->
                                                    <div class="small text-muted">Premi: {{ $money($premium) }}</div>
                                                </div>
                                            </div>
                                        @endif
                                    @empty
                                        <div class="col-12">
                                            <div class="info-box text-center">
                                                <div class="field-value">Tidak ada detail benefit.</div>
                                            </div>
                                        </div>
                                    @endforelse
                                @endif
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
                                <small class="summary-subtitle">Ringkasan estimasi premi JP-ASPRI Plus</small>
                            </div>
                        </div>
                    </div>

                    <div class="summary-body">
                        @if(!empty($quotationPreview) && is_array($quotationPreview))
                            @php
                                $header = $quotationPreview['header'] ?? [];
                                $items = $quotationPreview['items'] ?? [];
                                $type = $quotationPreview['type'] ?? ($header['jenis_produk'] ?? 'paket');
                            @endphp

                            @if(!empty($header['nama_tertanggung']))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-person icon-purple"></i>Nama Tertanggung</div>
                                    <div class="summary-value">{{ $header['nama_tertanggung'] }}</div>
                                </div>
                            @endif

                            @if(!empty($header['kelas_risiko']))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-shield-check icon-blue"></i>Kelas Risiko</div>
                                    <div class="summary-value">{{ $header['kelas_risiko'] }}</div>
                                </div>
                            @endif

                            @if(!empty($header['periode_pertanggungan']))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-calendar icon-purple"></i>Periode</div>
                                    <div class="summary-value">{{ $header['periode_pertanggungan'] }} bulan</div>
                                </div>
                            @endif

                            <div class="summary-item">
                                <div class="summary-label"><i class="bi bi-ui-checks-grid icon-blue"></i>Jenis Produk</div>
                                <div class="summary-value">{{ $type === 'paket' ? 'Paket' : 'Custom' }}</div>
                            </div>

                            @if($type === 'paket' && !empty($header['paket_nama']))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-box-seam icon-green"></i>Paket</div>
                                    <div class="summary-value">{{ $header['paket_nama'] }}</div>
                                </div>
                            @endif

                            @if($type === 'custom' && !empty($header['selected_benefits']))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-check2-square icon-orange"></i>Benefit Dipilih</div>
                                    <div class="summary-value">{{ count($header['selected_benefits']) }} item</div>
                                </div>
                            @endif

                            @if(($header['jenis_produk'] ?? 'paket') === 'paket')
                                @if(isset($header['premi_pokok']) && (float) $header['premi_pokok'] > 0)
                                    <div class="summary-item">
                                        <div class="summary-label">
                                            <i class="bi bi-receipt icon-orange"></i>Premi Pokok
                                        </div>
                                        <div class="summary-value">
                                            Rp {{ number_format((float) $header['premi_pokok'], 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endif
                            @else
                                @if(isset($header['premi_total_benefit']) && (float) $header['premi_total_benefit'] > 0)
                                    <div class="summary-item">
                                        <div class="summary-label">
                                            <i class="bi bi-cash-stack icon-green"></i>Premi Custom
                                        </div>
                                        <div class="summary-value">
                                            Rp {{ number_format((float) $header['premi_total_benefit'], 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if(isset($header['biaya_materai']) && $header['biaya_materai'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-file-earmark-text icon-purple"></i>Biaya Materai</div>
                                    <div class="summary-value">Rp {{ number_format($header['biaya_materai'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($header['premi_akhir']) && $header['premi_akhir'] > 0)
                                <div class="summary-total">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="summary-total-title">
                                                <i class="bi bi-patch-check-fill me-1"></i>
                                                Total Premi
                                            </div>
                                            <small>Estimasi premi JP-ASPRI Plus</small>
                                        </div>
                                        <div class="amount">
                                            Rp {{ number_format($header['premi_akhir'], 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="empty-summary text-center py-4">
                                <i class="bi bi-calculator display-5 text-muted"></i>
                                <h6 class="mt-3">Belum Ada Perhitungan</h6>
                                <p class="text-muted mb-0">Hasil simulasi premi akan muncul di sini setelah proses perhitungan dilakukan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection