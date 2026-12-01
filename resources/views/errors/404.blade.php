@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <h1>Essa página não existe na Feira</h1>
    <p>O endereço <code>/{{ request()->path() }}</code> não foi encontrado.</p>
    <p><a class="botao" href="{{ route('produtos.index') }}">Ver os produtos</a></p>
@endsection