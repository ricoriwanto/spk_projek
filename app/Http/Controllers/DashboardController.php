<?php

namespace App\Http\Controllers;

use App\Repositories\JsonRepository;

class DashboardController extends Controller
{
    public function __construct(private JsonRepository $repo) {}

    public function index()
    {
        $alternatives = $this->repo->getAll('alternatives.json');
        $criteria = $this->repo->getAll('criteria.json');
        $sawResults = $this->repo->getAll('saw_results.json');
        
        $rankingData = [];
        if (!empty($sawResults)) {
            foreach ($alternatives as $i => $alt) {
                $rankingData[] = [
                    'name' => $alt['name'],
                    'vi' => $sawResults['vi'][$i] ?? 0,
                    'rank' => $sawResults['ranking'][$i] ?? '-'
                ];
            }
            usort($rankingData, fn($a, $b) => $a['rank'] <=> $b['rank']);
        }

        return view('dashboard', compact('alternatives', 'criteria', 'rankingData'));
    }
}