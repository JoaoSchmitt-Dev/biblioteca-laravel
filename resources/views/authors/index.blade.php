@extends('layouts.app')

@section('title', 'Autores')

@section('content')

<h2>Autores</h2>

<a href="{{ route('authors.create') }}" class="botao botao-principal">
    Cadastrar autor
</a>

@foreach ($authors as $author)

<div class="item">

    <p>
        {{ $author->nome }}
    </p>

    <div class="acoes">

        <a
            href="{{ route('authors.edit', $author) }}"
            class="botao botao-editar">
            Editar
        </a>

        <form
            action="{{ route('authors.destroy', $author) }}"
            method="POST"
            class="form-excluir"
            data-mensagem="Tem certeza que deseja excluir este autor?">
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