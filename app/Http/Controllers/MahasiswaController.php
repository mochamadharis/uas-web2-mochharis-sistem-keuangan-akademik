<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with('prodi')->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        $prodis = Prodi::all();
        return view('mahasiswa.create', compact('prodis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'nim' => 'required|unique:mahasiswas,nim',
        'nama' => 'required|string',
        'prodi_id' => 'required|exists:prodis,id',
    ]);

        Mahasiswa::create($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $prodis = Prodi::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'prodis'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required',
            'prodi_id' => 'required',
        ]);

        $mahasiswa->update($request->all());

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus');
    }

    public function ajax()
{
    $mahasiswas = Mahasiswa::with('prodi')->select('mahasiswas.*');

    return datatables()->of($mahasiswas)
        ->addColumn('prodi', function ($m) {
            return $m->prodi->nama_prodi ?? '-';
        })
        ->addColumn('aksi', function ($m) {
            return '
                <a href="'.route('mahasiswa.edit',$m->id).'" class="text-blue-600">Edit</a>
                <form action="'.route('mahasiswa.destroy',$m->id).'" 
                      method="POST" class="inline ml-2">
                    '.csrf_field().method_field('DELETE').'
                    <button class="text-red-600"
                            onclick="return confirm(\'Hapus data?\')">
                        Hapus
                    </button>
                </form>
            ';
        })
        ->rawColumns(['aksi'])
        ->make(true);
}

}