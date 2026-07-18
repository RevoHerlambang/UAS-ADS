<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Diagnosa - kode ICD-10 untuk penyakit dan gangguan kesehatan.
 */
class Diagnosa extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_icd',
        'nama_diagnosa',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
