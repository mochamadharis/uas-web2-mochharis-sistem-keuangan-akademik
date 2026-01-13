<?php

namespace App\Http\Controllers;

use App\Models\AktivitasDosen;
use App\Models\Dosen;
use Illuminate\Http\Request;

class AktivitasDosenController extends Controller
{
    public function index()
    {
        $aktivitas = AktivitasDosen::with('dosen')->get();
        return view('aktivitas.index', compact('aktivitas'));
    }

    public function create()
    {
        $dosens = Dosen::all();
        return view('aktivitas.create', compact('dosens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dosen_id' => 'required|exists:dosens,id',
            'jenis_aktivitas' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'honor_satuan' => 'required|integer|min:10000',
        ]);

        AktivitasDosen::create($validated);

        return redirect()
            ->route('aktivitas.index')
            ->with('success', 'Aktivitas berhasil ditambahkan');
    }

    public function edit(AktivitasDosen $aktivitas)
    {
        $dosens = Dosen::all();
        return view('aktivitas.edit', compact('aktivitas', 'dosens'));
    }

    public function update(Request $request, AktivitasDosen $aktivitas)
    {
        $validated = $request->validate([
            'dosen_id' => 'required|exists:dosens,id',
            'jenis_aktivitas' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'honor_satuan' => 'required|integer|min:10000',
        ]);

        $aktivitas->update($validated);

        return redirect()
            ->route('aktivitas.index')
            ->with('success', 'Aktivitas berhasil diperbarui');
    }

    public function destroy(AktivitasDosen $aktivitas)
    {
        $aktivitas->delete();

        return redirect()
            ->route('aktivitas.index')
            ->with('success', 'Aktivitas berhasil dihapus');
    }
}