<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Models\JrpAsdirQuotation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JrpAsdirController extends Controller
{
    private array $packageRates = [
        'cerdas' => 5000,
        'gemilang' => 10000,
        'unggul' => 17000,
        'inspirasi' => 25000,
        'prestasi' => 40000,
        'juara' => 75000,
    ];

    private array $packageLabels = [
        'cerdas' => 'Paket Cerdas',
        'gemilang' => 'Paket Gemilang',
        'unggul' => 'Paket Unggul',
        'inspirasi' => 'Paket Inspirasi',
        'prestasi' => 'Paket Prestasi',
        'juara' => 'Paket Juara',
    ];

    private array $jenjangOptions = [
        'tk' => 'TK',
        'sd' => 'SD',
        'smp' => 'SMP',
        'sma' => 'SMA/SMK/Sederajat',
        'pt' => 'Perguruan Tinggi',
        'bimbel' => 'Bimbel',
        'lainnya' => 'Lainnya',
    ];

    private function calculateEndDate(?string $startDate, ?int $months): ?string
    {
        if (!$startDate || !$months) {
            return null;
        }

        return Carbon::parse($startDate)
            ->addMonths((int) $months)
            ->format('Y-m-d');
    }

    private function calculatePremi(string $paket, int $jumlahTertanggung): array
    {
        $premiPaket = $this->packageRates[$paket] ?? 0;
        $premiTotal = $premiPaket * $jumlahTertanggung;

        return [$premiPaket, $premiTotal];
    }

    public function create()
    {
        return view('jrp-asdir.perhitungan', [
            'packageRates' => $this->packageRates,
            'packageLabels' => $this->packageLabels,
            'jenjangOptions' => $this->jenjangOptions,
        ]);
    }

    public function calculate(Request $request)
    {
        $data = $request->validate([
            'nama_instansi' => ['required', 'string', 'max:255'],
            'alamat_instansi' => ['nullable', 'string'],
            'jenjang' => ['nullable', 'string', 'max:100'],
            'no_telp_instansi' => ['nullable', 'string', 'max:50'],
            'nama_pic' => ['required', 'string', 'max:255'],
            'jabatan_pic' => ['required', 'string', 'max:255'],
            'alamat_pic' => ['nullable', 'string'],
            'no_telp_pic' => ['nullable', 'string', 'max:50'],
            'email_pic' => ['nullable', 'email'],
            'keterangan' => ['nullable', 'string'],
            'paket' => ['required', 'in:cerdas,gemilang,unggul,inspirasi,prestasi,juara'],
            'periode_pertanggungan' => ['required', 'integer', 'min:1'],
            'tanggal_mulai' => ['nullable', 'date'],
            'jumlah_tertanggung' => ['required', 'integer', 'min:1'],
        ]);

        [$premiPaket, $premiTotal] = $this->calculatePremi(
            $data['paket'],
            (int) $data['jumlah_tertanggung']
        );

        $tanggalSelesai = $this->calculateEndDate(
            $data['tanggal_mulai'] ?? null,
            (int) $data['periode_pertanggungan']
        );

        $quotationNo = 'ASDIR-' . now()->format('YmdHis');

        return redirect()
            ->back()
            ->withInput()
            ->with('calculation', [
                'quotation_no' => $quotationNo,
                'premi_paket' => $premiPaket,
                'premi_total' => $premiTotal,
                'paket_nama' => $this->packageLabels[$data['paket']] ?? '-',
                'tanggal_selesai' => $tanggalSelesai,
            ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'quotation_no' => ['nullable', 'string', 'max:255', 'unique:jrp_asdir_quotations,quotation_no'],
            'nama_instansi' => ['required', 'string', 'max:255'],
            'alamat_instansi' => ['nullable', 'string'],
            'jenjang' => ['nullable', 'string', 'max:100'],
            'no_telp_instansi' => ['nullable', 'string', 'max:50'],
            'nama_pic' => ['required', 'string', 'max:255'],
            'jabatan_pic' => ['nullable', 'string', 'max:255'],
            'alamat_pic' => ['nullable', 'string'],
            'no_telp_pic' => ['nullable', 'string', 'max:50'],
            'email_pic' => ['nullable', 'email'],
            'keterangan' => ['nullable', 'string'],
            'paket' => ['required', 'in:cerdas,gemilang,unggul,inspirasi,prestasi,juara'],
            'periode_pertanggungan' => ['required', 'integer', 'min:1'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'jumlah_tertanggung' => ['required', 'integer', 'min:1'],
            'premi_paket' => ['nullable', 'integer'],
            'premi_total' => ['nullable', 'integer'],
        ]);

        [$premiPaket, $premiTotal] = $this->calculatePremi(
            $data['paket'],
            (int) $data['jumlah_tertanggung']
        );

        $tanggalSelesai = $data['tanggal_selesai'] ?? $this->calculateEndDate(
            $data['tanggal_mulai'] ?? null,
            (int) $data['periode_pertanggungan']
        );

        JrpAsdirQuotation::create([
            'quotation_no' => $data['quotation_no'] ?? ('ASDIR-' . now()->format('YmdHis')),
            'nama_instansi' => $data['nama_instansi'],
            'alamat_instansi' => $data['alamat_instansi'] ?? null,
            'jenjang' => $data['jenjang'] ?? null,
            'no_telp_instansi' => $data['no_telp_instansi'] ?? null,
            'nama_pic' => $data['nama_pic'],
            'jabatan_pic' => $data['jabatan_pic'],
            'alamat_pic' => $data['alamat_pic'] ?? null,
            'no_telp_pic' => $data['no_telp_pic'] ?? null,
            'email_pic' => $data['email_pic'] ?? null,
            'keterangan' => $data['keterangan'] ?? null,
            'paket' => $data['paket'],
            'periode_pertanggungan' => $data['periode_pertanggungan'],
            'tanggal_mulai' => $data['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $tanggalSelesai,
            'jumlah_tertanggung' => $data['jumlah_tertanggung'],
            'premi_paket' => $premiPaket,
            'premi_total' => $premiTotal,
            'saved_at' => now(),
        ]);

        return redirect()->route('jrp-asdir.premi.index')
            ->with('success', 'Data JRP-ASDIR berhasil disimpan.');
    }

    public function index(Request $request)
    {
        $query = JrpAsdirQuotation::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('quotation_no', 'like', "%{$search}%")
                ->orWhere('nama_instansi', 'like', "%{$search}%")
                ->orWhere('nama_pic', 'like', "%{$search}%")
                ->orWhere('email_pic', 'like', "%{$search}%")
                ->orWhere('paket', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('saved_at', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('saved_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('paket')) {
            $query->where('paket', $request->paket);
        }

        $quotations = $query->latest()->paginate(10)->withQueryString();

        return view('jrp-asdir.kelola-premi.index', compact('quotations'));
    }

    public function show(JrpAsdirQuotation $jrpAsdirQuotation)
    {
        return view('jrp-asdir.kelola-premi.show', compact('jrpAsdirQuotation'));
    }

    public function edit(JrpAsdirQuotation $jrpAsdirQuotation)
    {
        return view('jrp-asdir.kelola-premi.edit', [
            'quotation' => $jrpAsdirQuotation,
            'packageRates' => $this->packageRates,
            'packageLabels' => $this->packageLabels,
            'jenjangOptions' => $this->jenjangOptions,
        ]);
    }

    public function update(Request $request, JrpAsdirQuotation $jrpAsdirQuotation)
    {
        $data = $request->validate([
            'nama_instansi' => ['required', 'string', 'max:255'],
            'alamat_instansi' => ['nullable', 'string'],
            'jenjang' => ['nullable', 'string', 'max:100'],
            'no_telp_instansi' => ['nullable', 'string', 'max:50'],
            'nama_pic' => ['required', 'string', 'max:255'],
            'jabatan_pic' => ['nullable', 'string', 'max:255'],
            'alamat_pic' => ['nullable', 'string'],
            'no_telp_pic' => ['nullable', 'string', 'max:50'],
            'email_pic' => ['nullable', 'email'],
            'keterangan' => ['nullable', 'string'],
            'paket' => ['required', 'in:cerdas,gemilang,unggul,inspirasi,prestasi,juara'],
            'periode_pertanggungan' => ['required', 'integer', 'min:1'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'jumlah_tertanggung' => ['required', 'integer', 'min:1'],
        ]);

        [$premiPaket, $premiTotal] = $this->calculatePremi(
            $data['paket'],
            (int) $data['jumlah_tertanggung']
        );

        $tanggalSelesai = $data['tanggal_selesai'] ?? $this->calculateEndDate(
            $data['tanggal_mulai'] ?? null,
            (int) $data['periode_pertanggungan']
        );

        $jrpAsdirQuotation->update([
            ...$data,
            'tanggal_selesai' => $tanggalSelesai,
            'premi_paket' => $premiPaket,
            'premi_total' => $premiTotal,
            'saved_at' => now(),
        ]);

        return redirect()->route('jrp-asdir.premi.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(JrpAsdirQuotation $jrpAsdirQuotation)
    {
        $jrpAsdirQuotation->delete();

        return redirect()->route('jrp-asdir.premi.index')->with('success', 'Data berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $query = JrpAsdirQuotation::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('quotation_no', 'like', "%{$search}%")
                    ->orWhere('nama_instansi', 'like', "%{$search}%")
                    ->orWhere('nama_pic', 'like', "%{$search}%")
                    ->orWhere('paket', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('saved_at', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('saved_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('paket')) {
            $query->where('paket', $request->paket);
        }

        $quotations = $query->latest()->get();

        $pdf = Pdf::loadView('jrp-asdir.kelola-premi.pdf', compact('quotations'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-jrp-asdir-' . now()->format('Ymd_His') . '.pdf');
    }

    public function downloadPdf(JrpAsdirQuotation $jrpAsdirQuotation)
    {
        $pdf = Pdf::loadView('jrp-asdir.kelola-premi.pdf-single', compact('jrpAsdirQuotation'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('jrp-asdir-' . ($jrpAsdirQuotation->quotation_no ?? $jrpAsdirQuotation->id) . '.pdf');
    }
}