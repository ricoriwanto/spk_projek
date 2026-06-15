<?php

namespace App\Services;

use App\Repositories\JsonRepository;

class AhpService
{
    private JsonRepository $repo;

    // Random Index untuk n=1..10
    const RI = [0, 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];

    public function __construct(JsonRepository $repo)
    {
        $this->repo = $repo;
    }

    public function calculate(): array
    {
        $criteria = $this->repo->getAll('criteria.json');
        $comparisons = $this->repo->getAll('pairwise_comparisons.json');
        $n = count($criteria);

        if ($n === 0) return [];

        // 1. Buat Matriks Perbandingan Berpasangan & Jumlah Kolom
        $matrix = [];
        $colSums = array_fill(0, $n, 0);

        foreach ($criteria as $i => $cRow) {
            foreach ($criteria as $j => $cCol) {
                $val = $this->getComparisonValue($comparisons, $cRow['id'], $cCol['id']);
                $matrix[$i][$j] = $val;
                $colSums[$j] += $val;
            }
        }

        // 2. Normalisasi & Hitung Eigen Vector (Bobot Prioritas)
        $normalized = [];
        $eigenVector = [];

        foreach ($criteria as $i => $cRow) {
            $rowSum = 0;
            foreach ($criteria as $j => $cCol) {
                $normVal = $colSums[$j] != 0 ? $matrix[$i][$j] / $colSums[$j] : 0;
                $normalized[$i][$j] = $normVal;
                $rowSum += $normVal;
            }
            $eigenVector[$i] = $rowSum / $n;
        }

        // 3. Hitung Lambda Max, CI, CR
        $lambdaMax = 0;
        foreach ($criteria as $j => $cCol) {
            $lambdaMax += $colSums[$j] * $eigenVector[$j];
        }

        $CI = ($n > 1) ? ($lambdaMax - $n) / ($n - 1) : 0;
        $RI = self::RI[$n] ?? 1.49;
        $CR = ($RI != 0) ? $CI / $RI : 0;

        // Susun hasil
        $results = [];
        foreach ($criteria as $i => $c) {
            $results['weights'][$c['id']] = round($eigenVector[$i], 4);
            $Aw_i = 0;
            foreach ($criteria as $j => $cCol) {
                $Aw_i += $matrix[$i][$j] * $eigenVector[$j];
            }
            $results['lambda_i'][$c['id']] = round($Aw_i / $eigenVector[$i], 4);
        }

        $results['matrix'] = $matrix;
        $results['col_sums'] = array_map(fn($sum) => round($sum, 4), $colSums);
        $results['normalized'] = array_map(fn($row) => array_map(fn($v) => round($v, 4), $row), $normalized);
        $results['lambda_max'] = round($lambdaMax, 4);
        $results['CI'] = round($CI, 4);
        $results['CR'] = round($CR, 4);
        $results['is_consistent'] = $CR <= 0.1;

        $this->repo->save('ahp_results.json', $results);

        // Update bobot di criteria.json
        foreach ($criteria as $i => $c) {
            $criteria[$i]['weight'] = $results['weights'][$c['id']];
        }
        $this->repo->save('criteria.json', $criteria);

        return $results;
    }

    private function getComparisonValue(array $comparisons, string $rowId, string $colId): float
    {
        foreach ($comparisons as $comp) {
            if ($comp['row'] === $rowId && $comp['col'] === $colId) {
                return $comp['value'];
            }
        }
        return 1; // Fallback
    }
}