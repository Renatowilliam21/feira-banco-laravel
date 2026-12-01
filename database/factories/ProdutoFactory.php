<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produto>
 */
class ProdutoFactory extends Factory
{
    /**
     * Como gerar um produto "de mentira", mas realista.
     */
    public function definition(): array
    {
        $produtos = [
            'Feijão de corda' => 'peso',      'Queijo coalho' => 'peso',
            'Rapadura' => 'unidade',          'Mel de abelha' => 'unidade',
            'Farinha de mandioca' => 'peso',  'Goma de tapioca' => 'peso',
            'Manteiga da terra' => 'unidade', 'Doce de leite' => 'unidade',
            'Castanha de caju' => 'peso',     'Cajuína' => 'unidade',
            'Carne de sol' => 'peso',         'Requeijão' => 'unidade',
            'Milho verde' => 'unidade',       'Fava' => 'peso',
            'Ovos caipira (dúzia)' => 'unidade', 'Polpa de cajá' => 'unidade',
        ];

        $nome = fake()->randomElement(array_keys($produtos));

        return [
            'nome' => $nome,
            'tipo' => $produtos[$nome],
            'preco' => fake()->randomFloat(2, 3, 60),
            'estoque' => fake()->numberBetween(0, 50),
            'descricao' => fake()->randomElement([
                'Direto do produtor de Boa Viagem.',
                'Produção artesanal do sertão central.',
                'Colhido nesta semana.',
                'Produto da agricultura familiar.',
                null,
            ]),
        ];
    }

    /**
     * Estado extra: um produto esgotado. Uso: Produto::factory()->esgotado()->create()
     */
    public function esgotado(): static
    {
        return $this->state(fn (array $attributes) => ['estoque' => 0]);
    }
}
