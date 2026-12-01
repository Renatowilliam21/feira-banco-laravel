@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <h1>Feira Digital do Sertão</h1>
    <p>Produtos direto do produtor de Boa Viagem e região.</p>
    <p><a class="botao" href="{{ route('produtos.index') }}">Ver produtos</a></p>
@endsection
