@extends('layouts.app')

@section('title', 'Simulasi JP-ASTOR')

@section('content')
<style>
    body {
        background: #f4f7fb;
    }

    .page-title {
        font-weight: 700;
        color: #1e293b;
    }

    .subtitle {
        color: #64748b;
        font-size: 0.95rem;
    }

    .accordion-item {
        border: none;
        border-radius: 18px !important;
        overflow: hidden;
        margin-bottom: 1rem;
        box-shadow: 0 4px 14px rgba(0,0,0,0.05);
    }

    .accordion-button {
        font-weight: 600;
        padding: 1rem 1.2rem;
        background: #ffffff;
        color: #1e293b;
    }

    .accordion-button:not(.collapsed) {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
    }

    .accordion-button:focus {
        box-shadow: none;
    }

    .accordion-body {
        background: #ffffff;
        padding: 1.5rem;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: .4rem;
    }

    .form-control,
    .form-select {
        border-radius: 12px;
        border: 1px solid #dbe2ea;
        padding: .58rem .85rem;
        transition: .2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37,99,235,.15);
    }

    textarea.form-control {
        min-height: 70px;
    }

    .section-title {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
    }

    .card-rate {
        border: none;
        border-radius: 16px;
        background: #f8fafc;
        transition: .2s;
    }

    .card-rate:hover {
        transform: translateY(-3px);
    }

    .card-rate .value {
        font-size: 1.1rem;
        font-weight: 700;
    }

    .perluasan-item {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 1rem;
        transition: .2s ease;
        background: #fff;
    }

    .perluasan-item:hover {
        border-color: #2563eb;
        box-shadow: 0 4px 14px rgba(37,99,235,.08);
    }

    .btn {
        border-radius: 12px;
        padding: .75rem 1rem;
        font-weight: 600;
    }

    .btn-primary {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border: none;
    }

    .btn-success {
        background: linear-gradient(135deg, #16a34a, #15803d);
        border: none;
    }

    .btn-outline-secondary {
        border: 1px solid #cbd5e1;
    }

    .date-range-input {
        display: flex;
        gap: .75rem;
        align-items: center;
    }

    .date-separator {
        font-weight: 600;
        color: #64748b;
    }

    .modern-divider {
        border-top: 1px dashed #cbd5e1;
        margin: 1.5rem 0;
    }

    .info-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 14px;
        padding: 1rem;
    }

    .badge-soft {
        background: #dbeafe;
        color: #1d4ed8;
        padding: .4rem .7rem;
        border-radius: 999px;
        font-size: .8rem;
        font-weight: 600;
    }

    .compact-label {
        font-size: .92rem;
    }

    .accordion-item,
    .summary-card,
    .perluasan-item,
    .card-rate,
    .btn {
        transition: all .25s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
    }

    .sticky-summary {
        position: sticky;
        top: 75px;
        height: fit-content;
    }

    .summary-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        background: #fff;
    }

    .summary-header {
        background: linear-gradient(135deg, #16a34a, #15803d);
        padding: .55rem .8rem;
    }

    .summary-header h4,
    .summary-header h5,
    .summary-header h6 {
        margin: 0;
        color: white;
        font-weight: 700;
        font-size: 1.15rem;
    }

    .summary-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(255,255,255,.18);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 8px;
        flex-shrink: 0;
    }

    .summary-icon i {
        font-size: .95rem;
        color: #fff;
    }

    .summary-title {
        font-size: .92rem;
        font-weight: 700;
        margin-bottom: 0px !important;
        color: #fff;
        line-height: 1.1;
    }

    .summary-subtitle {
        color: rgba(255,255,255,.85);
        font-size: .64rem;
        line-height: 1.1;
        margin-top: 1px;
    }

    .summary-body {
        padding: .7rem .8rem .8rem;
        padding-bottom: 0;
    }

    /* ITEM HASIL */
    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .55rem;
        padding: .28rem 0;
        border-bottom: 1px dashed #e2e8f0;
    }

    .summary-item:last-child {
        border-bottom: none;
    }

    .summary-label {
        font-size: .79rem;
        color: #475569;
        display: flex;
        align-items: center;
        gap: .45rem;
        line-height: 1.2;
        font-weight: 500;
    }

    .summary-label i {
        width: 23px;
        height: 23px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .72rem;
        flex-shrink: 0;
    }

    .summary-value {
        font-size: .82rem;
        font-weight: 700;
        line-height: 1.2;
        color: #1e293b;
        white-space: nowrap;
    }

    /* WARNA ICON */
    .icon-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .icon-green {
        background: #dcfce7;
        color: #16a34a;
    }

    .icon-purple {
        background: #f3e8ff;
        color: #9333ea;
    }

    .icon-orange {
        background: #ffedd5;
        color: #ea580c;
    }

    /* TOTAL PREMI */
    .summary-total {
        margin-top: .6rem;
        margin-bottom: .55rem;
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        border: 1.2px dashed #22c55e;
        border-radius: 14px;
        padding: .65rem .8rem;
    }

    .summary-total-title {
        font-size: .82rem;
        font-weight: 700;
        margin-bottom: 1px;
        color: #15803d;
    }

    .summary-total small {
        font-size: .68rem;
        line-height: 1.1;
        color: #64748b;
    }

    .summary-total .amount {
        font-size: 1.08rem;
        font-weight: 800;
        color: #16a34a;
        line-height: 1;
    }

    /* BUTTON */
    .summary-action {
        margin-top: .2rem;
        padding-top: .1rem;
        padding: .85rem;
    }

    .summary-action .btn {
        border-radius: 10px;
        padding: .48rem .75rem;
        font-size: .8rem;
        font-weight: 600;
        width: 100%;
    }

    .summary-action .btn:not(:last-child) {
        margin-bottom: .45rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
    }

    .btn-success {
        background: linear-gradient(135deg, #16a34a, #15803d);
    }

    .btn-outline-secondary {
        min-height: 38px;
    }

    .empty-summary {
        text-align: center;
        padding: 1.3rem .8rem;
    }

    .empty-summary i {
        font-size: 2rem !important;
    }

    .empty-summary h6 {
        font-size: .9rem;
        margin-top: .6rem !important;
        color: #334155;
    }

    .empty-summary p {
        font-size: .78rem;
        line-height: 1.35;
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
        .sticky-summary {
            position: relative;
            top: 0;
        }
    }
</style>

<div class="container py-4">
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="page-title mb-1">
                    <i class="bi bi-calculator-fill text-primary me-2"></i>
                    Perhitungan JP-ASTOR
                </h2>

                <p class="subtitle mb-0">
                    Perhitungan premi kendaraan secara otomatis, cepat, dan akurat.
                </p>
            </div>

            <div>
                <span class="badge-soft">
                    <i class="bi bi-shield-check me-1"></i>
                    Insurance Premium Calculator
                </span>
            </div>
        </div>
    </div>

    @if(session('calc_success'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('calc_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('store_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('store_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Mohon cek kembali input form yang masih belum valid.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <form id="jpAstorForm" action="{{ route('jp-astor.perhitungan.calculate') }}" method="POST">
                @csrf

                <div class="accordion" id="jpAstorAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTertanggung">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTertanggung" aria-expanded="true" aria-controls="collapseTertanggung">
                                <i class="bi bi-person-vcard me-2"></i>Data Tertanggung
                            </button>
                        </h2>
                        <div id="collapseTertanggung" class="accordion-collapse collapse show" aria-labelledby="headingTertanggung" data-bs-parent="#jpAstorAccordion">
                            <div class="accordion-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-person me-1"></i>Nama Tertanggung*
                                        </label>
                                        <input type="text" name="nama_tertanggung" class="form-control @error('nama_tertanggung') is-invalid @enderror" value="{{ old('nama_tertanggung') }}">
                                        @error('nama_tertanggung')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-card-text me-1"></i>Nama pada STNK
                                        </label>
                                        <input type="text" name="nama_stnk" class="form-control @error('nama_stnk') is-invalid @enderror" value="{{ old('nama_stnk') }}">
                                        @error('nama_stnk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-geo-alt me-1"></i>Alamat Tertanggung
                                        </label>
                                        <textarea name="alamat_tertanggung" rows="2" class="form-control @error('alamat_tertanggung') is-invalid @enderror">{{ old('alamat_tertanggung') }}</textarea>
                                        @error('alamat_tertanggung')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-geo me-1"></i>Alamat pada STNK
                                        </label>
                                        <textarea name="alamat_stnk" rows="2" class="form-control @error('alamat_stnk') is-invalid @enderror">{{ old('alamat_stnk') }}</textarea>
                                        @error('alamat_stnk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-credit-card me-1"></i>Nomor KTP
                                        </label>
                                        <input type="text" name="no_ktp" class="form-control @error('no_ktp') is-invalid @enderror" value="{{ old('no_ktp') }}">
                                        @error('no_ktp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-person-badge me-1"></i>Nomor SIM
                                        </label>
                                        <input type="text" name="no_sim" class="form-control @error('no_sim') is-invalid @enderror" value="{{ old('no_sim') }}">
                                        @error('no_sim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-telephone me-1"></i>Nomor Telepon/HP
                                        </label>
                                        <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}">
                                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-envelope me-1"></i>E-mail
                                        </label>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingKendaraan">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseKendaraan" aria-expanded="false" aria-controls="collapseKendaraan">
                                <i class="bi bi-car-front me-2"></i>Data Kendaraan / Objek Pertanggungan
                            </button>
                        </h2>
                        <div id="collapseKendaraan" class="accordion-collapse collapse" aria-labelledby="headingKendaraan" data-bs-parent="#jpAstorAccordion">
                            <div class="accordion-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-truck-front me-1"></i>Jenis Kendaraan*
                                        </label>
                                        <select name="jenis_kendaraan" class="form-select @error('jenis_kendaraan') is-invalid @enderror">
                                            <option value="">Pilih jenis kendaraan</option>
                                            @foreach(['Sedan','Jeep','Minibus','Bus','Truck','Pick-up','Sepeda Motor'] as $jk)
                                                <option value="{{ $jk }}" {{ old('jenis_kendaraan') == $jk ? 'selected' : '' }}>{{ $jk }}</option>
                                            @endforeach
                                        </select>
                                        @error('jenis_kendaraan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-tags me-1"></i>Merek dan Tipe Kendaraan*
                                        </label>
                                        <input type="text" name="merek_tipe" class="form-control @error('merek_tipe') is-invalid @enderror" value="{{ old('merek_tipe') }}">
                                        @error('merek_tipe')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-123 me-1"></i>Nomor Polisi
                                        </label>
                                        <input type="text" name="no_polisi" class="form-control @error('no_polisi') is-invalid @enderror" value="{{ old('no_polisi') }}">
                                        @error('no_polisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-calendar-event me-1"></i>Tahun Pembuatan*
                                        </label>
                                        <input type="number" name="tahun_pembuatan" id="tahun_pembuatan"
                                            class="form-control @error('tahun_pembuatan') is-invalid @enderror"
                                            value="{{ old('tahun_pembuatan') }}" min="1900" max="{{ date('Y') }}">
                                        @error('tahun_pembuatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-upc-scan me-1"></i>Nomor Rangka
                                        </label>
                                        <input type="text" name="no_rangka" class="form-control @error('no_rangka') is-invalid @enderror" value="{{ old('no_rangka') }}">
                                        @error('no_rangka')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-gear me-1"></i>Nomor Mesin
                                        </label>
                                        <input type="text" name="no_mesin" class="form-control @error('no_mesin') is-invalid @enderror" value="{{ old('no_mesin') }}">
                                        @error('no_mesin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-people me-1"></i>Jumlah Tempat Duduk
                                        </label>
                                        <input type="number" name="jumlah_tempat_duduk" class="form-control @error('jumlah_tempat_duduk') is-invalid @enderror" value="{{ old('jumlah_tempat_duduk') }}">
                                        @error('jumlah_tempat_duduk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-box-seam me-1"></i>Daya Angkut (Kg)
                                        </label>
                                        <input type="number" step="0.01" name="daya_angkut" class="form-control @error('daya_angkut') is-invalid @enderror" value="{{ old('daya_angkut') }}">
                                        @error('daya_angkut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingPerhitungan">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePerhitungan" aria-expanded="false" aria-controls="collapsePerhitungan">
                                <i class="bi bi-clipboard-data me-2"></i>Data Perhitungan
                            </button>
                        </h2>
                        <div id="collapsePerhitungan" class="accordion-collapse collapse" aria-labelledby="headingPerhitungan" data-bs-parent="#jpAstorAccordion">
                            <div class="accordion-body">
                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-shield-check me-1"></i>Jenis Pertanggungan*
                                        </label>
                                        <select name="jenis_pertanggungan" class="form-select @error('jenis_pertanggungan') is-invalid @enderror">
                                            <option value="">Pilih jenis pertanggungan</option>
                                            <option value="comprehensive" {{ old('jenis_pertanggungan') == 'comprehensive' ? 'selected' : '' }}>Comprehensive (Gabungan)</option>
                                            <option value="tlo" {{ old('jenis_pertanggungan') == 'tlo' ? 'selected' : '' }}>Total Loss Only (Kerugian Total)</option>
                                        </select>
                                        @error('jenis_pertanggungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-geo-alt-fill me-1"></i>Wilayah Pertanggungan*
                                        </label>
                                        <select name="wilayah" class="form-select @error('wilayah') is-invalid @enderror">
                                            <option value="">Pilih wilayah</option>
                                            <option value="1" {{ old('wilayah') == '1' ? 'selected' : '' }}>Wilayah 1 : Sumatera dan Kepulauan di Sekitarnya</option>
                                            <option value="2" {{ old('wilayah') == '2' ? 'selected' : '' }}>Wilayah 2 : DKI Jakarta, Jawa Barat, dan Banten</option>
                                            <option value="3" {{ old('wilayah') == '3' ? 'selected' : '' }}>Wilayah 3 : Selain Wilayah 1 dan 2</option>
                                        </select>
                                        @error('wilayah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-cash-stack me-1"></i>Uang Pertanggungan (Rp)*
                                        </label>
                                        <input type="number" name="uang_pertanggungan" id="uang_pertanggungan" class="form-control @error('uang_pertanggungan') is-invalid @enderror" value="{{ old('uang_pertanggungan') }}">
                                        @error('uang_pertanggungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-toggles me-1"></i>Periode Pertanggungan*
                                        </label>
                                        <select name="periode_pertanggungan" id="periode_pertanggungan"
                                                class="form-select @error('periode_pertanggungan') is-invalid @enderror">
                                            <option value="">Pilih periode</option>
                                            @foreach([1,2,3,4,6,9,12] as $p)
                                                <option value="{{ $p }}" {{ old('periode_pertanggungan') == $p ? 'selected' : '' }}>
                                                    {{ $p }} Bulan
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('periode_pertanggungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-12 section-wrap">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-calendar-range me-1"></i>Jangka Waktu Pertanggungan*
                                        </label>
                                        <div class="date-range-input">
                                            <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                                                class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                                value="{{ old('tanggal_mulai') }}">
                                            <span class="date-separator">Hingga</span>
                                            <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                                                class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                                value="{{ old('tanggal_selesai') }}" readonly>
                                        </div>
                                        @error('tanggal_mulai')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                        @error('tanggal_selesai')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-calendar2-year me-1"></i>Usia Kendaraan
                                        </label>
                                        <input type="number" name="usia_kendaraan" id="usia_kendaraan"
                                            class="form-control @error('usia_kendaraan') is-invalid @enderror"
                                            value="{{ old('usia_kendaraan') }}" readonly>
                                        @error('usia_kendaraan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-person-badge-fill me-1"></i>Usia Pengemudi
                                        </label>
                                        <select name="usia_pengemudi" class="form-select @error('usia_pengemudi') is-invalid @enderror">
                                            <option value="">Pilih usia pengemudi</option>
                                            <option value="17" {{ old('usia_pengemudi') == '17' ? 'selected' : '' }}>17 - 30</option>
                                            <option value="31" {{ old('usia_pengemudi') == '31' ? 'selected' : '' }}>31 - 45</option>
                                            <option value="46" {{ old('usia_pengemudi') == '46' ? 'selected' : '' }}>&gt; 46</option>
                                        </select>
                                        @error('usia_pengemudi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-car-front-fill me-1"></i>Penggunaan Kendaraan
                                        </label>
                                        <select name="penggunaan_kendaraan" class="form-select @error('penggunaan_kendaraan') is-invalid @enderror">
                                            <option value="">Pilih penggunaan</option>
                                            <option value="Pribadi/Dinas" {{ old('penggunaan_kendaraan') == 'Pribadi/Dinas' ? 'selected' : '' }}>Pribadi/Dinas</option>
                                            <option value="Komersial/Disewakan" {{ old('penggunaan_kendaraan') == 'Komersial/Disewakan' ? 'selected' : '' }}>Komersial/Disewakan</option>
                                            <option value="Angkutan Umum" {{ old('penggunaan_kendaraan') == 'Angkutan Umum' ? 'selected' : '' }}>Angkutan Umum</option>
                                        </select>
                                        @error('penggunaan_kendaraan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label">
                                            <i class="bi bi-tools me-1"></i>Kondisi Kendaraan
                                        </label>
                                        <select name="kondisi_kendaraan" class="form-select @error('kondisi_kendaraan') is-invalid @enderror">
                                            <option value="">Pilih kondisi</option>
                                            <option value="Laik Jalan" {{ old('kondisi_kendaraan') == 'Laik Jalan' ? 'selected' : '' }}>Laik Jalan</option>
                                            <option value="Tidak Laik Jalan" {{ old('kondisi_kendaraan') == 'Tidak Laik Jalan' ? 'selected' : '' }}>Tidak Laik Jalan</option>
                                            <option value="Dalam Perbaikan" {{ old('kondisi_kendaraan') == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                                        </select>
                                        @error('kondisi_kendaraan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                   <div class="col-12">
                                        <div class="card border-info shadow-sm">
                                            <div class="card-body">
                                                <div class="row row-cols-1 row-cols-md-4 g-3">
                                                    <div class="col">
                                                        <div class="card-rate p-3 text-center h-100">
                                                            <div class="small text-muted">Rate bawah</div>
                                                            <div class="value" id="rateBawahCard">-</div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="card-rate p-3 text-center h-100">
                                                            <div class="small text-muted">Rate atas</div>
                                                            <div class="value" id="rateAtasCard">-</div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="card-rate p-3 text-center h-100">
                                                            <div class="small text-muted">Rate tengah</div>
                                                            <div class="value text-primary" id="rateTengahCard">-</div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="p-2 bg-light rounded text-center h-100">
                                                            <div class="small text-muted">Rekomendasi rate</div>
                                                            <div class="value text-success" id="rateRekomCard">-</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row row-cols-1 row-cols-md-4 g-3 mt-3">
                                                    <div class="col">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input rate-choice" id="mou" name="mou" value="1" {{ old('mou') ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="mou">Gunakan Rate Bawah / MoU</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input rate-choice" id="pakai_rate_atas" name="pakai_rate_atas" value="1" {{ old('pakai_rate_atas') ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="pakai_rate_atas">Gunakan Rate Atas</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input rate-choice" id="pakai_rate_tengah" name="pakai_rate_tengah" value="1" {{ old('pakai_rate_tengah') ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="pakai_rate_tengah">Gunakan Rate Tengah</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input rate-choice" id="pakai_rate_rekomendasi" name="pakai_rate_rekomendasi" value="1" {{ old('pakai_rate_rekomendasi') ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="pakai_rate_rekomendasi">Gunakan Rate Rekomendasi</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="d-grid gap-2 mt-3">
                                                    <button type="button" class="btn btn-outline-primary btn-sm" id="btnRefreshRate">
                                                        <i class="bi bi-arrow-clockwise me-1"></i>Refresh Rate
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label compact-label"><i class="bi bi-percent me-1"></i>Input Rate Premi Manual*</label>
                                        <input type="number" step="0.000001" name="rate_input" id="rate_input" class="form-control @error('rate_input') is-invalid @enderror" value="{{ old('rate_input') }}">
                                        @error('rate_input')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        <small class="text-muted d-block mt-1">Jika membutuhkan penyesuaian rate lanjutan, silahkan isi manual rate.</small>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-puzzle me-1"></i>Perlengkapan Tambahan Kendaraan</label>
                                        <input type="text" name="perlengkapan_tambahan" class="form-control @error('perlengkapan_tambahan') is-invalid @enderror" value="{{ old('perlengkapan_tambahan') }}">
                                        @error('perlengkapan_tambahan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-currency-exchange me-1"></i>Harga Perlengkapan Tambahan (Rp)</label>
                                        <input type="number" name="harga_perlengkapan_tambahan" class="form-control @error('harga_perlengkapan_tambahan') is-invalid @enderror" value="{{ old('harga_perlengkapan_tambahan') }}">
                                        @error('harga_perlengkapan_tambahan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <hr class="my-2">

                                    <div class="col-12 section-wrap">
                                        <h6 class="section-title">
                                            <i class="bi bi-plus-circle me-1"></i>Perluasan Jaminan
                                        </h6>
                                        @php($oldPerluasan = old('perluasan', []))

                                        <div class="info-box mb-3">
                                            <i class="bi bi-info-circle-fill text-primary me-1"></i>
                                            Pilih perluasan jaminan tambahan sesuai kebutuhan tertanggung untuk meningkatkan perlindungan polis kendaraan.
                                        </div>

                                        <div class="row g-2">
                                            @foreach([
                                                ['key' => 'kecelakaan_diri_pengemudi', 'label' => 'Kecelakaan Diri Pengemudi'],
                                                ['key' => 'kecelakaan_diri_penumpang', 'label' => 'Kecelakaan Diri Penumpang'],
                                                ['key' => 'tjh_terhadap_penumpang', 'label' => 'TJH (Tanggung Jawab Hukum) Terhadap Penumpang'],
                                                ['key' => 'kerusuhan_huru_hara_terorisme_sabotase', 'label' => 'Kerusuhan, Huru Hara, Terorisme, dan Sabotase'],
                                                ['key' => 'gempa_bumi_tsunami_letusan_gunung_berapi', 'label' => 'Gempa Bumi, Tsunami, Letusan Gunung Berapi'],
                                                ['key' => 'angin_topan_badai_hujan_es_banjir_tanah_longsor', 'label' => 'Angin Topan, Badai, Hujan Es, Banjir, Tanah Longsor']
                                            ] as $idx => $item)
                                                <div class="col-md-6">
                                                    <div class="border rounded perluasan-item h-100">
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox"
                                                                   id="ext_{{ $idx }}"
                                                                   name="perluasan[{{ $idx }}][aktif]"
                                                                   value="1"
                                                                   {{ !empty($oldPerluasan[$idx]['aktif']) ? 'checked' : '' }}>
                                                            <label class="form-check-label ms-1 small" for="ext_{{ $idx }}">
                                                                {{ $item['label'] }}
                                                            </label>
                                                        </div>

                                                        <input type="hidden" name="perluasan[{{ $idx }}][jenis]" value="{{ $item['key'] }}">

                                                        <label class="form-label small mb-1">
                                                            <i class="bi bi-cash-coin me-1"></i>Nominal UP Perluasan
                                                        </label>
                                                        <input type="number"
                                                               class="form-control form-control-sm"
                                                               name="perluasan[{{ $idx }}][uang_pertanggungan]"
                                                               value="{{ $oldPerluasan[$idx]['uang_pertanggungan'] ?? '' }}"
                                                               max="10000000"
                                                               placeholder="Rp 0">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <hr class="my-2">

                                    <div class="col-12 section-wrap">
                                        <h6 class="section-title">
                                            <i class="bi bi-sliders me-1"></i>Biaya dan Pengaturan Tambahan
                                        </h6>

                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <label class="form-label small mb-1">
                                                    <i class="bi bi-arrow-repeat me-1"></i>Riwayat Klaim
                                                </label>
                                                <select name="riwayat_klaim" class="form-select form-select-sm @error('riwayat_klaim') is-invalid @enderror">
                                                    <option value="" {{ old('riwayat_klaim') === '' ? 'selected' : '' }}>Pilih</option>
                                                    <option value="tidak" {{ old('riwayat_klaim', 'tidak') === 'tidak' ? 'selected' : '' }}>Tidak Ada</option>
                                                    <option value="ada" {{ old('riwayat_klaim') === 'ada' ? 'selected' : '' }}>Ada</option>
                                                </select>
                                                @error('riwayat_klaim')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label small mb-1">
                                                    <i class="bi bi-receipt me-1"></i>Biaya Riwayat Klaim (Rp)
                                                </label>
                                                <input type="number" name="biaya_riwayat_klaim"
                                                    class="form-control form-control-sm @error('biaya_riwayat_klaim') is-invalid @enderror"
                                                    value="{{ old('biaya_riwayat_klaim', 0) }}">
                                                @error('biaya_riwayat_klaim')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                                <div class="col-md-6">
                                                    <label class="form-label small mb-1">
                                                        <i class="bi bi-percent me-1"></i>Diskon (%)
                                                    </label>
                                                    <input type="number" name="diskon_persen" class="form-control form-control-sm @error('diskon_persen') is-invalid @enderror" value="{{ old('diskon_persen', 0) }}" max="25">
                                                    @error('diskon_persen')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                </div>

                                            <div class="col-md-6">
                                                <label class="form-label small mb-1">
                                                    <i class="bi bi-receipt me-1"></i>Biaya Polis (Rp)
                                                </label>
                                                <input type="number" name="biaya_polis" class="form-control form-control-sm @error('biaya_polis') is-invalid @enderror" value="{{ old('biaya_polis', 50000) }}">
                                                @error('biaya_polis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- <div class="col-12 mt-2">
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                                <i class="bi bi-calculator me-2"></i>Hitung Premi
                                            </button>
                                            <button type="reset" class="btn btn-outline-secondary">
                                                <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Form
                                            </button>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div> <!-- col-lg-8 -->

        <div class="col-lg-4">
            <div class="sticky-summary">
                <div class="summary-card">
                    <div class="summary-header">
                        <div class="d-flex align-items-center">
                            <div class="summary-icon">
                                <i class="bi bi-calculator"></i>
                            </div>
                            <div>
                                <h5 class="summary-title mb-1">Hasil Perhitungan</h5>
                                <small class="summary-subtitle">Ringkasan estimasi premi kendaraan</small>
                            </div>
                        </div>
                    </div>

                    <div class="summary-body">
                        @if(!empty($q) && is_array($q))
                            @if(!empty($q['jenis_pertanggungan']))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-shield-check icon-purple"></i>Jenis Pertanggungan</div>
                                   <div class="summary-value">
                                        {{ $q['jenis_pertanggungan'] === 'comprehensive' ? 'Comprehensive' : ($q['jenis_pertanggungan'] === 'tlo' ? 'TLO' : $q['jenis_pertanggungan']) }}
                                    </div>
                                </div>
                            @endif
                            
                            @if(isset($q['rate_rekomendasi_bawah']) && $q['rate_rekomendasi_bawah'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-arrow-down icon-blue"></i>Rate bawah</div>
                                    <div class="summary-value">{{ number_format($q['rate_rekomendasi_bawah'], 6, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($q['rate_rekomendasi_atas']) && $q['rate_rekomendasi_atas'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-arrow-up icon-green"></i>Rate atas</div>
                                    <div class="summary-value">{{ number_format($q['rate_rekomendasi_atas'], 6, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($q['rate_input']) && $q['rate_input'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-percent icon-orange"></i>Rate digunakan</div>
                                    <div class="summary-value">{{ number_format($q['rate_input'], 6, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(!empty($q['periode_pertanggungan']))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-calendar icon-purple"></i>Periode</div>
                                    <div class="summary-value">{{ $q['periode_pertanggungan'] }} bulan</div>
                                </div>
                            @endif

                            @if(isset($q['harga_perlengkapan_tambahan']) && $q['harga_perlengkapan_tambahan'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-tools icon-blue"></i>Biaya perlengkapan tambahan</div>
                                    <div class="summary-value">Rp {{ number_format($q['harga_perlengkapan_tambahan'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($q['total_uang_pertanggungan']) && $q['total_uang_pertanggungan'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-cash-stack icon-green"></i>Total Uang Pertanggungan</div>
                                    <div class="summary-value">Rp {{ number_format($q['total_uang_pertanggungan'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($q['premi_pokok']) && $q['premi_pokok'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-receipt icon-orange"></i>Premi pokok</div>
                                    <div class="summary-value">Rp {{ number_format($q['premi_pokok'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($q['premi_perluasan']) && $q['premi_perluasan'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-shield-plus icon-purple"></i>Perluasan</div>
                                    <div class="summary-value">Rp {{ number_format($q['premi_perluasan'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(($q['jenis_pertanggungan'] ?? '') == 'comprehensive' && isset($q['loading']) && $q['loading'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-speedometer2 icon-blue"></i> Loading</div>
                                    <div class="summary-value">Rp {{ number_format($q['loading'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($q['diskon']) && $q['diskon'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-tag icon-green"></i>Diskon</div>
                                    <div class="summary-value">Rp {{ number_format($q['diskon'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($q['biaya_riwayat_klaim']) && $q['biaya_riwayat_klaim'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-exclamation-circle icon-orange"></i>Riwayat klaim</div>
                                    <div class="summary-value">Rp {{ number_format($q['biaya_riwayat_klaim'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($q['biaya_materai']) && $q['biaya_materai'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-file-earmark-text icon-purple"></i>Biaya materai</div>
                                    <div class="summary-value">Rp {{ number_format($q['biaya_materai'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($q['biaya_polis']) && $q['biaya_polis'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-wallet2 icon-blue"></i>Biaya polis</div>
                                    <div class="summary-value">Rp {{ number_format($q['biaya_polis'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($q['premi_akhir']) && $q['premi_akhir'] > 0)
                                <div class="summary-total">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="summary-total-title">
                                                <i class="bi bi-patch-check-fill me-1"></i>
                                                Total Premi
                                            </div>
                                            <small>Estimasi premi kendaraan</small>
                                        </div>
                                        <div class="amount">
                                            Rp {{ number_format($q['premi_akhir'], 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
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

                    <div class="summary-action mt-2 pt-0">
                        <button type="submit"
                            form="jpAstorForm"
                            class="btn btn-primary w-100 mb-2"
                            formaction="{{ route('jp-astor.perhitungan.calculate') }}">
                            <i class="bi bi-calculator me-2"></i>
                            Hitung Premi
                        </button>

                        <button type="submit"
                            form="jpAstorForm"
                            class="btn btn-success w-100 mb-2"
                            formaction="{{ route('jp-astor.perhitungan.store') }}">
                            <i class="bi bi-save2 me-2"></i>
                            Simpan
                        </button>

                        <a href="{{ route('jp-astor.kelola-premi.index') }}"
                            class="btn btn-outline-secondary w-100">
                                <i class="bi bi-gear me-2"></i>
                                Kelola Premi
                            </a>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- row -->
</div> <!-- container -->

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('jpAstorForm');
    if (!form) return;

    const mou = document.getElementById('mou');
    const atas = document.getElementById('pakai_rate_atas');
    const rekom = document.getElementById('pakai_rate_rekomendasi');
    const tengah = document.getElementById('pakai_rate_tengah');
    const rateInput = document.getElementById('rate_input');
    const btnRefreshRate = document.getElementById('btnRefreshRate');

    const rateBawahCard = document.getElementById('rateBawahCard');
    const rateAtasCard = document.getElementById('rateAtasCard');
    const rateTengahCard = document.getElementById('rateTengahCard');
    const rateRekomCard = document.getElementById('rateRekomCard');

    const tahunPembuatan = document.getElementById('tahun_pembuatan');
    const usiaKendaraan = document.getElementById('usia_kendaraan');
    const periode = document.getElementById('periode_pertanggungan');
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');

    const el = (name) => form.querySelector(`[name="${name}"]`);

    const riwayatKlaimEl = document.querySelector('[name="riwayat_klaim"]');

    function getRiwayatKlaim() {
        const val = riwayatKlaimEl?.value || '';
        return val === '' ? 'tidak' : val;
    }

    function toNumber(v) {
        return parseFloat(v || 0) || 0;
    }

    function fmt(n) {
        if (n === null || n === undefined || n === '' || isNaN(n)) return '-';
        return Number(n).toFixed(6).replace('.', ',');
    }

    function isRoda2(text) {
        text = (text || '').toLowerCase();
        return text.includes('motor') || text.includes('roda 2') || text.includes('sepeda motor');
    }

    function isBus(text) {
        text = (text || '').toLowerCase();
        return text.includes('bus') && !text.includes('minibus');
    }

    function isTruckPickup(text) {
        text = (text || '').toLowerCase();
        return text.includes('truck') || text.includes('truk') || text.includes('pickup') || text.includes('pick-up');
    }

    function isMinibus(text) {
        return (text || '').toLowerCase().includes('minibus');
    }

    function hasEnoughDataForRange() {
        const jenis = el('jenis_pertanggungan')?.value || '';
        const wilayah = el('wilayah')?.value || '';
        const up = toNumber(el('uang_pertanggungan')?.value);
        const jk = el('jenis_kendaraan')?.value || '';
        return !!(jenis && wilayah && up && jk);
    }

    function getRateRange() {
        if (!hasEnoughDataForRange()) return { bawah: null, atas: null };

        const jenis = el('jenis_pertanggungan')?.value || '';
        const wilayah = String(el('wilayah')?.value || '');
        const up = toNumber(el('uang_pertanggungan')?.value);
        const jk = el('jenis_kendaraan')?.value || '';

        if (isRoda2(jk)) {
            return jenis === 'comprehensive'
                ? { bawah: 0.0318, atas: 0.0350 }
                : { bawah: 0.0176, atas: 0.0211 };
        }

        if (isBus(jk)) {
            const comp = {
                '1': { bawah: 0.0104, atas: 0.0114 },
                '2': { bawah: 0.0104, atas: 0.0114 },
                '3': { bawah: 0.0088, atas: 0.0097 },
            };
            const tlo = {
                '1': { bawah: 0.0023, atas: 0.0029 },
                '2': { bawah: 0.0023, atas: 0.0029 },
                '3': { bawah: 0.0018, atas: 0.0022 },
            };
            return jenis === 'comprehensive' ? (comp[wilayah] || { bawah: null, atas: null }) : (tlo[wilayah] || { bawah: null, atas: null });
        }

        if (isTruckPickup(jk)) {
            const comp = {
                '1': { bawah: 0.0242, atas: 0.0267 },
                '2': { bawah: 0.0239, atas: 0.0263 },
                '3': { bawah: 0.0223, atas: 0.0246 },
            };
            const tlo = {
                '1': { bawah: 0.0088, atas: 0.0107 },
                '2': { bawah: 0.0168, atas: 0.0202 },
                '3': { bawah: 0.0081, atas: 0.0098 },
            };
            return jenis === 'comprehensive' ? (comp[wilayah] || { bawah: null, atas: null }) : (tlo[wilayah] || { bawah: null, atas: null });
        }

        const kategori = up <= 125000000 ? 1 : up <= 200000000 ? 2 : up <= 400000000 ? 3 : up <= 800000000 ? 4 : 5;

        const comp = {
            1: { '1': { bawah: 0.0382, atas: 0.0420 }, '2': { bawah: 0.0326, atas: 0.0359 }, '3': { bawah: 0.0253, atas: 0.0278 } },
            2: { '1': { bawah: 0.0267, atas: 0.0294 }, '2': { bawah: 0.0247, atas: 0.0272 }, '3': { bawah: 0.0269, atas: 0.0296 } },
            3: { '1': { bawah: 0.0218, atas: 0.0240 }, '2': { bawah: 0.0208, atas: 0.0229 }, '3': { bawah: 0.0179, atas: 0.0197 } },
            4: { '1': { bawah: 0.0120, atas: 0.0132 }, '2': { bawah: 0.0120, atas: 0.0132 }, '3': { bawah: 0.0114, atas: 0.0125 } },
            5: { '1': { bawah: 0.0105, atas: 0.0116 }, '2': { bawah: 0.0105, atas: 0.0116 }, '3': { bawah: 0.0105, atas: 0.0116 } },
        };

        const tlo = {
            1: { '1': { bawah: 0.0047, atas: 0.0056 }, '2': { bawah: 0.0065, atas: 0.0078 }, '3': { bawah: 0.0051, atas: 0.0056 } },
            2: { '1': { bawah: 0.0063, atas: 0.0069 }, '2': { bawah: 0.0044, atas: 0.0053 }, '3': { bawah: 0.0044, atas: 0.0048 } },
            3: { '1': { bawah: 0.0041, atas: 0.0046 }, '2': { bawah: 0.0038, atas: 0.0042 }, '3': { bawah: 0.0029, atas: 0.0035 } },
            4: { '1': { bawah: 0.0025, atas: 0.0030 }, '2': { bawah: 0.0025, atas: 0.0030 }, '3': { bawah: 0.0023, atas: 0.0027 } },
            5: { '1': { bawah: 0.0020, atas: 0.0024 }, '2': { bawah: 0.0020, atas: 0.0024 }, '3': { bawah: 0.0020, atas: 0.0024 } },
        };

        return jenis === 'comprehensive'
            ? (comp[kategori][wilayah] || { bawah: null, atas: null })
            : (tlo[kategori][wilayah] || { bawah: null, atas: null });
    }

    function getFaktorRisiko() {
        let f = 0;
        const usia = parseInt(el('usia_pengemudi')?.value || 0);

        if (usia >= 17 && usia <= 30) f += 3;
        else if (usia >= 31 && usia <= 45) f += 1;
        else if (usia >= 46) f += 2;

        const penggunaan = el('penggunaan_kendaraan')?.value || '';
        const kondisi = el('kondisi_kendaraan')?.value || '';

        if (penggunaan === 'Pribadi/Dinas') f += 1;
        else if (penggunaan === 'Komersial/Disewakan') f += 2;
        else if (penggunaan === 'Angkutan Umum') f += 3;

        if (kondisi === 'Tidak Laik Jalan') f += 2;
        else if (kondisi === 'Dalam Perbaikan') f += 1;

        return f;
    }

    function setExclusive(active) {
        [mou, atas, rekom, tengah].forEach(cb => {
            if (cb !== active) cb.checked = false;
        });
    }

    function updateRate() {
        const range = getRateRange();
        const hasRange = range.bawah !== null && range.atas !== null;
        const faktor = getFaktorRisiko();
        const canCalcRekom = hasRange &&
            el('usia_pengemudi')?.value &&
            el('penggunaan_kendaraan')?.value &&
            el('kondisi_kendaraan')?.value;

        const rateTengah = hasRange ? (range.bawah + range.atas) / 2 : null;
        const rateRekom = canCalcRekom ? (range.bawah * (1 + (faktor / 100))) : null;

        rateBawahCard.textContent = fmt(range.bawah);
        rateAtasCard.textContent = fmt(range.atas);
        rateTengahCard.textContent = fmt(rateTengah);
        rateRekomCard.textContent = fmt(rateRekom);

        if (mou.checked && hasRange) {
            rateInput.value = Number(range.bawah).toFixed(6);
            rateInput.readOnly = true;
        } else if (atas.checked && hasRange) {
            rateInput.value = Number(range.atas).toFixed(6);
            rateInput.readOnly = true;
        } else if (rekom.checked && rateRekom !== null) {
            rateInput.value = Number(rateRekom).toFixed(6);
            rateInput.readOnly = true;
        } else if (tengah.checked && rateTengah !== null) {
            rateInput.value = Number(rateTengah).toFixed(6);
            rateInput.readOnly = true;
        } else {
            rateInput.value = '';
            rateInput.readOnly = false;
        }
    }

    [mou, atas, rekom, tengah].forEach(cb => {
        cb.addEventListener('change', function () {
            if (this.checked) setExclusive(this);
            updateRate();
        });
    });

    form.querySelectorAll('input, select').forEach(elm => {
        elm.addEventListener('input', updateRate);
        elm.addEventListener('change', updateRate);
    });

    btnRefreshRate?.addEventListener('click', updateRate);

    updateRate();

    function updateUsiaKendaraan() {
        const tahun = parseInt(tahunPembuatan.value);
        if (!tahun) {
            usiaKendaraan.value = '';
            return;
        }

        const nowYear = new Date().getFullYear();
        const usia = nowYear - tahun;
        usiaKendaraan.value = usia >= 0 ? usia : '';
    }

    function addMonths(date, months) {
        const d = new Date(date);
        d.setMonth(d.getMonth() + months);
        return d;
    }

    function formatDateYmd(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function updateTanggalSelesai() {
        const start = tanggalMulai.value;
        const bulan = parseInt(periode.value);

        if (!start || !bulan) {
            tanggalSelesai.value = '';
            return;
        }

        const result = addMonths(new Date(start + 'T00:00:00'), bulan);
        tanggalSelesai.value = formatDateYmd(result);
    }

    tahunPembuatan?.addEventListener('input', updateUsiaKendaraan);
    periode?.addEventListener('change', updateTanggalSelesai);
    tanggalMulai?.addEventListener('change', updateTanggalSelesai);

    updateUsiaKendaraan();
    updateTanggalSelesai();
});
</script>
@endpush
@endsection