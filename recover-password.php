<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha</title>
    <link rel="stylesheet" href="public/assets/style.css">
</head>

<body>
    <!-- <img class="img-fundo" src="public_html/midias/midia-senac.jpeg"> -->

    <main>

        <div id="form-recover-password" class="container-form">
            <div class="forms">
                <h1>Recuperação de senha</h1>
                <span id="alertMsg"></span>
                <div>
                    <label for="login-user" class="text-form">E-mail</label>
                    <input class="design-input" type="text" name="login-user" id="login-user" placeholder="Digite seu email" required>
                    <input type="hidden" name="fxLogin" id="fxLogin" value="Recuperar">
                    <button class="design-input" onclick="recLogin()">Recuperar</button>
                </div>
                <a href="index.php" class="link-cadastro">Login</a><br>
                <a href="register-user.php" class="link-cadastro">Cadastrar usuario</a>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js.acoes.js"></script>

</body>