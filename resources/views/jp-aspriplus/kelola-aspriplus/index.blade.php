@extends('layouts.app')

@section('title', 'Kelola Premi JP-ASPRI Plus')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f4f7fb 0%, #eef3ff 100%);
        font-size: 14px;
    }
    .page-header {
        margin-bottom: 18px;
    }
    .page-title {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .page-subtitle {
        color: #64748b;
        margin-bottom: 0;
        font-size: 14px;
    }
    .custom-card,
    .filter-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
    }
    .card-header-modern {
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: white;
        padding: 13px 18px;
        font-weight: 700;
        font-size: 15px;
    }
    .action-btns{
        display:flex;
        justify-content:center;
        align-items:center;
        gap:8px;
        flex-wrap:nowrap;
    }

    .action-btns form{
        margin:0;
    }

    .btn-action-modern{
        width:38px;
        height:38px;
        border:none;
        border-radius:12px;
        display:flex;
        align-items:center;
        justify-content:center;
        text-decoration:none;
        cursor:pointer;
        transition:all .25s ease;
        box-shadow:0 3px 8px rgba(0,0,0,.08);
    }

    .btn-action-modern i{
        font-size:15px;
    }

    .btn-action-modern:hover{
        transform:translateY(-2px);
        box-shadow:0 6px 12px rgba(0,0,0,.12);
    }

    .btn-view{
        background:#e0e7ff;
        color:#4f46e5;
    }

    .btn-view:hover{
        background:#4f46e5;
        color:#fff;
    }

    .btn-edit{
        background:#fef3c7;
        color:#d97706;
    }

    .btn-edit:hover{
        background:#d97706;
        color:#fff;
    }

    .btn-download{
        background:#dbeafe;
        color:#2563eb;
    }

    .btn-download:hover{
        background:#2563eb;
        color:#fff;
    }

    .btn-delete{
        background:#fee2e2;
        color:#dc2626;
    }

    .btn-delete:hover{
        background:#dc2626;
        color:#fff;
    }
    .btn-primary-modern {
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: white;
    }
    .btn-danger-modern {
        background: linear-gradient(135deg, #dc2626, #ef4444);
        color: white;
    }
    .btn-filter {
        background: linear-gradient(135deg, #0f172a, #334155);
        color: white;
        min-width: 140px;
        height: 42px;
    }
    .btn-filter:hover {
        color: white;
    }
    .form-label {
        font-weight: 600;
        font-size: 13px;
        color: #334155;
        margin-bottom: 5px;
    }
    .form-control,
    .form-select {
        border-radius: 10px;
        border: 1px solid #dbe2ea;
        padding: 10px 12px;
        font-size: 14px;
        height: 44px;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 0.15rem rgba(59, 130, 246, 0.12);
    }
    .filter-top {
        margin-bottom: 18px;
    }
    .filter-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .filter-left {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .table {
        table-layout: auto;
    }

    .badge-modern {
        padding: 6px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-paket {
        background: rgba(59, 130, 246, 0.12);
        color: #2563eb;
    }
    .badge-custom {
        background: rgba(16, 185, 129, 0.12);
        color: #059669;
    }

    .empty-state {
        padding: 45px 20px;
        text-align: center;
        color: #64748b;
    }
    .empty-state i {
        font-size: 36px;
        margin-bottom: 10px;
        display: block;
        color: #94a3b8;
    }
    .table-card-body {
        position: relative;
        padding-bottom: 12px;
    }

    .card-panel {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 6px 18px rgba(0,0,0,.08);
    }

    .card-panel-header {
        background: linear-gradient(135deg,#16a34a,#15803d);
        padding: .95rem 1rem;
        color: #fff;
    }

    .card-panel-body {
        padding: 1rem 1rem 1.2rem;
    }

    .table-wrap {
        border-radius: 16px;
        overflow: hidden;
    }

    .table thead th {
        background: #eff6ff;
        color: #1e3a8a;
        font-weight: 700;
        white-space: nowrap;
        vertical-align: middle;
    }

    .table td,
    .table th {
        vertical-align: middle;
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
        color: #fff;
    }

    .pagination-outside {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
        padding-right: 18px;
        padding-bottom: 10px;
    }
    .pagination-area {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }
    .pagination-info {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 8px;
    }
    .pagination-nav {
        display: flex;
        justify-content: flex-end;
    }
    .pagination {
        gap: 6px;
        margin-bottom: 0;
    }
    .pagination .page-link {
        border: none;
        border-radius: 10px !important;
        color: #334155;
        padding: 8px 14px;
        min-width: 44px;
        text-align: center;
    }
    .pagination .page-item.active .page-link {
        background: #2563eb;
        color: white;
    }
    .pagination .page-item.disabled .page-link {
        background: transparent;
        color: #94a3b8;
    }
    /* .pagination svg {
        width: 10px;
        height: 10px;
        vertical-align: middle;
    } */
    @media (max-width: 768px) {
        .page-title {
            font-size: 22px;
        }
        .filter-bottom {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-left {
            width: 100%;
        }
        .filter-left a,
        .btn-filter {
            width: 100%;
        }
        .table-modern thead {
            display: none;
        }
        .table-modern,
        .table-modern tbody,
        .table-modern tr,
        .table-modern td {
            display: block;
            width: 100%;
        }
        .table-modern tr {
            border-bottom: 1px solid #e5e7eb;
        }
        .table-modern td {
            text-align: left !important;
            padding: 10px 14px;
        }
        .table-modern td::before {
            content: attr(data-label);
            display: block;
            font-weight: 700;
            color: #475569;
            margin-bottom: 4px;
            font-size: 12px;
        }
        .btn-action {
            width: 100%;
        }
        .table-card-body {
            padding-bottom: 8px;
        }
        .pagination-outside {
            display: flex;
            justify-content: flex-end;
            margin-top: -8px;
            padding-right: 4px;
            padding-bottom: 8px;
        }
        .pagination-area {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }
        .pagination-info {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
        }
        .pagination-nav {
            display: flex;
            justify-content: flex-end;
        }
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 page-header">
        <div>
            <h3 class="page-title">
                <i class="bi bi-journal-text me-2 text-primary"></i>
                Kelola Premi JP-ASPRI Plus
            </h3>
            <p class="page-subtitle">Daftar hasil perhitungan premi yang tersimpan.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('jp-aspriplus.perhitungan') }}" class="btn btn-modern btn-primary-modern">
                <i class="bi bi-plus-circle me-1"></i>
                Hitung Baru
            </a>
            <a href="{{ route('jp-aspriplus.kelola-premi.export-pdf', request()->query()) }}" class="btn btn-modern btn-danger-modern">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Download PDF
            </a>
        </div>
    </div>

    @if(session('store_success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-1"></i>
            {{ session('store_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('calc_success'))
        <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-1"></i>
            {{ session('calc_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card filter-card mb-4">
        <div class="card-header-modern">
            <i class="bi bi-funnel-fill me-1"></i>
            Filter Data Premi
        </div>
        <div class="card-body p-4">
            <form method="GET" action="{{ route('jp-aspriplus.kelola-premi.index') }}">
                <div class="row g-3 filter-top">
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">
                            <i class="bi bi-search me-1"></i>
                            Search
                        </label>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama, no quotation, email..." value="{{ request('search') }}">
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">
                            <i class="bi bi-filter-circle me-1"></i>
                            Jenis Produk
                        </label>
                        <select name="jenis_produk" class="form-select">
                            <option value="">Semua</option>
                            <option value="paket" @selected(request('jenis_produk') === 'paket')>Paket</option>
                            <option value="custom" @selected(request('jenis_produk') === 'custom')>Custom</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">
                            <i class="bi bi-calendar-event me-1"></i>
                            Tanggal Awal
                        </label>
                        <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">
                            <i class="bi bi-calendar2-range me-1"></i>
                            Tanggal Akhir
                        </label>
                        <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
                    </div>
                </div>

                <div class="filter-bottom">
                    <div class="filter-left">
                        <a href="{{ route('jp-aspriplus.kelola-premi.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset Filter
                        </a>
                        <a href="{{ route('jp-aspriplus.kelola-premi.export-pdf', request()->query()) }}" class="btn btn-outline-danger btn-sm rounded-3 px-3">
                            <i class="bi bi-file-earmark-pdf me-1"></i>
                            Download PDF
                        </a>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-modern btn-filter">
                            <i class="bi bi-funnel me-1"></i>
                            Filter Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @php
        use Illuminate\Support\Str;

        $formatKelasRisiko = function ($value) {
            if (!$value) return '-';

            $value = trim((string) $value);
            $value = preg_replace('/\s+/', ' ', $value);

            $value = strtoupper($value);
            $value = preg_replace('/^KELAS\s*/', '', $value);

            return 'Kelas ' . $value;
        };
    @endphp
    @php
        $formatPaketBenefit = function ($q) {

        $jenis = strtolower(trim((string) ($q->jenis_produk ?? '')));

        if ($jenis === 'custom') {

            $benefits = $q->selected_benefits ?? [];

            $totalBenefit = is_array($benefits)
                ? count($benefits)
                : 0;

            return $totalBenefit . ' Benefit';
        }

        return $q->paket_nama
            ?? $q->paket_group
            ?? '-';
    };
    @endphp
    <div class="card-panel">
    <div class="card-panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center">
            <div class="summary-icon">
                <i class="bi bi-table"></i>
            </div>

            <div>
                <div class="fw-bold">Data Premi</div>
                <small class="opacity-75">
                    Total data: {{ $quotations->total() }}
                </small>
            </div>
        </div>

        <a href="{{ route('jp-aspriplus.kelola-premi.index') }}"
           class="btn btn-light btn-sm">
            <i class="bi bi-arrow-clockwise me-1"></i>
            Refresh
        </a>
    </div>

    <div class="card-panel-body">
        <div class="table-responsive table-wrap">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tertanggung</th>
                        <th>Jenis</th>
                        <th>Paket / Benefit</th>
                        <th>Premi Akhir</th>
                        <th>Tanggal Simpan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($quotations as $q)
                        @php
                            $type = $q->jenis_produk ?? '-';
                            $total = $q->premi_akhir ?? 0;
                            $pkg = $formatPaketBenefit($q);
                            $kelas = $formatKelasRisiko($q->kelas_risiko ?? null);
                        @endphp

                        <tr>
                            <td>
                                {{ $quotations->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $q->nama_tertanggung ?? '-' }}
                                </div>
                            </td>

                            <td>
                                @if($type === 'paket')
                                    <span class="badge-modern badge-paket">
                                        Paket
                                    </span>
                                @elseif($type === 'custom')
                                    <span class="badge-modern badge-custom">
                                        Custom
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                            <div class="fw-semibold">
                                {{ $pkg }}
                            </div>

                            <small class="text-muted d-block">
                                {{ $kelas }}
                            </small>
                        </td>

                            <td>
                                <div class="fw-bold text-success">
                                    Rp {{ number_format((float) $total, 0, ',', '.') }}
                                </div>
                            </td>

                            <td>
                                {{ $q->saved_at ? $q->saved_at->format('d-m-Y') : '-' }}

                                <small class="text-muted d-block">
                                    {{ $q->saved_at ? $q->saved_at->format('H:i') : '' }}
                                </small>
                            </td>

                            <td class="text-center action-column">
                                <div class="action-btns">

                                    {{-- Detail --}}
                                    <a href="{{ route('jp-aspriplus.kelola-premi.show', $q) }}"
                                    class="btn-action-modern btn-view"
                                    title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('jp-aspriplus.kelola-premi.edit', $q) }}"
                                    class="btn-action-modern btn-edit"
                                    title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- Download PDF --}}
                                    <a href="{{ route('jp-aspriplus.kelola-premi.download-pdf', $q) }}"
                                    class="btn-action-modern btn-download"
                                    title="Unduh PDF">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>

                                    {{-- Hapus --}}
                                    <form action="{{ route('jp-aspriplus.kelola-premi.destroy', $q) }}"
                                        method="POST"
                                        class="m-0"
                                        onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-action-modern btn-delete"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada data premi.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
                @php
                    $total = $quotations->total();
                    $currentPage = $quotations->currentPage();
                    $totalPages = $quotations->lastPage();
                    $firstItem = $total > 0 ? $quotations->firstItem() : 0;
                    $lastItem = $total > 0 ? $quotations->lastItem() : 0;
                    $window = 1;
                    $start = max(1, $currentPage - $window);
                    $end = min($totalPages, $currentPage + $window);

                    if ($currentPage <= 2) {
                        $start = 1;
                        $end = min(3, $totalPages);
                    } elseif ($currentPage >= $totalPages - 1) {
                        $start = max($totalPages - 2, 1);
                        $end = $totalPages;
                    }
                @endphp

                <div class="pagination-outside">
                    <div class="pagination-area">
                        <div class="pagination-info">
                            @if($total == 0)
                                Showing 0 of 0 results
                            @else
                                Showing {{ $firstItem }} to {{ $lastItem }} of {{ $total }} results
                            @endif
                        </div>
                        <nav class="pagination-nav" aria-label="Page navigation">
                            <ul class="pagination">
                                @if($totalPages > 1)
                                    @if($start > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $quotations->url(1) }}">1</a>
                                        </li>
                                        @if($start > 2)
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        @endif
                                    @endif

                                    @for($page = $start; $page <= $end; $page++)
                                        @if($page == $currentPage)
                                            <li class="page-item active" aria-current="page">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $quotations->url($page) }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    @if($end < $totalPages)
                                        @if($end < $totalPages - 1)
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        @endif
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $quotations->url($totalPages) }}">{{ $totalPages }}</a>
                                        </li>
                                    @endif
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection