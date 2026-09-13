# Sistema de Biblioteca

Projeto desenvolvido em Laravel para gerenciamento de autores e livros, utilizando PostgreSQL como banco de dados.

## Tecnologias utilizadas

- PHP
- Laravel
- PostgreSQL
- Blade
- Eloquent ORM
- Composer

## Funcionalidades

- CRUD de autores
- CRUD de livros
- Relacionamento entre autores e livros
- Seleção de autor no cadastro de livros
- Factories para geração de dados de teste
- Seeders para popular o banco de dados

## Relacionamentos

O sistema possui um relacionamento 1:N entre autores e livros.

- Um autor pode possuir vários livros (`hasMany`)
- Um livro pertence a um autor (`belongsTo`)

## Perguntas de reflexão

### 1. Qual parte do exercício foi mais difícil de entender?

A parte mais difícil foi entender os Controllers, principalmente a diferença entre a função do Controller e a função do Eloquent, além de como os relacionamentos entre os Models são utilizados.

### 2. Qual o caminho de uma requisição até os dados aparecerem na tela?

A requisição sai do navegador, passa pela rota definida no web.php e chega ao Controller. O Controller utiliza o Model e o Eloquent para acessar o banco de dados. Depois, os dados são enviados para uma View Blade, que gera o HTML exibido no navegador.

### 3. O que faria para adicionar uma terceira entidade?

Eu seguiria a mesma estrutura utilizada para Author e Book, criando migration, Model, relacionamentos, Controller, rotas, Views, Factory e Seeder para a nova entidade.