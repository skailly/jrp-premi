<?php

namespace App\Http\Controllers;

use App\Models\JpAstorQuotation;
use App\Models\JpAspriQuotation;
use App\Models\JrpAsdirQuotation;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    private function mapAstor(JpAstorQuotation $item): array
    {
        return [
            'source' => 'jp-astor',
            'source_label' => 'JP-ASTOR',
            'id' => $item->id,
            'quotation_no' => $item->quotation_no,
            'nama' => $item->nama_tertanggung ?? '-',
            'pic' => $item->nama_tertanggung ?? '-',
            'email' => $item->email ?? null,
            'jenis' => $item->jenis_pertanggungan ?? null,
            'keterangan' => $item->jenis_kendaraan ?? null,
            'premi' => (float) ($item->premi_akhir ?? 0),
            'saved_at' => $item->saved_at,
            'route_show' => route('jp-astor.kelola-premi.show', $item),
        ];
    }

    private function mapAspri(JpAspriQuotation $item): array
    {
        return [
            'source' => 'jp-aspriplus',
            'source_label' => 'JP-ASPRI Plus',
            'id' => $item->id,
            'quotation_no' => $item->quotation_no,
            'nama' => $item->nama_tertanggung ?? '-',
            'pic' => $item->nama_tertanggung ?? '-',
            'email' => $item->email ?? null,
            'jenis' => $item->jenis_produk ?? null,
            'keterangan' => $item->kelas_risiko ?? null,
            'premi' => (float) ($item->premi_akhir ?? $item->premi_total ?? 0),
            'saved_at' => $item->saved_at,
            'route_show' => route('jp-aspriplus.kelola-premi.show', $item),
        ];
    }

    private function mapAsdir(JrpAsdirQuotation $item): array
    {
        return [
            'source' => 'jrp-asdir',
            'source_label' => 'JRP-ASDIR',
            'id' => $item->id,
            'quotation_no' => $item->quotation_no,
            'nama' => $item->nama_instansi ?? '-',
            'pic' => $item->nama_pic ?? '-',
            'email' => $item->email_pic ?? null,
            'jenis' => $item->paket ?? null,
            'keterangan' => $item->jenjang ?? null,
            'premi' => (float) ($item->premi_total ?? 0),
            'saved_at' => $item->saved_at,
            'route_show' => route('jrp-asdir.premi.show', $item),
        ];
    }

    private function getDashboardItems(): Collection
    {
        $astor = JpAstorQuotation::all()
            ->map(fn(JpAstorQuotation $item) => $this->mapAstor($item));

        $aspri = JpAspriQuotation::all()
            ->map(fn(JpAspriQuotation $item) => $this->mapAspri($item));

        $asdir = JrpAsdirQuotation::all()
            ->map(fn(JrpAsdirQuotation $item) => $this->mapAsdir($item));

        return collect()
            ->merge($astor)
            ->merge($aspri)
            ->merge($asdir);
    }

    private function filterItems(
        Collection $items,
        ?Carbon $tanggalAwal,
        ?Carbon $tanggalAkhir,
        string $search,
        string $produk
    ): Collection {
        return $items
            ->filter(function (array $item) use ($tanggalAwal, $tanggalAkhir, $search, $produk) {
                $savedAt = !empty($item['saved_at']) ? Carbon::parse($item['saved_at']) : null;

                if ($tanggalAwal && $savedAt && $savedAt->lt($tanggalAwal)) {
                    return false;
                }

                if ($tanggalAkhir && $savedAt && $savedAt->gt($tanggalAkhir)) {
                    return false;
                }

                if ($produk !== 'semua' && $item['source'] !== $produk) {
                    return false;
                }

                if ($search !== '') {
                    $haystack = strtolower(implode(' ', array_filter([
                        (string) ($item['quotation_no'] ?? ''),
                        (string) ($item['nama'] ?? ''),
                        (string) ($item['pic'] ?? ''),
                        (string) ($item['email'] ?? ''),
                        (string) ($item['jenis'] ?? ''),
                        (string) ($item['keterangan'] ?? ''),
                        (string) ($item['source_label'] ?? ''),
                    ])));

                    if (!str_contains($haystack, strtolower($search))) {
                        return false;
                    }
                }

                return true;
            })
            ->sortByDesc(function (array $item) {
                return !empty($item['saved_at']) ? Carbon::parse($item['saved_at'])->timestamp : 0;
            })
            ->values();
    }

    private function buildMonthlyChart(Collection $items): array
    {
        $monthlyGrouped = $items->groupBy(function (array $item) {
            if (empty($item['saved_at'])) {
                return 'unknown';
            }

            return Carbon::parse($item['saved_at'])->format('Y-m');
        });

        $monthlyPremi = $monthlyGrouped
            ->map(function ($group) {
                return (float) collect($group)->sum('premi');
            })
            ->sortKeys();

        $labels = $monthlyPremi
            ->keys()
            ->map(function ($ym) {
                $ym = (string) $ym;

                if ($ym === 'unknown') {
                    return 'Unknown';
                }

                return Carbon::createFromFormat('Y-m', $ym)->format('M Y');
            })
            ->values();

        $values = $monthlyPremi
            ->values()
            ->map(fn ($v) => round((float) $v))
            ->values();

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }

    private function paginateCollection(Collection $items, int $perPage = 10): LengthAwarePaginator
    {
        $page = Paginator::resolveCurrentPage() ?: 1;

        $results = $items->slice(($page - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator(
            $results,
            $items->count(),
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => request()->query(),
            ]
        );
    }

    public function index(Request $request)
    {
        $tanggalAwal = $request->filled('tanggal_awal')
            ? Carbon::parse($request->tanggal_awal)->startOfDay()
            : null;

        $tanggalAkhir = $request->filled('tanggal_akhir')
            ? Carbon::parse($request->tanggal_akhir)->endOfDay()
            : null;

        $search = trim((string) $request->input('search', ''));
        $produk = $request->input('produk', 'semua');

        $items = $this->filterItems(
            $this->getDashboardItems(),
            $tanggalAwal,
            $tanggalAkhir,
            $search,
            $produk
        );

        $chart = $this->buildMonthlyChart($items);

        $quotations = $this->paginateCollection($items, 10);

        $totalPremi = (float) $items->sum('premi');
        $jumlahData = $items->count();
        $totalNasabah = $items->pluck('nama')->filter()->unique()->count();

        $totalAstor = $items->where('source', 'jp-astor')->count();
        $totalAspri = $items->where('source', 'jp-aspriplus')->count();
        $totalAsdir = $items->where('source', 'jrp-asdir')->count();

        return view('dashboard', [
            'quotations' => $quotations,
            'totalPremi' => $totalPremi,
            'totalNasabah' => $totalNasabah,
            'jumlahData' => $jumlahData,
            'search' => $search,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'produk' => $produk,
            'growthLabels' => $chart['labels']->toArray(),
            'growthValues' => $chart['values']->toArray(),
            'totalAstor' => $totalAstor,
            'totalAspri' => $totalAspri,
            'totalAsdir' => $totalAsdir,
        ]);
    }

    public function downloadReport(Request $request)
    {
        $tanggalAwal = $request->filled('tanggal_awal')
            ? Carbon::parse($request->tanggal_awal)->startOfDay()
            : null;

        $tanggalAkhir = $request->filled('tanggal_akhir')
            ? Carbon::parse($request->tanggal_akhir)->endOfDay()
            : null;

        $search = trim((string) $request->input('search', ''));
        $produk = $request->input('produk', 'semua');

        $items = $this->filterItems(
            $this->getDashboardItems(),
            $tanggalAwal,
            $tanggalAkhir,
            $search,
            $produk
        );

        $pdf = Pdf::loadView('dashboard.pdf-report', [
            'items' => $items,
            'search' => $search,
            'produk' => $produk,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-perhitungan.pdf');
    }

    public function downloadSingle(string $source, int $id)
    {
        if ($source === 'jp-astor') {

            $jpAstorQuotation = JpAstorQuotation::findOrFail($id);

            return Pdf::loadView(
                'jp-astor.kelola-premi.pdf-single',
                compact('jpAstorQuotation')
            )->download('jp-astor-'.$id.'.pdf');
        }

        if ($source === 'jp-aspriplus') {

            $jpAspriplusQuotation = JpAspriQuotation::findOrFail($id);

            return Pdf::loadView(
                'jp-aspriplus.kelola-aspriplus.pdf-single',
                compact('jpAspriplusQuotation')
            )->download('jp-aspriplus-'.$id.'.pdf');
        }

        if ($source === 'jrp-asdir') {

            $jrpAsdirQuotation = JrpAsdirQuotation::findOrFail($id);

            return Pdf::loadView(
                'jrp-asdir.kelola-premi.pdf-single',
                compact('jrpAsdirQuotation')
            )->download('jrp-asdir-'.$id.'.pdf');
        }

        abort(404);
    }
}