<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemohon extends Model
{
    use HasFactory;

    protected $table = 'pemohons';

    protected $fillable = [
        'nomor_pemohonan',
        'nik',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'provinsi',
        'kota_kabupaten',
        'kecamatan',
        'alamat',
        'agama',
        'status_perkawinan',
        'pekerjaan',
        'nama_ibu_kandung',
        'nomor_telepon',
        'email',
    ];
}
