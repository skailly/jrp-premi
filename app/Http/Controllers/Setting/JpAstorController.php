<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Models\JpAstorQuotation;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class JpAstorController extends Controller
{
    public function create()
    {
        $q = Session::get('quotation_preview') ?: [];
        $q = is_array($q) ? $q : [];

        return view('jp-astor.perhitungan', compact('q'));
    }

    public function calculate(Request $request)
    {
        $data = $this->validateData($request);
        $data = array_merge($data, $this->normalizeRequestData($request));
        $quotation = $this->calculateQuotation($data);

        return back()
            ->withInput()
            ->with('calc_success', 'Perhitungan berhasil dilakukan.')
            ->with('quotation_preview', array_merge($quotation, [
                'calculated_at' => now(),
                'rate_input_used' => $quotation['rate_akhir'] ?? $data['rate_input'] ?? null,
            ]));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data = array_merge($data, $this->normalizeRequestData($request));
        $quotation = $this->calculateQuotation($data);

        $payload = $this->normalizeQuotationForStorage(array_merge($data, $quotation, [
            'user_id' => Auth::id(),
            'quotation_no' => $this->generateQuotationNo(),
            'calculated_at' => now(),
            'saved_at' => now(),
        ]));

        JpAstorQuotation::create($payload);

        return redirect()
            ->route('jp-astor.perhitungan')
            ->with('store_success', 'Data perhitungan berhasil disimpan.');
    }

    public function index(Request $request)
    {
        $quotations = JpAstorQuotation::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('quotation_no', 'like', "%{$search}%")
                        ->orWhere('nama_tertanggung', 'like', "%{$search}%")
                        ->orWhere('jenis_kendaraan', 'like', "%{$search}%")
                        ->orWhere('merek_tipe', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_polisi', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('tanggal_awal'), function ($query) use ($request) {
                $query->whereDate('saved_at', '>=', $request->tanggal_awal);
            })
            ->when($request->filled('tanggal_akhir'), function ($query) use ($request) {
                $query->whereDate('saved_at', '<=', $request->tanggal_akhir);
            })
            ->when($request->filled('jenis_pertanggungan'), function ($query) use ($request) {
                $query->where('jenis_pertanggungan', $request->jenis_pertanggungan);
            })
            ->when($request->filled('wilayah'), function ($query) use ($request) {
                $query->where('wilayah', $request->wilayah);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('jp-astor.kelola-premi.index', compact('quotations'));
    }

    public function show(JpAstorQuotation $jpAstorQuotation)
    {
        return view('jp-astor.kelola-premi.show', [
            'jpAstorQuotation' => $jpAstorQuotation,
            'q' => $jpAstorQuotation->toArray(),
        ]);
    }

    public function edit(JpAstorQuotation $jpAstorQuotation)
    {
        $preview = session('quotation_preview');

        if (!is_array($preview) || empty($preview)) {
            $preview = $this->buildPreviewFromModel($jpAstorQuotation);
        }

        return view('jp-astor.kelola-premi.edit', compact('jpAstorQuotation', 'preview'));
    }

    public function update(Request $request, JpAstorQuotation $jpAstorQuotation)
    {
        $action = $request->input('action', 'save');

        if ($action === 'recalculate') {
            $data = array_replace_recursive($jpAstorQuotation->toArray(), $request->all(), $this->normalizeRequestData($request));
            $quotation = $this->calculateQuotation($data);

            $preview = array_merge($quotation, [
                'quotation_no' => $jpAstorQuotation->quotation_no,
                'user_id' => $jpAstorQuotation->user_id,
                'jenis_pertanggungan' => $data['jenis_pertanggungan'] ?? $jpAstorQuotation->jenis_pertanggungan,
                'wilayah' => $data['wilayah'] ?? $jpAstorQuotation->wilayah,
                'uang_pertanggungan' => (float) ($data['uang_pertanggungan'] ?? $jpAstorQuotation->uang_pertanggungan ?? 0),
                'perlengkapan_tambahan' => (string) ($data['perlengkapan_tambahan'] ?? $jpAstorQuotation->perlengkapan_tambahan ?? ''),
                'harga_perlengkapan_tambahan' => (float) ($data['harga_perlengkapan_tambahan'] ?? $jpAstorQuotation->harga_perlengkapan_tambahan ?? 0),
                'total_uang_pertanggungan' => (float) ($quotation['total_uang_pertanggungan'] ?? 0),
                'perluasan' => $data['perluasan'] ?? $jpAstorQuotation->perluasan ?? [],
                'rate_input_used' => $quotation['rate_akhir'] ?? null,
                'calculated_at' => now(),
            ]);

            return back()
                ->withInput()
                ->with('calc_success', 'Perhitungan berhasil diperbarui.')
                ->with('quotation_preview', $preview);
        }

        $validated = $request->validate([
            'nama_tertanggung' => ['nullable', 'string', 'max:255'],
            'nama_stnk' => ['nullable', 'string', 'max:255'],
            'alamat_tertanggung' => ['nullable', 'string'],
            'alamat_stnk' => ['nullable', 'string'],
            'no_ktp' => ['nullable', 'string', 'max:16'],
            'no_sim' => ['nullable', 'string', 'max:14'],
            'no_hp' => ['nullable', 'string', 'max:13'],
            'email' => ['nullable', 'email', 'max:255'],

            'jenis_kendaraan' => ['nullable', 'string', 'max:255'],
            'merek_tipe' => ['nullable', 'string', 'max:255'],
            'no_polisi' => ['nullable', 'string', 'max:20'],
            'tahun_pembuatan' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'no_rangka' => ['nullable', 'string', 'max:100'],
            'no_mesin' => ['nullable', 'string', 'max:100'],
            'jumlah_tempat_duduk' => ['nullable', 'integer', 'min:0'],
            'daya_angkut' => ['nullable', 'numeric', 'min:0'],

            'jenis_pertanggungan' => ['nullable', 'in:comprehensive,tlo'],
            'wilayah' => ['nullable', 'in:1,2,3'],
            'uang_pertanggungan' => ['nullable', 'numeric', 'min:0'],
            'periode_pertanggungan' => ['nullable', 'in:1,2,3,4,6,9,12'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],

            'mou' => ['nullable', 'boolean'],
            'pakai_rate_rekomendasi' => ['nullable', 'boolean'],
            'pakai_rate_tengah' => ['nullable', 'boolean'],
            'pakai_rate_atas' => ['nullable', 'boolean'],

            'usia_kendaraan' => ['nullable', 'integer', 'min:0'],
            'usia_pengemudi' => ['nullable', 'integer', 'min:17', 'max:120'],
            'penggunaan_kendaraan' => ['nullable', 'in:Pribadi/Dinas,Komersial/Disewakan,Angkutan Umum'],
            'kondisi_kendaraan' => ['nullable', 'in:Laik Jalan,Tidak Laik Jalan,Dalam Perbaikan'],

            'rate_input' => ['nullable', 'numeric', 'min:0'],
            'diskon_persen' => ['nullable', 'numeric', 'min:0', 'max:25'],
            'riwayat_klaim' => ['nullable', 'in:tidak,ada'],
            'biaya_riwayat_klaim' => ['nullable', 'numeric', 'min:0'],
            'biaya_polis' => ['nullable', 'numeric', 'min:0'],
            'perlengkapan_tambahan' => ['nullable', 'string', 'max:255'],
            'harga_perlengkapan_tambahan' => ['nullable', 'numeric', 'min:0'],

            'perluasan' => ['nullable', 'array'],
            'perluasan.*.aktif' => ['nullable', 'boolean'],
            'perluasan.*.jenis' => ['nullable', 'string'],
            'perluasan.*.uang_pertanggungan' => ['nullable', 'numeric', 'min:0'],
        ]);

        $existing = $jpAstorQuotation->toArray();
        $data = array_merge($existing, $validated, $this->normalizeRequestData($request));

        if ($request->has('perluasan')) {
            $data['perluasan'] = $validated['perluasan'] ?? [];
        }

        $quotation = $this->calculateQuotation($data);

        $payload = $this->normalizeQuotationForStorage(array_merge($data, $quotation, [
            'quotation_no' => $jpAstorQuotation->quotation_no,
            'user_id' => $jpAstorQuotation->user_id,
            'saved_at' => now(),
        ]));

        $jpAstorQuotation->fill($payload)->save();

        return redirect()
            ->route('jp-astor.kelola-premi.show', $jpAstorQuotation)
            ->with('store_success', 'Data berhasil diperbarui.');
    }

    public function destroy(JpAstorQuotation $jpAstorQuotation)
    {
        $jpAstorQuotation->delete();

        return redirect()
            ->route('jp-astor.kelola-premi.index')
            ->with('store_success', 'Data berhasil dihapus.');
    }

    private function buildPreviewFromModel(JpAstorQuotation $jpAstorQuotation): array
    {
        $perluasan = is_array($jpAstorQuotation->perluasan)
            ? $jpAstorQuotation->perluasan
            : [];

        return [
            'premi_pokok' => $jpAstorQuotation->premi_pokok ?? 0,
            'premi_perluasan' => $jpAstorQuotation->premi_perluasan ?? 0,
            'loading' => $jpAstorQuotation->loading ?? 0,
            'diskon' => $jpAstorQuotation->diskon ?? 0,
            'biaya_riwayat_klaim' => $jpAstorQuotation->biaya_riwayat_klaim ?? 0,
            'biaya_polis' => $jpAstorQuotation->biaya_polis ?? 0,
            'biaya_materai' => $jpAstorQuotation->biaya_materai ?? 0,
            'premi_akhir' => $jpAstorQuotation->premi_akhir ?? 0,
            'rate_dasar' => $jpAstorQuotation->rate_dasar ?? 0,
            'rate_tengah' => $jpAstorQuotation->rate_tengah ?? 0,
            'rate_rekomendasi_bawah' => $jpAstorQuotation->rate_rekomendasi_bawah ?? 0,
            'rate_rekomendasi_atas' => $jpAstorQuotation->rate_rekomendasi_atas ?? 0,
            'faktor_risiko_persen' => $jpAstorQuotation->faktor_risiko_persen ?? 0,
            'rate_akhir' => $jpAstorQuotation->rate_akhir ?? 0,
            'rate_input_used' => $jpAstorQuotation->rate_akhir ?? 0,
            'jenis_pertanggungan' => $jpAstorQuotation->jenis_pertanggungan,
            'wilayah' => $jpAstorQuotation->wilayah,
            'uang_pertanggungan' => $jpAstorQuotation->uang_pertanggungan ?? 0,
            'perlengkapan_tambahan' => $jpAstorQuotation->perlengkapan_tambahan ?? '',
            'harga_perlengkapan_tambahan' => $jpAstorQuotation->harga_perlengkapan_tambahan ?? 0,
            'total_uang_pertanggungan' => $jpAstorQuotation->total_uang_pertanggungan ?? 0,
            'perluasan' => $perluasan,
            'perluasan_jaminan' => is_array($jpAstorQuotation->perluasan_jaminan) ? $jpAstorQuotation->perluasan_jaminan : [],
            'perluasan_detail' => is_array($jpAstorQuotation->perluasan_detail) ? $jpAstorQuotation->perluasan_detail : [],
            'calculated_at' => $jpAstorQuotation->calculated_at,
        ];
    }

    private function validateData(Request $request): array
    {
        $validated = $request->validate([
            'nama_tertanggung' => ['required', 'string', 'max:255'],
            'nama_stnk' => ['nullable', 'string', 'max:255'],
            'alamat_tertanggung' => ['nullable', 'string'],
            'alamat_stnk' => ['nullable', 'string'],
            'no_ktp' => ['nullable', 'string', 'max:16'],
            'no_sim' => ['nullable', 'string', 'max:14'],
            'no_hp' => ['nullable', 'string', 'max:13'],
            'email' => ['nullable', 'email', 'max:255'],

            'jenis_kendaraan' => ['required', 'string', 'max:255'],
            'merek_tipe' => ['nullable', 'string', 'max:255'],
            'no_polisi' => ['nullable', 'string', 'max:20'],
            'tahun_pembuatan' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'no_rangka' => ['nullable', 'string', 'max:100'],
            'no_mesin' => ['nullable', 'string', 'max:100'],
            'jumlah_tempat_duduk' => ['nullable', 'integer', 'min:1'],
            'daya_angkut' => ['nullable', 'numeric', 'min:0'],

            'jenis_pertanggungan' => ['required', 'in:comprehensive,tlo'],
            'wilayah' => ['required', 'in:1,2,3'],
            'uang_pertanggungan' => ['required', 'numeric', 'min:0'],
            'periode_pertanggungan' => ['required', 'in:1,2,3,4,6,9,12'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],

            'mou' => ['nullable', 'boolean'],
            'pakai_rate_rekomendasi' => ['nullable', 'boolean'],
            'pakai_rate_tengah' => ['nullable', 'boolean'],
            'pakai_rate_atas' => ['nullable', 'boolean'],

            'usia_kendaraan' => ['nullable', 'integer', 'min:0'],
            'usia_pengemudi' => ['nullable', 'integer', 'min:17', 'max:120'],
            'penggunaan_kendaraan' => ['nullable', 'in:Pribadi/Dinas,Komersial/Disewakan,Angkutan Umum'],
            'kondisi_kendaraan' => ['nullable', 'in:Laik Jalan,Tidak Laik Jalan,Dalam Perbaikan'],

            'rate_input' => ['nullable', 'numeric', 'min:0', 'max:1'],
            'diskon_persen' => ['nullable', 'numeric', 'min:0', 'max:25'],
            'riwayat_klaim' => ['nullable', 'in:tidak,ada'],
            'biaya_riwayat_klaim' => ['nullable', 'numeric', 'min:0'],
            'biaya_polis' => ['nullable', 'numeric', 'min:0'],
            'perlengkapan_tambahan' => ['nullable', 'string', 'max:255'],
            'harga_perlengkapan_tambahan' => ['nullable', 'numeric', 'min:0'],

            'perluasan' => ['nullable', 'array'],
            'perluasan.*.aktif' => ['nullable', 'boolean'],
            'perluasan.*.jenis' => ['nullable', 'string'],
            'perluasan.*.uang_pertanggungan' => ['nullable', 'numeric', 'min:0', 'max:25000000'],
        ]);

        $validated['mou'] = $request->boolean('mou');
        $validated['pakai_rate_rekomendasi'] = $request->boolean('pakai_rate_rekomendasi');
        $validated['pakai_rate_tengah'] = $request->boolean('pakai_rate_tengah');
        $validated['pakai_rate_atas'] = $request->boolean('pakai_rate_atas');

        $validated['riwayat_klaim'] = $request->input('riwayat_klaim', 'tidak') ?: 'tidak';
        $validated['biaya_riwayat_klaim'] = (float) $request->input('biaya_riwayat_klaim', 0);
        $validated['biaya_polis'] = (float) $request->input('biaya_polis', 50000);
        $validated['diskon_persen'] = (float) $request->input('diskon_persen', 0);
        $validated['harga_perlengkapan_tambahan'] = (float) $request->input('harga_perlengkapan_tambahan', 0);
        $validated['uang_pertanggungan'] = (float) $request->input('uang_pertanggungan', 0);
        $validated['perluasan'] = $request->input('perluasan', []);

        if (isset($validated['rate_input']) && $validated['rate_input'] > 1) {
            $validated['rate_input'] = $validated['rate_input'] / 100;
        }

        if (
            ! $validated['mou'] &&
            ! $validated['pakai_rate_atas'] &&
            ! $validated['pakai_rate_rekomendasi'] &&
            ! $validated['pakai_rate_tengah'] &&
            blank($validated['rate_input'] ?? null)
        ) {
            throw ValidationException::withMessages([
                'rate_input' => 'Pilih salah satu rate otomatis atau isi rate manual.',
            ]);
        }

        if (!empty($validated['tahun_pembuatan'])) {
            $validated['usia_kendaraan'] = now()->year - (int) $validated['tahun_pembuatan'];
        }

        if (!empty($validated['tanggal_mulai']) && !empty($validated['periode_pertanggungan'])) {
            $validated['tanggal_selesai'] = Carbon::parse($validated['tanggal_mulai'])
                ->addMonths((int) $validated['periode_pertanggungan'])
                ->toDateString();
        }

        return $validated;
    }

    private function normalizeRequestData(Request $request): array
    {
        $data = $request->all();

        $data['mou'] = $request->boolean('mou');
        $data['pakai_rate_rekomendasi'] = $request->boolean('pakai_rate_rekomendasi');
        $data['pakai_rate_tengah'] = $request->boolean('pakai_rate_tengah');
        $data['pakai_rate_atas'] = $request->boolean('pakai_rate_atas');

        $data['riwayat_klaim'] = $request->input('riwayat_klaim', 'tidak') ?: 'tidak';
        $data['biaya_riwayat_klaim'] = (float) $request->input('biaya_riwayat_klaim', 0);
        $data['biaya_polis'] = (float) $request->input('biaya_polis', 50000);
        $data['diskon_persen'] = (float) $request->input('diskon_persen', 0);
        $data['harga_perlengkapan_tambahan'] = (float) $request->input('harga_perlengkapan_tambahan', 0);
        $data['uang_pertanggungan'] = (float) $request->input('uang_pertanggungan', 0);
        $data['perluasan'] = $request->input('perluasan', []);

        if (isset($data['rate_input']) && $data['rate_input'] > 1) {
            $data['rate_input'] = $data['rate_input'] / 100;
        }

        if (!empty($data['tahun_pembuatan'])) {
            $data['usia_kendaraan'] = now()->year - (int) $data['tahun_pembuatan'];
        }

        if (!empty($data['tanggal_mulai']) && !empty($data['periode_pertanggungan'])) {
            $data['tanggal_selesai'] = Carbon::parse($data['tanggal_mulai'])
                ->addMonths((int) $data['periode_pertanggungan'])
                ->toDateString();
        }

        return $data;
    }

    private function normalizeQuotationForStorage(array $data): array
    {
        $defaults = [
            'nama_stnk' => '',
            'alamat_tertanggung' => '',
            'alamat_stnk' => '',
            'no_ktp' => '',
            'no_sim' => '',
            'no_hp' => '',
            'email' => '',
            'merek_tipe' => '',
            'no_polisi' => '',
            'no_rangka' => '',
            'no_mesin' => '',
            'jumlah_tempat_duduk' => 0,
            'daya_angkut' => 0,
            'tahun_pembuatan' => null,
            'usia_kendaraan' => 0,
            'usia_pengemudi' => 0,
            'penggunaan_kendaraan' => '',
            'kondisi_kendaraan' => '',
            'rate_input' => 0,
            'diskon_persen' => 0,
            'riwayat_klaim' => 'tidak',
            'biaya_riwayat_klaim' => 0,
            'biaya_polis' => 0,
            'perlengkapan_tambahan' => '',
            'harga_perlengkapan_tambahan' => 0,
            'mou' => 0,
            'pakai_rate_rekomendasi' => 0,
            'pakai_rate_tengah' => 0,
            'pakai_rate_atas' => 0,
            'rate_rekomendasi_bawah' => 0,
            'rate_rekomendasi_atas' => 0,
            'rate_tengah' => 0,
            'rate_dasar' => 0,
            'faktor_risiko_persen' => 0,
            'rate_akhir' => 0,
            'premi_pokok' => 0,
            'premi_perluasan' => 0,
            'loading' => 0,
            'diskon' => 0,
            'biaya_materai' => 0,
            'premi_akhir' => 0,
            'total_uang_pertanggungan' => 0,
            'periode_factor' => 0,
            'periode_pertanggungan' => 0,
            'uang_pertanggungan' => 0,
            'perluasan_jaminan' => [],
            'perluasan_detail' => [],
            'perluasan' => [],
        ];

        $data = array_merge($defaults, $data);

        $numericKeys = [
            'jumlah_tempat_duduk',
            'daya_angkut',
            'tahun_pembuatan',
            'usia_kendaraan',
            'usia_pengemudi',
            'uang_pertanggungan',
            'periode_pertanggungan',
            'rate_input',
            'diskon_persen',
            'biaya_riwayat_klaim',
            'biaya_polis',
            'harga_perlengkapan_tambahan',
            'rate_rekomendasi_bawah',
            'rate_rekomendasi_atas',
            'rate_tengah',
            'rate_dasar',
            'faktor_risiko_persen',
            'rate_akhir',
            'premi_pokok',
            'premi_perluasan',
            'loading',
            'diskon',
            'biaya_materai',
            'premi_akhir',
            'total_uang_pertanggungan',
            'periode_factor',
        ];

        foreach ($numericKeys as $key) {
            $data[$key] = isset($data[$key]) && $data[$key] !== '' ? $data[$key] : 0;
        }

        $data['mou'] = (int) (bool) ($data['mou'] ?? false);
        $data['pakai_rate_rekomendasi'] = (int) (bool) ($data['pakai_rate_rekomendasi'] ?? false);
        $data['pakai_rate_tengah'] = (int) (bool) ($data['pakai_rate_tengah'] ?? false);
        $data['pakai_rate_atas'] = (int) (bool) ($data['pakai_rate_atas'] ?? false);

        $data['nama_stnk'] = trim((string) ($data['nama_stnk'] ?? ''));
        $data['alamat_tertanggung'] = trim((string) ($data['alamat_tertanggung'] ?? ''));
        $data['alamat_stnk'] = trim((string) ($data['alamat_stnk'] ?? ''));
        $data['no_ktp'] = trim((string) ($data['no_ktp'] ?? ''));
        $data['no_sim'] = trim((string) ($data['no_sim'] ?? ''));
        $data['no_hp'] = trim((string) ($data['no_hp'] ?? ''));
        $data['email'] = trim((string) ($data['email'] ?? ''));
        $data['merek_tipe'] = trim((string) ($data['merek_tipe'] ?? ''));
        $data['no_polisi'] = trim((string) ($data['no_polisi'] ?? ''));
        $data['no_rangka'] = trim((string) ($data['no_rangka'] ?? ''));
        $data['no_mesin'] = trim((string) ($data['no_mesin'] ?? ''));
        $data['penggunaan_kendaraan'] = trim((string) ($data['penggunaan_kendaraan'] ?? ''));
        $data['kondisi_kendaraan'] = trim((string) ($data['kondisi_kendaraan'] ?? ''));
        $data['perlengkapan_tambahan'] = trim((string) ($data['perlengkapan_tambahan'] ?? ''));
        $data['riwayat_klaim'] = $data['riwayat_klaim'] ?: 'tidak';

        $data['perluasan_jaminan'] = is_array($data['perluasan_jaminan']) ? $data['perluasan_jaminan'] : [];
        $data['perluasan_detail'] = is_array($data['perluasan_detail']) ? $data['perluasan_detail'] : [];
        $data['perluasan'] = is_array($data['perluasan']) ? $data['perluasan'] : [];

        $data['perluasan'] = array_values(array_map(function ($item) {
            return [
                'aktif' => !empty($item['aktif']) ? 1 : 0,
                'jenis' => (string) ($item['jenis'] ?? ''),
                'uang_pertanggungan' => (float) ($item['uang_pertanggungan'] ?? 0),
            ];
        }, $data['perluasan']));

        $data['perluasan_jaminan'] = array_values(array_filter(array_map(function ($item) {
            return !empty($item['aktif']) ? (string) ($item['jenis'] ?? '') : null;
        }, $data['perluasan'])));

        if (!isset($data['perluasan_detail'])) {
            $data['perluasan_detail'] = [];
        }

        return $data;
    }

    private function calculateQuotation(array $data): array
    {
        $perluasan = $data['perluasan'] ?? [];
        $perluasan = is_array($perluasan) ? $perluasan : [];

        $jenis = $data['jenis_pertanggungan'] ?? null;
        $wilayah = isset($data['wilayah']) ? (int) $data['wilayah'] : null;
        $up = isset($data['uang_pertanggungan']) ? (float) $data['uang_pertanggungan'] : 0;
        $upTambahan = isset($data['harga_perlengkapan_tambahan']) ? (float) $data['harga_perlengkapan_tambahan'] : 0;
        $totalUp = $up + $upTambahan;

        $jenisKendaraan = strtolower(trim($data['jenis_kendaraan'] ?? ''));
        $usiaPengemudi = $data['usia_pengemudi'] ?? null;
        $usiaKendaraan = $data['usia_kendaraan'] ?? null;
        $diskonPersen = isset($data['diskon_persen']) ? (float) $data['diskon_persen'] : 0;
        $riwayatKlaim = $data['riwayat_klaim'] ?? 'tidak';
        $penggunaan = $data['penggunaan_kendaraan'] ?? null;
        $kondisi = $data['kondisi_kendaraan'] ?? null;
        $mou = (bool) ($data['mou'] ?? false);
        $pakaiRateRekomendasi = (bool) ($data['pakai_rate_rekomendasi'] ?? false);
        $pakaiRateTengah = (bool) ($data['pakai_rate_tengah'] ?? false);
        $pakaiRateAtas = (bool) ($data['pakai_rate_atas'] ?? false);
        $biayaPolis = isset($data['biaya_polis']) ? (float) $data['biaya_polis'] : 50000;
        $biayaRiwayatKlaimInput = isset($data['biaya_riwayat_klaim']) ? (float) $data['biaya_riwayat_klaim'] : 0;
        $periode = isset($data['periode_pertanggungan']) ? (int) $data['periode_pertanggungan'] : 0;

        $rateRange = $this->getRateRange($jenis, $wilayah, $totalUp, $jenisKendaraan);
        $rateTengah = round(($rateRange['bawah'] + $rateRange['atas']) / 2, 6);

        $faktorRisikoPersen = 0;
        $rateRekomendasi = 0;

        if ($usiaPengemudi !== null && $penggunaan && $kondisi && ! $mou) {
            $faktorRisikoPersen = (float) $this->getFaktorRisiko((int) $usiaPengemudi, $penggunaan, $kondisi);
            $rateRekomendasi = round($rateRange['bawah'] * (1 + ($faktorRisikoPersen / 100)), 6);
        }

        $rateManual = isset($data['rate_input']) && $data['rate_input'] !== '' ? (float) $data['rate_input'] : null;

        if ($mou) {
            $rateDipakai = $rateRange['bawah'];
        } elseif ($pakaiRateAtas) {
            $rateDipakai = $rateRange['atas'];
        } elseif ($pakaiRateRekomendasi && $rateRekomendasi > 0) {
            $rateDipakai = $rateRekomendasi;
        } elseif ($pakaiRateTengah) {
            $rateDipakai = $rateTengah;
        } elseif ($rateManual !== null && $rateManual > 0) {
            $rateDipakai = $rateManual;
        } else {
            $rateDipakai = $rateRange['bawah'];
        }

        $periodeFactor = $periode ? $this->getPeriodeFactor($periode) : 1.0;

        $premiPokok = round($totalUp * $rateDipakai * $periodeFactor, 0);
        $premiPerluasan = round($this->getPremiPerluasan($perluasan, $wilayah ?? 0), 0);

        $loading = $jenis === 'comprehensive'
            ? round($this->getLoading((int) ($usiaKendaraan ?? 0), $premiPokok, $jenis), 0)
            : 0;

        $diskon = round($this->getDiskon($diskonPersen, $premiPokok), 0);
        $biayaRiwayatKlaim = round($this->getBiayaRiwayatKlaim($riwayatKlaim, $jenisKendaraan, $biayaRiwayatKlaimInput), 0);
        $biayaMaterai = ($premiPokok + $premiPerluasan + $loading - $diskon + $biayaRiwayatKlaim + $biayaPolis) > 5000000 ? 20000 : 10000;

        $premiAkhir = round(
            $premiPokok + $premiPerluasan + $loading - $diskon + $biayaRiwayatKlaim + $biayaMaterai + $biayaPolis,
            0
        );

        return [
            'mou' => $mou,
            'pakai_rate_rekomendasi' => $pakaiRateRekomendasi,
            'pakai_rate_tengah' => $pakaiRateTengah,
            'pakai_rate_atas' => $pakaiRateAtas,
            'rate_rekomendasi_bawah' => $rateRange['bawah'] ?? 0,
            'rate_rekomendasi_atas' => $rateRange['atas'] ?? 0,
            'rate_tengah' => $rateTengah,
            'rate_dasar' => $rateRange['bawah'] ?? 0,
            'faktor_risiko_persen' => $faktorRisikoPersen,
            'rate_input' => $rateManual ?? 0,
            'rate_akhir' => $rateDipakai,
            'periode_pertanggungan' => $periode,
            'periode_factor' => $periodeFactor,
            'premi_pokok' => $premiPokok,
            'premi_perluasan' => $premiPerluasan,
            'loading' => $loading,
            'diskon' => $diskon,
            'biaya_riwayat_klaim' => $biayaRiwayatKlaim,
            'biaya_materai' => $biayaMaterai,
            'biaya_polis' => $biayaPolis,
            'premi_akhir' => $premiAkhir,
            'total_uang_pertanggungan' => $totalUp,
            'uang_pertanggungan' => $up,
            'perlengkapan_tambahan' => $data['perlengkapan_tambahan'] ?? '',
            'harga_perlengkapan_tambahan' => $upTambahan,
            'perluasan' => $perluasan,
            'perluasan_jaminan' => $this->buildPerluasanJaminan($perluasan),
            'perluasan_detail' => $this->buildPerluasanDetail($perluasan, $wilayah ?? 0),
            'jenis_pertanggungan' => $jenis,
        ];
    }

    private function getPeriodeFactor(int $periode): float
    {
        return match ($periode) {
            1 => 0.20,
            2 => 0.30,
            3 => 0.40,
            4 => 0.50,
            6 => 0.60,
            9 => 0.80,
            12 => 1.00,
            default => 1.00,
        };
    }

    private function getRateRange(string $jenis, int $wilayah, float $up, string $jenisKendaraan): array
    {
        $isMinibus = Str::contains($jenisKendaraan, ['minibus']);
        $isRoda2 = Str::contains($jenisKendaraan, ['motor', 'roda 2', 'sepeda motor']);
        $isBus = Str::contains($jenisKendaraan, ['bus']) && ! $isMinibus;
        $isTruckPickup = Str::contains($jenisKendaraan, ['truck', 'truk', 'pickup', 'pick-up']);

        if ($isRoda2) {
            return $jenis === 'comprehensive'
                ? ['bawah' => 0.0318, 'atas' => 0.0350]
                : ['bawah' => 0.0176, 'atas' => 0.0211];
        }

        if ($isBus) {
            return $jenis === 'comprehensive'
                ? [1 => ['bawah' => 0.0104, 'atas' => 0.0114], 2 => ['bawah' => 0.0104, 'atas' => 0.0114], 3 => ['bawah' => 0.0088, 'atas' => 0.0097]][$wilayah] ?? ['bawah' => 0.0104, 'atas' => 0.0114]
                : [1 => ['bawah' => 0.0023, 'atas' => 0.0029], 2 => ['bawah' => 0.0023, 'atas' => 0.0029], 3 => ['bawah' => 0.0018, 'atas' => 0.0022]][$wilayah] ?? ['bawah' => 0.0023, 'atas' => 0.0029];
        }

        if ($isTruckPickup) {
            return $jenis === 'comprehensive'
                ? [1 => ['bawah' => 0.0242, 'atas' => 0.0267], 2 => ['bawah' => 0.0239, 'atas' => 0.0263], 3 => ['bawah' => 0.0223, 'atas' => 0.0246]][$wilayah] ?? ['bawah' => 0.0242, 'atas' => 0.0267]
                : [1 => ['bawah' => 0.0088, 'atas' => 0.0107], 2 => ['bawah' => 0.0168, 'atas' => 0.0202], 3 => ['bawah' => 0.0081, 'atas' => 0.0098]][$wilayah] ?? ['bawah' => 0.0088, 'atas' => 0.0107];
        }

        $kategori = match (true) {
            $up <= 125000000 => 1,
            $up <= 200000000 => 2,
            $up <= 400000000 => 3,
            $up <= 800000000 => 4,
            default => 5,
        };

        $comp = [
            1 => [1 => ['bawah' => 0.0382, 'atas' => 0.0420], 2 => ['bawah' => 0.0326, 'atas' => 0.0359], 3 => ['bawah' => 0.0253, 'atas' => 0.0278]],
            2 => [1 => ['bawah' => 0.0267, 'atas' => 0.0294], 2 => ['bawah' => 0.0247, 'atas' => 0.0272], 3 => ['bawah' => 0.0269, 'atas' => 0.0296]],
            3 => [1 => ['bawah' => 0.0218, 'atas' => 0.0240], 2 => ['bawah' => 0.0208, 'atas' => 0.0229], 3 => ['bawah' => 0.0179, 'atas' => 0.0197]],
            4 => [1 => ['bawah' => 0.0120, 'atas' => 0.0132], 2 => ['bawah' => 0.0120, 'atas' => 0.0132], 3 => ['bawah' => 0.0114, 'atas' => 0.0125]],
            5 => [1 => ['bawah' => 0.0105, 'atas' => 0.0116], 2 => ['bawah' => 0.0105, 'atas' => 0.0116], 3 => ['bawah' => 0.0105, 'atas' => 0.0116]],
        ];

        $tlo = [
            1 => [1 => ['bawah' => 0.0047, 'atas' => 0.0056], 2 => ['bawah' => 0.0065, 'atas' => 0.0078], 3 => ['bawah' => 0.0051, 'atas' => 0.0056]],
            2 => [1 => ['bawah' => 0.0063, 'atas' => 0.0069], 2 => ['bawah' => 0.0044, 'atas' => 0.0053], 3 => ['bawah' => 0.0044, 'atas' => 0.0048]],
            3 => [1 => ['bawah' => 0.0041, 'atas' => 0.0046], 2 => ['bawah' => 0.0038, 'atas' => 0.0042], 3 => ['bawah' => 0.0029, 'atas' => 0.0035]],
            4 => [1 => ['bawah' => 0.0025, 'atas' => 0.0030], 2 => ['bawah' => 0.0025, 'atas' => 0.0030], 3 => ['bawah' => 0.0023, 'atas' => 0.0027]],
            5 => [1 => ['bawah' => 0.0020, 'atas' => 0.0024], 2 => ['bawah' => 0.0020, 'atas' => 0.0024], 3 => ['bawah' => 0.0020, 'atas' => 0.0024]],
        ];

        return $jenis === 'comprehensive'
            ? ($comp[$kategori][$wilayah] ?? ['bawah' => 0, 'atas' => 0])
            : ($tlo[$kategori][$wilayah] ?? ['bawah' => 0, 'atas' => 0]);
    }

    private function getFaktorRisiko(int $usiaPengemudi, ?string $penggunaan, ?string $kondisi): float
    {
        $f = 0;

        if ($usiaPengemudi >= 17 && $usiaPengemudi <= 30) {
            $f += 3;
        } elseif ($usiaPengemudi >= 31 && $usiaPengemudi <= 45) {
            $f += 1;
        } elseif ($usiaPengemudi >= 46) {
            $f += 2;
        }

        if ($penggunaan === 'Pribadi/Dinas') {
            $f += 1;
        } elseif ($penggunaan === 'Komersial/Disewakan') {
            $f += 2;
        } elseif ($penggunaan === 'Angkutan Umum') {
            $f += 3;
        }

        if ($kondisi === 'Tidak Laik Jalan') {
            $f += 2;
        } elseif ($kondisi === 'Dalam Perbaikan') {
            $f += 1;
        }

        return $f;
    }

    private function getPremiPerluasan(array $perluasan, int $wilayah): float
    {
        $total = 0.0;

        foreach ($perluasan as $item) {
            if (!is_array($item) || empty($item['aktif'])) {
                continue;
            }

            $jenis = (string) ($item['jenis'] ?? '');
            $upPerluasan = (float) ($item['uang_pertanggungan'] ?? 0);

            if ($upPerluasan <= 0 || $jenis === '') {
                continue;
            }

            $rate = match ($jenis) {
                'kecelakaan_diri_pengemudi' => 0.005,
                'kecelakaan_diri_penumpang' => 0.001,
                'tjh_terhadap_penumpang' => 0.01,
                'kerusuhan_huru_hara_terorisme_sabotase' => 0.0005,
                'gempa_bumi_tsunami_letusan_gunung_berapi' => match ($wilayah) {
                    1 => 0.0012,
                    2 => 0.0010,
                    3 => 0.00075,
                    default => 0.0,
                },
                'angin_topan_badai_hujan_es_banjir_tanah_longsor' => match ($wilayah) {
                    1 => 0.00075,
                    2 => 0.0010,
                    3 => 0.00075,
                    default => 0.0,
                },
                default => 0.0,
            };

            $total += $upPerluasan * $rate;
        }

        return round($total, 0);
    }

    private function buildPerluasanJaminan(array $perluasan): array
    {
        $result = [];

        foreach ($perluasan as $item) {
            if (!is_array($item) || empty($item['aktif'])) {
                continue;
            }

            $jenis = (string) ($item['jenis'] ?? '');
            if ($jenis !== '') {
                $result[] = $jenis;
            }
        }

        return array_values(array_unique($result));
    }

    private function buildPerluasanDetail(array $perluasan, int $wilayah): array
    {
        $labels = [
            'kecelakaan_diri_pengemudi' => 'Kecelakaan Diri Pengemudi',
            'kecelakaan_diri_penumpang' => 'Kecelakaan Diri Penumpang',
            'tjh_terhadap_penumpang' => 'TJH Terhadap Penumpang',
            'kerusuhan_huru_hara_terorisme_sabotase' => 'Kerusuhan, Huru Hara, Terorisme, dan Sabotase',
            'gempa_bumi_tsunami_letusan_gunung_berapi' => 'Gempa Bumi, Tsunami, Letusan Gunung Berapi',
            'angin_topan_badai_hujan_es_banjir_tanah_longsor' => 'Angin Topan, Badai, Hujan Es, Banjir, Tanah Longsor',
        ];

        $result = [];

        foreach ($perluasan as $item) {
            if (!is_array($item) || empty($item['aktif'])) {
                continue;
            }

            $jenis = (string) ($item['jenis'] ?? '');
            $upPerluasan = (float) ($item['uang_pertanggungan'] ?? 0);

            if ($jenis === '' || $upPerluasan <= 0) {
                continue;
            }

            $rate = match ($jenis) {
                'kecelakaan_diri_pengemudi' => 0.005,
                'kecelakaan_diri_penumpang' => 0.001,
                'tjh_terhadap_penumpang' => 0.01,
                'kerusuhan_huru_hara_terorisme_sabotase' => 0.0005,
                'gempa_bumi_tsunami_letusan_gunung_berapi' => match ($wilayah) {
                    1 => 0.0012,
                    2 => 0.0010,
                    3 => 0.00075,
                    default => 0.0,
                },
                'angin_topan_badai_hujan_es_banjir_tanah_longsor' => match ($wilayah) {
                    1 => 0.00075,
                    2 => 0.0010,
                    3 => 0.00075,
                    default => 0.0,
                },
                default => 0.0,
            };

            $result[] = [
                'jenis' => $jenis,
                'label' => $labels[$jenis] ?? $jenis,
                'uang_pertanggungan' => $upPerluasan,
                'rate' => $rate,
                'premi' => round($upPerluasan * $rate, 0),
            ];
        }

        return $result;
    }

    private function generateQuotationNo(): string
    {
        $prefix = 'JP-ASTOR-' . now()->format('Ymd');
        $last = JpAstorQuotation::where('quotation_no', 'like', $prefix . '%')->count() + 1;

        return $prefix . '-' . str_pad((string) $last, 4, '0', STR_PAD_LEFT);
    }

    private function getLoading(int $usiaKendaraan, float $premiPokok, string $jenis = 'comprehensive'): float
    {
        if ($jenis !== 'comprehensive') {
            return 0;
        }

        if ($usiaKendaraan <= 5) {
            return 0;
        }

        return $premiPokok * (($usiaKendaraan - 5) * 0.05);
    }

    private function getDiskon(float $diskonPersen, float $premiPokok): float
    {
        return $premiPokok * (min($diskonPersen, 25) / 100);
    }

    private function getBiayaRiwayatKlaim(string $riwayatKlaim, string $jenisKendaraan, float $inputBiaya = 0): float
    {
        if ($riwayatKlaim !== 'ada') {
            return 0;
        }

        if (Str::contains($jenisKendaraan, ['motor', 'roda 2', 'sepeda motor'])) {
            return 0;
        }

        return $inputBiaya;
    }

    public function exportPdf(Request $request)
    {
        $query = JpAstorQuotation::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('quotation_no', 'like', "%{$search}%")
                ->orWhere('nama_tertanggung', 'like', "%{$search}%")
                ->orWhere('jenis_kendaraan', 'like', "%{$search}%")
                ->orWhere('merek_tipe', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('no_polisi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('saved_at', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('saved_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('jenis_pertanggungan')) {
            $query->where('jenis_pertanggungan', $request->jenis_pertanggungan);
        }

        $quotations = $query->latest()->get();

        $pdf = Pdf::loadView('jp-astor.kelola-premi.pdf', compact('quotations'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-jp-astor-' . now()->format('Ymd_His') . '.pdf');
    }

    public function downloadPdf(JpAstorQuotation $jpAstorQuotation)
    {
        $pdf = Pdf::loadView('jp-astor.kelola-premi.pdf-single', compact('jpAstorQuotation'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('jp-astor-' . ($jpAstorQuotation->quotation_no ?? $jpAstorQuotation->id) . '.pdf');
    }
}