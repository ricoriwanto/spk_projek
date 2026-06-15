@extends('layouts.app')

@section('content')
<h1 class="mb-4">Dashboard SPK Pemilihan Destinasi Wisata</h1>

<div class="alert alert-info">
    <h4 class="alert-heading">Panduan Penggunaan Sistem</h4>
    <p>Ikuti langkah-langkah berikut untuk menggunakan sistem ini:</p>
    <ol>
        <li>Masuk menu <strong>Manajemen Data</strong> untuk menambah/mengubah Kriteria dan Alternatif Wisata.</li>
        <li>Masuk menu <strong>Penilaian & Proses -> Input Matriks AHP</strong> untuk menentukan tingkat kepentingan kriteria.</li>
        <li>Masuk menu <strong>Penilaian & Proses -> Input Nilai SAW</strong> untuk memberikan nilai setiap wisata.</li>
        <li>Klik <strong>Proses Hitung AHP</strong> lalu <strong>Proses Hitung SAW</strong> untuk melihat hasil peringkat.</li>
    </ol>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Destinasi Wisata</h5>
                <h2>{{ count($alternatives) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Kriteria</h5>
                <h2>{{ count($criteria) }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-dark text-white">
        Grafik Peringkat Wisata (Hasil SAW)
    </div>
    <div class="card-body">
        @if(!empty($rankingData))
            <canvas id="rankingChart" height="100"></canvas>
        @else
            <p class="text-muted">Belum ada hasil perhitungan. Ikuti panduan di atas untuk memulai.</p>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    @if(!empty($rankingData))
        const ctx = document.getElementById('rankingChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(collect($rankingData)->pluck('name')->values()) !!},
                datasets: [{
                    label: 'Nilai Preferensi (Vi)',
                    data: {!! json_encode(collect($rankingData)->pluck('vi')->values()) !!},
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderWidth: 1
                }]
            },
            options: { scales: { y: { beginAtZero: true } }, indexAxis: 'y' }
        });
    @endif
</script>
@endsection