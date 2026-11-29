<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Penyewa mengubah data profilnya sendiri
class ProfilController extends Controller
{
    public function edit()
    {
        return view('profil.edit', ['penyewa' => Auth::guard('penyewa')->user()]);
    }

    public function update(Request $request)
    {
        $penyewa = Auth::guard('penyewa')->user();
        $data = $request->validate(PenyewaController::aturanValidasi($penyewa->nik));

        if (empty($data['password'])) {
            unset($data['password']);
        }
        $penyewa->update($data);

        return redirect()->route('profil.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
