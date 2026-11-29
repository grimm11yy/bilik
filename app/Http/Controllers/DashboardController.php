<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penyewaan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        if (Auth::guard('pemilik')->check()) {
            return $this->dashboardPemilik();
        }

        return $this->dashboardPenyewa();
    }

    private function dashboardPemilik()
    {
        $periode = now()->format('Y-m');

        // Penyewaan aktif yang belum punya pembayaran lunas untuk bulan ini
        $belumBayar = Penyewaan::with(['penyewa', 'kamar'])
            ->where('status', 'dikonfirmasi')
            ->whereDoesntHave('pembayaran', function ($q) use ($periode) {
                $q->where('periodeBulan', $periode)->where('status', 'lunas');
            })
            ->get();

        $lunasBulanIni = Pembayaran::where('periodeBulan', $periode)->where('status', 'lunas');

        return view('dashboard.pemilik', [
            'periode' => $periode,
            'kamarTersedia' => Kamar::where('statusKamar', 'tersedia')->count(),
            'kamarTerisi' => Kamar::where('statusKamar', 'terisi')->count(),
            'pengajuanBaru' => Penyewaan::where('status', 'menunggu')->count(),
            'totalBulanIni' => (clone $lunasBulanIni)->sum('jumlahBayar'),
            'jumlahBayarBulanIni' => (clone $lunasBulanIni)->count(),
            'belumBayar' => $belumBayar,
        ]);
    }

    private function dashboardPenyewa()
    {
        $penyewa = Auth::guard('penyewa')->user();

        $penyewaan = $penyewa->penyewaan()->with(['kamar', 'pembayaran'])->latest()->get();
        $aktif = $penyewaan->firstWhere('status', 'dikonfirmasi');

        return view('dashboard.penyewa', compact('penyewa', 'penyewaan', 'aktif'));
    }
}
