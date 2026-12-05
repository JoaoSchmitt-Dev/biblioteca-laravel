@extends('layouts.app')

@section('title', 'Livros')

@section('content')

<h2>Livros</h2>

<a href="{{ route('books.create') }}" class="botao botao-principal">
    Cadastrar livro
</a>

@foreach ($books as $book)

<div class="item">

    <p>
        <strong>{{ $book->titulo_livro }}</strong>
        - {{ $book->categoria }}
        - {{ $book->numero_paginas }} páginas
        - {{ $book->author->nome }}
    </p>

    <div class="acoes">

        <a
            href="{{ route('books.edit', $book) }}"
            class="botao botao-editar">
            Editar
        </a>

        <form
            action="{{ route('books.destroy', $book) }}"
            method="POST"
            class="form-excluir"
            data-mensagem="Tem certeza que deseja excluir este livro?">
            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="botao botao-excluir">
                Excluir
            </button>
        </form>

    </div>

</div>

@endforeach

@endsection