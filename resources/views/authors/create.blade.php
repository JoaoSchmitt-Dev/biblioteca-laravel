<h1>Cadastrar Autor</h1>

<form action="{{ route('authors.store') }}" method="POST">
    @csrf

    <label>Nome:</label>
    <input type="text" name="nome">

    <br><br>

    <label>Data de nascimento:</label>
    <input type="date" name="data_nascimento">

    <br><br>

    <button type="submit">Salvar</button>
</form>