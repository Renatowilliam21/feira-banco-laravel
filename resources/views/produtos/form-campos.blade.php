{{-- Campos do formulário, usados no create e no edit.
     $produto é opcional: no create ele não existe; no edit ele traz os valores atuais. --}}

<label>Nome
    <input name="nome" value="{{ old('nome', $produto->nome ?? '') }}">
</label>
@error('nome') <small class="erro">{{ $message }}</small> @enderror

<label>Tipo
    <select name="tipo">
        @php $tipo = old('tipo', $produto->tipo ?? 'peso'); @endphp
        <option value="peso" @selected($tipo === 'peso')>Por kg</option>
        <option value="unidade" @selected($tipo === 'unidade')>Por unidade</option>
    </select>
</label>
@error('tipo') <small class="erro">{{ $message }}</small> @enderror

<label>Preço (R$)
    <input name="preco" value="{{ old('preco', $produto->preco ?? '') }}">
</label>
@error('preco') <small class="erro">{{ $message }}</small> @enderror

<label>Estoque
    <input name="estoque" value="{{ old('estoque', $produto->estoque ?? 0) }}">
</label>
@error('estoque') <small class="erro">{{ $message }}</small> @enderror

<label>Descrição
    <textarea name="descricao" rows="3">{{ old('descricao', $produto->descricao ?? '') }}</textarea>
</label>
@error('descricao') <small class="erro">{{ $message }}</small> @enderror
