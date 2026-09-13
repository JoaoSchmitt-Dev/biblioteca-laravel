<h1>Livros</h1>

@foreach ($books as $book)

<p>
    {{ $book->titulo_livro }}
    - {{ $book->categoria }}
    - {{ $book->numero_paginas }} páginas
    - {{ $book->author->nome }}
</p>

<form action="{{ route('books.destroy', $book) }}" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit">Excluir</button>
</form>

@endforeach