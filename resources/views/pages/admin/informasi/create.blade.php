@extends('layouts.app')
@section('title', 'Tambah Informasi')
@section('content')



<div class="container">
    <div class="card shadow-sm border-light-subtle">
        <div class="card-body p-4 p-lg-5">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
                <h2 class="h4 fw-bold mb-0">Tambah Informasi</h2>
                <button form="form-informasi" type="submit" class="btn btn-primary">
                    <i class="fas fa-check-circle me-2"></i>Simpan Perubahan
                </button>
            </div>
                
            <div class="row g-4 g-lg-5">
                <div class="col-md-12">
                    <form id="form-informasi" action="{{ route('informasi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-7">

                                <div class="mb-4">
                                    <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control" id="nama_lengkap"
                                        value="{{ old('nama_lengkap') }}">
                                </div>

                                <div class="mb-4">
                                    <label for="nama_panggilan" class="form-label fw-semibold">Nama Panggilan</label>
                                    <input type="text" name="nama_panggilan" class="form-control" id="nama_panggilan"
                                        value="{{ old('nama_panggilan') }}">
                                </div>

                                <div class="mb-4">
                                    <label for="pekerjaan" class="form-label fw-semibold">Pekerjaan</label>
                                    <input type="text" name="pekerjaan" class="form-control" id="pekerjaan"
                                        value="{{ old('pekerjaan') }}">
                                </div>

                                <div class="mb-4">
                                    <label for="badge" class="form-label fw-semibold">Badge</label>
                                    <input type="text" name="badge" class="form-control" id="badge"
                                        value="{{ old('badge') }}">
                                </div>

                                <div class="mb-4">
                                    <label for="lokasi" class="form-label fw-semibold">Lokasi</label>
                                    <input type="text" name="lokasi" class="form-control" id="lokasi"
                                        value="{{ old('lokasi') }}">
                                </div>

                                <div class="mb-4">
                                    <label for="status" class="form-label fw-semibold">Status</label>
                                    <input type="text" name="status" class="form-control" id="status"
                                        value="{{ old('status') }}">
                                </div>

                                <div class="mb-4">
                                    <label for="email" class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control" id="email"
                                        value="{{ old('email') }}">
                                </div>

                                <div class="mb-4">
                                    <label for="no_hp" class="form-label fw-semibold">Nomor HP</label>
                                    <input type="text" name="no_hp" class="form-control" id="no_hp"
                                        value="{{ old('no_hp') }}">
                                </div>

                                <div class="mb-4">
                                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" id="deskripsi" rows="5">{{ old('deskripsi') }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <label for="foto" class="form-label fw-semibold">Foto Profil</label>
                                <div class="text-center p-3 border rounded-3 bg-body-tertiary">
                                    <img 
                                        src="https://via.placeholder.com/200" 
                                        class="rounded-circle mx-auto d-block shadow-sm"
                                        style="width: 100%; max-width: 200px; height: auto; aspect-ratio: 1 / 1; object-fit: cover;" 
                                        alt="Preview Foto">

                                    <input type="file" name="foto" id="foto" class="form-control mt-2" >
                                    <p class="text-body-secondary small mt-2 mb-0">Format: jpg/jpeg/png • Maks: 2MB</p>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
