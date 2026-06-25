<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Buat kategori Sapi Potong, Sapi Perah, Kambing, Kerbau
        $categories = [
            'sapi-potong' => Category::create(['name' => 'Sapi Potong', 'slug' => 'sapi-potong', 'description' => 'Semen beku untuk sapi potong unggul']),
            'sapi-perah'  => Category::create(['name' => 'Sapi Perah',  'slug' => 'sapi-perah',  'description' => 'Semen beku untuk sapi perah produksi susu tinggi']),
            'kambing'     => Category::create(['name' => 'Kambing',     'slug' => 'kambing',     'description' => 'Semen beku kambing unggul']),
            'kerbau'      => Category::create(['name' => 'Kerbau',      'slug' => 'kerbau',      'description' => 'Semen beku kerbau Murrah']),
        ];

        $products = [
            // id 1
            [
                'id'          => 1,
                'category_id' => $categories['sapi-potong']->id,
                'name'        => 'Limousin',
                'sku'         => 'LMN001',
                'price'       => 30000,
                'stock'       => 1000,
                'origin'      => 'Prancis',
                'breed'       => 'Limousin',
                'motility'    => 42.5,
                'concentration' => 120.00,
                'description' => 'Semen beku Limousin dari pejantan unggul dengan pertumbuhan cepat.',
            ],
            // id 2
            [
                'id'          => 2,
                'category_id' => $categories['sapi-potong']->id,
                'name'        => 'Simmental',
                'sku'         => 'SMT002',
                'price'       => 30000,
                'stock'       => 1000,
                'origin'      => 'Swiss',
                'breed'       => 'Simmental',
                'motility'    => 41.0,
                'concentration' => 115.00,
                'description' => 'Semen beku Simmental berkualitas tinggi.',
            ],
            // id 3
            [
                'id'          => 3,
                'category_id' => $categories['sapi-potong']->id,
                'name'        => 'Brahman Cross',
                'sku'         => 'BRC003',
                'price'       => 28000,
                'stock'       => 1200,
                'origin'      => 'Australia',
                'breed'       => 'Brahman Cross',
                'motility'    => 40.5,
                'concentration' => 110.00,
                'description' => 'Adaptif terhadap iklim tropis Indonesia.',
            ],
            // id 4
            [
                'id'          => 4,
                'category_id' => $categories['sapi-potong']->id,
                'name'        => 'Angus',
                'sku'         => 'ANG004',
                'price'       => 35000,
                'stock'       => 800,
                'origin'      => 'Skotlandia',
                'breed'       => 'Angus',
                'motility'    => 43.0,
                'concentration' => 125.00,
                'description' => 'Marmurasi tinggi, kualitas daging premium.',
            ],
            // id 5
            [
                'id'          => 5,
                'category_id' => $categories['sapi-potong']->id,
                'name'        => 'Madura',
                'sku'         => 'MDR005',
                'price'       => 25000,
                'stock'       => 500,
                'origin'      => 'Indonesia',
                'breed'       => 'Madura',
                'motility'    => 39.0,
                'concentration' => 100.00,
                'description' => 'Sapi lokal Madura unggul, tahan penyakit.',
            ],
            // id 6
            [
                'id'          => 6,
                'category_id' => $categories['sapi-perah']->id,
                'name'        => 'FH',
                'sku'         => 'FH006',
                'price'       => 35000,
                'stock'       => 800,
                'origin'      => 'Belanda',
                'breed'       => 'Friesian Holstein',
                'motility'    => 42.0,
                'concentration' => 130.00,
                'description' => 'Sapi perah dengan produksi susu tertinggi.',
            ],
            // id 7
            [
                'id'          => 7,
                'category_id' => $categories['kambing']->id,
                'name'        => 'Boer',
                'sku'         => 'BOE007',
                'price'       => 25000,
                'stock'       => 600,
                'origin'      => 'Afrika Selatan',
                'breed'       => 'Boer',
                'motility'    => 38.0,
                'concentration' => 90.00,
                'description' => 'Kambing potong unggul dengan pertumbuhan cepat.',
            ],
            // id 8
            [
                'id'          => 8,
                'category_id' => $categories['kerbau']->id,
                'name'        => 'Murrah',
                'sku'         => 'MRH008',
                'price'       => 27000,
                'stock'       => 400,
                'origin'      => 'India',
                'breed'       => 'Murrah',
                'motility'    => 37.0,
                'concentration' => 85.00,
                'description' => 'Kerbau perah unggul penghasil susu tinggi.',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}