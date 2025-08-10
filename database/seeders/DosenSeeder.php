<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dosen::create([
            'nama_dosen' => 'Nuruddin Wiranda',
            'prodi' => 'Pendidikan Komputer',
            'fakultas' => 'Fakultas Keguruan dan Ilmu Pendidikan',
            'id_google_scholar' => 'MJ0CjeQAAAAJ',
        ]);

        Dosen::create([
            'nama_dosen' => 'Novan Alkaf Bahraini Saputra',
            'prodi' => 'Pendidikan Komputer',
            'fakultas' => 'Fakultas Teknik',
            'id_google_scholar' => 'sEOvgeoAAAAJ',
        ]);
    }
}
