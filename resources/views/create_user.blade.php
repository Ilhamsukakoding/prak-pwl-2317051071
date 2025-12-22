@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Tambah Pengguna</h3>
    <p class="text-muted">Isi data pengguna baru</p>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <form action="{{ route('user.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">NPM</label>
                <input type="text" name="npm" class="form-control" placeholder="Masukkan NPM" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="kelas_id" class="form-select" required>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('user.index') }}" class="btn btn-light">
                    Kembali
                </a>
                <button class="btn btn-primary px-4">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
