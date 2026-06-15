<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Repositories\JsonRepository;
// use App\Exports\SawExport;
// use Maatwebsite\Excel\Facades\Excel; // TODO: Upgrade to compatible version

class ExportController extends Controller
{
    public function __construct(private JsonRepository $repo) {}

    public function pdf()
    {
        $alternatives = $this->repo->getAll('alternatives.json');
        $criteria = $this->repo->getAll('criteria.json');
        $ahpResults = $this->repo->getAll('ahp_results.json');
        $sawResults = $this->repo->getAll('saw_results.json');

        $pdf = PDF::loadView('exports.pdf', compact('alternatives', 'criteria', 'ahpResults', 'sawResults'));
        return $pdf->download('laporan-spk-wisata.pdf');
    }

    // public function excel()
    // {
    //     return Excel::download(new SawExport($this->repo), 'laporan-spk-wisata.xlsx');
    // }
}