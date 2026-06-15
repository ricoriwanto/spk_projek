@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Manajemen Kriteria</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Tambah Kriteria</button>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr><th>ID</th><th>Nama Kriteria</th><th>Jenis</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($criteria as $c)
        <tr>
            <td>{{ $c['id'] }}</td>
            <td>{{ $c['name'] }}</td>
            <td><span class="badge bg-{{ $c['type'] == 'cost' ? 'danger' : 'success' }}">{{ ucfirst($c['type']) }}</span></td>
            <td>
                <button class="btn btn-sm btn-warning editBtn" data-id="{{ $c['id'] }}" data-name="{{ $c['name'] }}" data-type="{{ $c['type'] }}">Edit</button>
                <form action="{{ route('criteria.destroy', $c['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kriteria ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Modal Tambah -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('criteria.store') }}" method="POST">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Tambah Kriteria</h5></div>
        <div class="modal-body">
            <div class="mb-2"><label>ID Kriteria</label><input type="text" name="id" class="form-control" required placeholder="C1"></div>
            <div class="mb-2"><label>Nama</label><input type="text" name="name" class="form-control" required></div>
            <div class="mb-2"><label>Jenis</label>
                <select name="type" class="form-control" required>
                    <option value="benefit">Benefit (Makin tinggi makin baik)</option>
                    <option value="cost">Cost (Makin rendah makin baik)</option>
                </select>
            </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
      </form>
    </div>
  </div>
</div>
@endsection