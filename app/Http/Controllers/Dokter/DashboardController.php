<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\RekamMedis;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Routing\Controllers\HasMiddleware;

/**
 * Dashboard Dokter - antrian pasien hari ini dan statistik dokter.
 */
class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [['auth', 'active', 'role:Dokter']];
    }

    public function index(): View
    {
        $dokter = Auth::user()->dokter;

        // Antrian pasien hari ini untuk dokter ini
        $antrianHariIni = Pendaftaran::hariIni()
            ->where('dokter_id', $dokter?->id)
            ->with(['pasien', 'poli', 'antrea'])
            ->orderByDesc('created_at')
            ->get();

        $pasienMenunggu  = $antrianHariIni->where('status', 'Menunggu')->count();
        $pasienDiperiksa = $antrianHariIni->where('status', 'Dalam Pemeriksaan')->count();
        $pasienSelesai   = $antrianHariIni->where('status', 'Selesai')->count();

        // Total rekam medis yang pernah dibuat dokter ini
        $totalRekamMedis = RekamMedis::where('dokter_id', $dokter?->id)->count();

        return view('dokter.dashboard', compact(
            'dokter',
            'antrianHariIni',
            'pasienMenunggu',
            'pasienDiperiksa',
            'pasienSelesai',
            'totalRekamMedis'
        ));
    }
}
