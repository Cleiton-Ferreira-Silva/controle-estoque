<?php

namespace Database\Factories;

use App\Enums\TipoMovimentacao;
use App\Models\Movimentacao;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Movimentacao>
 */
class MovimentacaoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'produto_id' => Produto::factory(),
            'tipo' => TipoMovimentacao::class,
            'quantidade' => fake()->numberBetween(1, 100),
            'data' => fake()->date(),
            'observacao' => fake()->paragraph()
        ];
    }
}
