<?php

namespace App\Services;

use App\Repositories\JsonRepository;

class SawService
{
    public function __construct(private JsonRepository $repo) {}

    public function calculate(): array
    {
        $alternatives = $this->repo->getAll('alternatives.json');
        $criteria = $this->repo->getAll('criteria.json');
        $scores = $this->repo->getAll('scores.json');

        if (empty($alternatives) || empty($criteria)) return [];

        $m = count($alternatives);
        $n = count($criteria);

        // 1. Buat Matriks Keputusan
        $decisionMatrix = [];
        foreach ($alternatives as $i => $alt) {
            foreach ($criteria as $j => $cri) {
                $val = $this->getScore($scores, $alt['id'], $cri['id']);
                $decisionMatrix[$i][$j] = $val;
            }
        }

        // 2. Cari Max & Min per kolom
        $maxCol = array_fill(0, $n, -INF);
        $minCol = array_fill(0, $n, INF);

        foreach ($decisionMatrix as $row) {
            foreach ($criteria as $j => $cri) {
                $maxCol[$j] = max($maxCol[$j], $row[$j]);
                $minCol[$j] = min($minCol[$j], $row[$j]);
            }
        }

        // 3. Normalisasi
        $normalized = [];
        foreach ($alternatives as $i => $alt) {
            foreach ($criteria as $j => $cri) {
                $val = $decisionMatrix[$i][$j];
                if ($cri['type'] === 'cost') {
                    $normalized[$i][$j] = ($val == 0) ? 0 : $minCol[$j] / $val;
                } else {
                    $normalized[$i][$j] = ($maxCol[$j] == 0) ? 0 : $val / $maxCol[$j];
                }
            }
        }

        // 4. Hitung Nilai Preferensi (Vi)
        $vi = array_fill(0, $m, 0);
        $weighted = [];
        foreach ($alternatives as $i => $alt) {
            $weighted[$i] = [];
            foreach ($criteria as $j => $cri) {
                $w = $cri['weight'];
                $weighted[$i][$j] = round($normalized[$i][$j] * $w, 4);
                $vi[$i] += $weighted[$i][$j];
            }
        }

        // 5. Ranking
        $ranking = $vi;
        arsort($ranking);
        
        $rankMap = [];
        $rank = 1;
        foreach ($ranking as $idx => $v) {
            $rankMap[$idx] = $rank++;
        }

        // Susun Hasil
        $results = [
            'decision_matrix' => $decisionMatrix,
            'max_col' => $maxCol,
            'min_col' => $minCol,
            'normalized' => array_map(fn($row) => array_map(fn($v) => round($v, 4), $row), $normalized),
            'weighted' => $weighted,
            'vi' => array_map(fn($v) => round($v, 4), $vi),
            'ranking' => $rankMap,
        ];

        $this->repo->save('saw_results.json', $results);
        return $results;
    }

    private function getScore(array $scores, string $altId, string $criId): int
    {
        foreach ($scores as $score) {
            if ($score['alternative_id'] === $altId && $score['criteria_id'] === $criId) {
                return $score['value'];
            }
        }
        return 0;
    }
}