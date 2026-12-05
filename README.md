# Sistema de Biblioteca

Projeto desenvolvido em Laravel para gerenciamento de autores e livros, utilizando PostgreSQL como banco de dados.

O sistema permite realizar o cadastro, consulta, edição e exclusão de autores e livros por meio de uma interface web responsiva. Também possui autenticação de usuários, validação de dados e controle de acesso às rotas do sistema.

## Tecnologias utilizadas

- PHP
- Laravel
- PostgreSQL
- Blade
- Eloquent ORM
- HTML
- CSS
- JavaScript
- Composer
- Git
- GitHub

## Funcionalidades

- Login de usuários
- Logout de usuários
- Proteção de rotas utilizando middleware de autenticação
- CRUD completo de autores
- CRUD completo de livros
- Relacionamento entre autores e livros
- Seleção de autor no cadastro e edição de livros
- Validação dos dados antes do armazenamento
- Mensagens de erro de validação em português
- Mensagens de sucesso após cadastro, edição e exclusão
- Confirmação personalizada antes da exclusão de registros
- Interface responsiva
- Media Queries para adaptação da interface em diferentes tamanhos de tela
- Factories para geração de dados de teste
- Seeders para popular o banco de dados

## Autenticação

O sistema possui autenticação de usuários utilizando os recursos de autenticação e sessão do Laravel.

As rotas responsáveis pelo gerenciamento de autores e livros estão protegidas pelo middleware `auth`.

Caso um usuário não autenticado tente acessar uma dessas rotas, ele será redirecionado para a página de login.

Após realizar o login corretamente, o usuário pode acessar as funcionalidades do sistema.

Também é possível realizar logout, encerrando a sessão do usuário.

## Validação de dados

Os dados enviados pelos formulários são validados nos Controllers antes de serem armazenados ou atualizados no banco de dados.

Entre as validações utilizadas estão:

- Campos obrigatórios
- Validação de texto
- Validação de datas
- Validação de números inteiros
- Limite máximo de caracteres
- Número mínimo de páginas
- Verificação da existência do autor relacionado ao livro

Quando uma validação não é atendida, o sistema apresenta uma mensagem informando o problema ao usuário.

## Interface

A interface foi desenvolvida utilizando Blade, HTML e CSS.

O sistema possui:

- Cabeçalho de navegação
- Formulários estilizados
- Botões de cadastro, edição e exclusão
- Mensagens de sucesso e erro
- Modal personalizado para confirmação de exclusão
- Layout adaptável para dispositivos móveis

A responsividade foi implementada utilizando `@media queries` no CSS.

## Relacionamentos

O sistema possui um relacionamento 1:N entre autores e livros.

- Um autor pode possuir vários livros (`hasMany`)
- Um livro pertence a um autor (`belongsTo`)

Dessa forma, cada livro possui um autor relacionado por meio do campo `author_id`.

## Estrutura básica da aplicação

O projeto segue a organização MVC utilizada pelo Laravel.

O fluxo principal da aplicação é:

```text
Navegador
   ↓
Rotas
   ↓
Controller
   ↓
Model / Eloquent
   ↓
PostgreSQL
   ↓
Controller
   ↓
View Blade
   ↓
Navegador
```

### Routes

As rotas web da aplicação estão definidas em:

```text
routes/web.php
```

Elas direcionam as requisições para os Controllers responsáveis.

### Controllers

Os principais Controllers são:

```text
AuthorController
BookController
AuthController
```

O `AuthorController` é responsável pelas operações relacionadas aos autores.

O `BookController` é responsável pelas operações relacionadas aos livros.

O `AuthController` é responsável pelo login e logout dos usuários.

### Models

Os principais Models são:

```text
Author
Book
User
```

Os Models utilizam o Eloquent ORM para realizar a comunicação com o banco de dados.

### Views

As interfaces são desenvolvidas utilizando Blade e estão organizadas principalmente em:

```text
resources/views/authors
resources/views/books
resources/views/auth
resources/views/layouts
```

## Banco de dados

O projeto utiliza PostgreSQL como banco de dados relacional.

As principais entidades utilizadas são:

- Usuários
- Autores
- Livros

O Laravel utiliza migrations para definir a estrutura das tabelas do banco de dados.

## Executando o projeto

Após configurar o projeto e o banco de dados, as migrations podem ser executadas com:

```bash
php artisan migrate
```

Para iniciar o servidor de desenvolvimento:

```bash
php artisan serve
```

Por padrão, a aplicação poderá ser acessada em:

```text
http://127.0.0.1:8000
```

Ao acessar a aplicação sem estar autenticado, o usuário será direcionado para a página de login.

## Perguntas de reflexão

### 1. Qual parte do exercício foi mais difícil de entender?

A parte mais difícil foi entender os Controllers, principalmente a diferença entre a função do Controller e a função do Eloquent, além de como os relacionamentos entre os Models são utilizados.

Também foi importante compreender como as rotas, autenticação, validações e Views trabalham em conjunto dentro do fluxo da aplicação.

### 2. Qual o caminho de uma requisição até os dados aparecerem na tela?

A requisição sai do navegador, passa pela rota definida no `web.php` e chega ao Controller.

O Controller utiliza o Model e o Eloquent para acessar o banco de dados PostgreSQL.

Depois, os dados são enviados para uma View Blade, que gera o HTML exibido no navegador.

De forma resumida:

```text
Navegador → Rota → Controller → Model/Eloquent → Banco de dados → View Blade → Navegador
```

### 3. O que faria para adicionar uma terceira entidade?

Eu seguiria a mesma estrutura utilizada para `Author` e `Book`, criando:

- Migration
- Model
- Relacionamentos
- Controller
- Rotas
- Views
- Factory
- Seeder

Também adicionaria as validações necessárias e, caso a nova entidade tivesse relacionamento com as existentes, configuraria esse relacionamento nos Models e no banco de dados.