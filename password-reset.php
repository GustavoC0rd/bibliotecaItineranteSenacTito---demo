<?php
$idRec = $_GET['idRec']
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="public/assets/style.css">
</head>

<body>
    <main>
        <div class="container-form">
            <div class="forms">
                <h1 class="titulo-form">Recuperação de Senha </h1>
                <span id="alertMsg"></span>
                <div id="form-user-login">
                    <div>
                        <label class="text-form">Email</label><br>
                        <input class="design-input" type="text" name="user-login" id="user-login">
                    </div>
                    <div class="label-password">
                        <label class="text-form">Senha</label><br>
                        <input class="design-input" type="text" name="user-password" id="password-user">
                        <i class="bi bi-eye-fill" id="btn-show" onclick="verSenha()"></i>
                    </div>
                    <div class="label-password">
                        <label class="text-form">Confirmar Senha</label><br>
                        <input class="design-input" type="text" name="user-confirm-password" id="user-confirm-password">
                        <i class="bi bi-eye-fill" id="btn-show" onclick="verSenha()"></i>
                    </div>
                    <input type="hidden" name="idRec" id="idRec" value="<?=$idRec?>">
                    <input type="hidden" name="fxLogin" id="fxLogin" value="PasswordReset">

                    <button class="design-input" type="button" onclick="resetLogin()">Recuperar Senha</button>
                </div>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="js.acoes.js"></script>
    </main>
</body>

</html>