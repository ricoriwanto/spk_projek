@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Manajemen Alternatif Wisata</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Tambah Wisata</button>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr><th>ID</th><th>Nama Destinasi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($alternatives as $a)
        <tr>
            <td>{{ $a['id'] }}</td>
            <td>{{ $a['name'] }}</td>
            <td>
                <button class="btn btn-sm btn-warning editBtn" data-id="{{ $a['id'] }}" data-name="{{ $a['name'] }}">Edit</button>
                <form action="{{ route('alternatives.destroy', $a['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus alternatif ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Modal Tambah & Edit disatukan sederhana, gunakan JS untuk handle jika perlu -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('alternatives.store') }}" method="POST">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Tambah Alternatif</h5></div>
        <div class="modal-body">
            <div class="mb-2"><label>ID</label><input type="text" name="id" class="form-control" required placeholder="A1"></div>
            <div class="mb-2"><label>Nama Destinasi</label><input type="text" name="name" class="form-control" required></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
      </form>
    </div>
  </div>
</div>
@endsection