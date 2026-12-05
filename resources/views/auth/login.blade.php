<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Biblioteca</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="pagina-login">

    <div class="login-card">

        <h1>Biblioteca</h1>

        <h2>Login</h2>

        <form
            method="POST"
            action="{{ route('login.entrar') }}"
            class="formulario">
            @csrf

            <div class="campo">

                <label for="email">
                    E-mail:
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}">

                @error('email')
                <p class="erro">
                    {{ $message }}
                </p>
                @enderror

            </div>

            <div class="campo">

                <label for="password">
                    Senha:
                </label>

                <input
                    type="password"
                    id="password"
                    name="password">

                @error('password')
                <p class="erro">
                    {{ $message }}
                </p>
                @enderror

            </div>

            <button
                type="submit"
                class="botao botao-principal">
                Entrar
            </button>

        </form>

    </div>

</body>

</html>