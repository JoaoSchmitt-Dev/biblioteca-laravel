<h1>Editar Livro</h1>

<form action="{{ route('books.update', $book) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Título:</label>
    <input type="text" name="titulo_livro" value="{{ $book->titulo_livro }}">

    <br><br>

    <label>Categoria:</label>
    <input type="text" name="categoria" value="{{ $book->categoria }}">

    <br><br>

    <label>Número de páginas:</label>
    <input type="number" name="numero_paginas" value="{{ $book->numero_paginas }}">

    <br><br>

    <label>Autor:</label>
    <select name="author_id">
        @foreach ($authors as $author)
        <option value="{{ $author->id }}"
            @selected($book->author_id == $author->id)>
            {{ $author->nome }}
        </option>
        @endforeach
    </select>

    <br><br>

    <button type="submit">Atualizar</button>
</form>