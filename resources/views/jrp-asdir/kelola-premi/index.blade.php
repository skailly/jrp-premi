@extends('layouts.app')

@section('content')
<style>
    .page-content {
        background: linear-gradient(135deg, #f4f7fb 0%, #eef3ff 100%);
        font-size: 14px;
    }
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
    .btn-warning { background:linear-gradient(135deg,#f59e0b,#d97706); border:none; color:#fff; }
    .btn-danger { background:linear-gradient(135deg,#dc2626,#b91c1c); border:none; }

    .card-panel {
        border:none;
        border-radius:18px;
        overflow:hidden;
        background:#fff;
        box-shadow:0 6px 18px rgba(0,0,0,.08);
        margin-top: 0;
    }
    .card-panel-header {
        background:linear-gradient(135deg,#16a34a,#15803d);
        padding:.95rem 1rem;
        color:#fff;
    }
    .filter-card {
        margin-bottom: .75rem !important;
    }
    .card-panel-body { padding:1rem 1rem 1.2rem; }

    .table thead th {
        background:#eff6ff;
        color:#1e3a8a;
        font-weight:700;
        white-space:nowrap;
        vertical-align:middle;
    }
    .table td, .table th { vertical-align:middle; }
    .table-wrap { border-radius:16px; overflow:hidden; }

    .table-responsive {
        overflow-x: auto;
    }

    .package-badge {
        display:inline-flex;
        align-items:center;
        gap:.35rem;
        border-radius:999px;
        padding:.35rem .7rem;
        font-size:.78rem;
        font-weight:700;
        white-space:nowrap;
    }
    .pkg-cerdas { background:#dbeafe; color:#1d4ed8; }
    .pkg-gemilang { background:#dcfce7; color:#15803d; }
    .pkg-unggul { background:#f3e8ff; color:#7e22ce; }
    .pkg-inspirasi { background:#ffedd5; color:#c2410c; }
    .pkg-prestasi { background:#fee2e2; color:#b91c1c; }
    .pkg-juara { background:#ede9fe; color:#6d28d9; }

    .summary-item {
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:.55rem 0;
        border-bottom:1px dashed #e2e8f0;
        gap:12px;
    }
    .summary-label {
        display:flex;
        align-items:center;
        gap:8px;
        color:#475569;
        font-size:.82rem;
    }
    .summary-value {
        font-weight:700;
        color:#1e293b;
        text-align:right;
    }
    .summary-total {
        margin-top:.75rem;
        padding:.8rem;
        border-radius:14px;
        background:linear-gradient(135deg,#f0fdf4,#dcfce7);
        border:1px dashed #22c55e;
    }
    .summary-total .amount { font-size:1.1rem; font-weight:800; color:#16a34a; }

    .summary-icon {
        width:36px; height:36px;
        border-radius:10px;
        background:rgba(255,255,255,.18);
        display:flex;
        align-items:center;
        justify-content:center;
        margin-right:8px;
        flex-shrink:0;
    }
    .summary-icon i { font-size:.95rem; color:#fff; }

    .icon-blue { background:#dbeafe; color:#2563eb; }
    .icon-green { background:#dcfce7; color:#16a34a; }
    .icon-purple { background:#f3e8ff; color:#9333ea; }
    .icon-orange { background:#ffedd5; color:#ea580c; }

    .action-btns {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: .35rem;
        min-width: 180px;
    }

    .empty-state {
        padding:2rem 1rem;
        text-align:center;
        color:#64748b;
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
    .filter-card,
    .table-card {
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

    .btn-action-modern{
        width:38px;
        height:38px;
        border:none;
        border-radius:12px;
        display:flex;
        align-items:center;
        justify-content:center;
        text-decoration:none;
        transition:all .25s ease;
        box-shadow:0 3px 8px rgba(0,0,0,.08);
    }

    .btn-action-modern i{
        font-size:15px;
    }

    .btn-action-modern:hover{
        transform:translateY(-2px);
    }

    /* Detail */
    .btn-view{
        background:#e0e7ff;
        color:#4f46e5;
    }

    /* Edit */
    .btn-edit{
        background:#fef3c7;
        color:#d97706;
    }

    /* PDF */
    .btn-download{
        background:#dbeafe;
        color:#2563eb;
    }

    /* Delete */
    .btn-delete{
        background:#fee2e2;
        color:#dc2626;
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

    .table-modern {
        margin-bottom: 0;
    }

    .table-modern thead {
        background: #f8fafc;
    }

    .table-modern thead th {
        border: none;
        padding: 13px 12px;
        font-size: 14px;
        font-weight: 700;
        color: #334155;
        white-space: nowrap;
    }

    .table-modern tbody td {
        padding: 13px 12px;
        vertical-align: middle;
        border-color: #eef2f7;
        font-size: 14px;
    }

    .table-modern tbody tr:hover {
        background: #f8fbff;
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

    .instansi-main {
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
    }

    .instansi-sub {
        font-size: 12px;
        color: #64748b;
        margin-top: 3px;
        line-height: 1.3;
    }

    .premi-main {
        font-weight: 800;
        color: #16a34a;
        line-height: 1.25;
    }

    .premi-sub {
        font-size: 12px;
        color: #64748b;
        margin-top: 3px;
        line-height: 1.3;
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

    .pagination svg {
        width: 10px;
        height: 10px;
        vertical-align: middle;
    }

    @media (max-width: 768px) {
        .page-title { font-size: 22px; }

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
    }
</style>
<div class="page-content">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 page-header">
            <div>
                <h3 class="page-title">
                    <i class="bi bi-journal-text me-2 text-primary"></i>
                    Kelola Premi JRP-ASDIR
                </h3>
                <p class="page-subtitle">Daftar hasil perhitungan premi yang tersimpan.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('jrp-asdir.perhitungan') }}" class="btn btn-modern btn-primary-modern">
                    <i class="bi bi-plus-circle me-1"></i>
                    Hitung Baru
                </a>
                <a href="{{ route('jrp-asdir.premi.export-pdf', request()->query()) }}" class="btn btn-modern btn-danger-modern">
                    <i class="bi bi-file-earmark-pdf me-1"></i>
                    Download PDF
                </a>
            </div>
        </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card filter-card mb-4">
                <div class="card-header-modern">
                    <i class="bi bi-funnel-fill me-1"></i>
                    Filter Data Premi
                </div>
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('jrp-asdir.premi.index') }}">
                        <div class="row g-3 filter-top">
                            <div class="col-lg-4 col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-search me-1"></i>
                                    Search
                                </label>
                                <input type="text" name="search" class="form-control" placeholder="Cari nama, no quotation, email..." value="{{ request('search') }}">
                            </div>

                            <div class="col-lg-2 col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-tags me-1"></i>
                                    Paket
                                </label>
                                <select name="paket" class="form-select">
                                    <option value="">Semua</option>
                                    <option value="cerdas" @selected(request('paket') === 'cerdas')>Paket Cerdas</option>
                                    <option value="gemilang" @selected(request('paket') === 'gemilang')>Paket Gemilang</option>
                                    <option value="unggul" @selected(request('paket') === 'unggul')>Paket Unggul</option>
                                    <option value="inspirasi" @selected(request('paket') === 'inspirasi')>Paket Inspirasi</option>
                                    <option value="prestasi" @selected(request('paket') === 'prestasi')>Paket Prestasi</option>
                                    <option value="juara" @selected(request('paket') === 'juara')>Paket Juara</option>
                                </select>
                            </div>

                            <div class="col-lg-3 col-md-6">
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
                                <a href="{{ route('jrp-asdir.premi.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                                    Reset Filter
                                </a>
                                <a href="{{ route('jrp-asdir.premi.export-pdf', request()->query()) }}" class="btn btn-outline-danger btn-sm rounded-3 px-3">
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

        <div class="card-panel">
            <div class="card-panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <div class="summary-icon">
                        <i class="bi bi-table"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Data Premi</div>
                        <small class="opacity-75">Total data: {{ method_exists($quotations, 'total') ? $quotations->total() : $quotations->count() }}</small>
                    </div>
                </div>
                <a href="{{ route('jrp-asdir.premi.index') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                </a>
            </div>

            <div class="card-panel-body">
                <div class="table-responsive table-wrap">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Instansi</th>
                                <th>PIC</th>
                                <th>Paket</th>
                                <th>Premi Paket</th>
                                <th>Total Premi</th>
                                <th>Tanggal Simpan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($quotations as $item)
                                <tr>
                                    <td>{{ ($quotations->currentPage() - 1) * $quotations->perPage() + $loop->iteration }}</td>

                                    <td>
                                        <div class="fw-semibold">{{ $item->nama_instansi ?? '-' }}</div>
                                        <small class="text-muted d-block">
                                            {{ $item->keterangan ?? '-' }}
                                        </small>
                                    </td>

                                    <td>{{ $item->nama_pic ?? '-' }}</td>

                                    <td>
                                        @php
                                            $pkgClass = [
                                                'cerdas' => 'pkg-cerdas',
                                                'gemilang' => 'pkg-gemilang',
                                                'unggul' => 'pkg-unggul',
                                                'inspirasi' => 'pkg-inspirasi',
                                                'prestasi' => 'pkg-prestasi',
                                                'juara' => 'pkg-juara',
                                            ];
                                        @endphp
                                        <span class="package-badge {{ $pkgClass[$item->paket] ?? 'bg-light text-dark' }}">
                                            <i class="bi bi-tag"></i> {{ ucfirst($item->paket ?? '-') }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="fw-bold text-success">
                                            Rp {{ number_format($item->premi_paket ?? 0, 0, ',', '.') }}
                                        </div>
                                        <small class="text-muted d-block">
                                            Tertanggung: {{ number_format($item->jumlah_tertanggung ?? 0, 0, ',', '.') }}
                                        </small>
                                    </td>

                                    <td class="fw-bold text-success">Rp {{ number_format($item->premi_total ?? 0, 0, ',', '.') }}</td>

                                    <td>{{ $item->saved_at ? \Carbon\Carbon::parse($item->saved_at)->format('d-m-Y') : '-' }}</td>

                                    <td class="text-center">
                                        <div class="action-btns">

                                            {{-- Detail --}}
                                            <a href="{{ route('jrp-asdir.premi.show', $item->id) }}"
                                            class="btn-action-modern btn-view"
                                            title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            {{-- Edit --}}
                                            <a href="{{ route('jrp-asdir.premi.edit', $item->id) }}"
                                            class="btn-action-modern btn-edit"
                                            title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            {{-- Download PDF --}}
                                            <a href="{{ route('jrp-asdir.premi.download-pdf', $item->id) }}"
                                            class="btn-action-modern btn-download"
                                            title="Unduh PDF">
                                                <i class="bi bi-file-earmark-pdf"></i>
                                            </a>

                                            {{-- Hapus --}}
                                            <form action="{{ route('jrp-asdir.premi.destroy', $item->id) }}"
                                                method="POST"
                                                class="m-0">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn-action-modern btn-delete"
                                                        title="Hapus"
                                                        onclick="return confirm('Hapus data ini?')">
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
                <!-- <div class="mt-3">
                    {{ $quotations->withQueryString()->links() }}
                </div> -->
            </div>
        </div>
    </div>
</div>
@endsection