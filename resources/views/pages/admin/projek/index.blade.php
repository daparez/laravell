@extends('layouts.app')

@section('title', 'Data Project')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Data Project</h4>
                <a href="{{ route('projek.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Project
                </a>
            </div>
        </div>
        <div class="card-body">

            {{-- Notifikasi sukses --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Form pencarian --}}
            <form method="GET" action="{{ route('projek.index') }}" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama project..." value="{{ request('search') }}">
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>

            @if(request('search'))
                <p class="text-muted">Menampilkan hasil untuk: <strong>{{ request('search') }}</strong></p>
            @endif

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                           
                            <th>Nama Project</th>
                            <th>Deskripsi</th>
                            <th>Link Project</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse     ($projek as $index => $project)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                
                                

                                <td class="fw-bold">{{ $project->nama_project ?? 'not ketemu' }}</td>
                                <td>{{ $project->deskripsi ?? 'not ketemu' }}</td>
                                <td>
                                    <a href="{{ $project->link_project ?? 'not ketemu' }}" class="btn btn-outline-primary btn-sm" target="_blank">
                                        <i class="bi bi-link-45deg"></i> Lihat Project
                                    </a>
                                </td>
                                <td>
                                    <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('projek.destroy', $project->id ?? 'not ketemu') }}" method="POST">
                                        <a href="{{ route('projek.edit', $project->id ?? 'not ketemu')  }}" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash3-fill"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    <div class="alert alert-danger">
                                        Data project belum tersedia.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
