<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Repositories\JsonRepository;

class SeedInitialData extends Command
{
    protected $signature = 'db:seed-json';
    protected $description = 'Memasukkan data awal dari Excel ke dalam file JSON';

    public function handle()
    {
        $repo = new JsonRepository();

        // 1. Data Kriteria (Dari Sheet: Dokumentasi & Indikator)
        $criteria = [
            ["id" => "C1", "name" => "Biaya", "type" => "cost", "weight" => 0],
            ["id" => "C2", "name" => "Aksesibilitas", "type" => "benefit", "weight" => 0],
            ["id" => "C3", "name" => "Fasilitas", "type" => "benefit", "weight" => 0],
            ["id" => "C4", "name" => "Keindahan Alam", "type" => "benefit", "weight" => 0],
            ["id" => "C5", "name" => "Keamanan", "type" => "benefit", "weight" => 0],
            ["id" => "C6", "name" => "Kebersihan", "type" => "benefit", "weight" => 0],
            ["id" => "C7", "name" => "Kuliner", "type" => "benefit", "weight" => 0],
        ];

        // 2. Data Alternatif (Dari Sheet: SAW)
        $alternatives = [
            ["id" => "A1", "name" => "Kawah Putih"],
            ["id" => "A2", "name" => "Tangkuban Perahu"],
            ["id" => "A3", "name" => "Pantai Pangandaran"],
            ["id" => "A4", "name" => "Taman Safari"],
            ["id" => "A5", "name" => "Curug Cimahi"],
            ["id" => "A6", "name" => "Situ Patenggang"],
            ["id" => "A7", "name" => "Kampung Naga"],
        ];

        // 3. Nilai SAW / Skor (Dari Sheet: SAW - Poin 1)
        $scores = [
            // Kawah Putih
            ["alternative_id" => "A1", "criteria_id" => "C1", "value" => 8],
            ["alternative_id" => "A1", "criteria_id" => "C2", "value" => 7],
            ["alternative_id" => "A1", "criteria_id" => "C3", "value" => 7],
            ["alternative_id" => "A1", "criteria_id" => "C4", "value" => 9],
            ["alternative_id" => "A1", "criteria_id" => "C5", "value" => 8],
            ["alternative_id" => "A1", "criteria_id" => "C6", "value" => 7],
            ["alternative_id" => "A1", "criteria_id" => "C7", "value" => 8],
            // Tangkuban Perahu
            ["alternative_id" => "A2", "criteria_id" => "C1", "value" => 7],
            ["alternative_id" => "A2", "criteria_id" => "C2", "value" => 7],
            ["alternative_id" => "A2", "criteria_id" => "C3", "value" => 7],
            ["alternative_id" => "A2", "criteria_id" => "C4", "value" => 9],
            ["alternative_id" => "A2", "criteria_id" => "C5", "value" => 8],
            ["alternative_id" => "A2", "criteria_id" => "C6", "value" => 7],
            ["alternative_id" => "A2", "criteria_id" => "C7", "value" => 7],
            // Pantai Pangandaran
            ["alternative_id" => "A3", "criteria_id" => "C1", "value" => 8],
            ["alternative_id" => "A3", "criteria_id" => "C2", "value" => 5],
            ["alternative_id" => "A3", "criteria_id" => "C3", "value" => 8],
            ["alternative_id" => "A3", "criteria_id" => "C4", "value" => 9],
            ["alternative_id" => "A3", "criteria_id" => "C5", "value" => 7],
            ["alternative_id" => "A3", "criteria_id" => "C6", "value" => 6],
            ["alternative_id" => "A3", "criteria_id" => "C7", "value" => 9],
            // Taman Safari
            ["alternative_id" => "A4", "criteria_id" => "C1", "value" => 3],
            ["alternative_id" => "A4", "criteria_id" => "C2", "value" => 6],
            ["alternative_id" => "A4", "criteria_id" => "C3", "value" => 9],
            ["alternative_id" => "A4", "criteria_id" => "C4", "value" => 8],
            ["alternative_id" => "A4", "criteria_id" => "C5", "value" => 9],
            ["alternative_id" => "A4", "criteria_id" => "C6", "value" => 9],
            ["alternative_id" => "A4", "criteria_id" => "C7", "value" => 8],
            // Curug Cimahi
            ["alternative_id" => "A5", "criteria_id" => "C1", "value" => 9],
            ["alternative_id" => "A5", "criteria_id" => "C2", "value" => 7],
            ["alternative_id" => "A5", "criteria_id" => "C3", "value" => 5],
            ["alternative_id" => "A5", "criteria_id" => "C4", "value" => 8],
            ["alternative_id" => "A5", "criteria_id" => "C5", "value" => 7],
            ["alternative_id" => "A5", "criteria_id" => "C6", "value" => 7],
            ["alternative_id" => "A5", "criteria_id" => "C7", "value" => 5],
            // Situ Patenggang
            ["alternative_id" => "A6", "criteria_id" => "C1", "value" => 8],
            ["alternative_id" => "A6", "criteria_id" => "C2", "value" => 7],
            ["alternative_id" => "A6", "criteria_id" => "C3", "value" => 6],
            ["alternative_id" => "A6", "criteria_id" => "C4", "value" => 8],
            ["alternative_id" => "A6", "criteria_id" => "C5", "value" => 7],
            ["alternative_id" => "A6", "criteria_id" => "C6", "value" => 7],
            ["alternative_id" => "A6", "criteria_id" => "C7", "value" => 7],
            // Kampung Naga
            ["alternative_id" => "A7", "criteria_id" => "C1", "value" => 9],
            ["alternative_id" => "A7", "criteria_id" => "C2", "value" => 5],
            ["alternative_id" => "A7", "criteria_id" => "C3", "value" => 4],
            ["alternative_id" => "A7", "criteria_id" => "C4", "value" => 7],
            ["alternative_id" => "A7", "criteria_id" => "C5", "value" => 8],
            ["alternative_id" => "A7", "criteria_id" => "C6", "value" => 8],
            ["alternative_id" => "A7", "criteria_id" => "C7", "value" => 6],
        ];

        // 4. Matriks Perbandingan Berpasangan AHP (Dari Sheet: AHP - Poin 1)
        $pairwise = [
            ["row" => "C1", "col" => "C1", "value" => 1.0000], ["row" => "C1", "col" => "C2", "value" => 2.0000], ["row" => "C1", "col" => "C3", "value" => 4.0000], ["row" => "C1", "col" => "C4", "value" => 0.5000], ["row" => "C1", "col" => "C5", "value" => 2.0000], ["row" => "C1", "col" => "C6", "value" => 4.0000], ["row" => "C1", "col" => "C7", "value" => 5.0000],
            ["row" => "C2", "col" => "C1", "value" => 0.5000], ["row" => "C2", "col" => "C2", "value" => 1.0000], ["row" => "C2", "col" => "C3", "value" => 3.0000], ["row" => "C2", "col" => "C4", "value" => 0.3333], ["row" => "C2", "col" => "C5", "value" => 2.0000], ["row" => "C2", "col" => "C6", "value" => 3.0000], ["row" => "C2", "col" => "C7", "value" => 4.0000],
            ["row" => "C3", "col" => "C1", "value" => 0.2500], ["row" => "C3", "col" => "C2", "value" => 0.3333], ["row" => "C3", "col" => "C3", "value" => 1.0000], ["row" => "C3", "col" => "C4", "value" => 0.2000], ["row" => "C3", "col" => "C5", "value" => 0.5000], ["row" => "C3", "col" => "C6", "value" => 1.0000], ["row" => "C3", "col" => "C7", "value" => 2.0000],
            ["row" => "C4", "col" => "C1", "value" => 2.0000], ["row" => "C4", "col" => "C2", "value" => 3.0000], ["row" => "C4", "col" => "C3", "value" => 5.0000], ["row" => "C4", "col" => "C4", "value" => 1.0000], ["row" => "C4", "col" => "C5", "value" => 3.0000], ["row" => "C4", "col" => "C6", "value" => 5.0000], ["row" => "C4", "col" => "C7", "value" => 6.0000],
            ["row" => "C5", "col" => "C1", "value" => 0.5000], ["row" => "C5", "col" => "C2", "value" => 0.5000], ["row" => "C5", "col" => "C3", "value" => 2.0000], ["row" => "C5", "col" => "C4", "value" => 0.3333], ["row" => "C5", "col" => "C5", "value" => 1.0000], ["row" => "C5", "col" => "C6", "value" => 2.0000], ["row" => "C5", "col" => "C7", "value" => 3.0000],
            ["row" => "C6", "col" => "C1", "value" => 0.2500], ["row" => "C6", "col" => "C2", "value" => 0.3333], ["row" => "C6", "col" => "C3", "value" => 1.0000], ["row" => "C6", "col" => "C4", "value" => 0.2000], ["row" => "C6", "col" => "C5", "value" => 0.5000], ["row" => "C6", "col" => "C6", "value" => 1.0000], ["row" => "C6", "col" => "C7", "value" => 2.0000],
            ["row" => "C7", "col" => "C1", "value" => 0.2000], ["row" => "C7", "col" => "C2", "value" => 0.2500], ["row" => "C7", "col" => "C3", "value" => 0.5000], ["row" => "C7", "col" => "C4", "value" => 0.1667], ["row" => "C7", "col" => "C5", "value" => 0.3333], ["row" => "C7", "col" => "C6", "value" => 0.5000], ["row" => "C7", "col" => "C7", "value" => 1.0000],
        ];

        // Simpan ke JSON
        $repo->save('criteria.json', $criteria);
        $repo->save('alternatives.json', $alternatives);
        $repo->save('scores.json', $scores);
        $repo->save('pairwise_comparisons.json', $pairwise);
        $repo->save('ahp_results.json', []);
        $repo->save('saw_results.json', []);

        $this->info('Data awal dari Excel berhasil dimasukkan ke storage/app/data/');
    }
}