<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $data = [
            'Limousin',
            'Simmental',
            'Brahman Cross',
            'Angus',
            'Madura',
            'FH',
            'Boer',
            'Murrah'
        ];

        foreach ($data as $name) {
            Category::create([
                'name' => $name
            ]);
        }
    }
}
