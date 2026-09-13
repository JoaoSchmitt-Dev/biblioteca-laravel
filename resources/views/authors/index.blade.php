<h1>Autores</h1>

@foreach ($authors as $author)

<p>{{ $author->nome }}</p>

<form action="{{ route('authors.destroy', $author) }}" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit">Excluir</button>
</form>

@endforeach