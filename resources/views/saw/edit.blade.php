@extends('layouts.app')

@section('content')
<h1 class="mb-3">Input Penilaian Alternatif (SAW)</h1>
<p class="text-muted">Masukkan nilai (1-10) untuk setiap destinasi berdasarkan kriteria.</p>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('saw.update') }}" method="POST">
    @csrf @method('PUT')
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Alternatif</th>
                    @foreach($criteria as $c)<th>{{ $c['name'] }} ({{ ucfirst($c['type']) }})</th>@endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($alternatives as $i => $alt)
                <tr>
                    <td><strong>{{ $alt['name'] }}</strong></td>
                    @foreach($criteria as $j => $cri)
                        @php $key = $alt['id'] . '_' . $cri['id']; @endphp
                        <td>
                            <input type="hidden" name="scores[{{ $i * count($criteria) + $j }}][alternative_id]" value="{{ $alt['id'] }}">
                            <input type="hidden" name="scores[{{ $i * count($criteria) + $j }}][criteria_id]" value="{{ $cri['id'] }}">
                            <input type="number" name="scores[{{ $i * count($criteria) + $j }}][value]" 
                                   value="{{ $scoreMap[$key] ?? 5 }}" class="form-control form-control-sm" min="1" max="10" required>
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <button type="submit" class="btn btn-success">Simpan Penilaian SAW</button>
</form>
@endsection