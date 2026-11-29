<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index(Request $request)
    {
        $kamar = Kamar::with('fasilitas')
            ->when($request->status, fn ($q, $status) => $q->where('statusKamar', $status))
            ->orderBy('noKamar')
            ->paginate(10)
            ->withQueryString();

        return view('kamar.index', compact('kamar'));
    }

    public function create()
    {
        return view('kamar.create', ['fasilitas' => Fasilitas::orderBy('namaFasilitas')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'noKamar' => ['required', 'string', 'max:10', 'alpha_dash', 'unique:kamar,noKamar'],
            'tipeKamar' => ['required', 'string', 'max:50'],
            'hargaPerBulan' => ['required', 'numeric', 'min:0'],
            'statusKamar' => ['required', 'in:tersedia,terisi'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['exists:fasilitas,kodeFasilitas'],
        ]);

        $kamar = Kamar::create($data);
        $kamar->fasilitas()->sync($request->input('fasilitas', []));

        return redirect()->route('kamar.index')->with('success', "Kamar {$kamar->noKamar} berhasil ditambahkan.");
    }

    public function show(Kamar $kamar)
    {
        $kamar->load(['fasilitas', 'penyewaan.penyewa']);

        return view('kamar.show', compact('kamar'));
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', [
            'kamar' => $kamar,
            'fasilitas' => Fasilitas::orderBy('namaFasilitas')->get(),
        ]);
    }

    public function update(Request $request, Kamar $kamar)
    {
        // noKamar tidak bisa diubah karena dipakai sebagai primary key
        $data = $request->validate([
            'tipeKamar' => ['required', 'string', 'max:50'],
            'hargaPerBulan' => ['required', 'numeric', 'min:0'],
            'statusKamar' => ['required', 'in:tersedia,terisi'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['exists:fasilitas,kodeFasilitas'],
        ]);

        $kamar->update($data);
        $kamar->fasilitas()->sync($request->input('fasilitas', []));

        return redirect()->route('kamar.index')->with('success', "Kamar {$kamar->noKamar} berhasil diperbarui.");
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->penyewaan()->exists()) {
            return back()->with('error', "Kamar {$kamar->noKamar} tidak bisa dihapus karena memiliki riwayat penyewaan.");
        }

        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', "Kamar {$kamar->noKamar} berhasil dihapus.");
    }
}
