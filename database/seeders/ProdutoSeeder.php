<?php

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    public function run(): void
    {
        // Dois produtos fixos, sempre iguais (bons para testar)
        Produto::create([
            'nome' => 'Queijo coalho',
            'tipo' => 'peso',
            'preco' => 38.00,
            'estoque' => 12,
            'descricao' => 'Feito na fazenda Pitombeira.',
        ]);

        Produto::create([
            'nome' => 'Rapadura',
            'tipo' => 'unidade',
            'preco' => 4.00,
            'estoque' => 0,
        ]);

        // E mais 18 gerados pela factory
        Produto::factory()->count(16)->create();
        Produto::factory()->count(2)->esgotado()->create();
    }
}
