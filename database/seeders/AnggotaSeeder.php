<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnggotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('anggota')->insert([
            [
                'kode_anggota' => 'ANG001',
                'nama' => 'Budi Santoso',
                'jenis_kelamin' => 'laki-laki',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '2001-05-12',
                'telepon' => '081234567890',
                'alamat' => 'Jl. Pemuda No. 10, Surabaya',
            ],
            [
                'kode_anggota' => 'ANG002',
                'nama' => 'Siti Aminah',
                'jenis_kelamin' => 'perempuan',
                'tempat_lahir' => 'Sidoarjo',
                'tanggal_lahir' => '2002-08-24',
                'telepon' => '082134567891',
                'alamat' => 'Jl. Ahmad Yani No. 45, Sidoarjo',
            ],
            [
                'kode_anggota' => 'ANG003',
                'nama' => 'Rian Hidayat',
                'jenis_kelamin' => 'laki-laki',
                'tempat_lahir' => 'Malang',
                'tanggal_lahir' => '2000-11-03',
                'telepon' => '083134567892',
                'alamat' => 'Jl. Ijen No. 12, Malang',
            ],
            [
                'kode_anggota' => 'ANG004',
                'nama' => 'Dewi Lestari',
                'jenis_kelamin' => 'perempuan',
                'tempat_lahir' => 'Gresik',
                'tanggal_lahir' => '2003-01-15',
                'telepon' => '085134567893',
                'alamat' => 'Jl. Kebomas No. 8, Gresik',
            ],
            [
                'kode_anggota' => 'ANG005',
                'nama' => 'Eko Prasetyo',
                'jenis_kelamin' => 'laki-laki',
                'tempat_lahir' => 'Mojokerto',
                'tanggal_lahir' => '2001-07-20',
                'telepon' => '087134567894',
                'alamat' => 'Jl. Gajah Mada No. 30, Mojokerto',
            ],
        ]);
    }
}
