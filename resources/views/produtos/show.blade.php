@extends('layouts.app')

@section('titulo', $produto->nome)

@section('conteudo')
    <h1>{{ $produto->nome }}</h1>

    <p><strong>Código:</strong> {{ $produto->id }}</p>
    <p><strong>Tipo:</strong> {{ $produto->tipoFormatado() }}</p>
    <p><strong>Preço:</strong> R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>
    <p><strong>Estoque:</strong> {{ $produto->estoque }}</p>
    <p><strong>Descrição:</strong> {{ $produto->descricao ?? 'Sem descrição.' }}</p>
    <p><small>Cadastrado em {{ $produto->created_at->format('d/m/Y H:i') }}
        · Alterado em {{ $produto->updated_at->format('d/m/Y H:i') }}</small></p>

    <a class="botao" href="{{ route('produtos.edit', $produto) }}">Editar</a>
    <form method="POST" action="{{ route('produtos.destroy', $produto) }}" style="display:inline"
          onsubmit="return confirm('Excluir {{ $produto->nome }}?')">
        @csrf
        @method('DELETE')
        <button class="botao-perigo">Excluir</button>
    </form>

    <p><a href="{{ route('produtos.index') }}">Voltar para a lista</a></p>
@endsection
