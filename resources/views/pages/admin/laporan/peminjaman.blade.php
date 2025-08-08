@extends('layouts.app')
@section('title', 'Laporan Peminjaman')

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Laporan Peminjaman</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dasbor</a></li>
                    <li class="breadcrumb-item active">Laporan</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Data Peminjaman</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Jumlah Hari</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $peminjaman)
                    @php
                        $tglKembali = \Carbon\Carbon::parse($peminjaman->tgl_wajib_kembali)->startOfDay();
                        $tglPengembalian = $peminjaman->tgl_pengembalian
                            ? \Carbon\Carbon::parse($peminjaman->tgl_pengembalian)->startOfDay()
                            : \Carbon\Carbon::now()->startOfDay();

                        $selisih = $tglPengembalian->diffInDays($tglKembali, false);
                        $hariTerlambat = $selisih < 0 ? abs($selisih) : 0;
                        $denda = $hariTerlambat * 1000;
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $peminjaman->anggota->nama ?? '-' }}</td>
                        <td>{{ $peminjaman->buku->judul_buku ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->format('d-m-Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($peminjaman->tgl_pengembalian)->format('d-m-Y') }}</td>
                        <td>
                            @if ($peminjaman->tgl_pengembalian)
                                <span class="badge badge-success">Dikembalikan</span>
                            @else
                                <span class="badge badge-warning">Belum Kembali</span>
                            @endif
                        </td>
                        <td>{{ $hariTerlambat }} hari</td>
                        <td>Rp{{ number_format($denda, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</section>
@endsection