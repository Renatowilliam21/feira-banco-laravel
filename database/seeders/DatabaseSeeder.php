<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Executado pelo "php artisan db:seed" e pelo "migrate:fresh --seed".
     */
    public function run(): void
    {
        $this->call([
            ProdutoSeeder::class,
        ]);
    }
}
