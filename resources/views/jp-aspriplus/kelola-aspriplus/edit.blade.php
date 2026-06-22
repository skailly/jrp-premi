@extends('layouts.app')

@section('content')
@php
    $quotationPreview = $quotationPreview ?? [];
    $header = $quotationPreview['header'] ?? [];
    $items = $quotationPreview['items'] ?? [];
    $type = old('jenis_produk', $header['jenis_produk'] ?? $jpAspriQuotation->jenis_produk ?? 'paket');

    $classLabels = [
        'I' => 'Kelas I - pekerjaan kantor, administrasi, dokter, pengacara, dosen, guru, notaris, dan sejenisnya',
        'II' => 'Kelas II - pekerjaan kantor atau sering dinas luar, tenaga fisik ringan, sales, peneliti, insinyur non-lapangan, dan sejenisnya',
        'III' => 'Kelas III - pekerjaan lapangan/manual, buruh, sopir, montir, masinis, awak kapal, pegawai gudang, dan sejenisnya',
        'IV' => 'Kelas IV - pekerjaan kasar/berbahaya, logger, tambang, penyelam, pilot, bahan peledak, dan sejenisnya',
    ];

    $periodOptions = [
        1 => '1 bulan',
        2 => '2 bulan',
        3 => '3 bulan',
        4 => '4 bulan',
        6 => '6 bulan',
        9 => '9 bulan',
        12 => '12 bulan',
    ];

    $packageData = [
        'exclusive_plus' => [
            ['key' => 'silver', 'label' => 'JP-ASPRI SILVER', 'benefits' => ['A' => 25000000, 'B' => 25000000, 'C' => 2500000, 'D' => 500000, 'E' => 2500000]],
            ['key' => 'gold', 'label' => 'JP-ASPRI GOLD', 'benefits' => ['A' => 50000000, 'B' => 50000000, 'C' => 5000000, 'D' => 1000000, 'E' => 5000000]],
            ['key' => 'platinum', 'label' => 'JP-ASPRI PLATINUM', 'benefits' => ['A' => 100000000, 'B' => 100000000, 'C' => 10000000, 'D' => 2000000, 'E' => 10000000]],
        ],
        'executive_plus' => [
            ['key' => 'superplatinum', 'label' => 'JP-ASPRI SUPER PLATINUM', 'benefits' => ['A' => 250000000, 'B' => 250000000, 'C' => 25000000, 'D' => 5000000, 'E' => 25000000]],
            ['key' => 'megaplatinum', 'label' => 'JP-ASPRI MEGA PLATINUM', 'benefits' => ['A' => 500000000, 'B' => 500000000, 'C' => 50000000, 'D' => 5000000, 'E' => 50000000]],
            ['key' => 'topplatinum', 'label' => 'JP-ASPRI TOP PLATINUM', 'benefits' => ['A' => 1000000000, 'B' => 1000000000, 'C' => 100000000, 'D' => 5000000, 'E' => 50000000]],
        ],
    ];

    $oldBenefits = old('selected_benefits', $header['selected_benefits'] ?? $jpAspriQuotation->selected_benefits ?? []);
    if (is_string($oldBenefits)) {
        $oldBenefits = json_decode($oldBenefits, true) ?: [];
    }
    $oldBenefits = is_array($oldBenefits) ? $oldBenefits : [];

    $v = fn ($key, $default = null) => old($key, $header[$key] ?? $jpAspriQuotation->{$key} ?? $default);

    $currentPackageGroup = old('paket_group', $header['paket_group'] ?? $jpAspriQuotation->paket_group ?? '');
    $currentPackageKey = old('paket_key', $header['paket_key'] ?? $jpAspriQuotation->paket_key ?? '');
    $currentJenisProduk = old('jenis_produk', $header['jenis_produk'] ?? $jpAspriQuotation->jenis_produk ?? 'paket');
@endphp

<style>
    body { background:#f4f7fb; }
    .page-title { font-weight:700; color:#1e293b; }
    .subtitle { color:#64748b; font-size:.95rem; }
    .badge-soft {
        background:#dbeafe; color:#1d4ed8; padding:.4rem .7rem; border-radius:999px;
        font-size:.8rem; font-weight:600;
    }
    .accordion-item {
        border:none; border-radius:18px !important; overflow:hidden; margin-bottom:1rem;
        box-shadow:0 4px 14px rgba(0,0,0,.05);
    }
    .accordion-button {
        font-weight:600; padding:1rem 1.2rem; background:#fff; color:#1e293b;
    }
    .accordion-button:not(.collapsed) {
        background:linear-gradient(135deg,#2563eb,#1d4ed8); color:#fff;
    }
    .accordion-button:focus { box-shadow:none; }
    .accordion-body { background:#fff; padding:1.5rem; }
    .form-label { font-weight:600; color:#334155; margin-bottom:.4rem; }
    .compact-label { font-size:.92rem; }
    .form-control,.form-select {
        border-radius:12px; border:1px solid #dbe2ea; padding:.58rem .85rem; transition:.2s ease;
    }
    .form-control:focus,.form-select:focus {
        border-color:#2563eb; box-shadow:0 0 0 4px rgba(37,99,235,.15);
    }
    textarea.form-control { min-height:70px; }
    .btn { border-radius:12px; padding:.75rem 1rem; font-weight:600; }
    .btn-primary { background:linear-gradient(135deg,#2563eb,#1d4ed8); border:none; }
    .btn-success { background:linear-gradient(135deg,#16a34a,#15803d); border:none; }
    .btn-outline-secondary { border:1px solid #cbd5e1; }
    .sticky-summary { position:sticky; top:75px; height:fit-content; }
    .summary-card {
        border:none; border-radius:18px; overflow:hidden; box-shadow:0 6px 18px rgba(0,0,0,0.08); background:#fff;
    }
    .summary-header { background:linear-gradient(135deg,#16a34a,#15803d); padding:.75rem .9rem; }
    .summary-title { font-size:.95rem; font-weight:700; margin-bottom:0; color:#fff; line-height:1.1; }
    .summary-subtitle { color:rgba(255,255,255,.85); font-size:.72rem; line-height:1.1; margin-top:1px; }
    .summary-icon {
        width:36px; height:36px; border-radius:10px; background:rgba(255,255,255,.18);
        display:flex; align-items:center; justify-content:center; margin-right:8px; flex-shrink:0;
    }
    .summary-icon i { font-size:.95rem; color:#fff; }
    .summary-body { padding:.75rem .85rem .85rem; padding-bottom:0; }
    .summary-item {
        display:flex; justify-content:space-between; align-items:center; gap:.55rem;
        padding:.35rem 0; border-bottom:1px dashed #e2e8f0;
    }
    .summary-item:last-child { border-bottom:none; }
    .summary-label {
        font-size:.79rem; color:#475569; display:flex; align-items:center; gap:.45rem; line-height:1.2; font-weight:500;
    }
    .summary-label i {
        width:23px; height:23px; border-radius:8px; display:flex; align-items:center; justify-content:center;
        font-size:.72rem; flex-shrink:0;
    }
    .summary-value { font-size:.82rem; font-weight:700; line-height:1.2; color:#1e293b; white-space:nowrap; }
    .icon-blue { background:#dbeafe; color:#2563eb; }
    .icon-green { background:#dcfce7; color:#16a34a; }
    .icon-purple { background:#f3e8ff; color:#9333ea; }
    .icon-orange { background:#ffedd5; color:#ea580c; }
    .summary-total {
        margin-top:.7rem; margin-bottom:.55rem; background:linear-gradient(135deg,#f0fdf4,#dcfce7);
        border:1.2px dashed #22c55e; border-radius:14px; padding:.8rem .9rem;
    }
    .summary-total-title { font-size:.82rem; font-weight:700; margin-bottom:1px; color:#15803d; }
    .summary-total small { font-size:.68rem; line-height:1.1; color:#64748b; }
    .summary-total .amount { font-size:1.08rem; font-weight:800; color:#16a34a; line-height:1; }
    .summary-action { margin-top:.2rem; padding:.85rem; border-top:1px solid #e2e8f0; }
    .summary-action .btn {
        border-radius:10px; padding:.48rem .75rem; font-size:.8rem; font-weight:600; width:100%;
    }
    .summary-action .btn:not(:last-child) { margin-bottom:.45rem; }
    .empty-summary { text-align:center; padding:1.3rem .8rem; }
    .empty-summary i { font-size:2rem !important; }
    .empty-summary h6 { font-size:.9rem; margin-top:.6rem !important; color:#334155; }
    .empty-summary p { font-size:.78rem; line-height:1.35; }
    .section-title { font-weight:700; color:#1e293b; margin-bottom:1rem; }
    .package-card {
        border:1px solid #dbeafe; background:#eff6ff; border-radius:14px; padding:14px; margin-bottom:12px;
    }
    .preview-card {
        border:1px solid #e2e8f0; border-radius:14px; padding:14px; background:#f8fafc; margin-bottom:12px;
    }
    .pill {
        display:inline-block; padding:4px 10px; border-radius:999px; background:#e0f2fe; color:#0369a1;
        font-size:.85rem; font-weight:600;
    }
    .warning {
        background:#fff7ed; border:1px solid #fed7aa; color:#9a3412; border-radius:12px; padding:12px 14px;
    }
    .benefit-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .benefit-box {
        border:1px solid #e5e7eb; border-radius:12px; padding:12px; background:#f8fafc;
    }
    .d-flex-row { display: flex; }
    .d-none-row { display: none; }
    .benefit-box-full { grid-column: 1 / -1; }
    @media (max-width: 992px) {
        .sticky-summary { position:relative; top:0; }
    }
</style>

<div class="container py-4">
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="page-title mb-1">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Edit Simulasi JP-ASPRI Plus
                </h2>
                <p class="subtitle mb-0">
                    Perhitungan premi asuransi yang sudah tersimpan, dengan tampilan sama seperti halaman simulasi.
                </p>
            </div>
            <div>
                <span class="badge-soft">
                    <i class="bi bi-shield-check me-1"></i> Insurance Premium Calculator
                </span>
            </div>
        </div>
    </div>

    @if (session('calc_success'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('calc_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('store_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('store_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Mohon cek kembali input form yang masih belum valid.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <form id="calcForm" action="{{ route('jp-aspriplus.calculate') }}" method="POST">
                @csrf

                <input type="hidden" name="saved_paket_group" id="saved_paket_group" value="{{ old('saved_paket_group', $currentPackageGroup) }}">
                <input type="hidden" name="saved_paket_key" id="saved_paket_key" value="{{ old('saved_paket_key', $currentPackageKey) }}">

                <div class="accordion" id="jpAspriAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingData">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseData" aria-expanded="true" aria-controls="collapseData">
                                <i class="bi bi-person-vcard me-2"></i>Data Tertanggung
                            </button>
                        </h2>
                        <div id="collapseData" class="accordion-collapse collapse show" aria-labelledby="headingData" data-bs-parent="#jpAspriAccordion">
                            <div class="accordion-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-person me-1"></i>Nama Tertanggung</label>
                                        <input type="text" name="nama_tertanggung" class="form-control @error('nama_tertanggung') is-invalid @enderror" value="{{ old('nama_tertanggung', $header['nama_tertanggung'] ?? $jpAspriQuotation->nama_tertanggung) }}">
                                        @error('nama_tertanggung')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-credit-card me-1"></i>No. KTP</label>
                                        <input type="text" name="no_ktp" class="form-control @error('no_ktp') is-invalid @enderror" value="{{ old('no_ktp', $header['no_ktp'] ?? $jpAspriQuotation->no_ktp) }}">
                                        @error('no_ktp')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-gender-ambiguous me-1"></i>Jenis Kelamin</label>
                                        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                            <option value="">-- Pilih --</option>
                                            <option value="L" @selected(old('jenis_kelamin', $header['jenis_kelamin'] ?? $jpAspriQuotation->jenis_kelamin) === 'L')>Laki-laki</option>
                                            <option value="P" @selected(old('jenis_kelamin', $header['jenis_kelamin'] ?? $jpAspriQuotation->jenis_kelamin) === 'P')>Perempuan</option>
                                        </select>
                                        @error('jenis_kelamin')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-geo-alt me-1"></i>Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror" value="{{ old('tempat_lahir', $header['tempat_lahir'] ?? $jpAspriQuotation->tempat_lahir) }}">
                                        @error('tempat_lahir')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-calendar-event me-1"></i>Tanggal Lahir</label>
                                        <input type="date" id="tgl_lahir" name="tgl_lahir" class="form-control @error('tgl_lahir') is-invalid @enderror" value="{{ old('tgl_lahir', isset($header['tgl_lahir']) ? $header['tgl_lahir'] : optional($jpAspriQuotation->tgl_lahir)->format('Y-m-d')) }}">
                                        @error('tgl_lahir')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-person-badge me-1"></i>Umur</label>
                                        <input type="text" id="usia" class="form-control" readonly value="{{ old('usia_tertanggung', $header['usia_tertanggung'] ?? $jpAspriQuotation->usia_tertanggung) }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-geo me-1"></i>Alamat</label>
                                        <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $header['alamat'] ?? $jpAspriQuotation->alamat) }}</textarea>
                                        @error('alamat')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-shield-check me-1"></i>Kelas Risiko</label>
                                        <select name="kelas_risiko" id="kelas_risiko" class="form-select @error('kelas_risiko') is-invalid @enderror">
                                            <option value="">-- Pilih --</option>
                                            @foreach ($classLabels as $key => $label)
                                                <option value="{{ $key }}" @selected(old('kelas_risiko', $header['kelas_risiko'] ?? $jpAspriQuotation->kelas_risiko) === $key)>{{ $key }} - {{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <div class="text-muted mt-1 small" id="kelas_desc"></div>
                                        @error('kelas_risiko')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-briefcase me-1"></i>Jabatan</label>
                                        <input type="text" name="jabatan_posisi" class="form-control @error('jabatan_posisi') is-invalid @enderror" value="{{ old('jabatan_posisi', $header['jabatan_posisi'] ?? $jpAspriQuotation->jabatan_posisi) }}">
                                        @error('jabatan_posisi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-calendar-range me-1"></i>Periode Pertanggungan</label>
                                        <select name="periode_pertanggungan" id="periode_pertanggungan" class="form-select @error('periode_pertanggungan') is-invalid @enderror">
                                            @foreach ($periodOptions as $months => $label)
                                                <option value="{{ $months }}" @selected((string)old('periode_pertanggungan', $header['periode_pertanggungan'] ?? $jpAspriQuotation->periode_pertanggungan) === (string)$months)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('periode_pertanggungan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-calendar-plus me-1"></i>Tanggal Mulai</label>
                                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai', isset($header['tanggal_mulai']) ? $header['tanggal_mulai'] : optional($jpAspriQuotation->tanggal_mulai)->format('Y-m-d')) }}">
                                        @error('tanggal_mulai')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-calendar-check me-1"></i>Tanggal Selesai</label>
                                        <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control" readonly value="{{ old('tanggal_selesai', isset($header['tanggal_selesai']) ? $header['tanggal_selesai'] : optional($jpAspriQuotation->tanggal_selesai)->format('Y-m-d')) }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-telephone me-1"></i>No. HP</label>
                                        <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $header['no_hp'] ?? $jpAspriQuotation->no_hp) }}">
                                        @error('no_hp')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-envelope me-1"></i>Email</label>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $header['email'] ?? $jpAspriQuotation->email) }}">
                                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingProduk">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseProduk" aria-expanded="false" aria-controls="collapseProduk">
                                <i class="bi bi-ui-checks-grid me-2"></i>Pilih Jenis Perhitungan
                            </button>
                        </h2>
                        <div id="collapseProduk" class="accordion-collapse collapse" aria-labelledby="headingProduk" data-bs-parent="#jpAspriAccordion">
                            <div class="accordion-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label compact-label"><i class="bi bi-diagram-3 me-1"></i>Jenis Perhitungan</label>
                                        <select id="jenis_produk" name="jenis_produk" class="form-select @error('jenis_produk') is-invalid @enderror">
                                            <option value="paket" @selected($currentJenisProduk === 'paket')>Paket</option>
                                            <option value="custom" @selected($currentJenisProduk === 'custom')>Custom</option>
                                        </select>
                                        @error('jenis_produk')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div id="paket-section" class="mt-3 {{ $currentJenisProduk === 'paket' ? '' : 'd-none' }}">
                                        <div class="package-card">
                                            <label class="form-label compact-label"><i class="bi bi-box-seam me-1"></i>Group Paket</label>
                                            <select name="paket_group" id="paket_group" class="form-select @error('paket_group') is-invalid @enderror">
                                                <option value="">-- Pilih Group Paket --</option>
                                                <option value="exclusive_plus" @selected($currentPackageGroup === 'exclusive_plus')>Exclusive Plus</option>
                                                <option value="executive_plus" @selected($currentPackageGroup === 'executive_plus')>Executive Plus</option>
                                            </select>
                                            @error('paket_group')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="package-card">
                                            <label class="form-label compact-label"><i class="bi bi-box me-1"></i>Paket Key</label>
                                            <select name="paket_key" id="paket_key" class="form-select @error('paket_key') is-invalid @enderror">
                                                <option value="">-- Pilih Paket --</option>
                                            </select>
                                            @error('paket_key')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="preview-card">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <strong>Benefit Paket</strong>
                                                <span class="pill" id="package_status">Belum dipilih</span>
                                            </div>
                                            <div id="package_benefit_summary" class="text-muted small">Pilih group dan paket untuk melihat detail benefit.</div>
                                            <div id="package_benefit_list" class="mt-3"></div>
                                        </div>
                                    </div>

                                    <div id="custom-section" class="mt-3 {{ $currentJenisProduk === 'custom' ? '' : 'd-none' }}">
                                        <div class="warning mb-3">Pilih jaminan yang diinginkan lalu isi nilai pertanggungan.</div>

                                        <div class="benefit-grid">
                                            @php
                                                $benefits = [
                                                    'A' => ['label' => 'Jaminan A', 'name' => 'jaminan_a'],
                                                    'B' => ['label' => 'Jaminan B', 'name' => 'jaminan_b'],
                                                    'C' => ['label' => 'Jaminan C', 'name' => 'jaminan_c'],
                                                    'D' => ['label' => 'Santunan Rawat Inap', 'name' => 'rawat_inap'],
                                                    'E' => ['label' => 'Santunan Biaya Evakuasi', 'name' => 'evakuasi'],
                                                ];
                                            @endphp

                                            @foreach ($benefits as $code => $b)
                                                <div class="benefit-box @class(['benefit-box-full' => $code === 'E'])">
                                                    <label class="form-check-label d-block mb-2">
                                                        <input class="form-check-input me-2 benefit-check" type="checkbox" name="selected_benefits[]" value="{{ $code }}" @checked(in_array($code, $oldBenefits, true))>
                                                        {{ $b['label'] }}
                                                    </label>
                                                    <input type="number" name="{{ $b['name'] }}" class="form-control @error($b['name']) is-invalid @enderror" value="{{ old($b['name'], $header[$b['name']] ?? $jpAspriQuotation->{$b['name']} ?? '') }}" placeholder="Rp">
                                                    @error($b['name'])<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="preview-card mt-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <strong>Ringkasan Jaminan Custom</strong>
                                                <span class="pill">Custom</span>
                                            </div>
                                            <div id="custom_summary" class="text-muted small">Centang jaminan untuk melihat ringkasan.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <form id="saveForm" action="{{ route('jp-aspriplus.kelola-premi.update', $jpAspriQuotation) }}" method="POST" class="d-none">
                @csrf
                @method('PUT')

                <input type="hidden" name="nama_tertanggung" id="save_nama_tertanggung">
                <input type="hidden" name="no_ktp" id="save_no_ktp">
                <input type="hidden" name="jenis_kelamin" id="save_jenis_kelamin">
                <input type="hidden" name="tempat_lahir" id="save_tempat_lahir">
                <input type="hidden" name="tgl_lahir" id="save_tgl_lahir">
                <input type="hidden" name="alamat" id="save_alamat">
                <input type="hidden" name="kelas_risiko" id="save_kelas_risiko">
                <input type="hidden" name="jabatan_posisi" id="save_jabatan_posisi">
                <input type="hidden" name="periode_pertanggungan" id="save_periode_pertanggungan">
                <input type="hidden" name="tanggal_mulai" id="save_tanggal_mulai">
                <input type="hidden" name="tanggal_selesai" id="save_tanggal_selesai">
                <input type="hidden" name="no_hp" id="save_no_hp">
                <input type="hidden" name="email" id="save_email">
                <input type="hidden" name="jenis_produk" id="save_jenis_produk">
                <input type="hidden" name="paket_group" id="save_paket_group">
                <input type="hidden" name="paket_key" id="save_paket_key">
                <input type="hidden" name="selected_benefits[]" id="save_selected_benefits_1">
                <input type="hidden" name="selected_benefits[]" id="save_selected_benefits_2">
                <input type="hidden" name="selected_benefits[]" id="save_selected_benefits_3">
                <input type="hidden" name="selected_benefits[]" id="save_selected_benefits_4">
                <input type="hidden" name="selected_benefits[]" id="save_selected_benefits_5">
                <input type="hidden" name="jaminan_a" id="save_jaminan_a">
                <input type="hidden" name="jaminan_b" id="save_jaminan_b">
                <input type="hidden" name="jaminan_c" id="save_jaminan_c">
                <input type="hidden" name="rawat_inap" id="save_rawat_inap">
                <input type="hidden" name="evakuasi" id="save_evakuasi">
                <input type="hidden" name="saved_paket_group" id="save_saved_paket_group">
                <input type="hidden" name="saved_paket_key" id="save_saved_paket_key">
            </form>
        </div>

        <div class="col-lg-4">
            <div class="sticky-summary">
                <div class="summary-card">
                    <div class="summary-header">
                        <div class="d-flex align-items-center">
                            <div class="summary-icon"><i class="bi bi-calculator"></i></div>
                            <div>
                                <h5 class="summary-title mb-1">Hasil Perhitungan</h5>
                                <small class="summary-subtitle">Ringkasan estimasi premi JP-ASPRI Plus</small>
                            </div>
                        </div>
                    </div>

                    <div class="summary-body" id="summaryBody">
                        @if (!empty($header))
                            <div class="summary-item">
                                <div class="summary-label"><i class="bi bi-person icon-purple"></i>Nama Tertanggung</div>
                                <div class="summary-value" id="sumNama">{{ $header['nama_tertanggung'] ?? '-' }}</div>
                            </div>

                            <div class="summary-item">
                                <div class="summary-label"><i class="bi bi-shield-check icon-blue"></i>Kelas Risiko</div>
                                <div class="summary-value" id="sumKelas">{{ $header['kelas_risiko'] ?? '-' }}</div>
                            </div>

                            <div class="summary-item">
                                <div class="summary-label"><i class="bi bi-calendar icon-purple"></i>Periode</div>
                                <div class="summary-value" id="sumPeriode">{{ isset($header['periode_pertanggungan']) ? $header['periode_pertanggungan'].' bulan' : '-' }}</div>
                            </div>

                            <div class="summary-item">
                                <div class="summary-label"><i class="bi bi-ui-checks-grid icon-blue"></i>Jenis Produk</div>
                                <div class="summary-value" id="sumJenis">{{ $type === 'paket' ? 'Paket' : 'Custom' }}</div>
                            </div>

                            <div class="summary-item @class(['d-none' => $type !== 'paket'])" id="sumPaketRow">
                                <div class="summary-label"><i class="bi bi-box-seam icon-green"></i>Paket</div>
                                <div class="summary-value" id="sumPaket">{{ $header['paket_nama'] ?? '-' }}</div>
                            </div>

                            <div class="summary-item @class(['d-none' => $type !== 'custom'])" id="sumBenefitCountRow">
                                <div class="summary-label"><i class="bi bi-check2-square icon-orange"></i>Benefit Dipilih</div>
                                <div class="summary-value" id="sumBenefitCount">{{ count($oldBenefits) }} item</div>
                            </div>

                            <div class="summary-item">
                                <div class="summary-label"><i class="bi bi-receipt icon-orange"></i>Premi Pokok</div>
                                <div class="summary-value" id="sumPremiPokok">Rp {{ number_format($header['premi_pokok'] ?? 0, 0, ',', '.') }}</div>
                            </div>

                            <div class="summary-item">
                                <div class="summary-label"><i class="bi bi-cash-stack icon-green"></i>Total Benefit</div>
                                <div class="summary-value" id="sumTotalBenefit">Rp {{ number_format($header['premi_total_benefit'] ?? 0, 0, ',', '.') }}</div>
                            </div>

                            <div class="summary-item">
                                <div class="summary-label"><i class="bi bi-file-earmark-text icon-purple"></i>Biaya Materai</div>
                                <div class="summary-value" id="sumMaterai">Rp {{ number_format($header['biaya_materai'] ?? 0, 0, ',', '.') }}</div>
                            </div>

                            <div class="summary-total">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="summary-total-title"><i class="bi bi-patch-check-fill me-1"></i>Total Premi</div>
                                        <small>Estimasi premi JP-ASPRI Plus</small>
                                    </div>
                                    <div class="amount" id="sumTotalPremi">Rp {{ number_format($header['premi_akhir'] ?? 0, 0, ',', '.') }}</div>
                                </div>
                            </div>

                        @else
                            <div class="empty-summary text-center py-4">
                                <i class="bi bi-calculator display-5 text-muted"></i>
                                <h6 class="mt-3">Belum Ada Perhitungan</h6>
                                <p class="text-muted mb-0">
                                    Hasil simulasi premi akan muncul di sini setelah proses perhitungan dilakukan.
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="summary-action">
                        <button type="button" id="btnHitung" class="btn btn-primary">
                            <i class="bi bi-calculator me-1"></i>Hitung Premi
                        </button>
                        <button type="button" id="btnSimpan" class="btn btn-success">
                            <i class="bi bi-save2 me-1"></i>Simpan
                        </button>
                        <a href="{{ route('jp-aspriplus.premi.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-gear me-1"></i>Kelola Premi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div
    id="jpaspri-data"
    data-class-labels='@json($classLabels)'
    data-packages='@json($packageData)'
    data-old-paket-group="{{ $currentPackageGroup }}"
    data-old-paket-key="{{ $currentPackageKey }}"
    data-old-jenis-produk="{{ $currentJenisProduk }}"
></div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dataEl = document.getElementById('jpaspri-data');
    const packages = JSON.parse(dataEl.dataset.packages || '{}');
    const classLabels = JSON.parse(dataEl.dataset.classLabels || '{}');

    const jenisProduk = document.getElementById('jenis_produk');
    const paketSection = document.getElementById('paket-section');
    const customSection = document.getElementById('custom-section');
    const paketGroup = document.getElementById('paket_group');
    const paketKey = document.getElementById('paket_key');
    const kelasRisiko = document.getElementById('kelas_risiko');
    const kelasDesc = document.getElementById('kelas_desc');
    const tglLahir = document.getElementById('tgl_lahir');
    const usia = document.getElementById('usia');
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');
    const periode = document.getElementById('periode_pertanggungan');
    const packageStatus = document.getElementById('package_status');
    const packageBenefitSummary = document.getElementById('package_benefit_summary');
    const packageBenefitList = document.getElementById('package_benefit_list');
    const customSummary = document.getElementById('custom_summary');

    const saveFields = {
        nama_tertanggung: document.getElementById('save_nama_tertanggung'),
        no_ktp: document.getElementById('save_no_ktp'),
        jenis_kelamin: document.getElementById('save_jenis_kelamin'),
        tempat_lahir: document.getElementById('save_tempat_lahir'),
        tgl_lahir: document.getElementById('save_tgl_lahir'),
        alamat: document.getElementById('save_alamat'),
        kelas_risiko: document.getElementById('save_kelas_risiko'),
        jabatan_posisi: document.getElementById('save_jabatan_posisi'),
        periode_pertanggungan: document.getElementById('save_periode_pertanggungan'),
        tanggal_mulai: document.getElementById('save_tanggal_mulai'),
        tanggal_selesai: document.getElementById('save_tanggal_selesai'),
        no_hp: document.getElementById('save_no_hp'),
        email: document.getElementById('save_email'),
        jenis_produk: document.getElementById('save_jenis_produk'),
        paket_group: document.getElementById('save_paket_group'),
        paket_key: document.getElementById('save_paket_key'),
        jaminan_a: document.getElementById('save_jaminan_a'),
        jaminan_b: document.getElementById('save_jaminan_b'),
        jaminan_c: document.getElementById('save_jaminan_c'),
        rawat_inap: document.getElementById('save_rawat_inap'),
        evakuasi: document.getElementById('save_evakuasi'),
        saved_paket_group: document.getElementById('save_saved_paket_group'),
        saved_paket_key: document.getElementById('save_saved_paket_key'),
    };

    const benefitMap = {
        A: 'jaminan_a',
        B: 'jaminan_b',
        C: 'jaminan_c',
        D: 'rawat_inap',
        E: 'evakuasi',
    };

    const benefitNames = {
        A: 'Jaminan A',
        B: 'Jaminan B',
        C: 'Jaminan C',
        D: 'Santunan Rawat Inap',
        E: 'Santunan Biaya Evakuasi',
    };

    const rupiah = v => 'Rp ' + Number(v || 0).toLocaleString('id-ID');

    function age(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        const now = new Date();
        let a = now.getFullYear() - d.getFullYear();
        const m = now.getMonth() - d.getMonth();
        if (m < 0 || (m === 0 && now.getDate() < d.getDate())) a--;
        return a;
    }

    function addMonths(dateStr, months) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        const day = d.getDate();
        d.setMonth(d.getMonth() + Number(months || 0));
        if (d.getDate() < day) d.setDate(0);
        return d.toISOString().slice(0, 10);
    }

    function updateAge() {
        usia.value = age(tglLahir.value);
    }

    function updateEndDate() {
        tanggalSelesai.value = addMonths(tanggalMulai.value, periode.value);
    }

    function updateClassDesc() {
        kelasDesc.textContent = classLabels[kelasRisiko.value] || '';
    }

    function fillPackageKeys(preferredKey = null) {
        const group = paketGroup.value;

        paketKey.innerHTML = '<option value="">-- Pilih Paket --</option>';

        (packages[group] || []).forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.key;
            opt.textContent = item.label;
            paketKey.appendChild(opt);
        });

        const list = packages[group] || [];
        const matched = preferredKey && list.some(i => i.key === preferredKey);

        if (matched) {
            paketKey.value = preferredKey;
        } else if (paketKey.options.length > 1) {
            paketKey.selectedIndex = 1;
        }
    }

    function renderPackage() {
        const group = paketGroup.value;
        const key = paketKey.value;
        const selected = (packages[group] || []).find(x => x.key === key);

        if (!selected) {
            packageStatus.textContent = 'Belum dipilih';
            packageBenefitSummary.textContent = 'Pilih group dan paket untuk melihat detail benefit.';
            packageBenefitList.innerHTML = '';
            return;
        }

        packageStatus.textContent = selected.label;
        packageBenefitSummary.textContent = 'Benefit paket aktif.';
        packageBenefitList.innerHTML = Object.entries(selected.benefits)
            .map(([code, val]) => `<div class="d-flex justify-content-between py-1 border-bottom"><span>${benefitNames[code]}</span><strong>${rupiah(val)}</strong></div>`)
            .join('');
    }

    function toggleBenefitInput(code) {
        const name = benefitMap[code];
        const input = document.querySelector(`[name="${name}"]`);
        const cb = document.querySelector(`.benefit-check[value="${code}"]`);
        if (!input || !cb) return;
        input.disabled = !cb.checked;
        if (!cb.checked) input.value = '';
    }

    function renderCustom() {
        let selectedCount = 0;
        const rows = [];

        Object.keys(benefitMap).forEach(code => {
            const cb = document.querySelector(`.benefit-check[value="${code}"]`);
            const input = document.querySelector(`[name="${benefitMap[code]}"]`);
            if (!cb || !input) return;

            if (cb.checked) {
                selectedCount++;
                input.disabled = false;
                rows.push(`<div class="summary-item"><div class="summary-label"><i class="bi bi-dot icon-blue"></i>${benefitNames[code]}</div><div class="summary-value">${rupiah(input.value)}</div></div>`);
            } else {
                input.value = '';
                input.disabled = true;
            }
        });

        customSummary.innerHTML = rows.length ? rows.join('') : 'Centang jaminan dan isi nilai pertanggungan untuk melihat ringkasan.';
        document.getElementById('sumBenefitCount').textContent = `${selectedCount} item`;
        const sumItems = document.getElementById('sumItems');

        if(sumItems){
            sumItems.innerHTML = rows.join('');
        }
    }

    function toggleJenis() {
        const v = jenisProduk.value;
        paketSection.classList.toggle('d-none', v !== 'paket');
        customSection.classList.toggle('d-none', v !== 'custom');
        document.getElementById('sumJenis').textContent = v === 'paket' ? 'Paket' : 'Custom';
        document.getElementById('sumPaketRow').classList.toggle('d-none', v !== 'paket');
        document.getElementById('sumBenefitCountRow').classList.toggle('d-none', v !== 'custom');

        if (v === 'paket') {
            renderPackage();
        } else {
            renderCustom();
        }
    }

    function syncSaveForm() {
        saveFields.paket_group.value = paketGroup.value;
        saveFields.paket_key.value = paketKey.value;
        saveFields.jenis_produk.value = jenisProduk.value;

        Object.entries(saveFields).forEach(([key, el]) => {
            if (!el) return;
            if (key === 'saved_paket_group') {
                el.value = paketGroup.value;
            } else if (key === 'saved_paket_key') {
                el.value = paketKey.value;
            } else if (document.querySelector(`#calcForm [name="${key}"]`)) {
                const source = document.querySelector(`#calcForm [name="${key}"]`);
                el.value = source ? source.value : '';
            }
        });

        const selected = Object.keys(benefitMap).filter(code => {
            const cb = document.querySelector(`.benefit-check[value="${code}"]`);
            return cb && cb.checked;
        });

        ['save_selected_benefits_1','save_selected_benefits_2','save_selected_benefits_3','save_selected_benefits_4','save_selected_benefits_5']
            .forEach((id, idx) => {
                const el = document.getElementById(id);
                if (el) el.value = selected[idx] || '';
            });
    }

    function submitCalc() {
        syncSaveForm();
        document.getElementById('calcForm').submit();
    }

    function submitSave() {
        syncSaveForm();
        document.getElementById('saveForm').submit();
    }

    const btnHitung = document.getElementById('btnHitung');
        if(btnHitung){
            btnHitung.addEventListener('click', submitCalc);
        }

        const btnSimpan = document.getElementById('btnSimpan');
        if(btnSimpan){
            btnSimpan.addEventListener('click', submitSave);
        }

    jenisProduk.addEventListener('change', toggleJenis);
    paketGroup.addEventListener('change', function () {
        fillPackageKeys(dataEl.dataset.oldPaketKey);
        renderPackage();
        syncSaveForm();
    });
    paketKey.addEventListener('change', function () {
        renderPackage();
        syncSaveForm();
    });
    kelasRisiko.addEventListener('change', function () {
        updateClassDesc();
        if (jenisProduk.value === 'custom') renderCustom();
    });
    tglLahir.addEventListener('change', updateAge);
    tanggalMulai.addEventListener('change', updateEndDate);
    periode.addEventListener('change', updateEndDate);

    document.querySelectorAll('.benefit-check').forEach(cb => {
        cb.addEventListener('change', function () {
            toggleBenefitInput(this.value);
            renderCustom();
            syncSaveForm();
        });
    });

    document.querySelectorAll('.benefit-check, input[name="jaminan_a"], input[name="jaminan_b"], input[name="jaminan_c"], input[name="rawat_inap"], input[name="evakuasi"]').forEach(inp => {
        inp.addEventListener('input', function () {
            if (jenisProduk.value === 'custom') renderCustom();
        });
    });

    updateAge();
    updateEndDate();
    updateClassDesc();
    fillPackageKeys(dataEl.dataset.oldPaketKey);
    document.querySelectorAll('.benefit-check').forEach(cb => toggleBenefitInput(cb.value));
    toggleJenis();
    syncSaveForm();
});
</script>
@endpush
@endsection