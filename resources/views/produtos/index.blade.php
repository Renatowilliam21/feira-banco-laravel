@extends('layouts.app')

@section('titulo', 'Produtos')

@section('conteudo')
    <h1>Produtos</h1>
    <p>{{ $produtos->count() }} produto(s) cadastrado(s).</p>

    <table>
        <tr>
            <th>Nome</th><th>Tipo</th><th>Preço</th><th>Estoque</th>
        </tr>
        @forelse ($produtos as $produto)
            <tr>
                <td><a href="{{ route('produtos.show', $produto) }}">{{ $produto->nome }}</a></td>
                <td>{{ $produto->tipoFormatado() }}</td>
                <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                <td>
                    @if ($produto->estoque === 0)
                        <span class="esgotado">Esgotado</span>
                    @else
                        {{ $produto->estoque }}
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Nenhum produto cadastrado.</td></tr>
        @endforelse
    </table>
@endsection
