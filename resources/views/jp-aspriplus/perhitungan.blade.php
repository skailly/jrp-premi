@extends('layouts.app')

@section('content')
@php
    $q = session('quotation_preview');
    $classLabels = [
        'I' => 'Kelas I - pekerjaan kantor, administrasi, dokter, pengacara, dosen, guru, notaris, dan sejenisnya',
        'II' => 'Kelas II - pekerjaan kantor atau sering dinas luar, tenaga fisik ringan, sales, peneliti, insinyur non-lapangan, dan sejenisnya',
        'III' => 'Kelas III - pekerjaan lapangan/manual, buruh, sopir, montir, masinis, awak kapal, pegawai gudang, dan sejenisnya',
        'IV' => 'Kelas IV - pekerjaan kasar/berbahaya, logger, tambang, penyelam, pilot, bahan peledak, dan sejenisnya',
    ];
    $periodOptions = [
        1 => '1 bulan (20%)',
        2 => '2 bulan (30%)',
        3 => '3 bulan (40%)',
        4 => '4 bulan (50%)',
        6 => '6 bulan (60%)',
        9 => '9 bulan (80%)',
        12 => '12 bulan (100%)',
    ];
    $jenisProduk = old('jenis_produk', $q['type'] ?? 'paket');
    $oldPaketGroup = old('paket_group', $q['header']['paket_group'] ?? '');
    $oldPaketKey = old('paket_key', $q['header']['paket_key'] ?? '');
    $selectedBenefits = old('selected_benefits', $q['header']['selected_benefits'] ?? []);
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
    .summary-header {
        background:linear-gradient(135deg,#16a34a,#15803d); padding:.75rem .9rem;
    }
    .summary-title {
        font-size:.95rem; font-weight:700; margin-bottom:0; color:#fff; line-height:1.1;
    }
    .summary-subtitle {
        color:rgba(255,255,255,.85); font-size:.72rem; line-height:1.1; margin-top:1px;
    }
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
    .section-title {
        font-weight:700; color:#1e293b; margin-bottom:1rem;
    }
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
    @media (max-width: 992px) {
        .sticky-summary { position:relative; top:0; }
    }
</style>

<div class="container py-4">
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="page-title mb-1">
                    <i class="bi bi-calculator-fill text-primary me-2"></i>
                    Perhitungan JP-ASPRI Plus
                </h2>
                <p class="subtitle mb-0">
                    Perhitungan premi asuransi secara otomatis, cepat, dan akurat.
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
            <form id="calcForm" action="{{ route('jp-aspriplus.calculate') }}" method="POST">
                @csrf

                <input type="hidden" name="saved_paket_group" id="saved_paket_group" value="{{ $oldPaketGroup }}">
                <input type="hidden" name="saved_paket_key" id="saved_paket_key" value="{{ $oldPaketKey }}">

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
                                        <label class="form-label compact-label"><i class="bi bi-person me-1"></i>Nama Tertanggung*</label>
                                        <input type="text" name="nama_tertanggung" class="form-control @error('nama_tertanggung') is-invalid @enderror" value="{{ old('nama_tertanggung') }}">
                                        @error('nama_tertanggung')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-credit-card me-1"></i>No. KTP</label>
                                        <input type="text" name="no_ktp" class="form-control @error('no_ktp') is-invalid @enderror" value="{{ old('no_ktp') }}">
                                        @error('no_ktp')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-gender-ambiguous me-1"></i>Jenis Kelamin*</label>
                                        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                            <option value="">-- Pilih --</option>
                                            <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                                            <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                                        </select>
                                        @error('jenis_kelamin')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-geo-alt me-1"></i>Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror" value="{{ old('tempat_lahir') }}">
                                        @error('tempat_lahir')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-calendar-event me-1"></i>Tanggal Lahir*</label>
                                        <input type="date" id="tgl_lahir" name="tgl_lahir" class="form-control @error('tgl_lahir') is-invalid @enderror" value="{{ old('tgl_lahir') }}">
                                        @error('tgl_lahir')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-person-badge me-1"></i>Umur</label>
                                        <input type="text" id="usia" class="form-control" readonly value="">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-geo me-1"></i>Alamat</label>
                                        <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                                        @error('alamat')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-shield-check me-1"></i>Kelas Risiko*</label>
                                        <select name="kelas_risiko" id="kelas_risiko" class="form-select @error('kelas_risiko') is-invalid @enderror">
                                            <option value="">-- Pilih --</option>
                                            <option value="I" @selected(old('kelas_risiko') === 'I')>Kelas I</option>
                                            <option value="II" @selected(old('kelas_risiko') === 'II')>Kelas II</option>
                                            <option value="III" @selected(old('kelas_risiko') === 'III')>Kelas III</option>
                                            <option value="IV" @selected(old('kelas_risiko') === 'IV')>Kelas IV</option>
                                        </select>
                                        <div class="text-muted mt-1 small" id="kelas_desc"></div>
                                        @error('kelas_risiko')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-briefcase me-1"></i>Jabatan</label>
                                        <input type="text" name="jabatan_posisi" class="form-control @error('jabatan_posisi') is-invalid @enderror" value="{{ old('jabatan_posisi') }}">
                                        @error('jabatan_posisi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-calendar-range me-1"></i>Periode Pertanggungan*</label>
                                        <select name="periode_pertanggungan" id="periode_pertanggungan" class="form-select @error('periode_pertanggungan') is-invalid @enderror">
                                            @foreach($periodOptions as $months => $label)
                                                <option value="{{ $months }}" @selected((string)old('periode_pertanggungan', 12) === (string)$months)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('periode_pertanggungan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-calendar-plus me-1"></i>Tanggal Mulai*</label>
                                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai') }}">
                                        @error('tanggal_mulai')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-calendar-check me-1"></i>Tanggal Selesai</label>
                                        <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control" readonly>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-telephone me-1"></i>No. HP</label>
                                        <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}">
                                        @error('no_hp')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label compact-label"><i class="bi bi-envelope me-1"></i>Email</label>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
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
                                        <label class="form-label compact-label"><i class="bi bi-diagram-3 me-1"></i>Jenis Perhitungan*</label>
                                        <select id="jenis_produk" name="jenis_produk" class="form-select @error('jenis_produk') is-invalid @enderror">
                                            <option value="paket" @selected($jenisProduk === 'paket')>Paket</option>
                                            <option value="custom" @selected($jenisProduk === 'custom')>Custom</option>
                                        </select>
                                        @error('jenis_produk')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div id="paket-section" class="mt-3 {{ $jenisProduk === 'paket' ? '' : 'd-none' }}">
                                    <div class="package-card">
                                        <label class="form-label compact-label"><i class="bi bi-box-seam me-1"></i>Group Paket</label>
                                        <select name="paket_group" id="paket_group" class="form-select @error('paket_group') is-invalid @enderror">
                                            <option value="">-- Pilih Group Paket --</option>
                                            <option value="exclusive_plus" @selected($oldPaketGroup === 'exclusive_plus')>Exclusive Plus</option>
                                            <option value="executive_plus" @selected($oldPaketGroup === 'executive_plus')>Executive Plus</option>
                                        </select>
                                        @error('paket_group')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="package-card">
                                        <label class="form-label compact-label"><i class="bi bi-box me-1"></i>Paket Key</label>
                                        <select name="paket_key" id="paket_key" class="form-select @error('paket_key') is-invalid @enderror">
                                            <option value="">-- Pilih Paket --</option>
                                        </select>
                                        @error('paket_key')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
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

                                <div id="custom-section" class="mt-3 {{ $jenisProduk === 'custom' ? '' : 'd-none' }}">
                                    <div class="warning mb-3">
                                        Pilih jaminan yang diinginkan lalu isi nilai pertanggungan.
                                    </div>

                                    <div class="benefit-grid">
                                        <div class="benefit-box">
                                            <label class="form-check-label d-block mb-2">
                                                <input class="form-check-input me-2 benefit-check" type="checkbox" name="selected_benefits[]" value="A" @checked(in_array('A', $selectedBenefits, true))>
                                                Jaminan A
                                            </label>
                                            <input type="number" name="jaminan_a" class="form-control @error('jaminan_a') is-invalid @enderror" value="{{ old('jaminan_a') }}" placeholder="Rp">
                                            @error('jaminan_a')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="benefit-box">
                                            <label class="form-check-label d-block mb-2">
                                                <input class="form-check-input me-2 benefit-check" type="checkbox" name="selected_benefits[]" value="B" @checked(in_array('B', $selectedBenefits, true))>
                                                Jaminan B
                                            </label>
                                            <input type="number" name="jaminan_b" class="form-control @error('jaminan_b') is-invalid @enderror" value="{{ old('jaminan_b') }}" placeholder="Rp">
                                            @error('jaminan_b')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="benefit-box">
                                            <label class="form-check-label d-block mb-2">
                                                <input class="form-check-input me-2 benefit-check" type="checkbox" name="selected_benefits[]" value="C" @checked(in_array('C', $selectedBenefits, true))>
                                                Jaminan C
                                            </label>
                                            <input type="number" name="jaminan_c" class="form-control @error('jaminan_c') is-invalid @enderror" value="{{ old('jaminan_c') }}" placeholder="Rp">
                                            @error('jaminan_c')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="benefit-box">
                                            <label class="form-check-label d-block mb-2">
                                                <input class="form-check-input me-2 benefit-check" type="checkbox" name="selected_benefits[]" value="D" @checked(in_array('D', $selectedBenefits, true))>
                                                Santunan Rawat Inap
                                            </label>
                                            <input type="number" name="rawat_inap" class="form-control @error('rawat_inap') is-invalid @enderror" value="{{ old('rawat_inap') }}" placeholder="Rp">
                                            @error('rawat_inap')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="benefit-box" style="grid-column:1 / -1;">
                                            <label class="form-check-label d-block mb-2">
                                                <input class="form-check-input me-2 benefit-check" type="checkbox" name="selected_benefits[]" value="E" @checked(in_array('E', $selectedBenefits, true))>
                                                Santunan Biaya Evakuasi
                                            </label>
                                            <input type="number" name="evakuasi" class="form-control @error('evakuasi') is-invalid @enderror" value="{{ old('evakuasi') }}" placeholder="Rp">
                                            @error('evakuasi')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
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

                <!-- <div class="d-flex flex-wrap gap-2 mt-2">
                    <button type="submit"
                            formaction="{{ route('jp-aspriplus.calculate') }}"
                            class="btn btn-primary w-100">
                        <i class="bi bi-calculator me-1"></i>Hitung
                    </button>
                    <button type="reset"
                            class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div> -->
            </form>
        </div>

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
                                <small class="summary-subtitle">Ringkasan estimasi premi JP-ASPRI Plus</small>
                            </div>
                        </div>
                    </div>

                    <div class="summary-body">
                        @if(!empty($q) && is_array($q))
                            @php
                                $header = $q['header'] ?? [];
                                $items = $q['items'] ?? [];
                                $type = $q['type'] ?? ($header['jenis_produk'] ?? 'paket');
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

                            @if(isset($header['premi_pokok']) && $header['premi_pokok'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-receipt icon-orange"></i>Premi Pokok</div>
                                    <div class="summary-value">Rp {{ number_format($header['premi_pokok'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(isset($header['premi_custom_total']) && $header['premi_custom_total'] > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-cash-stack icon-green"></i>Premi Custom</div>
                                    <div class="summary-value">Rp {{ number_format($header['premi_custom_total'], 0, ',', '.') }}</div>
                                </div>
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

                            <!-- @if(!empty($items))
                                <div class="mt-3">
                                    <div class="section-title mb-2">Detail Benefit</div>
                                    @foreach($items as $item)
                                        <div class="summary-item">
                                            <div class="summary-label">
                                                <i class="bi bi-dot icon-blue"></i>{{ $item['benefit_name'] ?? '-' }}
                                            </div>
                                            <div class="summary-value">
                                                Rp {{ number_format($item['sum_insured'] ?? 0, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif -->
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
                        <button type="submit" form="calcForm" class="btn btn-primary" formaction="{{ route('jp-aspriplus.calculate') }}">
                            <i class="bi bi-calculator me-1"></i>Hitung Premi
                        </button>
                        <button type="submit" form="calcForm" class="btn btn-success" formaction="{{ route('jp-aspriplus.save') }}">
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

<div id="jpaspri-data" data-class-labels='@json($classLabels)'></div>

<script>
(function () {
    const dataEl = document.getElementById('jpaspri-data');
    const classLabels = JSON.parse(dataEl.dataset.classLabels || '{}');

    const jenisProduk = document.getElementById('jenis_produk');
    const paketSection = document.getElementById('paket-section');
    const customSection = document.getElementById('custom-section');
    const kelasRisiko = document.getElementById('kelas_risiko');
    const kelasDesc = document.getElementById('kelas_desc');
    const tglLahir = document.getElementById('tgl_lahir');
    const usia = document.getElementById('usia');
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');
    const periode = document.getElementById('periode_pertanggungan');
    const paketGroup = document.getElementById('paket_group');
    const paketKey = document.getElementById('paket_key');
    const packageStatus = document.getElementById('package_status');
    const packageBenefitSummary = document.getElementById('package_benefit_summary');
    const packageBenefitList = document.getElementById('package_benefit_list');
    const customSummary = document.getElementById('custom_summary');
    const savedPaketGroup = document.getElementById('saved_paket_group');
    const savedPaketKey = document.getElementById('saved_paket_key');

    const packages = {
        exclusive_plus: [
            { key:'silver', label:'JP-ASPRI SILVER', benefits:{ a:25000000, b:25000000, c:2500000, d:500000, e:2500000 } },
            { key:'gold', label:'JP-ASPRI GOLD', benefits:{ a:50000000, b:50000000, c:5000000, d:1000000, e:5000000 } },
            { key:'platinum', label:'JP-ASPRI PLATINUM', benefits:{ a:100000000, b:100000000, c:10000000, d:2000000, e:10000000 } }
        ],
        executive_plus: [
            { key:'super_platinum', label:'JP-ASPRI SUPER PLATINUM', benefits:{ a:250000000, b:250000000, c:25000000, d:5000000, e:25000000 } },
            { key:'mega_platinum', label:'JP-ASPRI MEGA PLATINUM', benefits:{ a:500000000, b:500000000, c:50000000, d:5000000, e:50000000 } },
            { key:'top_platinum', label:'JP-ASPRI TOP PLATINUM', benefits:{ a:1000000000, b:1000000000, c:100000000, d:5000000, e:50000000 } }
        ]
    };

    const rates = {
        I: { A:0.75, B:0.75, C:12.5, D:10, E:3 },
        II: { A:0.80, B:0.80, C:12.5, D:10, E:3 },
        III: { A:0.85, B:0.90, C:12.5, D:10, E:3 },
        IV: { A:2.90, B:2.50, C:15, D:10, E:3 }
    };

    const factor = { 1:0.2, 2:0.3, 3:0.4, 4:0.5, 6:0.6, 9:0.8, 12:1 };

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

    function setClassDesc() {
        kelasDesc.textContent = classLabels[kelasRisiko.value] || '';
    }

    function fillPackageKeys() {
        const selected = paketGroup.value;
        const current = "{{ $oldPaketKey }}";
        paketKey.innerHTML = '<option value="">-- Pilih Paket --</option>';

        (packages[selected] || []).forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.key;
            opt.textContent = item.label;
            if (current === item.key) opt.selected = true;
            paketKey.appendChild(opt);
        });
    }

    function syncSavedPackage() {
        document.getElementById('saved_paket_group').value = paketGroup.value || '';
        document.getElementById('saved_paket_key').value = paketKey.value || '';
    }

    paketGroup.addEventListener('change', () => {
        fillPackageKeys();
        syncSavedPackage();
    });

    paketKey.addEventListener('change', syncSavedPackage);

    function renderPackage() {
        const group = paketGroup.value;
        const key = paketKey.value;
        const selected = (packages[group] || []).find(x => x.key === key);

        if (!selected) {
            packageStatus.textContent = 'Belum dipilih';
            packageBenefitSummary.textContent = 'Pilih group dan paket untuk melihat detail benefit.';
            packageBenefitList.innerHTML = '';
            syncSavedPackage();
            return;
        }

        packageStatus.textContent = selected.label;
        packageBenefitSummary.innerHTML = '<strong>Benefit paket aktif.</strong>';
        const map = [
            ['Jaminan A', selected.benefits.a],
            ['Jaminan B', selected.benefits.b],
            ['Jaminan C', selected.benefits.c],
            ['Santunan Rawat Inap', selected.benefits.d],
            ['Santunan Biaya Evakuasi', selected.benefits.e],
        ];
        packageBenefitList.innerHTML = map.map(row => `
            <div class="d-flex justify-content-between py-1 border-bottom">
                <span>${row[0]}</span>
                <strong>${rupiah(row[1])}</strong>
            </div>
        `).join('');
        syncSavedPackage();
    }

    function renderCustom() {
        const k = kelasRisiko.value;
        const r = rates[k];
        if (!r) {
            customSummary.textContent = 'Pilih kelas risiko untuk melihat ringkasan rate.';
            return;
        }

        const fields = [
            ['A', 'Jaminan A', 'jaminan_a'],
            ['B', 'Jaminan B', 'jaminan_b'],
            ['C', 'Jaminan C', 'jaminan_c'],
            ['D', 'Santunan Rawat Inap', 'rawat_inap'],
            ['E', 'Santunan Biaya Evakuasi', 'evakuasi'],
        ];

        const rows = [];
        fields.forEach(([code, label, name]) => {
            const cb = document.querySelector(`.benefit-check[value="${code}"]`);
            const input = document.querySelector(`input[name="${name}"]`);
            if (!cb || !input || !cb.checked) return;
            const sum = Number(input.value || 0);
            const rr = Number(r[code] || 0);
            const ff = Number(factor[periode.value] || 1);
            rows.push(`<div class="d-flex justify-content-between py-1 border-bottom"><span>${label}</span><strong>${rupiah(sum)} × ${rr}‰ × ${ff}</strong></div>`);
        });

        customSummary.innerHTML = rows.length ? rows.join('') : 'Centang jaminan dan isi nilai pertanggungan untuk melihat ringkasan.';
    }

    function toggleSections() {
        const v = jenisProduk.value;
        paketSection.classList.toggle('d-none', v !== 'paket');
        customSection.classList.toggle('d-none', v !== 'custom');
        if (v === 'paket') renderPackage();
        else renderCustom();
    }

    function updateDate() {
        tanggalSelesai.value = addMonths(tanggalMulai.value, periode.value);
    }

    tglLahir.addEventListener('change', () => usia.value = age(tglLahir.value));
    kelasRisiko.addEventListener('change', () => { setClassDesc(); renderCustom(); });
    tanggalMulai.addEventListener('change', updateDate);
    periode.addEventListener('change', () => { updateDate(); renderCustom(); });
    jenisProduk.addEventListener('change', toggleSections);
    paketGroup.addEventListener('change', () => { fillPackageKeys(); renderPackage(); });
    paketKey.addEventListener('change', renderPackage);

    document.querySelectorAll('.benefit-check').forEach(cb => cb.addEventListener('change', renderCustom));
    document.querySelectorAll('input[name="jaminan_a"],input[name="jaminan_b"],input[name="jaminan_c"],input[name="rawat_inap"],input[name="evakuasi"]').forEach(inp => {
        inp.addEventListener('input', renderCustom);
    });

    usia.value = age(tglLahir.value);
    setClassDesc();
    updateDate();
    fillPackageKeys();
    toggleSections();
    renderPackage();
    renderCustom();
})();
</script>
@endsection