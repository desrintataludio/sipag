<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Toko',
            'email' => 'admin@example.com',
            'role' => User::ROLE_ADMIN,
            'phone' => '081111111111',
        ]);

        User::factory()->create([
            'name' => 'Kurir Contoh',
            'email' => 'kurir@example.com',
            'role' => User::ROLE_KURIR,
            'phone' => '082222222222',
        ]);

        User::factory()->create([
            'name' => 'Pelanggan Contoh',
            'email' => 'pelanggan@example.com',
            'role' => User::ROLE_PELANGGAN,
            'phone' => '083333333333',
            'address' => 'Jl. Mawar No. 10, Jakarta',
        ]);

        Product::factory()->create([
            'name' => 'Galon Isi Ulang 19L',
            'description' => 'Galon air mineral isi ulang 19 liter, cocok untuk rumah & kantor.',
            'price' => 6000,
            'stock' => 100,
        ]);

        Product::factory()->create([
            'name' => 'Galon Isi Ulang 12L',
            'description' => 'Galon air mineral isi ulang 12 liter, praktis untuk kebutuhan kecil.',
            'price' => 4000,
            'stock' => 80,
        ]);

        Product::factory()->create([
            'name' => 'Galon Baru 19L',
            'description' => 'Pembelian galon baru termasuk air isi ulang 19 liter.',
            'price' => 25000,
            'stock' => 30,
        ]);

        Product::factory()->create([
            'name' => 'Air Mineral Galon 19L Premium',
            'description' => 'Air mineral terolah dengan teknologi RO, kemasan galon 19L.',
            'price' => 9000,
            'stock' => 50,
        ]);

        $this->call(OrderSeeder::class);
    }
}
