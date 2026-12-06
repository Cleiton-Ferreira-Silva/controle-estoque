<?php

namespace Database\Seeders;

use Database\Seeders\MovimentacaoSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            ProdutoSeeder::class,
            MovimentacaoSeeder::class
        ]);
    }
}
