<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index()
    {
        $prodis = Prodi::all();
        return view('prodi.index', compact('prodis'));
    }

    public function create()
    {
        return view('prodi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_prodi' => 'required',
        ]);

        Prodi::create($request->all());

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Prodi berhasil ditambahkan');
    }

    public function edit(Prodi $prodi)
{
    return view('prodi.edit', compact('prodi'));
}

public function update(Request $request, Prodi $prodi)
{
    $validated = $request->validate([
        'nama_prodi' => 'required|string'
    ]);

    $prodi->update($validated);

    return redirect()
        ->route('prodi.index')
        ->with('success', 'Data prodi berhasil diperbarui');
}

    public function destroy(Prodi $prodi)
    {
        $prodi->delete();

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Prodi berhasil dihapus');
    }
}