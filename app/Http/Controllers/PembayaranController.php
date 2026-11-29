<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    private function aturanValidasi(Request $request, ?Pembayaran $pembayaran = null): array
    {
        return [
            'idPenyewaan' => [
                'required',
                Rule::exists('penyewaan', 'idPenyewaan')->whereIn('status', ['dikonfirmasi', 'selesai']),
            ],
            'tanggalBayar' => ['required', 'date', 'before_or_equal:today'],
            // satu penyewaan hanya boleh punya satu pembayaran per periode bulan
            'periodeBulan' => [
                'required', 'date_format:Y-m',
                Rule::unique('pembayaran', 'periodeBulan')
                    ->where('idPenyewaan', $request->input('idPenyewaan'))
                    ->ignore($pembayaran?->idPembayaran, 'idPembayaran'),
            ],
            'jumlahBayar' => ['required', 'numeric', 'min:1'],
            'metodeBayar' => ['required', 'in:tunai,transfer'],
            'status' => ['required', 'in:lunas,belum lunas'],
        ];
    }

    private function daftarPenyewaan()
    {
        return Penyewaan::with(['penyewa', 'kamar'])
            ->whereIn('status', ['dikonfirmasi', 'selesai'])
            ->latest()
            ->get();
    }

    public function index(Request $request)
    {
        $pembayaran = Pembayaran::with(['penyewaan.penyewa', 'penyewaan.kamar'])
            ->when($request->periode, fn ($q, $periode) => $q->where('periodeBulan', $periode))
            ->orderByDesc('periodeBulan')
            ->orderByDesc('tanggalBayar')
            ->paginate(10)
            ->withQueryString();

        return view('pembayaran.index', compact('pembayaran'));
    }

    public function create(Request $request)
    {
        return view('pembayaran.create', [
            'daftarPenyewaan' => $this->daftarPenyewaan(),
            'dipilih' => $request->query('penyewaan'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturanValidasi($request));
        Pembayaran::create($data);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        return view('pembayaran.edit', [
            'pembayaran' => $pembayaran,
            'daftarPenyewaan' => $this->daftarPenyewaan(),
        ]);
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate($this->aturanValidasi($request, $pembayaran));
        $pembayaran->update($data);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dihapus.');
    }
}
