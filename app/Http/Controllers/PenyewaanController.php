<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenyewaanController extends Controller
{
    private function isPemilik(): bool
    {
        return Auth::guard('pemilik')->check();
    }

    // Penyewa hanya boleh mengakses penyewaan miliknya sendiri
    private function pastikanMilikSendiri(Penyewaan $penyewaan): void
    {
        if (! $this->isPemilik() && $penyewaan->nik !== Auth::guard('penyewa')->id()) {
            abort(403);
        }
    }

    public function index(Request $request)
    {
        $penyewaan = Penyewaan::with(['penyewa', 'kamar'])
            ->when(! $this->isPemilik(), fn ($q) => $q->where('nik', Auth::guard('penyewa')->id()))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('penyewaan.index', compact('penyewaan'));
    }

    public function create(Request $request)
    {
        $kamar = Kamar::with('fasilitas')->where('statusKamar', 'tersedia')->orderBy('noKamar')->get();

        return view('penyewaan.create', [
            'kamar' => $kamar,
            'dipilih' => $request->query('kamar'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'noKamar' => ['required', 'exists:kamar,noKamar'],
            'tanggalMasuk' => ['required', 'date', 'after_or_equal:today'],
            'lamaSewa' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $kamar = Kamar::findOrFail($data['noKamar']);
        if ($kamar->statusKamar !== 'tersedia') {
            return back()->withInput()->with('error', 'Kamar tersebut sudah tidak tersedia.');
        }

        $penyewaan = new Penyewaan($data);
        $penyewaan->nik = Auth::guard('penyewa')->id();
        $penyewaan->tanggalSewa = now()->toDateString();
        $penyewaan->status = 'menunggu';
        $penyewaan->hitungBiaya($kamar);
        $penyewaan->save();

        return redirect()->route('penyewaan.show', $penyewaan)
            ->with('success', 'Pengajuan sewa terkirim. Tunggu konfirmasi dari pemilik.');
    }

    public function show(Penyewaan $penyewaan)
    {
        $this->pastikanMilikSendiri($penyewaan);
        $penyewaan->load([
            'penyewa', 'kamar.fasilitas', 'pemilik',
            'pembayaran' => fn ($q) => $q->orderBy('periodeBulan'),
        ]);

        return view('penyewaan.show', compact('penyewaan'));
    }

    // Pemilik menyetujui pengajuan: status kamar otomatis menjadi "terisi"
    public function konfirmasi(Penyewaan $penyewaan)
    {
        if ($penyewaan->status !== 'menunggu') {
            return back()->with('error', 'Hanya pengajuan berstatus menunggu yang bisa dikonfirmasi.');
        }
        if ($penyewaan->kamar->statusKamar !== 'tersedia') {
            return back()->with('error', "Kamar {$penyewaan->noKamar} sudah terisi.");
        }

        DB::transaction(function () use ($penyewaan) {
            $penyewaan->update([
                'status' => 'dikonfirmasi',
                'idPemilik' => Auth::guard('pemilik')->id(),
            ]);
            $penyewaan->kamar->update(['statusKamar' => 'terisi']);
        });

        return back()->with('success', 'Penyewaan dikonfirmasi. Kamar kini berstatus terisi.');
    }

    public function tolak(Penyewaan $penyewaan)
    {
        if ($penyewaan->status !== 'menunggu') {
            return back()->with('error', 'Hanya pengajuan berstatus menunggu yang bisa ditolak.');
        }

        $penyewaan->update(['status' => 'ditolak', 'idPemilik' => Auth::guard('pemilik')->id()]);

        return back()->with('success', 'Pengajuan penyewaan ditolak.');
    }

    // Masa sewa berakhir: kamar kembali tersedia
    public function selesai(Penyewaan $penyewaan)
    {
        if ($penyewaan->status !== 'dikonfirmasi') {
            return back()->with('error', 'Hanya penyewaan aktif yang bisa diselesaikan.');
        }

        DB::transaction(function () use ($penyewaan) {
            $penyewaan->update(['status' => 'selesai']);
            $penyewaan->kamar->update(['statusKamar' => 'tersedia']);
        });

        return back()->with('success', 'Penyewaan selesai. Kamar kembali tersedia.');
    }

    /**
     * Pemilik bisa menghapus data penyewaan apa pun.
     * Penyewa hanya bisa membatalkan pengajuannya yang masih menunggu.
     */
    public function destroy(Penyewaan $penyewaan)
    {
        $this->pastikanMilikSendiri($penyewaan);

        if (! $this->isPemilik() && $penyewaan->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak bisa dibatalkan.');
        }

        DB::transaction(function () use ($penyewaan) {
            if ($penyewaan->status === 'dikonfirmasi') {
                $penyewaan->kamar->update(['statusKamar' => 'tersedia']);
            }
            $penyewaan->delete();
        });

        return redirect()->route('penyewaan.index')->with('success', 'Data penyewaan berhasil dihapus.');
    }
}
