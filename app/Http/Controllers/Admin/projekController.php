<?php

namespace App\Http\Controllers\Admin;

use App\Models\Projek;
use App\Models\Informasi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjekController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('search');

        $projek = Projek::all();
        $informasi = Informasi::latest();

        return view('pages.admin.projek.index', compact('projek', 'informasi', 'query'));
    }

    public function create()
    {
        $informasi = Informasi::first();
        return view('pages.admin.projek.create', compact('informasi'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_project' => 'required|string|max:255',
            'deskripsi'    => 'required|string',
            'link_project' => 'required|url',
        ]);

        Projek::create($validatedData);

        return redirect()->route('projek.index')->with('success', 'Project berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $projek = Projek::findOrFail($id);
        $informasi = Informasi::first();
        return view('pages.admin.projek.edit', compact('projek', 'informasi'));
    }

    public function update(Request $request, string $id)
    {
        $projek = Projek::findOrFail($id);

        $validatedData = $request->validate([
            'nama_project' => 'required|string|max:255',
            'deskripsi'    => 'required|string',
            'link_project' => 'required|url',
        ]);

        $projek->update($validatedData);

        return redirect()->route('projek.index')->with('success', 'Project berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $projek = Projek::findOrFail($id);
        $projek->delete();

        return redirect()->route('projek.index')->with('success', 'Project berhasil dihapus!');
    }
}
