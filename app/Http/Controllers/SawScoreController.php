<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreScoreRequest;
use App\Repositories\JsonRepository;

class SawScoreController extends Controller
{
    public function __construct(private JsonRepository $repo) {}

    public function edit()
    {
        $alternatives = $this->repo->getAll('alternatives.json');
        $criteria = $this->repo->getAll('criteria.json');
        $scores = $this->repo->getAll('scores.json');

        // Buat map agar mudah diakses di view
        $scoreMap = [];
        foreach ($scores as $s) {
            $scoreMap[$s['alternative_id'] . '_' . $s['criteria_id']] = $s['value'];
        }

        return view('saw.edit', compact('alternatives', 'criteria', 'scoreMap'));
    }

    public function update(StoreScoreRequest $request)
    {
        $this->repo->save('scores.json', $request->scores);
        return redirect()->route('saw.edit')->with('success', 'Penilaian berhasil disimpan! Sekarang hitung SAW.');
    }
}