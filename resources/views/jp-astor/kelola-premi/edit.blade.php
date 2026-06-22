@extends('layouts.app')

@section('title', 'Edit JP-ASTOR')

@section('content')
<style>
    body { background: #f4f7fb; }
    .page-title { font-weight: 700; color: #1e293b; }
    .subtitle { color: #64748b; font-size: .95rem; }
    .accordion-item { border: none; border-radius: 18px !important; overflow: hidden; margin-bottom: 1rem; box-shadow: 0 4px 14px rgba(0,0,0,.05); }
    .accordion-button { font-weight: 600; padding: 1rem 1.2rem; background: #fff; color: #1e293b; }
    .accordion-button:not(.collapsed) { background: linear-gradient(135deg,#2563eb,#1d4ed8); color: #fff; }
    .accordion-button:focus { box-shadow: none; }
    .accordion-body { background: #fff; padding: 1.5rem; }
    .form-label { font-weight: 600; color: #334155; margin-bottom: .4rem; }
    .form-control, .form-select { border-radius: 12px; border: 1px solid #dbe2ea; padding: .58rem .85rem; transition: .2s ease; }
    .form-control:focus, .form-select:focus { border-color: #2563eb; box-shadow: 0 0 0 4px rgba(37,99,235,.15); }
    textarea.form-control { min-height: 70px; }
    .card-rate { border: none; border-radius: 16px; background: #f8fafc; transition: .2s; }
    .card-rate .value { font-size: 1.1rem; font-weight: 700; }
    .perluasan-item { border-radius: 16px; border: 1px solid #e2e8f0; padding: 1rem; transition: .2s ease; background: #fff; }
    .btn { border-radius: 12px; padding: .75rem 1rem; font-weight: 600; }
    .btn-primary { background: linear-gradient(135deg,#2563eb,#1d4ed8); border: none; }
    .btn-success { background: linear-gradient(135deg,#16a34a,#15803d); border: none; }
    .btn-outline-secondary { border: 1px solid #cbd5e1; }
    .date-range-input { display: flex; gap: .75rem; align-items: center; }
    .date-separator { font-weight: 600; color: #64748b; }
    .info-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 14px; padding: 1rem; }
    .badge-soft { background: #dbeafe; color: #1d4ed8; padding: .4rem .7rem; border-radius: 999px; font-size: .8rem; font-weight: 600; }
    .sticky-summary { position: sticky; top: 75px; height: fit-content; }
    .summary-card { border: none; border-radius: 18px; overflow: hidden; box-shadow: 0 6px 18px rgba(0,0,0,.08); background: #fff; }
    .summary-header { background: linear-gradient(135deg,#16a34a,#15803d); padding: .7rem .9rem; color: #fff; }
    .summary-title { font-size: .95rem; font-weight: 700; margin-bottom: 0; color: #fff; }
    .summary-subtitle { color: rgba(255,255,255,.85); font-size: .72rem; }
    .summary-body { padding: .85rem .9rem; }
    .summary-item { display: flex; justify-content: space-between; align-items: center; gap: .55rem; padding: .3rem 0; border-bottom: 1px dashed #e2e8f0; }
    .summary-item:last-child { border-bottom: none; }
    .summary-label { font-size: .82rem; color: #475569; display: flex; align-items: center; gap: .45rem; font-weight: 500; }
    .summary-label i { width: 23px; height: 23px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: .72rem; flex-shrink: 0; }
    .summary-value { font-size: .85rem; font-weight: 700; color: #1e293b; white-space: nowrap; }
    .summary-total { margin-top: .7rem; background: linear-gradient(135deg,#f0fdf4,#dcfce7); border: 1.2px dashed #22c55e; border-radius: 14px; padding: .75rem .8rem; }
    .summary-total-title { font-size: .82rem; font-weight: 700; margin-bottom: 1px; color: #15803d; }
    .summary-total small { font-size: .68rem; line-height: 1.1; color: #64748b; }
    .summary-total .amount { font-size: 1.15rem; font-weight: 800; color: #16a34a; }
    .summary-action .btn { width: 100%; margin-bottom: .45rem; padding: .48rem .75rem; font-size: .8rem; font-weight: 600;}
    .summary-icon { width: 36px; height: 36px; border-radius: 10px; background: rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; margin-right: 8px; flex-shrink: 0; }
    .summary-icon i { font-size: .95rem; color: #fff; }
    .icon-blue { background: #dbeafe; color: #2563eb; }
    .icon-green { background: #dcfce7; color: #16a34a; }
    .icon-purple { background: #f3e8ff; color: #9333ea;}
    .icon-orange { background: #ffedd5; color: #ea580c; }
    .empty-summary { text-align: center; padding: 1.3rem .8rem; }
    .empty-summary i { font-size: 2rem !important; }
    .empty-summary h6 { font-size: .9rem; margin-top: .6rem !important; color: #334155; }
    .empty-summary p { font-size: .78rem; line-height: 1.35; color: #64748b; }
    @media (max-width: 992px) { .sticky-summary { position: relative; top: 0; } }
</style>

<div class="container py-4">
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="page-title mb-1">
                    <i class="bi bi-pencil-square text-warning me-2"></i>Edit JP-ASTOR
                </h2>
                <p class="subtitle mb-0">Ubah data lalu hitung ulang sebelum menyimpan perubahan.</p>
            </div>
            <div>
                <span class="badge-soft">
                    <i class="bi bi-shield-check me-1"></i>Insurance Premium Editor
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

    @php
        $q = is_array($preview ?? null) ? $preview : [];
        $rateUsed = $q['rate_input_used'] ?? $q['rate_akhir'] ?? $q['rate_dasar'] ?? null;
        $money = fn ($v) => isset($v) && (float) $v > 0;
        $selectedPerluasan = old('perluasan', $jpAstorQuotation->perluasan ?? []);
        $items = [
            'kecelakaan_diri_pengemudi' => 'Kecelakaan Diri Pengemudi',
            'kecelakaan_diri_penumpang' => 'Kecelakaan Diri Penumpang',
            'tjh_terhadap_penumpang' => 'TJH Terhadap Penumpang',
            'kerusuhan_huru_hara_terorisme_sabotase' => 'Kerusuhan, Huru Hara, Terorisme, dan Sabotase',
            'gempa_bumi_tsunami_letusan_gunung_berapi' => 'Gempa Bumi, Tsunami, Letusan Gunung Berapi',
            'angin_topan_badai_hujan_es_banjir_tanah_longsor' => 'Angin Topan, Badai, Hujan Es, Banjir, Tanah Longsor',
        ];
    @endphp

    <div class="row g-4">
        <div class="col-lg-8">
            <form id="jpAstorForm" action="{{ route('jp-astor.kelola-premi.update', $jpAstorQuotation) }}" method="POST">
                @csrf
                @method('PUT')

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
                                        <label class="form-label">Nama Tertanggung</label>
                                        <input type="text" name="nama_tertanggung" class="form-control" value="{{ old('nama_tertanggung', $jpAstorQuotation->nama_tertanggung) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nama pada STNK</label>
                                        <input type="text" name="nama_stnk" class="form-control" value="{{ old('nama_stnk', $jpAstorQuotation->nama_stnk) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Alamat Tertanggung</label>
                                        <textarea name="alamat_tertanggung" class="form-control">{{ old('alamat_tertanggung', $jpAstorQuotation->alamat_tertanggung) }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Alamat pada STNK</label>
                                        <textarea name="alamat_stnk" class="form-control">{{ old('alamat_stnk', $jpAstorQuotation->alamat_stnk) }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor KTP</label>
                                        <input type="text" name="no_ktp" class="form-control" value="{{ old('no_ktp', $jpAstorQuotation->no_ktp) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor SIM</label>
                                        <input type="text" name="no_sim" class="form-control" value="{{ old('no_sim', $jpAstorQuotation->no_sim) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Telepon/HP</label>
                                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $jpAstorQuotation->no_hp) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">E-mail</label>
                                        <input type="email" name="email" class="form-control" value="{{ old('email', $jpAstorQuotation->email) }}">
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
                                        <label class="form-label">Jenis Kendaraan</label>
                                        <select name="jenis_kendaraan" class="form-select">
                                            <option value="">Pilih jenis kendaraan</option>
                                            @foreach(['Sedan','Jeep','Minibus','Bus','Truck','Pick-up','Sepeda Motor'] as $jk)
                                                <option value="{{ $jk }}" @selected(old('jenis_kendaraan', $jpAstorQuotation->jenis_kendaraan) == $jk)>{{ $jk }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Merek dan Tipe Kendaraan</label>
                                        <input type="text" name="merek_tipe" class="form-control" value="{{ old('merek_tipe', $jpAstorQuotation->merek_tipe) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Polisi</label>
                                        <input type="text" name="no_polisi" class="form-control" value="{{ old('no_polisi', $jpAstorQuotation->no_polisi) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tahun Pembuatan</label>
                                        <input type="number" name="tahun_pembuatan" id="tahunpembuatan" class="form-control" value="{{ old('tahun_pembuatan', $jpAstorQuotation->tahun_pembuatan) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Rangka</label>
                                        <input type="text" name="no_rangka" class="form-control" value="{{ old('no_rangka', $jpAstorQuotation->no_rangka) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Mesin</label>
                                        <input type="text" name="no_mesin" class="form-control" value="{{ old('no_mesin', $jpAstorQuotation->no_mesin) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Jumlah Tempat Duduk</label>
                                        <input type="number" name="jumlah_tempat_duduk" class="form-control" value="{{ old('jumlah_tempat_duduk', $jpAstorQuotation->jumlah_tempat_duduk) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Daya Angkut Kg</label>
                                        <input type="number" step="0.01" name="daya_angkut" class="form-control" value="{{ old('daya_angkut', $jpAstorQuotation->daya_angkut) }}">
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
                                        <label class="form-label">Jenis Pertanggungan</label>
                                        <select name="jenis_pertanggungan" class="form-select">
                                            <option value="">Pilih jenis pertanggungan</option>
                                            <option value="comprehensive" @selected(old('jenis_pertanggungan', $jpAstorQuotation->jenis_pertanggungan) === 'comprehensive')>Comprehensive / Gabungan</option>
                                            <option value="tlo" @selected(old('jenis_pertanggungan', $jpAstorQuotation->jenis_pertanggungan) === 'tlo')>Total Loss Only / Kerugian Total</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Wilayah Pertanggungan</label>
                                        <select name="wilayah" class="form-select">
                                            <option value="">Pilih wilayah</option>
                                            <option value="1" @selected((string) old('wilayah', $jpAstorQuotation->wilayah) === '1')>Wilayah 1 - Sumatera dan Kepulauan di Sekitarnya</option>
                                            <option value="2" @selected((string) old('wilayah', $jpAstorQuotation->wilayah) === '2')>Wilayah 2 - DKI Jakarta, Jawa Barat, dan Banten</option>
                                            <option value="3" @selected((string) old('wilayah', $jpAstorQuotation->wilayah) === '3')>Wilayah 3 - Selain Wilayah 1 dan 2</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Uang Pertanggungan Rp</label>
                                        <input type="number" name="uang_pertanggungan" id="uangpertanggungan" class="form-control" value="{{ old('uang_pertanggungan', $jpAstorQuotation->uang_pertanggungan) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Periode Pertanggungan</label>
                                        <select name="periode_pertanggungan" id="periodepertanggungan" class="form-select">
                                            <option value="">Pilih periode</option>
                                            @foreach([1,2,3,4,6,9,12] as $p)
                                                <option value="{{ $p }}" @selected((string) old('periode_pertanggungan', $jpAstorQuotation->periode_pertanggungan) === (string) $p)>{{ $p }} Bulan</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Jangka Waktu Pertanggungan</label>
                                        <div class="date-range-input">
                                            <input type="date" name="tanggal_mulai" id="tanggalmulai" class="form-control" value="{{ old('tanggal_mulai', optional($jpAstorQuotation->tanggal_mulai)->format('Y-m-d')) }}">
                                            <span class="date-separator">Hingga</span>
                                            <input type="date" name="tanggal_selesai" id="tanggalselesai" class="form-control" value="{{ old('tanggal_selesai', optional($jpAstorQuotation->tanggal_selesai)->format('Y-m-d')) }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Usia Kendaraan</label>
                                        <input type="number" name="usia_kendaraan" id="usiakendaraan" class="form-control" value="{{ old('usia_kendaraan', $jpAstorQuotation->usia_kendaraan) }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Usia Pengemudi</label>
                                        <select name="usia_pengemudi" class="form-select">
                                            <option value="">Pilih usia pengemudi</option>
                                            <option value="17" @selected((string) old('usia_pengemudi', $jpAstorQuotation->usia_pengemudi) === '17')>17 - 30</option>
                                            <option value="31" @selected((string) old('usia_pengemudi', $jpAstorQuotation->usia_pengemudi) === '31')>31 - 45</option>
                                            <option value="46" @selected((string) old('usia_pengemudi', $jpAstorQuotation->usia_pengemudi) === '46')>> 46</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Penggunaan Kendaraan</label>
                                        <select name="penggunaan_kendaraan" class="form-select">
                                            <option value="">Pilih penggunaan</option>
                                            <option value="Pribadi/Dinas" @selected(old('penggunaan_kendaraan', $jpAstorQuotation->penggunaan_kendaraan) === 'Pribadi/Dinas')>Pribadi/Dinas</option>
                                            <option value="Komersial/Disewakan" @selected(old('penggunaan_kendaraan', $jpAstorQuotation->penggunaan_kendaraan) === 'Komersial/Disewakan')>Komersial/Disewakan</option>
                                            <option value="Angkutan Umum" @selected(old('penggunaan_kendaraan', $jpAstorQuotation->penggunaan_kendaraan) === 'Angkutan Umum')>Angkutan Umum</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Kondisi Kendaraan</label>
                                        <select name="kondisi_kendaraan" class="form-select">
                                            <option value="">Pilih kondisi</option>
                                            <option value="Laik Jalan" @selected(old('kondisi_kendaraan', $jpAstorQuotation->kondisi_kendaraan) === 'Laik Jalan')>Laik Jalan</option>
                                            <option value="Tidak Laik Jalan" @selected(old('kondisi_kendaraan', $jpAstorQuotation->kondisi_kendaraan) === 'Tidak Laik Jalan')>Tidak Laik Jalan</option>
                                            <option value="Dalam Perbaikan" @selected(old('kondisi_kendaraan', $jpAstorQuotation->kondisi_kendaraan) === 'Dalam Perbaikan')>Dalam Perbaikan</option>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <div class="card border-info shadow-sm">
                                            <div class="card-body">
                                                <div class="row row-cols-1 row-cols-md-4 g-3">
                                                    <div class="col">
                                                        <div class="card-rate p-3 text-center h-100">
                                                            <div class="small text-muted">Rate bawah</div>
                                                            <div class="value" id="rateBawahCard">{{ number_format($q['rate_rekomendasi_bawah'] ?? 0, 6, ',', '.') }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="card-rate p-3 text-center h-100">
                                                            <div class="small text-muted">Rate atas</div>
                                                            <div class="value" id="rateAtasCard">{{ number_format($q['rate_rekomendasi_atas'] ?? 0, 6, ',', '.') }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="card-rate p-3 text-center h-100">
                                                            <div class="small text-muted">Rate tengah</div>
                                                            <div class="value" id="rateTengahCard">{{ number_format($q['rate_tengah'] ?? 0, 6, ',', '.') }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="card-rate p-2 bg-light rounded text-center h-100">
                                                            <div class="small text-muted">Rate digunakan</div>
                                                            <div class="value text-success" id="rateRekomCard">{{ number_format((float) ($rateUsed ?? 0), 6, ',', '.') }}</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row row-cols-1 row-cols-md-4 g-3 mt-3">
                                                    <div class="col">
                                                        <input type="hidden" name="mou" value="0">
                                                        <div class="form-check">
                                                            <input class="form-check-input rate-choice" type="checkbox" id="mou" name="mou" value="1" @checked(old('mou', $jpAstorQuotation->mou))>
                                                            <label class="form-check-label" for="mou">Gunakan Rate Bawah / MoU</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <input type="hidden" name="pakai_rate_atas" value="0">
                                                        <div class="form-check">
                                                            <input class="form-check-input rate-choice" type="checkbox" id="pakairateatas" name="pakai_rate_atas" value="1" @checked(old('pakai_rate_atas', $jpAstorQuotation->pakai_rate_atas))>
                                                            <label class="form-check-label" for="pakairateatas">Gunakan Rate Atas</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <input type="hidden" name="pakai_rate_tengah" value="0">
                                                        <div class="form-check">
                                                            <input class="form-check-input rate-choice" type="checkbox" id="pakairatetengah" name="pakai_rate_tengah" value="1" @checked(old('pakai_rate_tengah', $jpAstorQuotation->pakai_rate_tengah))>
                                                            <label class="form-check-label" for="pakairatetengah">Gunakan Rate Tengah</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <input type="hidden" name="pakai_rate_rekomendasi" value="0">
                                                        <div class="form-check">
                                                            <input class="form-check-input rate-choice" type="checkbox" id="pakairaterekomendasi" name="pakai_rate_rekomendasi" value="1" @checked(old('pakai_rate_rekomendasi', $jpAstorQuotation->pakai_rate_rekomendasi))>
                                                            <label class="form-check-label" for="pakairaterekomendasi">Gunakan Rate Rekomendasi</label>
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
                                        <label class="form-label">Input Rate Premi Manual</label>
                                        <input type="number" step="0.000001" name="rate_input" id="rateinput" class="form-control" value="{{ old('rate_input', $jpAstorQuotation->rate_input) }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Perlengkapan Tambahan Kendaraan</label>
                                        <input type="text" name="perlengkapan_tambahan" class="form-control" value="{{ old('perlengkapan_tambahan', $jpAstorQuotation->perlengkapan_tambahan) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Harga Perlengkapan Tambahan Rp</label>
                                        <input type="number" name="harga_perlengkapan_tambahan" class="form-control" value="{{ old('harga_perlengkapan_tambahan', $jpAstorQuotation->harga_perlengkapan_tambahan) }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Riwayat Klaim</label>
                                        <select name="riwayat_klaim" class="form-select">
                                            <option value="">Pilih</option>
                                            <option value="tidak" @selected(old('riwayat_klaim', $jpAstorQuotation->riwayat_klaim) === 'tidak')>Tidak Ada</option>
                                            <option value="ada" @selected(old('riwayat_klaim', $jpAstorQuotation->riwayat_klaim) === 'ada')>Ada</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Biaya Riwayat Klaim Rp</label>
                                        <input type="number" name="biaya_riwayat_klaim" class="form-control" value="{{ old('biaya_riwayat_klaim', $jpAstorQuotation->biaya_riwayat_klaim ?? 0) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Diskon</label>
                                        <input type="number" name="diskon_persen" class="form-control" value="{{ old('diskon_persen', $jpAstorQuotation->diskon_persen ?? 0) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Biaya Polis Rp</label>
                                        <input type="number" name="biaya_polis" class="form-control" value="{{ old('biaya_polis', $jpAstorQuotation->biaya_polis ?? 50000) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @php
                        $modelPerluasan = $jpAstorQuotation->perluasan ?? [];
                        $previewPerluasan = $preview['perluasan'] ?? [];

                        $selectedPerluasan = old(
                            'perluasan',
                            !empty($previewPerluasan) ? $previewPerluasan : $modelPerluasan
                        );

                        if (is_string($selectedPerluasan)) {
                            $selectedPerluasan = json_decode($selectedPerluasan, true) ?: [];
                        }

                        if (!is_array($selectedPerluasan)) {
                            $selectedPerluasan = [];
                        }

                        $normalizedPerluasan = [];
                        foreach ($selectedPerluasan as $key => $item) {
                            if (is_array($item)) {
                                $jenis = $item['jenis'] ?? $key;
                                $normalizedPerluasan[$jenis] = [
                                    'aktif' => !empty($item['aktif']) ? 1 : 0,
                                    'jenis' => $jenis,
                                    'uang_pertanggungan' => (float) ($item['uang_pertanggungan'] ?? 0),
                                ];
                            }
                        }

                        $perluasanLabels = [
                            'kecelakaan_diri_pengemudi' => 'Kecelakaan Diri Pengemudi',
                            'kecelakaan_diri_penumpang' => 'Kecelakaan Diri Penumpang',
                            'tjh_terhadap_penumpang' => 'TJH Terhadap Penumpang',
                            'kerusuhan_huru_hara_terorisme_sabotase' => 'Kerusuhan, Huru Hara, Terorisme, dan Sabotase',
                            'gempa_bumi_tsunami_letusan_gunung_berapi' => 'Gempa Bumi, Tsunami, Letusan Gunung Berapi',
                            'angin_topan_badai_hujan_es_banjir_tanah_longsor' => 'Angin Topan, Badai, Hujan Es, Banjir, Tanah Longsor',
                        ];
                    @endphp

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingPerluasan">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePerluasan" aria-expanded="false" aria-controls="collapsePerluasan">
                                <i class="bi bi-plus-circle me-2"></i>Perluasan Jaminan
                            </button>
                        </h2>
                        <div id="collapsePerluasan" class="accordion-collapse collapse" aria-labelledby="headingPerluasan" data-bs-parent="#jpAstorAccordion">
                            <div class="accordion-body">
                                <div class="info-box mb-3">
                                    <i class="bi bi-info-circle-fill text-primary me-1"></i>
                                    Pilih perluasan jaminan tambahan sesuai kebutuhan tertanggung.
                                </div>

                                <div class="row g-2">
                                    @foreach($perluasanLabels as $key => $label)
                                        @php
                                            $row = $normalizedPerluasan[$key] ?? ['aktif' => 0, 'jenis' => $key, 'uang_pertanggungan' => ''];
                                            $aktif = !empty($row['aktif']);
                                            $nominal = old("perluasan.$key.uang_pertanggungan", $row['uang_pertanggungan'] ?? '');
                                        @endphp

                                        <div class="col-md-6">
                                            <div class="border rounded perluasan-item h-100">
                                                <div class="form-check mb-1">
                                                    <input type="hidden" name="perluasan[{{ $key }}][aktif]" value="0">
                                                    <input type="checkbox"
                                                        class="form-check-input"
                                                        id="ext_{{ $key }}"
                                                        name="perluasan[{{ $key }}][aktif]"
                                                        value="1"
                                                        @checked($aktif)>
                                                    <label class="form-check-label ms-1 small" for="ext_{{ $key }}">
                                                        {{ $label }}
                                                    </label>
                                                </div>

                                                <input type="hidden" name="perluasan[{{ $key }}][jenis]" value="{{ $key }}">

                                                <label class="form-label small mb-1">Nominal UP Perluasan</label>
                                                <input type="number"
                                                    class="form-control form-control-sm"
                                                    name="perluasan[{{ $key }}][uang_pertanggungan]"
                                                    value="{{ $nominal }}"
                                                    placeholder="Rp 0">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="d-grid gap-2 mt-3">
                        <button type="submit" name="action" value="recalculate" class="btn btn-primary btn-lg shadow-sm">
                            <i class="bi bi-calculator me-2"></i>Hitung Ulang
                        </button>
                        <button type="submit" name="action" value="save" class="btn btn-success">
                            <i class="bi bi-save2 me-2"></i>Simpan Perubahan
                        </button>
                    </div> -->
                </div>
            </form>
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
                                <small class="summary-subtitle">Ringkasan estimasi premi kendaraan</small>
                            </div>
                        </div>
                    </div>

                    @php
                        $q = !empty($preview) ? $preview : ($q ?? []);
                        $rateUsed = $q['rate_input_used'] ?? $q['rate_akhir'] ?? null;
                        $money = fn($v) => isset($v) && (float) $v > 0;
                        $perluasanList = $q['perluasan_jaminan'] ?? [];
                        $perluasanDetail = $q['perluasan_detail'] ?? [];
                    @endphp

                    <div class="summary-body">
                        @if(!empty($q))
                            @if(($q['jenis_pertanggungan'] ?? '') !== '')
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-shield-check icon-orange"></i>Jenis Pertanggungan</div>
                                    <div class="summary-value">
                                        {{ $q['jenis_pertanggungan'] === 'comprehensive' ? 'Comprehensive' : ($q['jenis_pertanggungan'] === 'tlo' ? 'TLO' : $q['jenis_pertanggungan']) }}
                                    </div>
                                </div>
                            @endif

                            @if(($q['uang_pertanggungan'] ?? 0) > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-cash-stack icon-blue"></i>Uang Pertanggungan</div>
                                    <div class="summary-value">Rp {{ number_format($q['uang_pertanggungan'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if(($q['harga_perlengkapan_tambahan'] ?? 0) > 0)
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-wallet2 icon-green"></i>Harga Perlengkapan Tambahan</div>
                                    <div class="summary-value">Rp {{ number_format($q['harga_perlengkapan_tambahan'], 0, ',', '.') }}</div>
                                </div>
                            @endif
                            
                            @if($rateUsed !== null && $rateUsed !== '')
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-percent icon-purple"></i>Rate digunakan</div>
                                    <div class="summary-value">{{ number_format((float) $rateUsed, 6, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($money($q['premi_pokok'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-receipt icon-orange"></i>Premi pokok</div>
                                    <div class="summary-value">Rp {{ number_format($q['premi_pokok'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($money($q['premi_perluasan'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-shield-plus icon-blue"></i>Premi perluasan</div>
                                    <div class="summary-value">Rp {{ number_format($q['premi_perluasan'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($money($q['loading'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-speedometer2 icon-green"></i>Loading</div>
                                    <div class="summary-value">Rp {{ number_format($q['loading'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($money($q['diskon'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-tag icon-purple"></i>Diskon</div>
                                    <div class="summary-value">Rp {{ number_format($q['diskon'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($money($q['biaya_riwayat_klaim'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-exclamation-circle icon-orange"></i>Riwayat klaim</div>
                                    <div class="summary-value">Rp {{ number_format($q['biaya_riwayat_klaim'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($money($q['biaya_materai'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-file-earmark-text icon-blue"></i>Biaya materai</div>
                                    <div class="summary-value">Rp {{ number_format($q['biaya_materai'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($money($q['biaya_polis'] ?? null))
                                <div class="summary-item">
                                    <div class="summary-label"><i class="bi bi-wallet2 icon-green"></i>Biaya polis</div>
                                    <div class="summary-value">Rp {{ number_format($q['biaya_polis'], 0, ',', '.') }}</div>
                                </div>
                            @endif

                            @if($money($q['premi_akhir'] ?? null))
                                <div class="summary-total">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="summary-total-title"><i class="bi bi-patch-check-fill me-1"></i>Total Premi</div>
                                            <small>Estimasi premi kendaraan</small>
                                        </div>
                                        <div class="amount">Rp {{ number_format($q['premi_akhir'], 0, ',', '.') }}</div>
                                    </div>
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
                            <button type="submit" form="jpAstorForm" name="action" value="recalculate" class="btn btn-primary">
                                <i class="bi bi-calculator me-2"></i>Hitung Ulang
                            </button>
                            <button type="submit" form="jpAstorForm" name="action" value="save" class="btn btn-success">
                                <i class="bi bi-save2 me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('jp-astor.kelola-premi.show', $jpAstorQuotation) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-eye me-2"></i>Detail
                            </a>
                            <a href="{{ route('jp-astor.kelola-premi.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-gear me-2"></i>Kelola Premi
                            </a>
                        </div>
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
    const tahunPembuatan = document.getElementById('tahunpembuatan');
    const usiaKendaraan = document.getElementById('usiakendaraan');
    const periode = document.getElementById('periodepertanggungan');
    const tanggalMulai = document.getElementById('tanggalmulai');
    const tanggalSelesai = document.getElementById('tanggalselesai');

    function updateUsiaKendaraan() {
        if (!tahunPembuatan || !usiaKendaraan) return;
        const tahun = parseInt(tahunPembuatan.value, 10);
        if (!Number.isFinite(tahun)) {
            usiaKendaraan.value = '';
            return;
        }
        usiaKendaraan.value = Math.max(new Date().getFullYear() - tahun, 0);
    }

    function addMonths(date, months) {
        const d = new Date(date);
        d.setMonth(d.getMonth() + months);
        return d;
    }

    function fmt(d) {
        return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    }

    function updateTanggalSelesai() {
        if (!tanggalMulai || !tanggalSelesai || !periode) return;

        if (!tanggalMulai.value || !periode.value) {
            tanggalSelesai.value = '';
            return;
        }

        const months = parseInt(periode.value, 10);
        if (!Number.isFinite(months)) {
            tanggalSelesai.value = '';
            return;
        }

        tanggalSelesai.value = fmt(addMonths(new Date(`${tanggalMulai.value}T00:00:00`), months));
    }

    tahunPembuatan?.addEventListener('input', updateUsiaKendaraan);
    periode?.addEventListener('change', updateTanggalSelesai);
    tanggalMulai?.addEventListener('change', updateTanggalSelesai);

    updateUsiaKendaraan();
    updateTanggalSelesai();
});
</script>
@endpush