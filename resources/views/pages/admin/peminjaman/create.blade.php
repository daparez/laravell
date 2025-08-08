@extends('layouts.app')

@section('title', 'Tambah peminjam')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Kelola peminjaman</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dasbor</a></li>
                        <li class="breadcrumb-item active">Tambah peminjam</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Data peminjam</h5>
                        <span class="float-right">
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-danger">Kembali</a>
                        </span>
                    </div>
                      <form action="{{ route('peminjaman.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                         <section class="content">
                        {{-- buku --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">buku</label>
                                        <select class="form-control @error('buku_id') is-invalid @enderror" name="buku_id">
                                            <option value="">-- Pilih buku --</option>
                                            @foreach($buku as $item)
                                                <option value="{{ $item->id }}">{{ $item->judul_buku }}</option>
                                            @endforeach
                                        </select>
                                        @error('buku_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                        {{-- anggota --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">petugas</label>
                                        <select class="form-control @error('anggota_id') is-invalid @enderror" name="anggota_id">
                                            <option value="">-- Pilih anggota --</option>
                                            @foreach($data as $item)
                                                <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                            @endforeach
                                        </select>
                                        @error('anggota_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                         {{-- Tanggal peminjaman --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Tanggal peminjaman</label>
                                        <input type="date" name="tgl_peminjaman" value="{{ old('tgl_peminjaman') }}"
                                            class="form-control @error('tgl_peminjaman') is-invalid @enderror">
                                        @error('tgl_peminjaman')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                  {{-- Tanggal wajib kembali --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Tanggal wajib dikembalikan</label>
                                        <input type="date" name="tgl_wajib_kembali" value="{{ old('tgl_wajib_kembali') }}"
                                            class="form-control @error('tgl_wajib_kembali') is-invalid @enderror">
                                        @error('tgl_wajib_kembali')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                               
                               

                        <!-- Status -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="">-- Pilih Status --</option>
                                        <option value="dipinjam" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                        <option value="dikembalikan" {{ old('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        
                        
                            {{-- Tombol Simpan --}}
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </div>
                        
                        
                        
                        
                        
                        
                        </form>
                            </section>
                        @endsection