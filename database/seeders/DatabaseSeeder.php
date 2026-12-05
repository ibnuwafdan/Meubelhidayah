<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user if not exists
        if (!User::where('email', 'meubelhidayah11@gmail.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'meubelhidayah11@gmail.com',
                'password' => Hash::make('juraganmeubel'),
            ]);
        }

        // Categories
        $categories = [
            'Kamar Tidur',
            'Ruang Tamu',
            'Ruang Makan',
            'Lemari & Penyimpanan',
            'Dekorasi',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        // Products
        $products = [
            [
                'name' => 'Set Kamar Tidur Minimalis',
                'description' => 'Set kamar tidur lengkap dengan tempat tidur, nakas, dan lemari pakaian. Desain minimalis modern dengan bahan kayu jati pilihan.',
                'price' => 8250000,
                'stock' => 5,
                'imageUrl' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85',
                'category' => 'Kamar Tidur',
            ],
            [
                'name' => 'Sofa Minimalis 3 Dudukan',
                'description' => 'Sofa nyaman dengan bahan kain premium dan rangka kayu solid. Cocok untuk ruang tamu berukuran sedang.',
                'price' => 4750000,
                'stock' => 8,
                'imageUrl' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc',
                'category' => 'Ruang Tamu',
            ],
            [
                'name' => 'Meja Makan Minimalis',
                'description' => 'Meja makan kayu solid untuk 6 orang dengan desain Scandinavian yang elegan dan tahan lama.',
                'price' => 3150000,
                'stock' => 12,
                'imageUrl' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200',
                'category' => 'Ruang Makan',
            ],
            [
                'name' => 'Lemari Pakaian 3 Pintu',
                'description' => 'Lemari pakaian luas dengan 3 pintu, cermin, dan laci bawah. Cocok untuk menyimpan seluruh koleksi pakaian Anda.',
                'price' => 3350000,
                'stock' => 6,
                'imageUrl' => 'https://images.unsplash.com/photo-1558997519-83ea9252edf8',
                'category' => 'Lemari & Penyimpanan',
            ],
            [
                'name' => 'Rak TV Minimalis',
                'description' => 'Rak TV modern dengan rak terbuka dan laci tertutup. Desain clean dengan warna kayu natural.',
                'price' => 1350000,
                'stock' => 15,
                'imageUrl' => 'https://images.unsplash.com/photo-1615873968403-89e068629265',
                'category' => 'Ruang Tamu',
            ],
            [
                'name' => 'Meja Kerja Minimalis',
                'description' => 'Meja kerja kompak ideal untuk bekerja dari rumah. Dilengkapi laci dan lubang kabel management.',
                'price' => 1450000,
                'stock' => 20,
                'imageUrl' => 'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd',
                'category' => 'Lemari & Penyimpanan',
            ],
            [
                'name' => 'Kursi Makan Set 4',
                'description' => 'Set 4 kursi makan dengan bantalan empuk dan rangka kayu solid. Nyaman untuk makan bersama keluarga.',
                'price' => 2100000,
                'stock' => 10,
                'imageUrl' => 'https://images.unsplash.com/photo-1551298370-9d3d53740c72',
                'category' => 'Ruang Makan',
            ],
            [
                'name' => 'Nakas Samping Tempat Tidur',
                'description' => 'Nakas kecil dengan 2 laci. Desain simpel dan fungsional untuk menyimpan barang pribadi di samping tempat tidur.',
                'price' => 750000,
                'stock' => 25,
                'imageUrl' => 'https://images.unsplash.com/photo-1532372576444-dda954194ad0',
                'category' => 'Kamar Tidur',
            ],
        ];

        foreach ($products as $p) {
            $category = Category::where('name', $p['category'])->first();
            if ($category && !Product::where('name', $p['name'])->exists()) {
                Product::create([
                    'name' => $p['name'],
                    'description' => $p['description'],
                    'price' => $p['price'],
                    'stock' => $p['stock'],
                    'imageUrl' => $p['imageUrl'],
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}
