<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kriteria;
use App\Models\Alternatif;

class SpkSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Kriteria
        $kriterias = [
            ['kode' => 'C1', 'nama_kriteria' => 'Rasa', 'tipe' => 'Benefit', 'bobot' => 40.00],
            ['kode' => 'C2', 'nama_kriteria' => 'Porsi', 'tipe' => 'Benefit', 'bobot' => 15.00],
            ['kode' => 'C3', 'nama_kriteria' => 'Bahan', 'tipe' => 'Benefit', 'bobot' => 20.00],
            ['kode' => 'C4', 'nama_kriteria' => 'Harga', 'tipe' => 'Cost', 'bobot' => 25.00],
        ];
        foreach ($kriterias as $k) {
            Kriteria::updateOrCreate(['kode' => $k['kode']], $k);
        }

        // Seed Alternatif
        $alternatifs = [
            ['kode' => 'A1', 'nama_alternatif' => 'Nastar'],
            ['kode' => 'A2', 'nama_alternatif' => 'Putri Salju'],
            ['kode' => 'A3', 'nama_alternatif' => 'Sagu Keju'],
        ];
        foreach ($alternatifs as $a) {
            Alternatif::updateOrCreate(['kode' => $a['kode']], $a);
        }
    }
}
