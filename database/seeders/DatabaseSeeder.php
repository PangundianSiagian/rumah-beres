<?php

namespace Database\Seeders;

use App\Models\Category;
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
        // 1. Buat Kategori Layanan
        $cat1 = Category::create([
            'name' => 'Cooling & Air Treatment',
            'slug' => 'cooling-air-treatment'
        ]);

        $cat2 = Category::create([
            'name' => 'Home Cleaning',
            'slug' => 'home-cleaning'
        ]);
        
        Category::create([
            'name' => 'Kitchen Appliance',
            'slug' => 'kitchen-appliance'
        ]);

        // 2. Buat Akun Teknisi (Tukang AC)
        User::create([
            'name' => 'Kang Service AC',
            'email' => 'teknisi@rumahberes.com',
            'password' => Hash::make('12345678'), // Passwordnya ini
            'role' => 'technician',
            'category_id' => $cat1->id, // Ahli AC
            'phone_number' => '081234567890',
            'bio' => 'Ahli servis AC pengalaman 5 tahun',
            'address' => 'Jl. Karawang No. 1'
        ]);

        // 3. Buat Akun Customer (User Biasa)
        User::create([
            'name' => 'Pangundian Siagian',
            'email' => 'user@rumahberes.com',
            'password' => Hash::make('12345678'), // Passwordnya ini
            'role' => 'user',
            'category_id' => null,
            'phone_number' => '089876543210',
            'address' => 'Perumahan Singaperbangsa Blok A'
        ]);
    }
}