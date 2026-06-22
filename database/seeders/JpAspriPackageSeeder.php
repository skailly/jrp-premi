<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JpAspriQuotation;
use App\Models\JpAspriQuotationItem;

class JpAspriPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = config('jpaspri.packages', []);

        if (!is_array($packages) || empty($packages)) {
            $this->command?->warn('Config jpaspri.packages tidak ditemukan atau kosong.');
            return;
        }

        $defaultMaterai = (float) config('jpaspri.default_biaya_materai', 10000);
        $defaultPolis = (float) config('jpaspri.default_biaya_polis', 50000);

        foreach ($packages as $groupKey => $group) {
            if (!is_array($group) || !isset($group['items']) || !is_array($group['items'])) {
                continue;
            }

            foreach ($group['items'] as $itemKey => $item) {
                if (!is_array($item)) {
                    continue;
                }

                $quotation = JpAspriQuotation::updateOrCreate(
                    [
                        'quotation_no' => 'SEED-' . strtoupper($groupKey) . '-' . strtoupper($itemKey),
                    ],
                    [
                        'user_id' => null,
                        'nama_tertanggung' => $item['label'] ?? '-',
                        'tgl_lahir' => now()->subYears(30)->toDateString(),
                        'jenis_kelamin' => 'L',
                        'jenis_produk' => 'paket',
                        'segmen' => $group['segment'] ?? 'umum',
                        'kelas_risiko' => $groupKey === 'student_plus' ? 'student' : 'I',
                        'paket_kode' => $item['kode'] ?? null,
                        'paket_nama' => $item['label'] ?? null,
                        'periode_pertanggungan' => 12,
                        'jaminan_a' => (float) ($item['jaminan_a'] ?? 0),
                        'jaminan_b' => (float) ($item['jaminan_b'] ?? 0),
                        'jaminan_c' => (float) ($item['jaminan_c'] ?? 0),
                        'rawat_inap' => (float) ($item['rawat_inap'] ?? 0),
                        'evakuasi' => (float) ($item['evakuasi'] ?? 0),
                        'rate_a' => 0,
                        'rate_b' => 0,
                        'rate_c' => 0,
                        'rate_rawat_inap' => 0,
                        'rate_evakuasi' => 0,
                        'premi_pokok' => (float) ($item['premi_per_tahun'] ?? 0),
                        'premi_total_benefit' => (float) ($item['premi_per_tahun'] ?? 0),
                        'loading' => 0,
                        'diskon_persen' => 0,
                        'diskon' => 0,
                        'biaya_materai' => $defaultMaterai,
                        'biaya_polis' => $defaultPolis,
                        'premi_akhir' => (float) ($item['premi_per_tahun'] ?? 0) + $defaultMaterai + $defaultPolis,
                        'selected_benefits' => ['A', 'B', 'C', 'D', 'E'],
                        'calculation_meta' => [
                            'seed' => true,
                            'package_group' => $groupKey,
                            'package_key' => $itemKey,
                        ],
                        'calculated_at' => now(),
                        'saved_at' => now(),
                    ]
                );

                $quotation->items()->delete();

                foreach ([
                    ['A', 'Jaminan A', 'jaminan_a'],
                    ['B', 'Jaminan B', 'jaminan_b'],
                    ['C', 'Jaminan C', 'jaminan_c'],
                    ['D', 'Santunan Rawat Inap', 'rawat_inap'],
                    ['E', 'Santunan Biaya Evakuasi', 'evakuasi'],
                ] as [$code, $name, $field]) {
                    JpAspriQuotationItem::create([
                        'quotation_id' => $quotation->id,
                        'benefit_code' => $code,
                        'benefit_name' => $name,
                        'sum_insured' => (float) ($item[$field] ?? 0),
                        'rate_per_mille' => 0,
                        'premium' => 0,
                        'is_selected' => true,
                    ]);
                }
            }
        }
    }
}