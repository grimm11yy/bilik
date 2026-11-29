<?php

namespace App\Http\Controllers;

use App\Models\Penyewa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PenyewaController extends Controller
{
    /**
     * Aturan validasi data penyewa. Dipakai juga di registrasi dan profil.
     * $nik diisi saat edit agar aturan unique mengabaikan data itu sendiri,
     * dan password boleh dikosongkan (artinya tidak diganti).
     */
    public static function aturanValidasi(?string $nik = null): array
    {
        $aturan = [
            'namaLengkap' => ['required', 'string', 'max:100'],
            'jenisKelamin' => ['required', 'in:L,P'],
            'noTelpon' => ['required', 'regex:/^08[0-9]{8,11}$/'],
            'alamatAsal' => ['required', 'string', 'max:255'],
            'username' => [
                'required', 'string', 'min:4', 'max:50', 'alpha_dash',
                Rule::unique('penyewa', 'username')->ignore($nik, 'nik'),
                Rule::unique('pemilik', 'username'),
            ],
            'password' => [$nik ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ];

        if (! $nik) {
            $aturan['nik'] = ['required', 'digits:16', 'unique:penyewa,nik'];
        }

        return $aturan;
    }

    public function index(Request $request)
    {
        $penyewa = Penyewa::query()
            ->when($request->cari, function ($q, $cari) {
                $q->where('namaLengkap', 'like', "%{$cari}%")->orWhere('nik', 'like', "%{$cari}%");
            })
            ->orderBy('namaLengkap')
            ->paginate(10)
            ->withQueryString();

        return view('penyewa.index', compact('penyewa'));
    }

    public function create()
    {
        return view('penyewa.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(self::aturanValidasi());
        Penyewa::create($data);

        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil ditambahkan.');
    }

    public function show(Penyewa $penyewa)
    {
        $penyewa->load(['penyewaan.kamar', 'penyewaan.pembayaran']);

        return view('penyewa.show', compact('penyewa'));
    }

    public function edit(Penyewa $penyewa)
    {
        return view('penyewa.edit', compact('penyewa'));
    }

    public function update(Request $request, Penyewa $penyewa)
    {
        $data = $request->validate(self::aturanValidasi($penyewa->nik));

        if (empty($data['password'])) {
            unset($data['password']); // password lama tetap dipakai
        }
        $penyewa->update($data);

        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil diperbarui.');
    }

    public function destroy(Penyewa $penyewa)
    {
        if ($penyewa->penyewaan()->exists()) {
            return back()->with('error', 'Penyewa tidak bisa dihapus karena memiliki riwayat penyewaan.');
        }

        $penyewa->delete();

        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil dihapus.');
    }
}
