<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Antrea;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use Illuminate\View\View;
use Illuminate\Routing\Controllers\HasMiddleware;

/**
 * Dashboard Petugas Pelayanan - pendaftaran dan antrian.
 */
class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [['auth', 'active', 'role:Petugas Pelayanan']];
    }

    public function index(): View
    {
        $kunjunganHariIni  = Pendaftaran::hariIni()->count();
        $menunggu          = Pendaftaran::hariIni()->byStatus('Menunggu')->count();
        $totalPasien       = Pasien::count();

        // Pendaftaran terbaru hari ini
        $pendaftaranTerbaru = Pendaftaran::hariIni()
            ->with(['pasien', 'poli', 'antrea'])
            ->orderByDesc('created_at')
            ->take(15)
            ->get();

        // Antrian per poli hari ini
        $antrianPerPoli = Antrea::hariIni()
            ->with('poli')
            ->get()
            ->groupBy('poli.nama_poli')
            ->map(fn($group) => [
                'menunggu' => $group->where('status', 'Menunggu')->count(),
                'total'    => $group->count(),
            ]);

        return view('petugas.dashboard', compact(
            'kunjunganHariIni',
            'menunggu',
            'totalPasien',
            'pendaftaranTerbaru',
            'antrianPerPoli'
        ));
    }
}
