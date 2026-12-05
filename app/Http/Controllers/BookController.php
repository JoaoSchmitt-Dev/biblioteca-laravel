<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Author;


class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Listar todos os livros 

        $books = Book::all();

        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Formulario para criar um livro
        $authors = Author::all();

        return view('books.create', compact('authors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Salvar um livro 

        $validated = $request->validate([
            'titulo_livro' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'numero_paginas' => 'required|integer|min:1',
            'author_id' => 'required|integer|exists:authors,id'
        ]);

        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Livro cadastrado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //Mostrar um livro especifico

        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        //Editar um livro
        $authors = Author::all();

        return view('books.edit', compact('book', 'authors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        //Atualizar um livro

        $validated = $request->validate([
            'titulo_livro' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'numero_paginas' => 'required|integer|min:1',
            'author_id' => 'required|integer|exists:authors,id'
        ]);

        $book->update($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Livro atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        //Deleta um livro 

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Livro excluído com sucesso.');
    }
}
