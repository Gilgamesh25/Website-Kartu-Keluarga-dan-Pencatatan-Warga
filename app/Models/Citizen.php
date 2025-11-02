<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citizen extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id',
        'nomor_induk',
        'nama_lengkap',
        'hubungan_keluarga',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'pendidikan',
        'pekerjaan',
        'status_perkawinan',
        'kewarganegaraan',
        'nomor_paspor',
        'nomor_kitas',
        'nama_ayah',
        'nama_ibu',
    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }
}
