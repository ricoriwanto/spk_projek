@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Input Perbandingan Kriteria (AHP)</h1>
</div>

<div class="alert alert-info">
    <h5 class="alert-heading">Panduan Pengisian</h5>
    <p>Bandingkan tingkat kepentingan antara dua kriteria. Jika kriteria <strong>Kiri</strong> lebih penting, pilih angka di <strong>kiri</strong>. Jika kriteria <strong>Kanan</strong> lebih penting, pilih angka di <strong>kanan</strong>. Jika sama penting, pilih <strong>1 (Tengah)</strong>.</p>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('ahp.update') }}" method="POST">
    @csrf @method('PUT')
    
    @foreach($criteria as $i => $rowC)
        @foreach($criteria as $j => $colC)
            @if($i < $j)
                @php
                    $key = $rowC['id'] . '_' . $colC['id'];
                    $currentVal = $compMap[$key] ?? 1;
                    
                    // Menentukan posisi radio button yang aktif berdasarkan data JSON
                    $activeLeft = 0;
                    $activeRight = 0;
                    $activeMiddle = false;

                    if ($currentVal == 1) {
                        $activeMiddle = true;
                    } elseif ($currentVal > 1) {
                        $activeLeft = (int) round($currentVal);
                    } else {
                        $activeRight = (int) round(1 / $currentVal);
                    }
                @endphp
                
                <div class="card mb-4 border shadow-sm">
                    <div class="card-body bg-light p-4">
                        <h5 class="text-center mb-4">
                            Seberapa penting 
                            <span class="text-primary fw-bold">{{ $rowC['name'] }}</span> 
                            dibandingkan dengan 
                            <span class="text-success fw-bold">{{ $colC['name'] }}</span>?
                        </h5>
                        
                        <div class="d-flex justify-content-center align-items-center flex-wrap">
                            <!-- Pilihan Kiri (Kriteria Row lebih penting) -->
                            <div class="text-center me-4">
                                <strong class="d-block text-primary mb-2">{{ $rowC['name'] }}</strong>
                                <div class="d-flex flex-column gap-2">
                                    @foreach([9, 7, 5, 3] as $val)
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input" type="radio" name="comp_{{ $rowC['id'] }}_{{ $colC['id'] }}" id="left_{{ $rowC['id'] }}_{{ $colC['id'] }}_{{ $val }}" value="{{ $val }}" {{ $activeLeft == $val ? 'checked' : '' }}>
                                            <label class="form-check-label" for="left_{{ $rowC['id'] }}_{{ $colC['id'] }}_{{ $val }}">{{ $val }}x lebih penting</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Pilihan Tengah (Sama Penting) -->
                            <div class="text-center mx-3 p-3 bg-white rounded border border-warning shadow-sm">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="comp_{{ $rowC['id'] }}_{{ $colC['id'] }}" id="mid_{{ $rowC['id'] }}_{{ $colC['id'] }}_1" value="1" {{ $activeMiddle ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="mid_{{ $rowC['id'] }}_{{ $colC['id'] }}_1">1 (Sama Penting)</label>
                                </div>
                            </div>

                            <!-- Pilihan Kanan (Kriteria Col lebih penting) -->
                            <div class="text-center ms-4">
                                <strong class="d-block text-success mb-2">{{ $colC['name'] }}</strong>
                                <div class="d-flex flex-column gap-2">
                                    @foreach([3, 5, 7, 9] as $val)
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input" type="radio" name="comp_{{ $rowC['id'] }}_{{ $colC['id'] }}" id="right_{{ $rowC['id'] }}_{{ $colC['id'] }}_{{ $val }}" value="1/{{ $val }}" {{ $activeRight == $val ? 'checked' : '' }}>
                                            <label class="form-check-label" for="right_{{ $rowC['id'] }}_{{ $colC['id'] }}_{{ $val }}">{{ $val }}x lebih penting</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endforeach

    <div class="text-center mt-4">
        <button type="submit" class="btn btn-success btn-lg px-5 shadow">
            <i class="bi bi-save"></i> Simpan Perbandingan AHP
        </button>
    </div>
</form>
@endsection