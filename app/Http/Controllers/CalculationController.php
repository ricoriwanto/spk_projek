<?php

namespace App\Http\Controllers;

use App\Services\AhpService;
use App\Services\SawService;
use App\Repositories\JsonRepository;

class CalculationController extends Controller
{
    public function __construct(private JsonRepository $repo) {}

    public function ahp(AhpService $ahpService)
    {
        $results = $ahpService->calculate();
        $criteria = $this->repo->getAll('criteria.json');
        return view('calculations.ahp', compact('results', 'criteria'));
    }

    public function saw(SawService $sawService)
    {
        $results = $sawService->calculate();
        $alternatives = $this->repo->getAll('alternatives.json');
        $criteria = $this->repo->getAll('criteria.json');
        return view('calculations.saw', compact('results', 'alternatives', 'criteria'));
    }
}