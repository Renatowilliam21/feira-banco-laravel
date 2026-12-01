@extends('layouts.app')

@section('titulo', 'Cadastrar produto')

@section('conteudo')
    <h1>Cadastrar produto</h1>

    <form method="POST" action="{{ route('produtos.store') }}">
        @csrf
        @include('produtos.form-campos')
        <button>Salvar</button>
    </form>
@endsection
