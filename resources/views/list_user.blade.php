@extends('layouts.app')

@section('title', 'Daftar Pengguna')

@section('content')

{{-- Header --}}
<div class="mb-4">
    <h3 class="fw-bold mb-1">Daftar Pengguna</h3>
    <p class="text-muted mb-0">
        Data seluruh pengguna yang terdaftar dalam sistem
    </p>
</div>

{{-- Card --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
        <span class="fw-semibold">📋 Tabel Pengguna</span>
        <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm px-3">
            + Tambah User
        </a>
    </div>


    <div class="card-body pt-0">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="text-muted small text-uppercase">
                    <tr>
                        <th width="5%">ID</th>
                        <th>Nama</th>
                        <th>NPM</th>
                        <th>Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->id }}</td>
                            <td>{{ $user->nama }}</td>
                            <td>{{ $user->nim }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                                    {{ $user->nama_kelas }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Tidak ada data pengguna
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
