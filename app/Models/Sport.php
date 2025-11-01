<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * MODEL: SPORT
 * 
 * Model Eloquent untuk merepresentasikan entitas Sport/Olahraga dalam sistem.
 * Model ini berinteraksi dengan tabel 'sports' di database dan menangani
 * semua operasi data yang terkait dengan olahraga.
 * 
 * PENGGUNAAN:
 * - Digunakan untuk CRUD operations pada data sports
 * - Berintegrasi dengan SportController untuk logika bisnis
 * - Digunakan dalam view untuk menampilkan data sports
 * 
 * AUTHOR:
 * - Dibuat sebagai bagian dari sistem manajemen data olahraga
 * - Mengikuti konvensi Laravel Eloquent ORM
 * 
 * @package App\Models
 * @version 1.0
 */
class Sport extends Model
{
    use HasFactory;

    /**
     * MASS ASSIGNABLE ATTRIBUTES
     * 
     * Mendefinisikan field-field yang dapat diisi secara massal (mass assignment).
     * Ini adalah fitur keamanan Laravel untuk mencegah vulnerability pada mass assignment.
     * 
     * FIELD DESCRIPTION:
     * - name_sport  : Nama olahraga atau acara olahraga (required)
     * - description : Deskripsi detail tentang olahraga tersebut (optional)
     * - on_date     : Tanggal mulai pelaksanaan acara olahraga (required)  
     * - off_date    : Tanggal selesai pelaksanaan acara olahraga (required)
     * - location    : Lokasi dimana acara olahraga dilaksanakan (optional)
     * 
     * @var array<string>
     */
    protected $fillable = [
        'name_sport',    // VARCHAR - Menyimpan nama olahraga
        'description',   // TEXT - Menyimpan deskripsi lengkap olahraga
        'on_date',       // DATE - Menyimpan tanggal mulai acara
        'off_date',      // DATE - Menyimpan tanggal selesai acara
        'location'       // VARCHAR - Menyimpan lokasi pelaksanaan
    ];

    // Catatan: Timestamps (created_at dan updated_at) otomatis disertakan oleh Laravel
    // Catatan: Primary key 'id' otomatis disertakan oleh Laravel

}

/**
 * CONTOH PENGGUNAAN MODEL SPORT:
 * 
 * CREATE:
 * $sport = Sport::create([
 *     'name_sport' => 'Sepak Bola',
 *     'description' => 'Turnamen sepak bola antar klub',
 *     'on_date' => '2024-03-01',
 *     'off_date' => '2024-03-15',
 *     'location' => 'Gelora Bung Karno'
 * ]);
 * 
 * READ:
 * $sports = Sport::all(); // Get all sports
 * $sport = Sport::find(1); // Find by ID
 * 
 * UPDATE:
 * $sport = Sport::find(1);
 * $sport->update(['location' => 'Stadion Utama']);
 * 
 * DELETE:
 * $sport = Sport::find(1);
 * $sport->delete();
 * 
 * QUERY SCOPE (jika ditambahkan di masa depan):
 * - scopeActive() untuk sport yang sedang berlangsung
 * - scopeUpcoming() untuk sport yang akan datang
 * - scopeByLocation() untuk filter berdasarkan lokasi
 */