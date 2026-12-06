<?php

namespace Database\Factories;

use App\Models\Movimentacao;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produto>
 */
class ProdutoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'sku' => strtoupper(fake()->unique()->bothify('PRD-####-??')),
            'preco' => fake()->randomFloat(2, 10, 50),
            'estoque_minimo' => fake()->numberBetween(1, 100),
            'movimentacao_id' => Movimentacao::factory(),
        ];
    }
}
