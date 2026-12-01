@extends('layouts.app')

@section('titulo', 'Editar ' . $produto->nome)

@section('conteudo')
    <h1>Editar: {{ $produto->nome }}</h1>

    <form method="POST" action="{{ route('produtos.update', $produto) }}">
        @csrf
        @method('PUT')   {{-- o HTML só envia GET e POST; isto vira PUT no Laravel --}}
        @include('produtos.form-campos', ['produto' => $produto])
        <button>Salvar alterações</button>
    </form>

    <p><a href="{{ route('produtos.show', $produto) }}">Cancelar</a></p>
@endsection
