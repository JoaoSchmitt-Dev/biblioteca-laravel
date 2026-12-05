<?php

return [

    'required' => 'O campo :attribute é obrigatório.',

    'email' => 'O campo :attribute deve ser um e-mail válido.',

    'date' => 'O campo :attribute deve ser uma data válida.',

    'string' => 'O campo :attribute deve ser um texto.',

    'integer' => 'O campo :attribute deve ser um número inteiro.',

    'numeric' => 'O campo :attribute deve ser um número.',

    'max' => [
        'string' => 'O campo :attribute não pode ter mais de :max caracteres.',
        'numeric' => 'O campo :attribute não pode ser maior que :max.',
    ],

    'min' => [
        'string' => 'O campo :attribute deve possuir pelo menos :min caracteres.',
        'numeric' => 'O campo :attribute deve ser pelo menos :min.',
    ],

    'attributes' => [
        'nome' => 'nome',
        'data_nascimento' => 'data de nascimento',
        'titulo_livro' => 'título do livro',
        'categoria' => 'categoria',
        'numero_paginas' => 'número de páginas',
        'author_id' => 'autor',
        'email' => 'e-mail',
        'password' => 'senha',
    ],

];
