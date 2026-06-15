<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlternativeRequest;
use App\Repositories\JsonRepository;

class AlternativeController extends Controller
{
    public function __construct(private JsonRepository $repo) {}

    public function index()
    {
        $alternatives = $this->repo->getAll('alternatives.json');
        return view('alternatives.index', compact('alternatives'));
    }

    public function store(StoreAlternativeRequest $request)
    {
        $alternatives = $this->repo->getAll('alternatives.json');
        $alternatives[] = $request->validated();
        $this->repo->save('alternatives.json', $alternatives);
        return redirect()->route('alternatives.index')->with('success', 'Alternatif berhasil ditambahkan!');
    }

    public function update(StoreAlternativeRequest $request, string $id)
    {
        $alternatives = $this->repo->getAll('alternatives.json');
        foreach ($alternatives as $i => $a) {
            if ($a['id'] === $id) {
                $alternatives[$i] = array_merge($a, $request->validated());
                break;
            }
        }
        $this->repo->save('alternatives.json', $alternatives);
        return redirect()->route('alternatives.index')->with('success', 'Alternatif berhasil diubah!');
    }

    public function destroy(string $id)
    {
        $alternatives = $this->repo->getAll('alternatives.json');
        $alternatives = array_filter($alternatives, fn($a) => $a['id'] !== $id);
        $this->repo->save('alternatives.json', array_values($alternatives));
        return redirect()->route('alternatives.index')->with('success', 'Alternatif berhasil dihapus!');
    }
}