<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::with('prodi')->get();
        return view('dosen.index', compact('dosens'));
    }

    public function create()
    {
        $prodis = Prodi::all();
        return view('dosen.create', compact('prodis'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'nama' => 'required',
        'prodi_id' => 'required',
        'foto' => 'nullable|image|max:2048'
    ]);

    if ($request->hasFile('foto')) {
        $data['foto'] = $request->file('foto')
            ->store('dosen', 'public');
    }

    Dosen::create($data);

    return redirect()
        ->route('dosen.index')
        ->with('success', 'Data dosen berhasil ditambahkan');
}

    public function edit(Dosen $dosen)
    {
        $prodis = Prodi::all();
        return view('dosen.edit', compact('dosen', 'prodis'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $data = $request->validate([
            'nama' => 'required|string',
            'prodi_id' => 'required|exists:prodis,id',
            'foto' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            if ($dosen->foto) {
                Storage::disk('public')->delete('dosen/' . $dosen->foto);
            }

            $path = $request->file('foto')->store('dosen', 'public');
            $data['foto'] = basename($path);
        }

        $dosen->update($data);

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui');
    }

    public function destroy(Dosen $dosen)
    {
        if ($dosen->foto) {
            Storage::disk('public')->delete('dosen/' . $dosen->foto);
        }

        $dosen->delete();

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil dihapus');
    }

    public function ajax()
{
    $dosens = Dosen::with('prodi')->get();

    return response()->json($dosens);
}

}