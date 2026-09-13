<h1>Cadastrar Livro</h1>

<form action="{{ route('books.store') }}" method="POST">
    @csrf

    <label>Título:</label>
    <input type="text" name="titulo_livro">

    <br><br>

    <label>Categoria:</label>
    <input type="text" name="categoria">

    <br><br>

    <label>Número de páginas:</label>
    <input type="number" name="numero_paginas">

    <br><br>

    <label>Autor:</label>
    <select name="author_id">
        @foreach ($authors as $author)
        <option value="{{ $author->id }}">
            {{ $author->nome }}
        </option>
        @endforeach
    </select>

    <br><br>

    <button type="submit">Salvar</button>
</form>