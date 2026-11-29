<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use Illuminate\Http\Request;

class FasilitasController extends Controller
{
    public function index()
    {
        $fasilitas = Fasilitas::withCount('kamar')->orderBy('kodeFasilitas')->paginate(10);

        return view('fasilitas.index', compact('fasilitas'));
    }

    public function create()
    {
        return view('fasilitas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'namaFasilitas' => ['required', 'string', 'max:100'],
        ]);

        // kode dibuat otomatis (F01, F02, ...)
        Fasilitas::create($data + ['kodeFasilitas' => Fasilitas::kodeBerikutnya()]);

        return redirect()->route('fasilitas.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Fasilitas $fasilitas)
    {
        return view('fasilitas.edit', compact('fasilitas'));
    }

    public function update(Request $request, Fasilitas $fasilitas)
    {
        $data = $request->validate([
            'namaFasilitas' => ['required', 'string', 'max:100'],
        ]);

        $fasilitas->update($data);

        return redirect()->route('fasilitas.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas)
    {
        // baris terkait di kamar_fasilitas ikut terhapus (cascade)
        $fasilitas->delete();

        return redirect()->route('fasilitas.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
