<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produtos = Produto::orderBy('nome')->get();

        return view('produtos.index', ['produtos' => $produtos]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('produtos.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate($this->regras());

        $produto = Produto::create($dados);   // INSERT INTO produtos ...

        return redirect()->route('produtos.index')
            ->with('sucesso', "Produto {$produto->nome} cadastrado!");
    }

    private function regras(): array
    {
        return [
            'nome' => 'required|min:3|max:100',
            'tipo' => 'required|in:peso,unidade',
            'preco' => 'required|numeric|min:0.01|max:999999.99',
            'estoque' => 'required|integer|min:0',
            'descricao' => 'nullable|max:500',
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(Produto $produto)
    {
        return view('produtos.show', ['produto' => $produto]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produto $produto)
    {
        return view('produtos.edit', ['produto' => $produto]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produto $produto)
    {
        $dados = $request->validate($this->regras());

        $produto->update($dados);   // UPDATE produtos SET ... WHERE id = ?

        return redirect()->route('produtos.show', $produto)
            ->with('sucesso', "Produto {$produto->nome} atualizado!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produto $produto)
    {
        $nome = $produto->nome;
        $produto->delete();   // DELETE FROM produtos WHERE id = ?

        return redirect()->route('produtos.index')
            ->with('sucesso', "Produto {$nome} excluído!");
    }
}
