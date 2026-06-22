<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Models\JpAspriQuotation;
use App\Services\JpAspriPremiumService;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class JpAspriController extends Controller
{
    public function create()
    {
        return view('jp-aspriplus.perhitungan');
    }

    public function calculate(Request $request, JpAspriPremiumService $service)
    {
        $data = $this->validateData($request);
        $data = $this->applyPackageFallback($data, $request);
        $data = $this->validateBusinessRules($data);

        $data['usia_tertanggung'] = $this->calculateAge($data['tgl_lahir']);
        $data['tanggal_selesai'] = $this->calculateEndDate(
            $data['tanggal_mulai'],
            (int) $data['periode_pertanggungan']
        );

        $quotation = $service->calculate($data);

        $preview = array_merge($quotation, [
            'type' => $data['jenis_produk'],
            'header' => array_merge($quotation['header'] ?? [], [
                'nama_tertanggung' => $data['nama_tertanggung'],
                'no_ktp' => $data['no_ktp'] ?? null,
                'tempat_lahir' => $data['tempat_lahir'] ?? null,
                'tgl_lahir' => $data['tgl_lahir'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'alamat' => $data['alamat'] ?? null,
                'kelas_risiko' => $data['kelas_risiko'],
                'jabatan_posisi' => $data['jabatan_posisi'] ?? null,
                'periode_pertanggungan' => $data['periode_pertanggungan'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'no_hp' => $data['no_hp'] ?? null,
                'email' => $data['email'] ?? null,
                'usia_tertanggung' => $data['usia_tertanggung'],
                'jenis_produk' => $data['jenis_produk'],
                'paket_group' => $data['paket_group'] ?? null,
                'paket_key' => $data['paket_key'] ?? null,
                'selected_benefits' => $data['selected_benefits'] ?? [],
                'jaminan_a' => $data['jaminan_a'] ?? null,
                'jaminan_b' => $data['jaminan_b'] ?? null,
                'jaminan_c' => $data['jaminan_c'] ?? null,
                'rawat_inap' => $data['rawat_inap'] ?? null,
                'evakuasi' => $data['evakuasi'] ?? null,
            ]),
            'calculated_at' => now()->toDateTimeString(),
        ]);

        session(['quotation_preview' => $preview]);

        return redirect()
            ->back()
            ->withInput()
            ->with('calc_success', 'Perhitungan berhasil dilakukan.')
            ->with('quotation_preview', $preview);
    }

    public function store(Request $request, JpAspriPremiumService $service)
    {
        $data = $this->validateData($request);
        $data = $this->applyPackageFallback($data, $request);
        $data = $this->normalizeCustomInput($data, $request, null);
        $data = $this->validateBusinessRules($data);

        $selectedBenefits = $data['selected_benefits'] ?? [];
        if (is_string($selectedBenefits)) {
            $selectedBenefits = json_decode($selectedBenefits, true) ?: [];
        }
        $selectedBenefits = is_array($selectedBenefits)
            ? array_values(array_unique(array_filter($selectedBenefits)))
            : [];

        $data['selected_benefits'] = $selectedBenefits;
        $data['total_benefit'] = count($selectedBenefits);

        $data['usia_tertanggung'] = $this->calculateAge($data['tgl_lahir']);
        $data['tanggal_selesai'] = $this->calculateEndDate(
            $data['tanggal_mulai'],
            (int) $data['periode_pertanggungan']
        );

        $quotation = $service->calculate($data);
        $header = $quotation['header'] ?? [];

        $model = JpAspriQuotation::create(array_merge(
            $data,
            $header,
            [
                'user_id' => Auth::id(),
                'quotation_no' => $this->generateQuotationNo(),
                'calculated_at' => now(),
                'saved_at' => now(),
                'total_benefit' => $data['total_benefit'],
            ]
        ));

        foreach (($quotation['items'] ?? []) as $item) {
            $model->items()->create($item);
        }

        return redirect()
            ->route('jp-aspriplus.premi.index')
            ->with('store_success', 'Data quotation berhasil disimpan.');
    }

    public function manage()
    {
        $quotations = JpAspriQuotation::latest()->paginate(10);

        return view('jp-aspriplus.kelola-aspriplus.index', compact('quotations'));
    }

    public function show(JpAspriQuotation $jpAspriQuotation)
    {
        $jpAspriQuotation->load(['items', 'user']);

        $quotationPreview = $this->buildQuotationPreviewFromModel($jpAspriQuotation);

        return view('jp-aspriplus.kelola-aspriplus.show', [
            'jpAspriQuotation' => $jpAspriQuotation,
            'quotationPreview' => $quotationPreview,
        ]);
    }

    public function edit(JpAspriQuotation $jpAspriQuotation)
    {
        $jpAspriQuotation->load(['items', 'user']);

        $quotationPreview = session('quotation_preview')
            ?: $this->buildQuotationPreviewFromModel($jpAspriQuotation);

        return view('jp-aspriplus.kelola-aspriplus.edit', [
            'jpAspriQuotation' => $jpAspriQuotation,
            'quotationPreview' => $quotationPreview,
        ]);
    }

    public function update(Request $request, JpAspriQuotation $jpAspriQuotation, JpAspriPremiumService $service)
    {
        $data = $this->validateData($request);
        $data = $this->applyPackageFallback($data, $request);
        $data = $this->normalizeCustomInput($data, $request, $jpAspriQuotation);
        $data = $this->validateBusinessRules($data);

        $selectedBenefits = $data['selected_benefits'] ?? [];
        if (is_string($selectedBenefits)) {
            $selectedBenefits = json_decode($selectedBenefits, true) ?: [];
        }
        $selectedBenefits = is_array($selectedBenefits)
            ? array_values(array_unique(array_filter($selectedBenefits)))
            : [];

        $data['selected_benefits'] = $selectedBenefits;
        $data['total_benefit'] = count($selectedBenefits);

        $data['usia_tertanggung'] = $this->calculateAge($data['tgl_lahir']);
        $data['tanggal_selesai'] = $this->calculateEndDate(
            $data['tanggal_mulai'],
            (int) $data['periode_pertanggungan']
        );

        $quotation = $service->calculate($data);
        $header = $quotation['header'] ?? [];

        $updateData = [
            'nama_tertanggung' => $data['nama_tertanggung'],
            'no_ktp' => $data['no_ktp'] ?? null,
            'tempat_lahir' => $data['tempat_lahir'] ?? null,
            'tgl_lahir' => $data['tgl_lahir'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'alamat' => $data['alamat'] ?? null,
            'kelas_risiko' => $data['kelas_risiko'],
            'jabatan_posisi' => $data['jabatan_posisi'] ?? null,
            'no_hp' => $data['no_hp'] ?? null,
            'email' => $data['email'] ?? null,
            'jenis_produk' => $data['jenis_produk'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'periode_pertanggungan' => $data['periode_pertanggungan'],
            'usia_tertanggung' => $data['usia_tertanggung'],
            'paket_group' => $data['jenis_produk'] === 'paket' ? ($data['paket_group'] ?? null) : null,
            'paket_key' => $data['jenis_produk'] === 'paket' ? ($data['paket_key'] ?? null) : null,
            'paket_nama' => $header['paket_nama'] ?? null,
            'selected_benefits' => $data['selected_benefits'],
            'total_benefit' => $data['total_benefit'],
            'calculation_meta' => $header['calculation_meta'] ?? null,
            'calculated_at' => now(),
            'saved_at' => now(),
            'premi_pokok' => $header['premi_pokok'] ?? 0,
            'premi_total_benefit' => $header['premi_total_benefit'] ?? 0,
            'biaya_materai' => $header['biaya_materai'] ?? 0,
            'premi_akhir' => $header['premi_akhir'] ?? 0,
        ];

        if (($data['jenis_produk'] ?? null) === 'custom') {
            $updateData['jaminan_a'] = in_array('A', $data['selected_benefits'], true) ? (float) ($data['jaminan_a'] ?? 0) : 0;
            $updateData['jaminan_b'] = in_array('B', $data['selected_benefits'], true) ? (float) ($data['jaminan_b'] ?? 0) : 0;
            $updateData['jaminan_c'] = in_array('C', $data['selected_benefits'], true) ? (float) ($data['jaminan_c'] ?? 0) : 0;
            $updateData['rawat_inap'] = in_array('D', $data['selected_benefits'], true) ? (float) ($data['rawat_inap'] ?? 0) : 0;
            $updateData['evakuasi'] = in_array('E', $data['selected_benefits'], true) ? (float) ($data['evakuasi'] ?? 0) : 0;
        } else {
            $updateData['jaminan_a'] = 0;
            $updateData['jaminan_b'] = 0;
            $updateData['jaminan_c'] = 0;
            $updateData['rawat_inap'] = 0;
            $updateData['evakuasi'] = 0;
        }

        $jpAspriQuotation->update($updateData);

        $jpAspriQuotation->items()->delete();
        foreach (($quotation['items'] ?? []) as $item) {
            $jpAspriQuotation->items()->create($item);
        }

        return redirect()
            ->route('jp-aspriplus.kelola-premi.show', $jpAspriQuotation)
            ->with('store_success', 'Data quotation berhasil diperbarui.');
    }

    public function destroy(JpAspriQuotation $jpAspriQuotation)
    {
        $jpAspriQuotation->delete();

        return redirect()
            ->route('jp-aspriplus.kelola-premi.index')
            ->with('store_success', 'Data quotation berhasil dihapus.');
    }

    private function buildQuotationPreviewFromModel(JpAspriQuotation $q): array
    {
        $parseDate = function ($value) {
            return $value ? Carbon::parse($value)->format('Y-m-d') : null;
        };

        $selectedBenefits = $q->selected_benefits;

        if (is_string($selectedBenefits)) {
            $selectedBenefits = json_decode($selectedBenefits, true) ?: [];
        }

        if (!is_array($selectedBenefits)) {
            $selectedBenefits = [];
        }

        return [
            'type' => $q->jenis_produk ?: 'paket',
            'header' => [
                'nama_tertanggung' => $q->nama_tertanggung,
                'no_ktp' => $q->no_ktp,
                'tempat_lahir' => $q->tempat_lahir,
                'tgl_lahir' => $parseDate($q->tgl_lahir),
                'jenis_kelamin' => $q->jenis_kelamin,
                'alamat' => $q->alamat,
                'kelas_risiko' => $q->kelas_risiko,
                'jabatan_posisi' => $q->jabatan_posisi,
                'periode_pertanggungan' => $q->periode_pertanggungan,
                'tanggal_mulai' => $parseDate($q->tanggal_mulai),
                'tanggal_selesai' => $parseDate($q->tanggal_selesai),
                'no_hp' => $q->no_hp,
                'email' => $q->email,
                'usia_tertanggung' => $q->usia_tertanggung,
                'jenis_produk' => $q->jenis_produk,
                'paket_group' => $q->paket_group,
                'paket_key' => $q->paket_key,
                'paket_nama' => $q->paket_nama,
                'selected_benefits' => $selectedBenefits,
                'jaminan_a' => $q->jaminan_a,
                'jaminan_b' => $q->jaminan_b,
                'jaminan_c' => $q->jaminan_c,
                'rawat_inap' => $q->rawat_inap,
                'evakuasi' => $q->evakuasi,
                'premi_pokok' => (float) ($q->premi_pokok ?? 0),
                'premi_total_benefit' => (float) ($q->premi_total_benefit ?? 0),
                'biaya_materai' => (float) ($q->biaya_materai ?? 0),
                'premi_akhir' => (float) ($q->premi_akhir ?? 0),
            ],
            'items' => $q->items->map(fn ($item) => [
                'benefit_code' => $item->benefit_code ?? null,
                'benefit_name' => $item->benefit_name ?? null,
                'sum_insured' => (float) ($item->sum_insured ?? 0),
                'rate_per_mille' => (float) ($item->rate_per_mille ?? $item->rate ?? 0),
                'premium' => (float) ($item->premium ?? 0),
            ])->values()->all(),
        ];
    }

    private function validateBusinessRules(array $data): array
    {
        $errors = [];

        $tanggalSelesai = Carbon::parse($data['tanggal_mulai'])
            ->copy()
            ->addMonthsNoOverflow((int) $data['periode_pertanggungan']);

        $usiaAkhir = Carbon::parse($data['tgl_lahir'])->diffInYears($tanggalSelesai);

        if ($usiaAkhir > 70) {
            $errors['tgl_lahir'] = 'Usia tertanggung pada akhir periode asuransi tidak boleh melebihi 70 tahun.';
        }

        if (($data['jenis_produk'] ?? null) === 'custom') {
            $a = (float) ($data['jaminan_a'] ?? 0);
            $b = (float) ($data['jaminan_b'] ?? 0);
            $c = (float) ($data['jaminan_c'] ?? 0);
            $rawatInap = (float) ($data['rawat_inap'] ?? 0);
            $evakuasi = (float) ($data['evakuasi'] ?? 0);

            if ($a > 1000000000) {
                $errors['jaminan_a'] = 'Limit Jaminan A maksimal Rp 1.000.000.000.';
            }
            if ($b > $a) {
                $errors['jaminan_b'] = 'Limit Jaminan B maksimal 100% dari Jaminan A.';
            }
            if ($c > ($a * 0.20)) {
                $errors['jaminan_c'] = 'Limit Jaminan C maksimal 20% dari Jaminan A.';
            }
            if ($rawatInap > ($c * 0.50)) {
                $errors['rawat_inap'] = 'Limit Santunan Rawat Inap maksimal 50% dari Jaminan C.';
            }

            $evakuasiLimit = min($a * 0.20, 50000000);
            if ($evakuasi > $evakuasiLimit) {
                $errors['evakuasi'] = 'Limit Santunan Biaya Evakuasi maksimal 20% dari Jaminan A dan tidak lebih dari Rp 50.000.000.';
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        return $data;
    }

    private function normalizeCustomInput(array $data, Request $request, ?JpAspriQuotation $existing = null): array
    {
        if (($data['jenis_produk'] ?? null) !== 'custom') {
            $data['selected_benefits'] = [];
            return $data;
        }

        $map = [
            'A' => 'jaminan_a',
            'B' => 'jaminan_b',
            'C' => 'jaminan_c',
            'D' => 'rawat_inap',
            'E' => 'evakuasi',
        ];

        $selectedBenefits = $request->has('selected_benefits')
            ? $request->input('selected_benefits', [])
            : ($existing?->selected_benefits ?? []);

        if (is_string($selectedBenefits)) {
            $selectedBenefits = json_decode($selectedBenefits, true) ?: [];
        }

        $selectedBenefits = is_array($selectedBenefits) ? array_values(array_unique($selectedBenefits)) : [];
        $data['selected_benefits'] = $selectedBenefits;

        foreach ($map as $code => $field) {
            if (in_array($code, $selectedBenefits, true)) {
                $value = $request->input($field);
                $data[$field] = ($value === '' || $value === null) ? ($existing?->{$field}) : $value;
            }
        }

        return $data;
    }

    private function applyPackageFallback(array $data, Request $request): array
    {
        $preview = session('quotation_preview');
        $header = $preview['header'] ?? [];

        $data['paket_group'] = filled($data['paket_group'] ?? null)
            ? $data['paket_group']
            : (
                $request->input('saved_paket_group')
                ?: $request->input('paket_group')
                ?: ($header['paket_group'] ?? null)
            );

        $data['paket_key'] = filled($data['paket_key'] ?? null)
            ? $data['paket_key']
            : (
                $request->input('saved_paket_key')
                ?: $request->input('paket_key')
                ?: ($header['paket_key'] ?? null)
            );

        if ($data['jenis_produk'] === 'paket') {
            if (blank($data['paket_group']) || blank($data['paket_key'])) {
                throw ValidationException::withMessages([
                    'paket_key' => 'Paket harus dipilih untuk jenis produk paket.',
                ]);
            }
        } else {
            $data['paket_group'] = null;
            $data['paket_key'] = null;
        }

        return $data;
    }

    private function validateData(Request $request): array
    {
        $validated = $request->validate([
            'nama_tertanggung' => ['required', 'string', 'max:255'],
            'no_ktp' => ['nullable', 'string', 'max:30'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tgl_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'alamat' => ['nullable', 'string'],
            'kelas_risiko' => ['required', Rule::in(['I', 'II', 'III', 'IV'])],
            'jabatan_posisi' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'periode_pertanggungan' => ['required', Rule::in([1, 2, 3, 4, 6, 9, 12])],
            'jenis_produk' => ['required', Rule::in(['paket', 'custom'])],
            'paket_group' => ['nullable', Rule::in(['exclusive_plus', 'executive_plus'])],
            'paket_key' => ['nullable', 'string', 'max:50'],
            'selected_benefits' => ['nullable', 'array'],
            'selected_benefits.*' => ['nullable', Rule::in(['A', 'B', 'C', 'D', 'E'])],
            'jaminan_a' => ['nullable', 'numeric', 'min:0'],
            'jaminan_b' => ['nullable', 'numeric', 'min:0'],
            'jaminan_c' => ['nullable', 'numeric', 'min:0'],
            'rawat_inap' => ['nullable', 'numeric', 'min:0'],
            'evakuasi' => ['nullable', 'numeric', 'min:0'],
            'saved_paket_group' => ['nullable', 'string', 'max:50'],
            'saved_paket_key' => ['nullable', 'string', 'max:50'],
        ]);

        $validated['selected_benefits'] = $request->input('selected_benefits', []);

        return $validated;
    }

    private function calculateAge(string $tglLahir): int
    {
        return Carbon::parse($tglLahir)->age;
    }

    private function calculateEndDate(string $tanggalMulai, int $periode): string
    {
        return Carbon::parse($tanggalMulai)->copy()->addMonthsNoOverflow($periode)->toDateString();
    }

    private function generateQuotationNo(): string
    {
        return 'JPA-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
    }

    public function exportPdf(Request $request)
    {
        $query = JpAspriQuotation::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('quotation_no', 'like', "%{$search}%")
                ->orWhere('nama_tertanggung', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('no_hp', 'like', "%{$search}%")
                ->orWhere('paket_nama', 'like', "%{$search}%")
                ->orWhere('jenis_produk', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('saved_at', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('saved_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('jenis_produk')) { 
            $query->where('jenis_produk', $request->jenis_produk);
        }

        $quotations = $query->latest()->get();

        $pdf = Pdf::loadView('jp-aspriplus.kelola-aspriplus.pdf', compact('quotations'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-jp-aspriplus-' . now()->format('Ymd_His') . '.pdf');
    }

    public function downloadPdf(JpAspriQuotation $jpAspriplusQuotation)
    {
        $pdf = Pdf::loadView('jp-aspriplus.kelola-aspriplus.pdf-single', compact('jpAspriplusQuotation'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('jp-aspriplus-' . ($jpAspriplusQuotation->quotation_no ?? $jpAspriplusQuotation->id) . '.pdf');

    }
}