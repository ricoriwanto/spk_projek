<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCriteriaRequest;
use App\Repositories\JsonRepository;

class CriteriaController extends Controller
{
    public function __construct(private JsonRepository $repo) {}

    public function index()
    {
        $criteria = $this->repo->getAll('criteria.json');
        return view('criteria.index', compact('criteria'));
    }

    public function store(StoreCriteriaRequest $request)
    {
        $criteria = $this->repo->getAll('criteria.json');
        $criteria[] = $request->validated();
        $this->repo->save('criteria.json', $criteria);

        return redirect()->route('criteria.index')->with('success', 'Kriteria berhasil ditambahkan!');
    }

    public function update(StoreCriteriaRequest $request, string $id)
    {
        $criteria = $this->repo->getAll('criteria.json');
        foreach ($criteria as $i => $c) {
            if ($c['id'] === $id) {
                $criteria[$i] = array_merge($c, $request->validated());
                break;
            }
        }
        $this->repo->save('criteria.json', $criteria);
        return redirect()->route('criteria.index')->with('success', 'Kriteria berhasil diubah!');
    }

    public function destroy(string $id)
    {
        $criteria = $this->repo->getAll('criteria.json');
        $criteria = array_filter($criteria, fn($c) => $c['id'] !== $id);
        $this->repo->save('criteria.json', array_values($criteria));
        return redirect()->route('criteria.index')->with('success', 'Kriteria berhasil dihapus!');
    }
}