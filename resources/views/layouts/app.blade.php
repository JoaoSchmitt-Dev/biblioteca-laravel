<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Biblioteca')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header>

        <h1>Biblioteca</h1>

        <nav>

            <a href="{{ route('books.index') }}">
                Livros
            </a>

            <a href="{{ route('authors.index') }}">
                Autores
            </a>

            @auth

            <span>
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="botao botao-excluir">
                    Sair
                </button>
            </form>

            @endauth

        </nav>

    </header>

    <main>

        @if (session('success'))

        <div class="mensagem-sucesso">
            {{ session('success') }}
        </div>

        @endif

        @yield('content')

    </main>

    <div id="modal-exclusao" class="modal">

        <div class="modal-conteudo">

            <h3>Confirmar exclusão</h3>

            <p id="modal-mensagem">
                Tem certeza que deseja excluir este registro?
            </p>

            <div class="modal-acoes">

                <button
                    type="button"
                    id="cancelar-exclusao"
                    class="botao botao-secundario">
                    Cancelar
                </button>

                <button
                    type="button"
                    id="confirmar-exclusao"
                    class="botao botao-excluir">
                    Excluir
                </button>

            </div>

        </div>

    </div>

    <script>
        const modal = document.getElementById('modal-exclusao');
        const mensagemModal = document.getElementById('modal-mensagem');
        const botaoCancelar = document.getElementById('cancelar-exclusao');
        const botaoConfirmar = document.getElementById('confirmar-exclusao');

        let formularioSelecionado = null;

        document.querySelectorAll('.form-excluir').forEach(formulario => {

            formulario.addEventListener('submit', function(event) {

                event.preventDefault();

                formularioSelecionado = formulario;

                mensagemModal.textContent =
                    formulario.dataset.mensagem;

                modal.classList.add('modal-visivel');
            });

        });

        botaoCancelar.addEventListener('click', function() {

            modal.classList.remove('modal-visivel');

            formularioSelecionado = null;
        });

        botaoConfirmar.addEventListener('click', function() {

            if (formularioSelecionado) {
                formularioSelecionado.submit();
            }

        });

        modal.addEventListener('click', function(event) {

            if (event.target === modal) {

                modal.classList.remove('modal-visivel');

                formularioSelecionado = null;
            }

        });
    </script>
    
</body>

</html>