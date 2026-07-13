@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
body{
    background:linear-gradient(135deg,#f4f7fb 0%,#eef3ff 100%);
}

.page-title{
    font-size:28px;
    font-weight:800;
    color:#0f172a;
}

.page-subtitle{
    color:#64748b;
}

.stat-card{
    border:none;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
    height:100%;
}

.stat-card .card-body{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:1rem;
    padding:1.25rem 1.4rem;
    min-width:0;
}

.stat-card .stat-content{
    min-width:0;
    flex:1 1 auto;
}

.stat-card small{
    display:block;
    margin-bottom:.2rem;
    opacity:.9;
    font-weight:600;
    white-space:nowrap;
}

.stat-card h4{
    margin:0;
    font-weight:800;
    line-height:1.1;
    white-space:nowrap;
    font-size:clamp(1.15rem, 2vw, 1.8rem);
    overflow:hidden;
    text-overflow:clip;
}

.stat-card h4.total-premi-text{
    font-size: clamp(1.20rem, 2vw, 1.3rem);
}

.stat-icon{
    width:55px;
    height:55px;
    border-radius:16px;
    display:flex;
    justify-content:center;
    align-items:center;
    flex:0 0 auto;
    font-size:1.7rem;
    background:rgba(255,255,255,.2);
}

.stat-blue{
    background:linear-gradient(135deg,#2563eb,#3b82f6);
    color:white;
}

.stat-green{
    background:linear-gradient(135deg,#059669,#10b981);
    color:white;
}

.stat-purple{
    background:linear-gradient(135deg,#7c3aed,#8b5cf6);
    color:white;
}

.stat-orange{
    background:linear-gradient(135deg,#ea580c,#fb923c);
    color:white;
}

.custom-card,
.filter-card{
    border:none;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 6px 18px rgba(0,0,0,.05);
}

.card-header-modern{
    background:linear-gradient(135deg,#2563eb,#3b82f6);
    color:white;
    font-weight:700;
    padding:14px 18px;
}

.table-modern thead th{
    background:#eff6ff;
    color:#1e3a8a;
    font-weight:700;
    white-space:nowrap;
}

.table-modern td,
.table-modern th{
    vertical-align:middle;
}

.badge-astor{
    background:#dbeafe;
    color:#1d4ed8;
}

.badge-aspri{
    background:#dcfce7;
    color:#15803d;
}

.badge-asdir{
    background:#fef3c7;
    color:#b45309;
}

.btn-filter {
        background: linear-gradient(135deg, #173b90, #334155);
        color: white;
        min-width: 140px;
        height: 42px;
    }

.pagination-outside{
    display:flex;
    justify-content:flex-end;
    margin-top:20px;
}

.pagination-area{
    display:flex;
    flex-direction:column;
    align-items:flex-end;
}

.pagination-info{
    font-size:13px;
    color:#64748b;
    margin-bottom:10px;
}

.pagination{
    margin:0;
    gap:6px;
}

.pagination .page-link{
    border:none;
    min-width:42px;
    height:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:10px !important;
    color:#334155;
    background:#fff;
    box-shadow:0 2px 6px rgba(0,0,0,.08);
}

.pagination .page-item.active .page-link{
    background:#2563eb;
    color:#fff;
}

.pagination .page-link:hover{
    background:#eff6ff;
}

.pagination svg{
    width:14px;
    height:14px;
}

@media (max-width: 576px){
    .stat-card .card-body{
        padding:1rem;
    }

    .stat-card h4{
        font-size:1.05rem;
    }

    .stat-icon{
        width:48px;
        height:48px;
        font-size:1.35rem;
    }
}
</style>

@php
    $formatJenis = function ($value) {
        if (!$value) return '-';
        return ucwords(strtolower(str_replace(['_', '-'], ' ', $value)));
    };

    $formatKeterangan = function ($value) {
        if (!$value) return '-';
        return ucwords(strtolower(str_replace(['_', '-'], ' ', $value)));
    };
@endphp

<div class="container-fluid px-4 py-3">
    <div class="mb-4">
        <h3 class="page-title">
            <i class="bi bi-speedometer2 me-2 text-primary"></i>
            Dashboard Premi
        </h3>
        <p class="page-subtitle mb-0">
            Monitoring seluruh perhitungan premi JP-ASTOR, JRP-ASDIR, dan JP-ASPRI Plus.
        </p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-blue">
                <div class="card-body">
                    <div class="stat-content">
                        <small>Total Premi</small>
                        <h4 class="total-premi-text">
                            Rp {{ number_format($totalPremi ?? 0, 0, ',', '.') }}
                        </h4>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-green">
                <div class="card-body">
                    <div class="stat-content">
                        <small>Total Perhitungan</small>
                        <h4>{{ number_format($jumlahData ?? 0) }}</h4>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-journal-text"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-purple">
                <div class="card-body">
                    <div class="stat-content">
                        <small>Total Nasabah</small>
                        <h4>{{ number_format($totalNasabah ?? 0) }}</h4>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-orange">
                <div class="card-body">
                    <div class="stat-content">
                        <small>Rata-rata Premi</small>
                        <h4 class="total-premi-text">
                            Rp {{ number_format(($jumlahData ?? 0) > 0 ? ($totalPremi / $jumlahData) : 0, 0, ',', '.') }}
                        </h4>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-4 col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <div class="stat-content">
                        <small class="text-muted">JP-ASTOR</small>
                        <h4 class="fw-bold text-primary">{{ number_format($totalAstor ?? 0) }}</h4>
                    </div>
                    <div class="stat-icon bg-primary text-white">
                        <i class="bi bi-car-front"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <div class="stat-content">
                        <small class="text-muted">JRP-ASDIR</small>
                        <h4 class="fw-bold text-warning">{{ number_format($totalAsdir ?? 0) }}</h4>
                    </div>
                    <div class="stat-icon bg-warning text-white">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <div class="stat-content">
                        <small class="text-muted">JP-ASPRI Plus</small>
                        <h4 class="fw-bold text-success">{{ number_format($totalAspri ?? 0) }}</h4>
                    </div>
                    <div class="stat-icon bg-success text-white">
                        <i class="bi bi-shield-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card filter-card mb-4">
        <div class="card-header-modern">
            <i class="bi bi-funnel-fill me-2"></i>
            Filter Dashboard
        </div>
        <div class="card-body">
            <form method="GET">
                <div class="row g-3">
                    <div class="col-lg-3">
                        <label class="form-label">Produk</label>
                        <select name="produk" class="form-select">
                            <option value="semua" @selected(($produk ?? 'semua') === 'semua')>Semua Produk</option>
                            <option value="jp-astor" @selected(($produk ?? '') === 'jp-astor')>JP-ASTOR</option>
                            <option value="jp-aspriplus" @selected(($produk ?? '') === 'jp-aspriplus')>JP-ASPRI Plus</option>
                            <option value="jrp-asdir" @selected(($produk ?? '') === 'jrp-asdir')>JRP-ASDIR</option>
                        </select>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label">Search</label>
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}">
                    </div>
                    <div class="col-lg-2">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" class="form-control" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
                    </div>
                    <div class="col-lg-2">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
                    </div>
                    <div class="col-lg-2 d-grid">
                        <label class="form-label">&nbsp;</label>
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

        $formatLabel = function ($value) {
            if (!$value) return '-';

            $value = strtolower(trim((string) $value));
            $value = str_replace(['_', '-'], ' ', $value);

            return Str::of($value)->title()->toString();
        };

        $formatKeterangan = function ($value, $source = null) {
            if (!$value) return '-';

            $value = strtolower(trim((string) $value));

            $map = [
                'tk' => 'TK',
                'sd' => 'SD',
                'smp' => 'SMP',
                'sma' => 'SMA',
                'smk' => 'SMK',
                'sma_smk' => 'SMA/Sederajat',
                'pt' => 'Perguruan Tinggi',
                'bimbel' => 'Bimbel',
                'lainnya' => 'Lainnya',
                'kelas_a' => 'Kelas A',
                'kelas_b' => 'Kelas B',
                'kelas_c' => 'Kelas C',
            ];

            $clean = str_replace(['_', '-'], ' ', $value);

            if ($source === 'jp-aspriplus') {
                $base = $map[$value] ?? Str::of($clean)->title()->toString();
                $base = preg_replace_callback('/\b(i{1,3}|iv|v|vi{0,3}|ix|x)\b/i', function ($m) {
                    return strtoupper($m[0]);
                }, $base);

                return str_starts_with(strtolower($base), 'kelas ')
                    ? $base
                    : 'Kelas ' . $base;
            }

            return $map[$value] ?? Str::of($clean)->title()->toString();
        };
    @endphp

    <div class="card custom-card">
        <div class="card-header-modern">
            <i class="bi bi-table me-2"></i>
            Data Perhitungan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-modern table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Produk</th>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th>Premi</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quotations as $item)
                            <tr>
                                <td>{{ $quotations->firstItem() + $loop->index }}</td>
                                <td>
                                    @if($item['source'] === 'jp-astor')
                                        <span class="badge badge-astor">JP-ASTOR</span>
                                    @elseif($item['source'] === 'jp-aspriplus')
                                        <span class="badge badge-aspri">JP-ASPRI Plus</span>
                                    @else
                                        <span class="badge badge-asdir">JRP-ASDIR</span>
                                    @endif
                                </td>
                                <td><div class="fw-semibold">{{ $item['nama'] ?? '-' }}</div></td>
                                <td>
                                    {{ $formatLabel($item['jenis'] ?? null) }}
                                </td>
                                <td>
                                    {{ $formatKeterangan($item['keterangan'] ?? null, $item['source'] ?? null) }}
                                </td>
                                <td class="fw-bold text-success">Rp {{ number_format($item['premi'] ?? 0, 0, ',', '.') }}</td>
                                <td>{{ !empty($item['saved_at']) ? \Carbon\Carbon::parse($item['saved_at'])->format('d-m-Y') : '-' }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ $item['route_show'] }}" class="btn btn-info btn-sm text-white">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('dashboard.download.single', ['source' => $item['source'], 'id' => $item['id']]) }}"
                                        class="btn btn-warning btn-sm text-white">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end align-items-center mb-3 flex-wrap gap-2">
                <!-- <div>
                    <h5 class="mb-1">Data Perhitungan</h5>
                    <small class="text-muted">
                        Menampilkan {{ $quotations->firstItem() ?? 0 }} - {{ $quotations->lastItem() ?? 0 }}
                        dari {{ $quotations->total() }}
                    </small>
                </div> -->

                <div>
                    <a href="{{ route('dashboard.download.report', request()->query()) }}" class="btn btn-outline-danger">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Download Laporan
                    </a>
                </div>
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

<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const labels = JSON.parse('{!! json_encode($growthLabels) !!}');
    const values = JSON.parse('{!! json_encode($growthValues) !!}');

    const canvas = document.getElementById('premiChart');

    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    new Chart(ctx,{
        type:'line',
        data:{
            labels:labels,
            datasets:[{
                label:'Premi Per Bulan',
                data:values,
                tension:0.4,
                fill:true
            }]
        },
        options:{
            responsive:true,
            maintainAspectRatio:false
        }
    });

});
</script> -->
@endsection