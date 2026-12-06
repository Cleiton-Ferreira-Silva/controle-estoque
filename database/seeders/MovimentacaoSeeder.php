<?php

namespace Database\Seeders;

use App\Models\Movimentacao;
use Illuminate\Database\Seeder;

class MovimentacaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Movimentacao::factory()->count(50)->create();
    }
}
