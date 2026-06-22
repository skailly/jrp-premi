<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;

class JpAspriPremiumService
{
    public function calculate(array $data): array
    {
        if (($data['jenis_produk'] ?? 'paket') === 'paket') {
            return $this->calculatePackage($data);
        }

        return $this->calculateCustom($data);
    }

    private function calculatePackage(array $data): array
    {
        $packages = config('jpaspri.packages', []);
        $periodFactors = config('jpaspri.period_factors', []);

        $groupKey = $data['paket_group'] ?? null;
        $packageKey = $data['paket_key'] ?? null;
        $periode = (int) ($data['periode_pertanggungan'] ?? 12);

        if (!isset($periodFactors[$periode])) {
            throw ValidationException::withMessages([
                'periode_pertanggungan' => 'Periode pertanggungan tidak valid.',
            ]);
        }

        $group = $packages[$groupKey] ?? null;
        $package = $group['items'][$packageKey] ?? null;

        if (!$group || !$package) {
            throw ValidationException::withMessages([
                'paket_key' => 'Paket key tidak valid untuk group yang dipilih.',
            ]);
        }

        $limitErrors = $this->validatePackageLimits($package);
        if (!empty($limitErrors)) {
            throw ValidationException::withMessages($limitErrors);
        }

        $basePremi = (float) ($package['premi_per_tahun'] ?? 0);
        $factor = (float) $periodFactors[$periode];
        $premiPaket = $basePremi * $factor;
        $biayaMaterai = 10000;

        $items = [
            $this->buildItem('A', 'Jaminan A', (float) ($package['jaminan_a'] ?? 0)),
            $this->buildItem('B', 'Jaminan B', (float) ($package['jaminan_b'] ?? 0)),
            $this->buildItem('C', 'Jaminan C', (float) ($package['jaminan_c'] ?? 0)),
            $this->buildItem('D', 'Santunan Rawat Inap', (float) ($package['rawat_inap'] ?? 0)),
            $this->buildItem('E', 'Santunan Biaya Evakuasi', (float) ($package['evakuasi'] ?? 0)),
        ];

        return [
            'type' => 'paket',
            'header' => [
                'jenis_produk' => 'paket',
                'kelas_risiko' => $data['kelas_risiko'] ?? null,
                'paket_group' => $groupKey,
                'paket_key' => $packageKey,
                'paket_nama' => $package['label'] ?? null,
                'periode_pertanggungan' => $periode,
                'tanggal_mulai' => $data['tanggal_mulai'] ?? null,
                'tanggal_selesai' => $data['tanggal_selesai'] ?? null,
                'usia_tertanggung' => $data['usia_tertanggung'] ?? null,
                'jaminan_a' => (float) ($package['jaminan_a'] ?? 0),
                'jaminan_b' => (float) ($package['jaminan_b'] ?? 0),
                'jaminan_c' => (float) ($package['jaminan_c'] ?? 0),
                'rawat_inap' => (float) ($package['rawat_inap'] ?? 0),
                'evakuasi' => (float) ($package['evakuasi'] ?? 0),
                'rate_a' => 0,
                'rate_b' => 0,
                'rate_c' => 0,
                'rate_rawat_inap' => 0,
                'rate_evakuasi' => 0,
                'premi_pokok' => $premiPaket,
                'premi_custom_total' => 0,
                'premi_total_benefit' => $premiPaket,
                'loading' => 0,
                'diskon_persen' => 0,
                'diskon' => 0,
                'biaya_materai' => $biayaMaterai,
                'premi_akhir' => $premiPaket + $biayaMaterai,
                'selected_benefits' => ['A', 'B', 'C', 'D', 'E'],
                'calculation_meta' => [
                    'mode' => 'paket',
                    'package_group' => $groupKey,
                    'package_key' => $packageKey,
                    'period_factor' => $factor,
                ],
            ],
            'items' => $items,
        ];
    }

    private function calculateCustom(array $data): array
    {
        $rates = config('jpaspri.rates.general', []);
        $limits = config('jpaspri.limits', []);
        $periodFactors = config('jpaspri.period_factors', []);

        $kelas = $data['kelas_risiko'] ?? null;
        $periode = (int) ($data['periode_pertanggungan'] ?? 12);
        $selected = array_values(array_intersect($data['selected_benefits'] ?? [], ['A', 'B', 'C', 'D', 'E']));

        if (!isset($periodFactors[$periode])) {
            throw ValidationException::withMessages([
                'periode_pertanggungan' => 'Periode pertanggungan tidak valid.',
            ]);
        }

        if (!$kelas || !isset($rates[$kelas])) {
            throw ValidationException::withMessages([
                'kelas_risiko' => 'Kelas pekerjaan tidak valid.',
            ]);
        }

        $rate = $rates[$kelas];
        $factor = (float) $periodFactors[$periode];

        $map = [
            'A' => [
                'name' => 'Jaminan A',
                'sum' => (float) ($data['jaminan_a'] ?? 0),
                'rate' => (float) ($rate['jaminan_a'] ?? 0),
                'max' => (float) ($limits['jaminan_a'] ?? 1000000000),
            ],
            'B' => [
                'name' => 'Jaminan B',
                'sum' => (float) ($data['jaminan_b'] ?? 0),
                'rate' => (float) ($rate['jaminan_b'] ?? 0),
                'max' => (float) ($limits['jaminan_b'] ?? 1000000000),
            ],
            'C' => [
                'name' => 'Jaminan C',
                'sum' => (float) ($data['jaminan_c'] ?? 0),
                'rate' => (float) ($rate['jaminan_c'] ?? 0),
                'max' => (float) ($limits['jaminan_c'] ?? 100000000),
            ],
            'D' => [
                'name' => 'Santunan Rawat Inap',
                'sum' => (float) ($data['rawat_inap'] ?? 0),
                'rate' => (float) ($rate['rawat_inap'] ?? 0),
                'max' => (float) ($limits['rawat_inap'] ?? 5000000),
            ],
            'E' => [
                'name' => 'Santunan Biaya Evakuasi',
                'sum' => (float) ($data['evakuasi'] ?? 0),
                'rate' => (float) ($rate['evakuasi'] ?? 0),
                'max' => (float) ($limits['evakuasi'] ?? 50000000),
            ],
        ];

        $limitErrors = $this->validateCustomLimits($map, $selected);
        if (!empty($limitErrors)) {
            throw ValidationException::withMessages($limitErrors);
        }

        $a = $map['A']['sum'];
        $b = $map['B']['sum'];
        $c = $map['C']['sum'];
        $d = $map['D']['sum'];
        $e = $map['E']['sum'];

        $dependencyErrors = [];

        if ($b > $a) {
            $dependencyErrors['jaminan_b'] = 'Limit Jaminan B maksimal 100% dari Jaminan A.';
        }

        if ($c > ($a * 0.20)) {
            $dependencyErrors['jaminan_c'] = 'Limit Jaminan C maksimal 20% dari Jaminan A.';
        }

        if ($d > ($c * 0.50)) {
            $dependencyErrors['rawat_inap'] = 'Limit Santunan Rawat Inap maksimal 50% dari Jaminan C.';
        }

        $evakuasiLimit = min($a * (float) ($limits['evakuasi_ratio_of_a'] ?? 0.20), (float) ($limits['evakuasi'] ?? 50000000));

        if ($e > $evakuasiLimit) {
            $dependencyErrors['evakuasi'] = 'Limit Santunan Biaya Evakuasi maksimal 20% dari Jaminan A dan tidak lebih dari Rp 50.000.000.';
        }

        if (!empty($dependencyErrors)) {
            throw ValidationException::withMessages($dependencyErrors);
        }

        $items = [];
        $premiCustom = 0;

        foreach ($selected as $code) {
            $row = $map[$code];
            $premium = $row['sum'] * ($row['rate'] / 1000) * $factor;
            $premiCustom += $premium;

            $items[] = [
                'benefit_code' => $code,
                'benefit_name' => $row['name'],
                'sum_insured' => $row['sum'],
                'rate_per_mille' => $row['rate'],
                'premium' => $premium,
                'is_selected' => true,
            ];
        }

        $biayaMaterai = 10000;

        return [
            'type' => 'custom',
            'header' => [
                'jenis_produk' => 'custom',
                'kelas_risiko' => $kelas,
                'paket_group' => null,
                'paket_key' => null,
                'paket_nama' => null,
                'periode_pertanggungan' => $periode,
                'tanggal_mulai' => $data['tanggal_mulai'] ?? null,
                'tanggal_selesai' => $data['tanggal_selesai'] ?? null,
                'usia_tertanggung' => $data['usia_tertanggung'] ?? null,
                'jaminan_a' => $a,
                'jaminan_b' => $b,
                'jaminan_c' => $c,
                'rawat_inap' => $d,
                'evakuasi' => $e,
                'rate_a' => (float) ($rate['jaminan_a'] ?? 0),
                'rate_b' => (float) ($rate['jaminan_b'] ?? 0),
                'rate_c' => (float) ($rate['jaminan_c'] ?? 0),
                'rate_rawat_inap' => (float) ($rate['rawat_inap'] ?? 0),
                'rate_evakuasi' => (float) ($rate['evakuasi'] ?? 0),
                'premi_pokok' => 0,
                'premi_custom_total' => $premiCustom,
                'premi_total_benefit' => $premiCustom,
                'loading' => 0,
                'diskon_persen' => 0,
                'diskon' => 0,
                'biaya_materai' => $biayaMaterai,
                'premi_akhir' => $premiCustom + $biayaMaterai,
                'selected_benefits' => $selected,
                'calculation_meta' => [
                    'mode' => 'custom',
                    'period_factor' => $factor,
                ],
            ],
            'items' => $items,
        ];
    }

    private function validatePackageLimits(array $package): array
    {
        $limits = config('jpaspri.limits', []);

        $maxA = (float) ($limits['jaminan_a'] ?? 1000000000);
        $maxB = (float) ($limits['jaminan_b'] ?? 1000000000);
        $maxC = (float) ($limits['jaminan_c'] ?? 100000000);
        $maxD = (float) ($limits['rawat_inap'] ?? 5000000);
        $maxE = (float) ($limits['evakuasi'] ?? 50000000);
        $ratioE = (float) ($limits['evakuasi_ratio_of_a'] ?? 0.20);

        $errors = [];

        $a = (float) ($package['jaminan_a'] ?? 0);
        $b = (float) ($package['jaminan_b'] ?? 0);
        $c = (float) ($package['jaminan_c'] ?? 0);
        $d = (float) ($package['rawat_inap'] ?? 0);
        $e = (float) ($package['evakuasi'] ?? 0);

        if ($a > $maxA) {
            $errors['paket_key'] = 'Jaminan A untuk paket melebihi batas maksimum Rp1.000.000.000.';
        }

        if ($b > $a) {
            $errors['paket_key'] = 'Jaminan B tidak boleh melebihi Jaminan A.';
        }

        if ($c > ($a * 0.20)) {
            $errors['paket_key'] = 'Jaminan C melebihi batas 20% dari Jaminan A.';
        }

        if ($c > $maxC) {
            $errors['paket_key'] = 'Jaminan C melebihi batas maksimum yang diizinkan.';
        }

        if ($d > ($c * 0.50)) {
            $errors['paket_key'] = 'Santunan Rawat Inap melebihi batas 50% dari Jaminan C.';
        }

        if ($d > $maxD) {
            $errors['paket_key'] = 'Santunan Rawat Inap melebihi batas maksimum yang diizinkan.';
        }

        if ($e > min($a * $ratioE, $maxE)) {
            $errors['paket_key'] = 'Santunan Biaya Evakuasi melebihi batas maksimum 20% dari Jaminan A atau Rp50.000.000.';
        }

        return $errors;
    }

    private function validateCustomLimits(array $map, array $selected): array
    {
        $errors = [];

        foreach ($selected as $code) {
            $sum = (float) ($map[$code]['sum'] ?? 0);
            $max = $map[$code]['max'] ?? null;
            $name = $map[$code]['name'] ?? $code;

            if ($sum <= 0) {
                $errors[$this->attributeKey($code)] = "Nilai pertanggungan {$name} harus lebih dari 0.";
            }

            if ($max !== null && $sum > $max) {
                $errors[$this->attributeKey($code)] = "Limit {$name} melebihi batas maksimum.";
            }
        }

        return $errors;
    }

    private function attributeKey(string $code): string
    {
        return match ($code) {
            'A' => 'jaminan_a',
            'B' => 'jaminan_b',
            'C' => 'jaminan_c',
            'D' => 'rawat_inap',
            'E' => 'evakuasi',
            default => $code,
        };
    }

    private function buildItem(string $code, string $name, float $sumInsured): array
    {
        return [
            'benefit_code' => $code,
            'benefit_name' => $name,
            'sum_insured' => $sumInsured,
            'rate_per_mille' => 0,
            'premium' => 0,
            'is_selected' => true,
        ];
    }
}