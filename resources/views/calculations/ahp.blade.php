@extends('layouts.app')

@section('content')
<h1 class="mb-3">Hasil Perhitungan AHP</h1>

@if(!empty($results))
<div class="alert {{ $results['is_consistent'] ? 'alert-success' : 'alert-danger' }}">
    <strong>Uji Konsistensi:</strong> CR = {{ $results['CR'] }} 
    @if($results['is_consistent'])
        (KONSISTEN, CR ≤ 0.1)
    @else
        (TIDAK KONSISTEN, CR > 0.1. Silakan ubah matriks perbandingan!)
    @endif
</div>

<div class="card mb-4">
    <div class="card-header">Bobot Prioritas (Eigen Vector)</div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead><tr><th>Kriteria</th><th>Bobot</th></tr></thead>
            <tbody>
                @foreach($criteria as $c)
                <tr>
                    <td>{{ $c['name'] }}</td>
                    <td>{{ $results['weights'][$c['id']] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Matriks Perbandingan Berpasangan</div>
    <div class="card-body table-responsive">
        <table class="table table-sm table-bordered">
            <thead><tr><th></th>@foreach($criteria as $c)<th>{{ $c['id'] }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach($criteria as $i => $cRow)
                <tr>
                    <td><strong>{{ $cRow['id'] }}</strong></td>
                    @foreach($criteria as $j => $cCol)
                    <td>{{ $results['matrix'][$i][$j] }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
    <p>Tidak ada data perhitungan.</p>
@endif
@endsection