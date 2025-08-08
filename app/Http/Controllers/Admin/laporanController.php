<?php

namespace App\Http\Controllers\Admin;
use App\Models\peminjaman;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class laporanController extends Controller
{
      public function index()
{
    $data = peminjaman::with(['anggota.user', 'buku'])->get();

    return view('pages.admin.laporan.peminjaman', compact('data'));
}
}
