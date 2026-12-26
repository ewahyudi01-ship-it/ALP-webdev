<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Lokasi;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Admin default
        User::create([
            'name' => 'Admin KPRS',
            'email' => 'admin@kprs.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'no_wa' => '+62 852-4523-2926',
        ]);

        // Kategori awal
        Category::insert([
            ['name' => 'Kaos', 'slug' => 'kaos', 'image' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Celana Panjang', 'slug' => 'celana-panjang', 'image' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rok', 'slug' => 'rok', 'image' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Lokasi awal (footer)
        Lokasi::create([
            'nama_lokasi' => 'Kaos Polos Reglan Surabaya',
            'koordinat' => 'https://www.google.com/maps?q=Surabaya&output=embed',
        ]);

        // Survei awal
        Survey::insert([
            ['nama_trend' => 'Batik', 'created_at' => now(), 'updated_at' => now()],
            ['nama_trend' => 'Kpop', 'created_at' => now(), 'updated_at' => now()],
            ['nama_trend' => 'Winter', 'created_at' => now(), 'updated_at' => now()],
            ['nama_trend' => 'Minimalist', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
