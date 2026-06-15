@extends('layouts.app')

@section('content')
<h1 class="mb-3">Hasil Perhitungan SAW</h1>

@if(!empty($results))
<div class="card mb-4">
    <div class="card-header bg-success text-white">Peringkat Akhir</div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead><tr><th>Ranking</th><th>Alternatif</th><th>Nilai Vi</th></tr></thead>
            <tbody>
                @foreach($alternatives as $i => $alt)
                @php $rank = $results['ranking'][$i]; @endphp
                <tr>
                    <td><strong>{{ $rank }}</strong></td>
                    <td>{{ $alt['name'] }}</td>
                    <td>{{ $results['vi'][$i] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Matriks Terbobot</div>
    <div class="card-body table-responsive">
        <table class="table table-sm table-bordered">
            <thead><tr><th>Alternatif</th>@foreach($criteria as $c)<th>{{ $c['id'] }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach($alternatives as $i => $alt)
                <tr>
                    <td>{{ $alt['name'] }}</td>
                    @foreach($criteria as $j => $cCol)
                    <td>{{ $results['weighted'][$i][$j] }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
    <p>Tidak ada data. Pastikan sudah menghitung AHP terlebih dahulu.</p>
@endif
@endsection