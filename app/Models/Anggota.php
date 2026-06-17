<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    // Menentukan nama tabel manual
    protected $table = 'anggota';

    // Menentukan primary key manual
    protected $primaryKey = 'id_perpus';

    // Kolom yang boleh diisi masal (mass assignment)
    protected $fillable = [
        'kode_anggota',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'telepon',
        'alamat'
    ];
}
