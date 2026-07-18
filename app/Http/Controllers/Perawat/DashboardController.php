<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use App\Models\Antrea;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Routing\Controllers\HasMiddleware;

/**
 * Dashboard Perawat - antrian dan pemeriksaan hari ini.
 */
class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [['auth', 'active', 'role:Perawat']];
    }

    public function index(): View
    {
        $perawat = Auth::user()->perawat;

        // Antrian yang menunggu hari ini
        $antrianMenunggu = Antrea::hariIni()
            ->menunggu()
            ->with(['pendaftaran.pasien', 'poli'])
            ->orderBy('nomor_antrian')
            ->get();

        // Antrian yang sudah dipanggil
        $antrianDipanggil = Antrea::hariIni()
            ->where('status', 'Dipanggil')
            ->with(['pendaftaran.pasien', 'poli'])
            ->get();

        $totalMenunggu  = $antrianMenunggu->count();
        $totalDipanggil = $antrianDipanggil->count();
        $totalSelesai   = Antrea::hariIni()->where('status', 'Selesai')->count();

        return view('perawat.dashboard', compact(
            'perawat',
            'antrianMenunggu',
            'antrianDipanggil',
            'totalMenunggu',
            'totalDipanggil',
            'totalSelesai'
        ));
    }
}
