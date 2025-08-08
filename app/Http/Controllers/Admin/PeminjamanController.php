<?php

namespace App\Http\Controllers\Admin;
use App\Models\peminjaman;
use App\Models\kelolaBukumodel;
use App\Models\Anggota;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $peminjaman = peminjaman::with(['buku', 'anggota' ])->get(); // Ambil semua kategori buku
        return view('pages.admin.peminjaman.index', compact('peminjaman'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        $buku = \App\Models\kelolaBukumodel::all();
        $data = \App\Models\Anggota::all();
                return view('pages.admin.peminjaman.create', compact('buku', 'data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $request-> validate([
                'buku_id' => 'required|exists:buku,id',
                'anggota_id' => 'required|exists:anggota,id',
                'tgl_peminjaman' => 'required|date',
                'tgl_wajib_kembali' => 'required|date',
                
                'status' => 'required|string|max:20',
                
            ]);     
      
     
    //   Storage::disk('public')->storeAs()
        peminjaman::create([
        
        'buku_id' => $request->buku_id,
        'anggota_id' => $request->anggota_id,
        'tgl_peminjaman' => $request-> tgl_peminjaman,
        'tgl_wajib_kembali' => $request-> tgl_wajib_kembali,
        'status' => $request->status,
        
        
      ]);
   return redirect()->route('peminjaman.index') -> with('success', 'Data Berhasil Ditambahkan');
     } catch(\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peminjaman = peminjaman::findOrFail($id);
    $buku = kelolaBukumodel::all();
    $data = Anggota::all();
      return view('pages.admin.peminjaman.edit', compact('peminjaman', 'buku', 'data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          {
        try {
        // Validasi input
        $request->validate([
             'buku_id' => 'required|exists:buku,id',
                'anggota_id' => 'required|exists:anggota,id',
                'tgl_peminjaman' => 'required|date',
                'tgl_wajib_kembali' => 'required|date',
                'tgl_pengembalian' => 'required|date',
                
                'status' => 'required|string|max:20',
        ]);

        // Ambil data buku yang mau diupdate
        $peminjaman = peminjaman::findOrFail($id);

        // Simpan path lama foto sampul
        

        // Kalau ada upload foto baru, simpan dan update path
 

        // Update data buku
        $peminjaman->update([
           'buku_id' => $request->buku_id,
        'anggota_id' => $request->anggota_id,
        'tgl_peminjaman' => $request-> tgl_peminjaman,
        'tgl_wajib_kembali' => $request-> tgl_wajib_kembali,
        'tgl_pengembalian' => $request-> tgl_pengembalian,
        'status' => $request-> status,
        
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil diperbarui.');
    } catch (\Throwable $th) {
        // Bisa diubah jadi logging atau handle error lain
        return redirect()->back()->with('error', 'Gagal memperbarui buku: ' . $th->getMessage());
    }
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $peminjaman = peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'peminjam telah mengembalikan.');
    }
}
