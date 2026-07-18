<?php

namespace Database\Seeders;

use App\Models\KategoriObat;
use App\Models\Obat;

/**
 * Seeder untuk data master Obat dan Kategori Obat.
 */
class ObatSeeder extends \Illuminate\Database\Seeder
{
    public function run(): void
    {
        // ============================================================
        // Kategori Obat
        // ============================================================
        $kategoris = [
            ['nama_kategori' => 'Analgesik & Antipiretik', 'deskripsi' => 'Obat pereda nyeri dan demam'],
            ['nama_kategori' => 'Antibiotik',               'deskripsi' => 'Obat untuk infeksi bakteri'],
            ['nama_kategori' => 'Antihistamin',             'deskripsi' => 'Obat alergi'],
            ['nama_kategori' => 'Antihipertensi',           'deskripsi' => 'Obat tekanan darah tinggi'],
            ['nama_kategori' => 'Antidiabetes',             'deskripsi' => 'Obat diabetes melitus'],
            ['nama_kategori' => 'Vitamin & Suplemen',       'deskripsi' => 'Vitamin dan suplemen kesehatan'],
            ['nama_kategori' => 'Antasida & GI',            'deskripsi' => 'Obat saluran pencernaan'],
            ['nama_kategori' => 'Bronkodilator',            'deskripsi' => 'Obat saluran napas / asma'],
            ['nama_kategori' => 'Obat Topikal',             'deskripsi' => 'Krim, salep, tetes, dll'],
            ['nama_kategori' => 'Lain-lain',                'deskripsi' => 'Kategori obat lainnya'],
        ];

        foreach ($kategoris as $kat) {
            KategoriObat::updateOrCreate(['nama_kategori' => $kat['nama_kategori']], $kat);
        }

        // ============================================================
        // Obat-obatan Umum
        // ============================================================
        $idAnalgesik   = KategoriObat::where('nama_kategori', 'Analgesik & Antipiretik')->first()->id;
        $idAntibiotik  = KategoriObat::where('nama_kategori', 'Antibiotik')->first()->id;
        $idAntihistamin = KategoriObat::where('nama_kategori', 'Antihistamin')->first()->id;
        $idAntihipertensi = KategoriObat::where('nama_kategori', 'Antihipertensi')->first()->id;
        $idAntidiabetes = KategoriObat::where('nama_kategori', 'Antidiabetes')->first()->id;
        $idVitamin     = KategoriObat::where('nama_kategori', 'Vitamin & Suplemen')->first()->id;
        $idAntasida    = KategoriObat::where('nama_kategori', 'Antasida & GI')->first()->id;
        $idBronkodilator = KategoriObat::where('nama_kategori', 'Bronkodilator')->first()->id;
        $idTopikal     = KategoriObat::where('nama_kategori', 'Obat Topikal')->first()->id;

        $obats = [
            // Analgesik & Antipiretik
            ['kategori_obat_id' => $idAnalgesik, 'kode_obat' => 'OBT-001', 'nama_obat' => 'Paracetamol 500mg', 'nama_generik' => 'Paracetamol', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 500, 'stok_minimum' => 50, 'harga_satuan' => 500],
            ['kategori_obat_id' => $idAnalgesik, 'kode_obat' => 'OBT-002', 'nama_obat' => 'Ibuprofen 400mg', 'nama_generik' => 'Ibuprofen', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 300, 'stok_minimum' => 30, 'harga_satuan' => 800],
            ['kategori_obat_id' => $idAnalgesik, 'kode_obat' => 'OBT-003', 'nama_obat' => 'Asam Mefenamat 500mg', 'nama_generik' => 'Asam Mefenamat', 'satuan' => 'Kapsul', 'bentuk' => 'Kapsul', 'stok' => 200, 'stok_minimum' => 20, 'harga_satuan' => 1200],

            // Antibiotik
            ['kategori_obat_id' => $idAntibiotik, 'kode_obat' => 'OBT-004', 'nama_obat' => 'Amoksisilin 500mg', 'nama_generik' => 'Amoxicillin', 'satuan' => 'Kapsul', 'bentuk' => 'Kapsul', 'stok' => 400, 'stok_minimum' => 40, 'harga_satuan' => 2000],
            ['kategori_obat_id' => $idAntibiotik, 'kode_obat' => 'OBT-005', 'nama_obat' => 'Ciprofloxacin 500mg', 'nama_generik' => 'Ciprofloxacin', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 200, 'stok_minimum' => 20, 'harga_satuan' => 3500],
            ['kategori_obat_id' => $idAntibiotik, 'kode_obat' => 'OBT-006', 'nama_obat' => 'Cotrimoxazole 480mg', 'nama_generik' => 'Cotrimoxazole', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 150, 'stok_minimum' => 20, 'harga_satuan' => 1500],

            // Antihistamin
            ['kategori_obat_id' => $idAntihistamin, 'kode_obat' => 'OBT-007', 'nama_obat' => 'CTM (Chlorpheniramine 4mg)', 'nama_generik' => 'Chlorpheniramine', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 300, 'stok_minimum' => 30, 'harga_satuan' => 400],
            ['kategori_obat_id' => $idAntihistamin, 'kode_obat' => 'OBT-008', 'nama_obat' => 'Cetirizine 10mg', 'nama_generik' => 'Cetirizine', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 200, 'stok_minimum' => 20, 'harga_satuan' => 1500],

            // Antihipertensi
            ['kategori_obat_id' => $idAntihipertensi, 'kode_obat' => 'OBT-009', 'nama_obat' => 'Amlodipine 5mg', 'nama_generik' => 'Amlodipine', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 300, 'stok_minimum' => 30, 'harga_satuan' => 2000],
            ['kategori_obat_id' => $idAntihipertensi, 'kode_obat' => 'OBT-010', 'nama_obat' => 'Captopril 25mg', 'nama_generik' => 'Captopril', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 200, 'stok_minimum' => 20, 'harga_satuan' => 1200],

            // Antidiabetes
            ['kategori_obat_id' => $idAntidiabetes, 'kode_obat' => 'OBT-011', 'nama_obat' => 'Metformin 500mg', 'nama_generik' => 'Metformin', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 250, 'stok_minimum' => 25, 'harga_satuan' => 1500],
            ['kategori_obat_id' => $idAntidiabetes, 'kode_obat' => 'OBT-012', 'nama_obat' => 'Glibenclamide 5mg', 'nama_generik' => 'Glibenclamide', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 150, 'stok_minimum' => 15, 'harga_satuan' => 1800],

            // Vitamin & Suplemen
            ['kategori_obat_id' => $idVitamin, 'kode_obat' => 'OBT-013', 'nama_obat' => 'Vitamin C 500mg', 'nama_generik' => 'Ascorbic Acid', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 500, 'stok_minimum' => 50, 'harga_satuan' => 600],
            ['kategori_obat_id' => $idVitamin, 'kode_obat' => 'OBT-014', 'nama_obat' => 'Vitamin B Kompleks', 'nama_generik' => 'Vitamin B Complex', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 400, 'stok_minimum' => 40, 'harga_satuan' => 700],
            ['kategori_obat_id' => $idVitamin, 'kode_obat' => 'OBT-015', 'nama_obat' => 'Tablet Tambah Darah (TTD)', 'nama_generik' => 'Ferrous Sulphate + Folic Acid', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 300, 'stok_minimum' => 30, 'harga_satuan' => 500],

            // Antasida
            ['kategori_obat_id' => $idAntasida, 'kode_obat' => 'OBT-016', 'nama_obat' => 'Antasida Doen (Suspensi)', 'nama_generik' => 'Antacid', 'satuan' => 'Botol 60ml', 'bentuk' => 'Sirup', 'stok' => 100, 'stok_minimum' => 10, 'harga_satuan' => 8000],
            ['kategori_obat_id' => $idAntasida, 'kode_obat' => 'OBT-017', 'nama_obat' => 'Omeprazole 20mg', 'nama_generik' => 'Omeprazole', 'satuan' => 'Kapsul', 'bentuk' => 'Kapsul', 'stok' => 200, 'stok_minimum' => 20, 'harga_satuan' => 2500],

            // Bronkodilator
            ['kategori_obat_id' => $idBronkodilator, 'kode_obat' => 'OBT-018', 'nama_obat' => 'Salbutamol 2mg', 'nama_generik' => 'Salbutamol', 'satuan' => 'Tablet', 'bentuk' => 'Tablet', 'stok' => 150, 'stok_minimum' => 15, 'harga_satuan' => 1000],

            // Obat Topikal
            ['kategori_obat_id' => $idTopikal, 'kode_obat' => 'OBT-019', 'nama_obat' => 'Betamethasone Cream 10g', 'nama_generik' => 'Betamethasone', 'satuan' => 'Tube', 'bentuk' => 'Salep', 'stok' => 80, 'stok_minimum' => 10, 'harga_satuan' => 12000],
            ['kategori_obat_id' => $idTopikal, 'kode_obat' => 'OBT-020', 'nama_obat' => 'Gentamicin Salep Mata 3.5g', 'nama_generik' => 'Gentamicin', 'satuan' => 'Tube', 'bentuk' => 'Salep', 'stok' => 60, 'stok_minimum' => 10, 'harga_satuan' => 15000],
        ];

        foreach ($obats as $obat) {
            Obat::updateOrCreate(['kode_obat' => $obat['kode_obat']], $obat);
        }
    }
}
