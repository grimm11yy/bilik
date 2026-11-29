<?php

namespace App\Http\Controllers;

use App\Models\Kamar;

class BerandaController extends Controller
{
    // Calon penyewa bisa melihat kamar yang tersedia tanpa login
    public function index()
    {
        $kamar = Kamar::with('fasilitas')
            ->where('statusKamar', 'tersedia')
            ->orderBy('noKamar')
            ->get();

        return view('beranda', compact('kamar'));
    }
}
