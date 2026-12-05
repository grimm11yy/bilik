<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class KamarController extends Controller
{
    private const ATURAN_FOTO = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

    // Menyimpan foto yang diunggah dan mengembalikan nama file-nya
    private function simpanFoto(Request $request): ?string
    {
        if (! $request->hasFile('foto')) {
            return null;
        }

        $folder = public_path(Kamar::FOLDER_FOTO);
        File::ensureDirectoryExists($folder);

        $file = $request->file('foto');
        $nama = Str::uuid().'.'.$file->getClientOriginalExtension();
        $file->move($folder, $nama);

        return $nama;
    }

    private function hapusFoto(?string $nama): void
    {
        if ($nama) {
            File::delete(public_path(Kamar::FOLDER_FOTO.'/'.$nama));
        }
    }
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
            'foto' => self::ATURAN_FOTO,
        ]);

        $data['foto'] = $this->simpanFoto($request);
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
            'foto' => self::ATURAN_FOTO,
            'hapus_foto' => ['nullable', 'boolean'],
        ]);
        unset($data['hapus_foto']);

        if ($request->hasFile('foto')) {
            // foto baru menggantikan foto lama
            $this->hapusFoto($kamar->foto);
            $data['foto'] = $this->simpanFoto($request);
        } elseif ($request->boolean('hapus_foto')) {
            $this->hapusFoto($kamar->foto);
            $data['foto'] = null;
        } else {
            unset($data['foto']); // tidak ada perubahan pada foto
        }

        $kamar->update($data);
        $kamar->fasilitas()->sync($request->input('fasilitas', []));

        return redirect()->route('kamar.index')->with('success', "Kamar {$kamar->noKamar} berhasil diperbarui.");
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->penyewaan()->exists()) {
            return back()->with('error', "Kamar {$kamar->noKamar} tidak bisa dihapus karena memiliki riwayat penyewaan.");
        }

        $this->hapusFoto($kamar->foto);
        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', "Kamar {$kamar->noKamar} berhasil dihapus.");
    }
}
