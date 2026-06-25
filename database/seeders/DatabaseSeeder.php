<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Category, Product, Customer, Order, ActivityLog};
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminDemoSeeder extends Seeder
{
    public function run(): void
    {
        
$this->call(CategorySeeder::class);

        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@semenbeku.id'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ]
        );

        // Kategori
        $cats = [
            ['name' => 'Semen Beku Lokal',  'slug' => 'semen-beku-lokal'],
            ['name' => 'Semen Beku Import',  'slug' => 'semen-beku-import'],
            ['name' => 'Semen Sexing',       'slug' => 'semen-sexing'],
            ['name' => 'Paket IB Lengkap',   'slug' => 'paket-ib-lengkap'],
            ['name' => 'Aksesoris & Alat',   'slug' => 'aksesoris-alat'],
        ];
        $catMap = [];
        foreach ($cats as $c) {
            $catMap[$c['slug']] = Category::firstOrCreate(['slug' => $c['slug']], $c);
        }

        // Produk
        $products = [
            [
                'name'          => 'Semen Beku LN Limousin Import',
                'sku'           => 'SB-LIM-001',
                'category_id'   => $catMap['semen-beku-import']->id,
                'description'   => 'Semen beku kualitas premium dari pejantan Limousin terseleksi.',
                'price'         => 150000,
                'stock'         => 350,
                'min_stock'     => 50,
                'breed'         => 'Limousin',
                'origin'        => 'Prancis',
                'motility'      => 45.5,
                'concentration' => 25.00,
                'is_active'     => true,
            ],
            [
                'name'          => 'Semen Beku LN Simental Import',
                'sku'           => 'SB-SIM-001',
                'category_id'   => $catMap['semen-beku-import']->id,
                'description'   => 'Semen pejantan Simental unggul untuk sapi potong.',
                'price'         => 140000,
                'stock'         => 220,
                'min_stock'     => 50,
                'breed'         => 'Simental',
                'origin'        => 'Swiss',
                'motility'      => 42.0,
                'concentration' => 23.50,
                'is_active'     => true,
            ],
            [
                'name'          => 'Semen Sexing Betina Angus',
                'sku'           => 'SX-ANG-F01',
                'category_id'   => $catMap['semen-sexing']->id,
                'description'   => 'Semen sexing betina Angus, akurasi jenis kelamin >90%.',
                'price'         => 280000,
                'stock'         => 42,
                'min_stock'     => 100,
                'breed'         => 'Angus',
                'origin'        => 'Amerika Serikat',
                'motility'      => 35.0,
                'concentration' => 20.00,
                'is_active'     => true,
            ],
            [
                'name'          => 'Semen Beku Sapi Bali Lokal',
                'sku'           => 'SB-BAL-001',
                'category_id'   => $catMap['semen-beku-lokal']->id,
                'description'   => 'Semen beku sapi Bali dari BIB Singaraja bersertifikat.',
                'price'         => 75000,
                'stock'         => 680,
                'min_stock'     => 100,
                'breed'         => 'Sapi Bali',
                'origin'        => 'Indonesia',
                'motility'      => 40.0,
                'concentration' => 22.00,
                'is_active'     => true,
            ],
            [
                'name'          => 'Paket IB Starter 10 Straw',
                'sku'           => 'PKT-IB-010',
                'category_id'   => $catMap['paket-ib-lengkap']->id,
                'description'   => 'Paket inseminasi buatan lengkap: 10 straw + kontainer nitrogen + aksesoris.',
                'price'         => 1500000,
                'stock'         => 45,
                'min_stock'     => 10,
                'breed'         => 'Campuran',
                'origin'        => 'Indonesia',
                'is_active'     => true,
            ],
        ];
        $productModels = [];
        foreach ($products as $p) {
            $productModels[] = Product::firstOrCreate(['sku' => $p['sku']], $p);
        }

        // Pelanggan
        $customers = [
            ['name' => 'PT Ternak Maju Bersama', 'email' => 'info@ternakm.id',    'phone' => '081234567890', 'type' => 'company',     'city' => 'Surabaya'],
            ['name' => 'CV Agro Sejahtera',        'email' => 'agro@cvagro.co.id', 'phone' => '082345678901', 'type' => 'company',     'city' => 'Malang'],
            ['name' => 'Koperasi Sapi Jaya',        'email' => 'ksj@koperasi.id',  'phone' => '083456789012', 'type' => 'cooperative', 'city' => 'Blitar'],
            ['name' => 'Bpk. Suryadi',              'email' => 'suryadi@gmail.com','phone' => '084567890123', 'type' => 'individual',  'city' => 'Kediri'],
            ['name' => 'Bpk. Hartono Peternak',     'email' => 'hartono@yahoo.com','phone' => '085678901234', 'type' => 'individual',  'city' => 'Jombang'],
        ];
        $custModels = [];
        foreach ($customers as $c) {
            $custModels[] = Customer::firstOrCreate(['email' => $c['email']], array_merge($c, ['is_active' => true]));
        }

        // Pesanan (data demo acak)
        $statuses = ['completed', 'completed', 'processing', 'shipped', 'pending', 'cancelled'];
        foreach ($custModels as $cust) {
            foreach (range(1, rand(2, 4)) as $j) {
                $product = $productModels[array_rand($productModels)];
                $qty     = rand(5, 30);
                $status  = $statuses[array_rand($statuses)];
                Order::create([
                    'user_id'      => $cust->id,
                    'product_id'       => $product->id,
                    'quantity'         => $qty,
                    'unit_price'       => $product->price,
                    'total_price'      => $product->price * $qty,
                    'status'           => $status,
                    'payment_method'   => 'transfer',
                    'payment_status'   => $status === 'completed' ? 'paid' : 'unpaid',
                    'shipping_address' => $cust->city . ', Indonesia',
                    'created_at'       => now()->subDays(rand(0, 30)),
                ]);
            }
        }

        // Activity log
        $logs = [
            ['Pesanan #0091 berhasil dikirim',          '#10b981'],
            ['Stok Sexing diperbarui: +100 straw',      '#3b82f6'],
            ['Pelanggan baru terdaftar: Bpk. Hartono',  '#f59e0b'],
            ['Stok Angus mendekati batas minimum (42)', '#ef4444'],
            ['Laporan bulan April telah digenerate',    '#06b6d4'],
            ['Produk Paket IB Starter ditambahkan',     '#8b5cf6'],
        ];
        foreach ($logs as [$desc, $color]) {
            ActivityLog::create([
                'description' => $desc,
                'color'       => $color,
                'created_at'  => now()->subMinutes(rand(1, 300)),
            ]);
        }

        $this->command->info('✅ Demo data SemenBeku Pro berhasil di-seed!');
        $this->command->info('   Login: admin@semenbeku.id / password123');
    }

    
}