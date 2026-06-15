<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\JsonRepository;

class AhpComparisonController extends Controller
{
    public function __construct(private JsonRepository $repo) {}

    public function edit()
    {
        $criteria = $this->repo->getAll('criteria.json');
        $comparisons = $this->repo->getAll('pairwise_comparisons.json');
        
        // Buat map agar mudah diakses di view
        $compMap = [];
        foreach ($comparisons as $comp) {
            $compMap[$comp['row'] . '_' . $comp['col']] = $comp['value'];
        }

        return view('ahp.edit', compact('criteria', 'compMap'));
    }

    public function update(Request $request)
    {
        $criteria = $this->repo->getAll('criteria.json');
        $data = [];

        // Reconstruct the full matrix from the radio button inputs
        foreach ($criteria as $i => $rowC) {
            foreach ($criteria as $j => $colC) {
                $val = 1; // Default untuk diagonal

                if ($i < $j) {
                    // Bagian Segitiga Atas (Ambil dari input user)
                    $inputName = 'comp_' . $rowC['id'] . '_' . $colC['id'];
                    $radioVal = $request->input($inputName, '1');

                    if (!empty($radioVal) && str_contains($radioVal, '/')) {
                        // Jika memilih kanan (misal 1/3), hitung hasil baginya
                        $parts = explode('/', $radioVal);
                        $denominator = (float) $parts[1];
                        if ($denominator != 0) {
                            $val = (float) $parts[0] / $denominator;
                        }
                    } elseif (!empty($radioVal)) {
                        $val = (float) $radioVal;
                    }
                } elseif ($i > $j) {
                    // Bagian Segitiga Bawah (Auto reciprocal / kebalikan)
                    $inputName = 'comp_' . $colC['id'] . '_' . $rowC['id'];
                    $radioVal = $request->input($inputName, '1');

                    if (!empty($radioVal) && str_contains($radioVal, '/')) {
                        // Kebalikan dari 1/3 adalah 3
                        $parts = explode('/', $radioVal);
                        $numerator = (float) $parts[0];
                        if ($numerator != 0) {
                            $val = (float) $parts[1] / $numerator;
                        }
                    } elseif (!empty($radioVal)) {
                        // Kebalikan dari 5 adalah 1/5
                        $radioValue = (float) $radioVal;
                        if ($radioValue != 0) {
                            $val = 1 / $radioValue;
                        }
                    }
                }

                $data[] = [
                    'row' => $rowC['id'],
                    'col' => $colC['id'],
                    'value' => round($val, 4)
                ];
            }
        }
        
        $this->repo->save('pairwise_comparisons.json', $data);
        
        return redirect()->route('ahp.edit')->with('success', 'Perbandingan berhasil disimpan! Silakan lakukan Proses Hitung AHP pada menu sebelah.');
    }
}