<?php

namespace App\Exports;

use App\Repositories\JsonRepository;
use Maatwebsite\Excel\Concerns\FromArray;

class SawExport implements FromArray
{
    private JsonRepository $repo;

    public function __construct(JsonRepository $repo)
    {
        $this->repo = $repo;
    }

    public function array(): array
    {
        $alternatives = $this->repo->getAll('alternatives.json');
        $criteria = $this->repo->getAll('criteria.json');
        $sawResults = $this->repo->getAll('saw_results.json');

        $header = ['Alternatif', 'Nilai Vi', 'Ranking'];
        $data = [$header];

        foreach ($alternatives as $i => $alt) {
            $data[] = [
                $alt['name'],
                $sawResults['vi'][$i] ?? 0,
                $sawResults['ranking'][$i] ?? '-'
            ];
        }
        return $data;
    }
}