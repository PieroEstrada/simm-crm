<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            UsersSeeder::class,
            CatalogSeeder::class,
            ProductCategorySeeder::class,
            ProductSeeder::class,
            ProtocolSeeder::class,
            MultimediaCategorySeeder::class,
            SettingsSeeder::class,
        ]);
    }
}
