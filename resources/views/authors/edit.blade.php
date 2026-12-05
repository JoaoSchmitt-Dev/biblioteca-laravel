@extends('layouts.app')

@section('title', 'Editar Autor')

@section('content')

<h2>Editar Autor</h2>

<form
    action="{{ route('authors.update', $author) }}"
    method="POST"
    class="formulario">
    @csrf
    @method('PUT')

    <div class="campo">
        <label for="nome">Nome:</label>

        <input
            type="text"
            id="nome"
            name="nome"
            value="{{ old('nome', $author->nome) }}">

        @error('nome')
        <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo">
        <label for="data_nascimento">Data de nascimento:</label>

        <input
            type="date"
            id="data_nascimento"
            name="data_nascimento"
            value="{{ old('data_nascimento', $author->data_nascimento) }}">

        @error('data_nascimento')
        <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="botao botao-principal">
        Atualizar
    </button>

    <a href="{{ route('authors.index') }}" class="botao botao-secundario">
        Cancelar
    </a>

</form>

@endsection