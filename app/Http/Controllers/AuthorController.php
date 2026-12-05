<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Listar todos os autores

        $authors = Author::all();
        return view('authors.index', compact('authors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Formulario para Criar um autor
        return view('authors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Salvar um autor

        $validate = $request->validate([
            'nome' => 'required|string|max:255',
            'data_nascimento' => 'required|date'
        ]);

        Author::create($validate);

        return redirect()
            ->route('authors.index')
            ->with('success', 'Autor cadastrado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Author $author)
    {
        //Mostrar um Autor
        return view('authors.show', compact('author'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Author $author)
    {
        //Editar um autor

        return view('authors.edit', compact('author'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Author $author)
    {
        //Atualizar um autor

        $validate = $request->validate([
            'nome' => 'required|string|max:255',
            'data_nascimento' => 'required|date'
        ]);

        $author->update($validate);

        return redirect()
            ->route('authors.index')
            ->with('success', 'Autor atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        //Deletar um Autor

        $author->delete();

        return redirect()
            ->route('authors.index')
            ->with('success', 'Autor excluído com sucesso.');
    }
}
