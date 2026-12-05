@extends('layouts.app')

@section('title', 'Cadastrar Livro')

@section('content')

<h2>Cadastrar Livro</h2>

<form
    action="{{ route('books.store') }}"
    method="POST"
    class="formulario">
    @csrf

    <div class="campo">
        <label for="titulo_livro">Título:</label>

        <input
            type="text"
            id="titulo_livro"
            name="titulo_livro"
            value="{{ old('titulo_livro') }}">

        @error('titulo_livro')
        <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo">
        <label for="categoria">Categoria:</label>

        <input
            type="text"
            id="categoria"
            name="categoria"
            value="{{ old('categoria') }}">

        @error('categoria')
        <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo">
        <label for="numero_paginas">Número de páginas:</label>

        <input
            type="number"
            id="numero_paginas"
            name="numero_paginas"
            value="{{ old('numero_paginas') }}">

        @error('numero_paginas')
        <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo">
        <label for="author_id">Autor:</label>

        <select id="author_id" name="author_id">

            <option value="">
                Selecione um autor
            </option>

            @foreach ($authors as $author)
            <option
                value="{{ $author->id }}"
                {{ old('author_id') == $author->id ? 'selected' : '' }}>
                {{ $author->nome }}
            </option>
            @endforeach

        </select>

        @error('author_id')
        <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="botao botao-principal">
        Salvar
    </button>

    <a href="{{ route('books.index') }}" class="botao botao-secundario">
        Cancelar
    </a>

</form>

@endsection