@extends('layouts.app')

@section('content')

<div class="container">
    <h1>Edit Mata Kuliah</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('matakuliah.update', $mk->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_mk" class="form-label">
                        <i class="bi bi-book"></i> Nama Mata Kuliah
                    </label>
                    <input type="text" class="form-control" id="nama_mk" name="nama_mk" value="{{ $mk->nama_mk }}" required>
                </div>

                <div class="mb-3">
                    <label for="sks" class="form-label">
                        <i class="bi bi-hash"></i> SKS
                    </label>
                    <input type="number" class="form-control" id="sks" name="sks" value="{{ $mk->sks }}" min="1" max="6" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Update
                    </button>
                    <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
