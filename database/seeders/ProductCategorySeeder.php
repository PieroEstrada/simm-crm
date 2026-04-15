<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductCategory;

class ProductCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Glutatión',           'slug' => 'glutation',          'color' => '#1e40af', 'sort_order' => 1],
            ['name' => 'Antioxidantes',       'slug' => 'antioxidantes',      'color' => '#7c3aed', 'sort_order' => 2],
            ['name' => 'Probióticos',         'slug' => 'probioticos',        'color' => '#059669', 'sort_order' => 3],
            ['name' => 'Omega / Ácidos grasos','slug' => 'omega-acidos-grasos','color' => '#0891b2', 'sort_order' => 4],
            ['name' => 'Rendimiento',         'slug' => 'rendimiento',        'color' => '#dc2626', 'sort_order' => 5],
        ];
        foreach ($categories as $cat) {
            ProductCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
