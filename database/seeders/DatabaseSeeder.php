<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    $this->call([
        RolePermissionSeeder::class,
        CurrencySeeder::class,
        UserSeeder::class,
        CountryCurrencyMapSeeder::class,
        HeroSlideSeeder::class,
        CatalogDemoSeeder::class,
        ShippingZoneSeeder::class,
        WeightSurchargeTierSeeder::class,
    ]);
}

}