<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sport;

class SportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Mengisi data dummy untuk tabel sports
     */
    public function run(): void
    {
        $sports = [
            [
                'name_sport' => 'Sepak Bola',
                'description' => 'Olahraga tim yang dimainkan antara dua tim yang masing-masing beranggotakan sebelas pemain',
                'on_date' => '2025-04-01',
                'off_date' => '2025-04-30',
                'location' => 'Lapangan Utama Universitas'
            ],
            [
                'name_sport' => 'Basket',
                'description' => 'Olahraga bola berkelompok yang terdiri atas dua tim beranggotakan masing-masing lima orang',
                'on_date' => '2025-04-02',
                'off_date' => '2025-05-15',
                'location' => 'Gedung Olahraga Kampus'
            ],
            [
                'name_sport' => 'Badminton', 
                'description' => 'Olahraga raket yang dimainkan oleh dua orang (untuk tunggal) atau dua pasangan (untuk ganda)',
                'on_date' => '2025-04-03',
                'off_date' => '2025-05-10',
                'location' => 'Hall Badminton Fakultas'
            ],
            [
                'name_sport' => 'Tenis Meja',
                'description' => 'Olahraga yang dimainkan di atas meja dengan menggunakan raket dan bola kecil',
                'on_date' => '2025-04-05',
                'off_date' => '2025-05-20',
                'location' => 'Ruang Olahraga Gedung B'
            ]
        ];

        foreach ($sports as $sport) {
            Sport::create($sport);
        }
    }
}