<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\Resep;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Routing\Controllers\HasMiddleware;

/**
 * Dashboard Administrator - ringkasan statistik seluruh sistem.
 */
class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [['auth', 'active', 'role:Administrator']];
    }

    /**
     * Tampilkan dashboard administrator.
     */
    public function index(): View
    {
        // Statistik utama
        $totalPasien      = Pasien::count();
        $totalDokter      = \App\Models\Dokter::count();
        $kunjunganHariIni = Pendaftaran::hariIni()->count();
        $stokKritis       = Obat::stokKritis()->count();

        // Kunjungan 7 hari terakhir untuk chart
        $kunjunganMingguan = $this->getKunjunganMingguan();

        // Kunjungan berdasarkan poli hari ini
        $kunjunganPerPoli = Pendaftaran::hariIni()
            ->with('poli')
            ->get()
            ->groupBy('poli.nama_poli')
            ->map(fn($group) => $group->count());

        // Resep yang menunggu diproses
        $resepMenunggu = Resep::where('status', 'Menunggu')->count();

        // Pendaftaran terbaru
        $pendaftaranTerbaru = Pendaftaran::with(['pasien', 'poli', 'dokter.user'])
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Distribusi status kunjungan hari ini
        $statusKunjungan = Pendaftaran::hariIni()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', compact(
            'totalPasien',
            'totalDokter',
            'kunjunganHariIni',
            'stokKritis',
            'kunjunganMingguan',
            'kunjunganPerPoli',
            'resepMenunggu',
            'pendaftaranTerbaru',
            'statusKunjungan'
        ));
    }

    /**
     * Ambil data kunjungan 7 hari terakhir.
     */
    private function getKunjunganMingguan(): array
    {
        $data   = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal  = now()->subDays($i);
            $labels[] = $tanggal->translatedFormat('D, d M');
            $data[]   = Pendaftaran::whereDate('tanggal_kunjungan', $tanggal->toDateString())->count();
        }

        return ['labels' => $labels, 'data' => $data];
    }
}
