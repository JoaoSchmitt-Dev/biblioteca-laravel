@extends('layouts.app')

@section('title', 'Cadastrar Autor')

@section('content')

<h2>Cadastrar Autor</h2>

<form
    action="{{ route('authors.store') }}"
    method="POST"
    class="formulario">
    @csrf

    <div class="campo">
        <label for="nome">Nome:</label>

        <input
            type="text"
            id="nome"
            name="nome"
            value="{{ old('nome') }}">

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
            value="{{ old('data_nascimento') }}">

        @error('data_nascimento')
        <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="botao botao-principal">
        Salvar
    </button>

    <a href="{{ route('authors.index') }}" class="botao botao-secundario">
        Cancelar
    </a>

</form>

@endsection