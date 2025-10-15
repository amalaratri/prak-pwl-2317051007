@extends('layouts.app')

@section('content')
  <h1 class="h3">Buat Mata Kuliah Baru</h1>

  <div class="card mt-3">
    <div class="card-body">
      <form action="{{ route('matakuliah.store') }}" method="POST" class="row g-3">
        @csrf

        <div class="col-md-6">
          <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
          <input type="text" id="nama_mk" name="nama_mk" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label for="sks" class="form-label">SKS</label>
          <input type="number" id="sks" name="sks" class="form-control" min="1" max="6" required>
        </div>

        <div class="col-12">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="/matakuliah" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
@endsection
