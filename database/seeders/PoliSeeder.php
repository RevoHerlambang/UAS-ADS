<?php

namespace Database\Seeders;

use App\Models\Poli;

/**
 * Seeder untuk data master Poli / Klinik.
 */
class PoliSeeder extends \Illuminate\Database\Seeder
{
    public function run(): void
    {
        $polis = [
            ['kode_poli' => 'UMUM',   'nama_poli' => 'Poli Umum',         'deskripsi' => 'Pelayanan kesehatan umum untuk semua keluhan'],
            ['kode_poli' => 'GIGI',   'nama_poli' => 'Poli Gigi',         'deskripsi' => 'Pelayanan kesehatan gigi dan mulut'],
            ['kode_poli' => 'KIA',    'nama_poli' => 'Poli KIA',          'deskripsi' => 'Kesehatan Ibu dan Anak'],
            ['kode_poli' => 'KB',     'nama_poli' => 'Poli KB',           'deskripsi' => 'Keluarga Berencana'],
            ['kode_poli' => 'LANSIA', 'nama_poli' => 'Poli Lansia',       'deskripsi' => 'Pelayanan khusus warga lansia (>60 tahun)'],
            ['kode_poli' => 'JIWA',   'nama_poli' => 'Poli Jiwa',         'deskripsi' => 'Pelayanan kesehatan mental dan jiwa'],
            ['kode_poli' => 'MTBS',   'nama_poli' => 'Poli MTBS',         'deskripsi' => 'Manajemen Terpadu Balita Sakit'],
            ['kode_poli' => 'IMUN',   'nama_poli' => 'Poli Imunisasi',    'deskripsi' => 'Pelayanan imunisasi bayi dan anak'],
        ];

        foreach ($polis as $poli) {
            Poli::updateOrCreate(['kode_poli' => $poli['kode_poli']], $poli);
        }
    }
}
