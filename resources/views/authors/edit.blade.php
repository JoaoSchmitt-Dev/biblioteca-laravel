<h1>Editar Autor</h1>

<form action="{{ route('authors.update', $author) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nome:</label>
    <input type="text" name="nome" value="{{ $author->nome }}">

    <br><br>

    <label>Data de nascimento:</label>
    <input type="date" name="data_nascimento" value="{{ $author->data_nascimento }}">

    <br><br>

    <button type="submit">Atualizar</button>
</form>