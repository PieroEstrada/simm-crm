<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MultimediaCategory;

class MultimediaCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Testimonios',           'slug' => 'testimonios',          'icon' => 'bi-star',           'color' => '#ffc107', 'sort_order' => 1],
            ['name' => 'Videos explicativos',   'slug' => 'videos-explicativos',  'icon' => 'bi-play-circle',    'color' => '#dc3545', 'sort_order' => 2],
            ['name' => 'Imágenes de productos', 'slug' => 'imagenes-productos',   'icon' => 'bi-image',          'color' => '#0d6efd', 'sort_order' => 3],
            ['name' => 'Promociones',           'slug' => 'promociones',          'icon' => 'bi-tag',            'color' => '#198754', 'sort_order' => 4],
            ['name' => 'Eventos',               'slug' => 'eventos',              'icon' => 'bi-calendar-event', 'color' => '#6f42c1', 'sort_order' => 5],
            ['name' => 'Material afiliación',   'slug' => 'material-afiliacion',  'icon' => 'bi-person-plus',    'color' => '#20c997', 'sort_order' => 6],
            ['name' => 'Información científica','slug' => 'info-cientifica',      'icon' => 'bi-journal-medical','color' => '#0dcaf0', 'sort_order' => 7],
            ['name' => 'Protocolos',            'slug' => 'protocolos-media',     'icon' => 'bi-clipboard2-pulse','color' => '#fd7e14','sort_order' => 8],
        ];

        foreach ($categories as $cat) {
            MultimediaCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
