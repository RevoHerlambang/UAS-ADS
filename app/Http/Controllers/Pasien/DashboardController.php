<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Resep;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Routing\Controllers\HasMiddleware;

/**
 * Dashboard Pasien - riwayat kunjungan dan resep pribadi.
 */
class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [['auth', 'active', 'role:Pasien']];
    }

    public function index(): View
    {
        $pasien = Auth::user()->pasien;

        if (! $pasien) {
            return view('pasien.dashboard', [
                'pasien'             => null,
                'kunjunganTerakhir'  => null,
                'totalKunjungan'     => 0,
                'kunjunganTerbaru'   => collect(),
                'resepTerbaru'       => collect(),
            ]);
        }

        $totalKunjungan    = Pendaftaran::where('pasien_id', $pasien->id)->count();
        $kunjunganTerakhir = Pendaftaran::where('pasien_id', $pasien->id)
            ->where('status', 'Selesai')
            ->orderByDesc('tanggal_kunjungan')
            ->first();

        $kunjunganTerbaru = Pendaftaran::where('pasien_id', $pasien->id)
            ->with(['poli', 'dokter.user', 'rekamMedis'])
            ->orderByDesc('tanggal_kunjungan')
            ->take(5)
            ->get();

        $resepTerbaru = Resep::where('pasien_id', $pasien->id)
            ->with(['dokter.user', 'details.obat'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('pasien.dashboard', compact(
            'pasien',
            'kunjunganTerakhir',
            'totalKunjungan',
            'kunjunganTerbaru',
            'resepTerbaru'
        ));
    }
}
