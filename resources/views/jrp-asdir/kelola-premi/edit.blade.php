@extends('layouts.app')

@section('content')
<style>
    body { background:#f4f7fb; }
    .page-title { font-weight:700; color:#1e293b; }
    .subtitle { color:#64748b; font-size:.95rem; }
    .badge-soft { background:#dbeafe; color:#1d4ed8; padding:.4rem .7rem; border-radius:999px; font-size:.8rem; font-weight:600; }

    .accordion-item { border:none; border-radius:18px !important; overflow:hidden; margin-bottom:1rem; box-shadow:0 4px 14px rgba(0,0,0,.05); }
    .accordion-button { font-weight:600; padding:1rem 1.2rem; background:#fff; color:#1e293b; }
    .accordion-button:not(.collapsed) { background:linear-gradient(135deg,#2563eb,#1d4ed8); color:#fff; }
    .accordion-button:focus { box-shadow:none; }
    .accordion-body { background:#fff; padding:1.5rem; }

    .form-label { font-weight:600; color:#334155; margin-bottom:.4rem; }
    .form-control, .form-select { border-radius:12px; border:1px solid #dbe2ea; padding:.58rem .85rem; }
    .form-control:focus, .form-select:focus { border-color:#2563eb; box-shadow:0 0 0 4px rgba(37,99,235,.15); }

    .btn { border-radius:12px; font-weight:600; }
    .btn-primary { background:linear-gradient(135deg,#2563eb,#1d4ed8); border:none; }
    .btn-success { background:linear-gradient(135deg,#16a34a,#15803d); border:none; }
    .btn-outline-secondary { border-radius:12px; font-weight:600; }

    .sticky-summary { position:sticky; top:75px; }
    .summary-card { border:none; border-radius:18px; overflow:hidden; background:#fff; box-shadow:0 6px 18px rgba(0,0,0,.08); }
    .summary-header { background:linear-gradient(135deg,#16a34a,#15803d); padding:.7rem; color:#fff; }
    .summary-title { font-size:.95rem; font-weight:700; }
    .summary-subtitle { font-size:.72rem; color:rgba(255,255,255,.85); }
    .summary-body { padding:.7rem; }
    .summary-value { font-weight:700; font-size:.82rem; color:#1e293b; text-align:right; }
    .summary-total { margin-top:.75rem; padding:.8rem; border-radius:14px; background:linear-gradient(135deg,#f0fdf4,#dcfce7); border:1px dashed #22c55e; }
    .summary-total .amount { font-size:1.1rem; font-weight:800; color:#16a34a; }
    .summary-action { padding:.85rem; border-top:1px solid #e2e8f0; }
    .summary-action .btn { width:100%; margin-bottom:.5rem; }

    .summary-icon {
        width:36px;
        height:36px;
        border-radius:10px;
        background:rgba(255,255,255,.18);
        display:flex;
        align-items:center;
        justify-content:center;
        margin-right:8px;
        flex-shrink:0;
    }

    .summary-label {
        display:flex;
        align-items:center;
        gap:8px;
        color:#475569;
        font-size:.82rem;
    }

    .summary-label i {
        width:26px;
        height:26px;
        border-radius:8px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        font-size:.75rem;
        flex-shrink:0;
    }

    .summary-item {
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:.25rem 0;
        border-bottom:1px dashed #e2e8f0;
        transition:all .2s ease;
    }

    .summary-item:hover {
        transform:translateX(3px);
    }

    .summary-icon i {
        font-size:.95rem;
        color:#fff;
    }

    .icon-blue { background:#dbeafe; color:#2563eb; }
    .icon-green { background:#dcfce7; color:#16a34a; }
    .icon-purple { background:#f3e8ff; color:#9333ea; }
    .icon-orange { background:#ffedd5; color:#ea580c; }

    .benefit-card {
        border:none;
        border-radius:18px;
        background:#fff;
        box-shadow:0 6px 18px rgba(0,0,0,.08);
        overflow:hidden;
        margin-top:1rem;
    }
    .benefit-header {
        background:linear-gradient(135deg,#2563eb,#1d4ed8);
        color:#fff;
        padding:.9rem 1rem;
    }
    .benefit-body { padding:1rem; }
    .benefit-item {
        display:flex;
        align-items:flex-start;
        gap:.7rem;
        padding:.65rem 0;
        border-bottom:1px dashed #e2e8f0;
    }
    .benefit-item:last-child { border-bottom:none; }
    .benefit-icon {
        width:32px;
        height:32px;
        border-radius:10px;
        background:#e6fffb;
        color:#0f766e;
        display:flex;
        align-items:center;
        justify-content:center;
        flex:0 0 auto;
    }
    .benefit-text { flex:1; }
    .benefit-title { font-weight:700; color:#f0fdf4; font-size:.9rem; margin-bottom:.15rem; }
    .benefit-desc { font-weight:500; color:#64748b; font-size:.9rem; margin-top:.15rem; }

    .readonly-soft {
        background:#f8fafc !important;
    }

    @media (max-width:992px){ .sticky-summary{ position:relative; top:0; } }
</style>

@php
    $rateMap = [
        'cerdas' => 5000,
        'gemilang' => 10000,
        'unggul' => 17000,
        'inspirasi' => 25000,
        'prestasi' => 40000,
        'juara' => 75000,
    ];

    $labelMap = [
        'cerdas' => 'Paket Cerdas',
        'gemilang' => 'Paket Gemilang',
        'unggul' => 'Paket Unggul',
        'inspirasi' => 'Paket Inspirasi',
        'prestasi' => 'Paket Prestasi',
        'juara' => 'Paket Juara',
    ];

    $benefitMap = [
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
@endphp

<div class="container py-4">
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="page-title mb-1">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Edit Premi JRP-ASDIR
                </h2>
                <p class="subtitle mb-0">Ubah data premi JRP-ASDIR sesuai kebutuhan.</p>
            </div>
            <span class="badge-soft">
                <i class="bi bi-shield-check me-1"></i>
                Insurance Premium Editor
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="fw-bold mb-1">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> Terjadi kesalahan input.
            </div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <form id="calcForm" action="{{ route('jrp-asdir.premi.update', $quotation->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="accordion" id="jrpAsdirAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingData">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseData" aria-expanded="true" aria-controls="collapseData">
                                <i class="bi bi-building me-2"></i> Data Instansi & PIC
                            </button>
                        </h2>
                        <div id="collapseData" class="accordion-collapse collapse show" aria-labelledby="headingData" data-bs-parent="#jrpAsdirAccordion">
                            <div class="accordion-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-building me-1"></i> Nama Instansi</label>
                                        <input id="nama_instansi" type="text" name="nama_instansi" class="form-control @error('nama_instansi') is-invalid @enderror" value="{{ old('nama_instansi', $quotation->nama_instansi) }}">
                                        @error('nama_instansi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-diagram-3 me-1"></i> Jenjang</label>
                                        <select id="jenjang" name="jenjang" class="form-select @error('jenjang') is-invalid @enderror">
                                            <option value="">-- Pilih --</option>
                                            <option value="tk" {{ old('jenjang', $quotation->jenjang) == 'tk' ? 'selected' : '' }}>TK</option>
                                            <option value="sd" {{ old('jenjang', $quotation->jenjang) == 'sd' ? 'selected' : '' }}>SD</option>
                                            <option value="smp" {{ old('jenjang', $quotation->jenjang) == 'smp' ? 'selected' : '' }}>SMP</option>
                                            <option value="sma" {{ old('jenjang', $quotation->jenjang) == 'sma' ? 'selected' : '' }}>SMA/SMK/MA/Sederajat</option>
                                            <option value="pt" {{ old('jenjang', $quotation->jenjang) == 'pt' ? 'selected' : '' }}>Perguruan Tinggi</option>
                                            <option value="bimbel" {{ old('jenjang', $quotation->jenjang) == 'bimbel' ? 'selected' : '' }}>Bimbel</option>
                                            <option value="lainnya" {{ old('jenjang', $quotation->jenjang) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                        </select>
                                        @error('jenjang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-geo-alt me-1"></i> Alamat Instansi</label>
                                        <textarea id="alamat_instansi" name="alamat_instansi" class="form-control @error('alamat_instansi') is-invalid @enderror">{{ old('alamat_instansi', $quotation->alamat_instansi) }}</textarea>
                                        @error('alamat_instansi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-telephone me-1"></i> No. Telp Instansi</label>
                                        <input id="no_telp_instansi" type="text" name="no_telp_instansi" class="form-control @error('no_telp_instansi') is-invalid @enderror" value="{{ old('no_telp_instansi', $quotation->no_telp_instansi) }}">
                                        @error('no_telp_instansi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-person-badge me-1"></i> Nama PIC</label>
                                        <input id="nama_pic" type="text" name="nama_pic" class="form-control @error('nama_pic') is-invalid @enderror" value="{{ old('nama_pic', $quotation->nama_pic) }}">
                                        @error('nama_pic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-briefcase me-1"></i> Jabatan PIC</label>
                                        <input id="jabatan_pic" type="text" name="jabatan_pic" class="form-control @error('jabatan_pic') is-invalid @enderror" value="{{ old('jabatan_pic', $quotation->jabatan_pic) }}">
                                        @error('jabatan_pic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-telephone-forward me-1"></i> No. Telp PIC</label>
                                        <input id="no_telp_pic" type="text" name="no_telp_pic" class="form-control @error('no_telp_pic') is-invalid @enderror" value="{{ old('no_telp_pic', $quotation->no_telp_pic) }}">
                                        @error('no_telp_pic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-envelope me-1"></i> Email PIC</label>
                                        <input id="email_pic" type="email" name="email_pic" class="form-control @error('email_pic') is-invalid @enderror" value="{{ old('email_pic', $quotation->email_pic) }}">
                                        @error('email_pic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-house-door me-1"></i> Alamat PIC</label>
                                        <textarea id="alamat_pic" name="alamat_pic" class="form-control @error('alamat_pic') is-invalid @enderror">{{ old('alamat_pic', $quotation->alamat_pic) }}</textarea>
                                        @error('alamat_pic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-chat-left-text me-1"></i> Keterangan Tambahan</label>
                                        <textarea id="keterangan" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $quotation->keterangan) }}</textarea>
                                        @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        <div><small>*dapat diisi dengan nama kelas / jurusan</small></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingProduk">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseProduk" aria-expanded="false" aria-controls="collapseProduk">
                                <i class="bi bi-ui-checks-grid me-2"></i> Perhitungan Premi
                            </button>
                        </h2>
                        <div id="collapseProduk" class="accordion-collapse collapse" aria-labelledby="headingProduk" data-bs-parent="#jrpAsdirAccordion">
                            <div class="accordion-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-tags me-1"></i> Paket</label>
                                        <select id="paket" name="paket" class="form-select @error('paket') is-invalid @enderror">
                                            <option value="">-- Pilih Paket --</option>
                                            <option value="cerdas" {{ old('paket', $quotation->paket) == 'cerdas' ? 'selected' : '' }}>Paket Cerdas - Rp5.000</option>
                                            <option value="gemilang" {{ old('paket', $quotation->paket) == 'gemilang' ? 'selected' : '' }}>Paket Gemilang - Rp10.000</option>
                                            <option value="unggul" {{ old('paket', $quotation->paket) == 'unggul' ? 'selected' : '' }}>Paket Unggul - Rp17.000</option>
                                            <option value="inspirasi" {{ old('paket', $quotation->paket) == 'inspirasi' ? 'selected' : '' }}>Paket Inspirasi - Rp25.000</option>
                                            <option value="prestasi" {{ old('paket', $quotation->paket) == 'prestasi' ? 'selected' : '' }}>Paket Prestasi - Rp40.000</option>
                                            <option value="juara" {{ old('paket', $quotation->paket) == 'juara' ? 'selected' : '' }}>Paket Juara - Rp75.000</option>
                                        </select>
                                        @error('paket')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-calendar-range me-1"></i> Periode Pertanggungan</label>
                                        <select id="periode_pertanggungan" name="periode_pertanggungan" class="form-select @error('periode_pertanggungan') is-invalid @enderror">
                                            <option value="6" {{ old('periode_pertanggungan', $quotation->periode_pertanggungan) == '6' ? 'selected' : '' }}>6 bulan</option>
                                            <option value="12" {{ old('periode_pertanggungan', $quotation->periode_pertanggungan) == '12' ? 'selected' : '' }}>12 bulan</option>
                                        </select>
                                        @error('periode_pertanggungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            <i class="bi bi-calendar-event me-1"></i> Tanggal Mulai
                                        </label>
                                        <input
                                            id="tanggal_mulai"
                                            type="date"
                                            name="tanggal_mulai"
                                            class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                            value="{{ old('tanggal_mulai', $quotation->tanggal_mulai ? \Carbon\Carbon::parse($quotation->tanggal_mulai)->format('Y-m-d') : '') }}"
                                        >
                                        @error('tanggal_mulai')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            <i class="bi bi-calendar-check me-1"></i> Tanggal Selesai
                                        </label>
                                        <input
                                            id="tanggal_selesai"
                                            type="date"
                                            name="tanggal_selesai"
                                            class="form-control readonly-soft"
                                            readonly
                                            value="{{ old('tanggal_selesai', $quotation->tanggal_selesai ? \Carbon\Carbon::parse($quotation->tanggal_selesai)->format('Y-m-d') : '') }}"
                                        >
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"><i class="bi bi-people me-1"></i> Jumlah Tertanggung</label>
                                        <input id="jumlah_tertanggung" type="number" name="jumlah_tertanggung" min="1" class="form-control @error('jumlah_tertanggung') is-invalid @enderror" value="{{ old('jumlah_tertanggung', $quotation->jumlah_tertanggung ?? 1) }}">
                                        @error('jumlah_tertanggung')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="benefit-card mt-4">
                                    <div class="benefit-header">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-gift me-2"></i>
                                            <div>
                                                <div class="fw-bold">Benefit / Uang Pertanggungan</div>
                                                <div class="benefit-title" id="benefitPackageName">-</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="benefit-body" id="benefitList">
                                        <div class="text-muted small">Pilih paket untuk melihat benefit.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="sticky-summary">
                <div class="summary-card">
                    <div class="summary-header">
                        <div class="d-flex align-items-center">
                            <div class="me-3"><i class="bi bi-calculator fs-4"></i></div>
                            <div>
                                <h5 class="summary-title mb-1">Hasil Perhitungan</h5>
                                <small class="summary-subtitle">Ringkasan estimasi premi JRP-ASDIR</small>
                            </div>
                        </div>
                    </div>
                    <div class="summary-body">
                        <div class="summary-item">
                            <span class="summary-label"><i class="bi bi-building me-1 icon-orange"></i> Nama Instansi</span>
                            <span class="summary-value" id="sumNama">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label"><i class="bi bi-briefcase me-1 icon-green"></i> Jenjang</span>
                            <span class="summary-value" id="sumJenjang">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label"><i class="bi bi-person-badge me-1 icon-blue"></i> PIC</span>
                            <span class="summary-value" id="sumPic">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label"><i class="bi bi-tags me-1 icon-purple"></i> Paket</span>
                            <span class="summary-value" id="sumPaket">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label"><i class="bi bi-cash-coin me-1 icon-orange"></i> Premi Paket</span>
                            <span class="summary-value" id="sumPremiPaket">Rp 0</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label"><i class="bi bi-people me-1 icon-green"></i> Jumlah Tertanggung</span>
                            <span class="summary-value" id="sumJumlah">1</span>
                        </div>
                        <div class="summary-total">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-success">
                                        <i class="bi bi-patch-check-fill me-1"></i>
                                        Total Premi
                                    </div>
                                    <small class="text-muted">Estimasi premi JRP-ASDIR</small>
                                </div>
                                <div class="amount" id="sumTotalPremi">Rp 0</div>
                            </div>
                        </div>
                    </div>

                    <div class="summary-action">
                        <button type="button" id="btnHitung" class="btn btn-primary">
                            <i class="bi bi-calculator me-1"></i> Hitung Premi
                        </button>
                        <button type="button" id="btnSimpan" class="btn btn-success">
                            <i class="bi bi-save2 me-1"></i> Update
                        </button>
                        <a href="{{ route('jrp-asdir.premi.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rates = {
        cerdas: 5000,
        gemilang: 10000,
        unggul: 17000,
        inspirasi: 25000,
        prestasi: 40000,
        juara: 75000
    };

    const labels = {
        cerdas: 'Paket Cerdas',
        gemilang: 'Paket Gemilang',
        unggul: 'Paket Unggul',
        inspirasi: 'Paket Inspirasi',
        prestasi: 'Paket Prestasi',
        juara: 'Paket Juara'
    };

    const benefits = {
        cerdas: [
            'Meninggal Dunia Sebab Kecelakaan: Rp 2.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 2.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 500.000',
            'Rawat Inap Sebab Kecelakaan: Rp 500.000',
            'Rawat Inap Sebab Penyakit: Rp 500.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 250.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 200.000',
            'Biaya Evakuasi Jenazah: Rp 500.000',
            'Biaya Pemakaman: Rp 250.000'
        ],
        gemilang: [
            'Meninggal Dunia Sebab Kecelakaan: Rp 5.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 5.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 1.000.000',
            'Rawat Inap Sebab Kecelakaan: Rp 1.000.000',
            'Rawat Inap Sebab Penyakit: Rp 1.000.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 500.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 250.000',
            'Biaya Evakuasi Jenazah: Rp 1.000.000',
            'Biaya Pemakaman: Rp 500.000'
        ],
        unggul: [
            'Meninggal Dunia Sebab Kecelakaan: Rp 10.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 10.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 2.000.000',
            'Rawat Inap Sebab Kecelakaan: Rp 2.000.000',
            'Rawat Inap Sebab Penyakit: Rp 2.000.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 1.000.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 500.000',
            'Biaya Evakuasi Jenazah: Rp 2.000.000',
            'Biaya Pemakaman: Rp 1.000.000'
        ],
        inspirasi: [
            'Meninggal Dunia Sebab Kecelakaan: Rp 15.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 15.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 3.000.000',
            'Rawat Inap Sebab Kecelakaan: Rp 3.000.000',
            'Rawat Inap Sebab Penyakit: Rp 3.000.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 1.500.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 750.000',
            'Biaya Evakuasi Jenazah: Rp 3.000.000',
            'Biaya Pemakaman: Rp 1.500.000'
        ],
        prestasi: [
            'Meninggal Dunia Sebab Kecelakaan: Rp 25.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 25.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 5.000.000',
            'Rawat Inap Sebab Kecelakaan: Rp 5.000.000',
            'Rawat Inap Sebab Penyakit: Rp 5.000.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 3.000.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 1.500.000',
            'Biaya Evakuasi Jenazah: Rp 5.000.000',
            'Biaya Pemakaman: Rp 3.000.000'
        ],
        juara: [
            'Meninggal Dunia Sebab Kecelakaan: Rp 50.000.000',
            'Cacat Tetap Sebab Kecelakaan: Rp 50.000.000',
            'Biaya Perawatan/Pengobatan Sebab Kecelakaan: Rp 10.000.000',
            'Rawat Inap Sebab Kecelakaan: Rp 10.000.000',
            'Rawat Inap Sebab Penyakit: Rp 10.000.000',
            'Biaya Repatriasi/Pemulangan Jenazah Sebab Kecelakaan: Rp 5.000.000',
            'Biaya Pertolongan Pertama Pada Kecelakaan (P3K): Rp 3.000.000',
            'Biaya Evakuasi Jenazah: Rp 10.000.000',
            'Biaya Pemakaman: Rp 5.000.000'
        ]
    };

    const jenjangLabels = {
        tk: 'TK',
        sd: 'SD',
        smp: 'SMP',
        sma: 'SMA/SMK/MA/Sederajat',
        pt: 'Perguruan Tinggi',
        bimbel: 'Bimbel',
        lainnya: 'Lainnya'
    };

    const el = (id) => document.getElementById(id);
    const rupiah = (value) => 'Rp ' + Number(value || 0).toLocaleString('id-ID');

    const namaInstansi = el('nama_instansi');
    const namaPic = el('nama_pic');
    const paket = el('paket');
    const periode = el('periode_pertanggungan');
    const tanggalMulai = el('tanggal_mulai');
    const tanggalSelesai = el('tanggal_selesai');
    const jumlah = el('jumlah_tertanggung');
    const jenjang = el('jenjang');

    const sumNama = el('sumNama');
    const sumPic = el('sumPic');
    const sumPaket = el('sumPaket');
    const sumPremiPaket = el('sumPremiPaket');
    const sumJumlah = el('sumJumlah');
    const sumTotalPremi = el('sumTotalPremi');
    const sumJenjang = el('sumJenjang');

    const btnHitung = el('btnHitung');
    const btnSimpan = el('btnSimpan');
    const calcForm = el('calcForm');
    const benefitList = el('benefitList');
    const benefitPackageName = el('benefitPackageName');

    function pad(n) {
        return String(n).padStart(2, '0');
    }

    function formatDate(date) {
        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
    }

    function addMonthsToDate(dateStr, months) {
        if (!dateStr) return '';
        const date = new Date(dateStr);
        const day = date.getDate();
        date.setMonth(date.getMonth() + Number(months || 0));
        if (date.getDate() < day) date.setDate(0);
        return formatDate(date);
    }

    function updateEndDate() {
        tanggalSelesai.value = addMonthsToDate(tanggalMulai.value, periode.value);
    }

    function renderBenefits() {
        const key = paket.value;
        const items = benefits[key] || [];

        benefitPackageName.textContent = labels[key] || '-';

        if (!key) {
            benefitList.innerHTML = '<div class="text-muted small">Pilih paket untuk melihat benefit.</div>';
            return;
        }

        benefitList.innerHTML = items.map(item => `
            <div class="benefit-item">
                <div class="benefit-icon">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div class="benefit-text">
                    <div class="benefit-desc">${item}</div>
                </div>
            </div>
        `).join('');
    }

    function calculate() {
        const paketKey = paket.value;
        const rate = rates[paketKey] || 0;
        const qty = Number(jumlah.value || 1);
        const total = rate * qty;

        updateEndDate();
        renderBenefits();

        sumNama.textContent = namaInstansi.value || '-';
        sumPic.textContent = namaPic.value || '-';
        sumPaket.textContent = labels[paketKey] || '-';
        sumPremiPaket.textContent = rupiah(rate);
        sumJumlah.textContent = qty;
        sumTotalPremi.textContent = rupiah(total);
        sumJenjang.textContent = jenjangLabels[jenjang.value] || '-';
    }

    [namaInstansi, namaPic, jenjang, paket, periode, tanggalMulai, jumlah].forEach(input => {
        if (!input) return;
        input.addEventListener('input', calculate);
        input.addEventListener('change', calculate);
    });

    btnHitung.addEventListener('click', calculate);

    btnSimpan.addEventListener('click', function () {
        calculate();
        calcForm.submit();
    });

    tanggalMulai.addEventListener('change', updateEndDate);
    periode.addEventListener('change', updateEndDate);

    calculate();
});
</script>
@endpush