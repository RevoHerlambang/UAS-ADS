<?php

namespace App\Http\Controllers\Apoteker;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Resep;
use Illuminate\View\View;
use Illuminate\Routing\Controllers\HasMiddleware;

/**
 * Dashboard Apoteker - antrian resep dan stok obat kritis.
 */
class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [['auth', 'active', 'role:Apoteker']];
    }

    public function index(): View
    {
        $resepMenunggu  = Resep::where('status', 'Menunggu')->with(['pasien', 'dokter.user'])->get();
        $resepDiproses  = Resep::where('status', 'Diproses')->count();
        $resepSelesai   = Resep::whereDate('created_at', today())->where('status', 'Selesai')->count();
        $stokKritis     = Obat::stokKritis()->with('kategoriObat')->take(10)->get();
        $hampirKadaluarsa = Obat::hampirKadaluarsa()->take(5)->get();

        return view('apoteker.dashboard', compact(
            'resepMenunggu',
            'resepDiproses',
            'resepSelesai',
            'stokKritis',
            'hampirKadaluarsa'
        ));
    }
}
