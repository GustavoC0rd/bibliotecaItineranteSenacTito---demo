<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="public/assets/style.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js.acoes.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>
    <main>
        <div class="container-form">
            <div class="forms">
                <h3 class="titulo-form">Cadastre-se e acesse a Biblioteca Itinerante SENAC-TITO</h3>
                <!-- <span id="alertMsg"></span> -->
                <form class="card-cadastro">
                    <div>
                        <label for="name" class="text-form">Nome</label><br>
                        <input class="design-input" type="text" name="name" id="name"
                            placeholder="Digite seu nome completo">
                    </div>
                    <div>
                        <label for="email" class="text-form">E-mail</label><br>
                        <input class="design-input" type="email" name="email" id="email" placeholder="Digite seu email">
                    </div>
                    <div>
                        <label for="whatsapp" class="text-form">Whatsapp</label><br>
                        <input class="design-input" type="text" name="whatsapp" id="whatsapp"
                            placeholder="Digite seu Whatsapp">
                    </div>
                    <div>
                        <label for="cpf" class="text-form">CPF</label><br>
                        <input class="design-input" type="text" name="cpf" id="cpf" placeholder="Digite seu CPF">
                    </div>
                    <div class="label-password">
                        <label for="password" class="text-form">Senha</label><br>
                        <input class="design-input" type="text" name="password" id="password-user"
                            placeholder="Digite sua senha">
                        <i class="bi bi-eye-fill" id="btn-show" onclick="verSenha()"></i>
                    </div>
                    <div class="label-password">
                        <label for="confirm-password" class="text-form">Confirmação de Senha</label><br>
                        <input class="design-input" type="text" name="confirm-password" id="confirm-password"
                            placeholder="Confirme sua senha">
                        <i class="bi bi-eye-fill" id="btn-confirm-show" onclick="verConfirmSenha()"></i>
                    </div>
                    <div>
                        <input type="hidden" name="fxLogin" id="fxLogin" value="Cadastrar">
                        <button type="button" id="cad-btn" class="design-input">Cadastrar</button>
                    </div>
                    <div class="text-form links-card-cadastro">
                        <p>Ja possui uma conta?</p>
                        <a class="link-cadastro" href="index.php">Faça seu Login aqui</a>
                    </div>
                </form>
            </div>
        </div>

        <div id="modal-alert" style="display:none;">
            <div class="modal-content">
                <p>Preencha todos os campos antes de continuar</p>
                <span class="close-btn">×</span>
            </div>
        </div>



        <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Mensagem</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalMessage">
                        <!-- A mensagem de sucesso ou erro será exibida aqui -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>

</html>