<?php

namespace Database\Seeders;

use App\Models\Diagnosa;

/**
 * Seeder untuk data master Diagnosa ICD-10 yang umum ditemukan di Puskesmas.
 */
class DiagnosaSeeder extends \Illuminate\Database\Seeder
{
    public function run(): void
    {
        $diagnosas = [
            // Infeksi Saluran Pernapasan
            ['kode_icd' => 'J00',   'nama_diagnosa' => 'Nasofaringitis akut (pilek biasa)',           'deskripsi' => 'Infeksi virus saluran pernapasan atas'],
            ['kode_icd' => 'J06.9', 'nama_diagnosa' => 'ISPA (Infeksi Saluran Pernapasan Atas)',       'deskripsi' => 'Infeksi saluran pernapasan atas akut tidak spesifik'],
            ['kode_icd' => 'J18.9', 'nama_diagnosa' => 'Pneumonia, tidak spesifik',                   'deskripsi' => 'Radang paru-paru'],
            ['kode_icd' => 'J45.9', 'nama_diagnosa' => 'Asma, tidak spesifik',                       'deskripsi' => 'Asma bronkial'],

            // Penyakit Kulit
            ['kode_icd' => 'L30.9', 'nama_diagnosa' => 'Dermatitis, tidak spesifik',                 'deskripsi' => 'Peradangan kulit'],
            ['kode_icd' => 'L23.9', 'nama_diagnosa' => 'Dermatitis kontak alergi, tidak spesifik',   'deskripsi' => 'Reaksi alergi kontak pada kulit'],
            ['kode_icd' => 'B35.1', 'nama_diagnosa' => 'Tinea pedis (kutu air)',                      'deskripsi' => 'Infeksi jamur pada kaki'],

            // Penyakit Tidak Menular
            ['kode_icd' => 'I10',   'nama_diagnosa' => 'Hipertensi esensial (primer)',                'deskripsi' => 'Tekanan darah tinggi primer'],
            ['kode_icd' => 'E11.9', 'nama_diagnosa' => 'Diabetes melitus tipe 2, tanpa komplikasi',  'deskripsi' => 'Kencing manis tipe 2'],
            ['kode_icd' => 'E78.5', 'nama_diagnosa' => 'Hiperlipidemia, tidak spesifik',             'deskripsi' => 'Kadar lemak darah tinggi'],

            // Saluran Cerna
            ['kode_icd' => 'A09',   'nama_diagnosa' => 'Diare dan gastroenteritis',                  'deskripsi' => 'Diare infeksius dan non-infeksius'],
            ['kode_icd' => 'K29.7', 'nama_diagnosa' => 'Gastritis, tidak spesifik',                  'deskripsi' => 'Peradangan lambung'],
            ['kode_icd' => 'K04.0', 'nama_diagnosa' => 'Pulpitis',                                   'deskripsi' => 'Peradangan pulpa gigi'],

            // Muskuloskeletal
            ['kode_icd' => 'M54.5', 'nama_diagnosa' => 'Nyeri punggung bawah (Low Back Pain)',        'deskripsi' => 'Nyeri pada daerah lumbal'],
            ['kode_icd' => 'M13.9', 'nama_diagnosa' => 'Artritis, tidak spesifik',                   'deskripsi' => 'Radang sendi'],

            // Kesehatan Jiwa
            ['kode_icd' => 'F41.1', 'nama_diagnosa' => 'Gangguan kecemasan umum',                    'deskripsi' => 'Kecemasan berlebihan tanpa penyebab jelas'],
            ['kode_icd' => 'F32.9', 'nama_diagnosa' => 'Episode depresif, tidak spesifik',           'deskripsi' => 'Depresi klinis'],

            // Lain-lain
            ['kode_icd' => 'R50.9', 'nama_diagnosa' => 'Demam, tidak spesifik',                     'deskripsi' => 'Demam tanpa penyebab yang jelas'],
            ['kode_icd' => 'R51',   'nama_diagnosa' => 'Sakit kepala',                               'deskripsi' => 'Nyeri kepala non-spesifik'],
            ['kode_icd' => 'A91',   'nama_diagnosa' => 'Demam berdarah dengue (DBD)',                'deskripsi' => 'Dengue haemorrhagic fever'],
        ];

        foreach ($diagnosas as $diagnosa) {
            Diagnosa::updateOrCreate(['kode_icd' => $diagnosa['kode_icd']], $diagnosa);
        }
    }
}
