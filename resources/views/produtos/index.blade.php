@extends('layouts.app')

@section('titulo', 'Produtos')

@section('conteudo')
    <h1>Produtos</h1>

    <table>
        <tr>
            <th>Nome</th><th>Tipo</th><th>Preço</th><th>Estoque</th>
        </tr>
        @forelse ($produtos as $produto)
            <tr>
                <td>{{ $produto['nome'] }}</td>
                <td>{{ $produto['tipo'] === 'peso' ? 'por kg' : 'por unidade' }}</td>
                <td>R$ {{ number_format($produto['preco'], 2, ',', '.') }}</td>
                <td>{{ $produto['estoque'] }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Nenhum produto cadastrado.</td></tr>
        @endforelse
    </table>
@endsection
