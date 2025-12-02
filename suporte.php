<?php
include 'bd.php';
session_start(); // precisa existir para acessar $_SESSION

$logado = isset($_SESSION['id_user']); // usuario_id é o id do login do usuário cadastrado

?>



<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar Offcanvas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            padding-top: 130px;
        }

        .btn-login {
            background-color: #0d6efd;
            color: #fff;
            padding: 6px 18px;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #0a58ca;
            color: #fff;
        }

        nav.navbar {
            position: fixed !important;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 999;

            border-bottom: 10px solid rgba(42, 252, 0, 0.3);

            /* From https://css.glass */
            background: rgba(188, 255, 167, 0.2);

            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.66);
            backdrop-filter: blur(4.2px);
            -webkit-backdrop-filter: blur(4.2px);
        }


        /* Itens do menu (DESKTOP) */
        nav .nav-link {
            color: #000 !important;
            font-weight: 600;
            font-size: 20px;
        }

        /* Itens do menu no hover */
        nav .nav-link:hover {
            color: #1d7a00 !important;
        }


        .suporte-card {
            background: #fff;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.10);
        }

        .suporte-title {
            font-size: 32px;
            font-weight: 700;
            color: #1f6d00;
            text-align: center;
        }

        .suporte-subtitle {
            font-size: 17px;
            text-align: center;
            color: #444;
            margin-bottom: 30px;
        }

        .btn-suporte {
            background-color: #1f6d00;
            color: white;
            font-size: 18px;
            padding: 10px;
            border-radius: 10px;
        }

        .btn-suporte:hover {
            background-color: #145200;
            color: white;
        }

        .icon-suporte {
            font-size: 55px;
            color: #1f6d00;
            margin-bottom: 20px;
        }
    </style>
</head>
<!-- Bootstrap Icons SVG -->
<svg xmlns="http://www.w3.org/2000/svg" style="display:none">
    <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
    </symbol>
</svg>

<body>

    <?php include 'menu.php'; ?>



    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="suporte-card">

                    <div class="text-center">
                        <i class="bi bi-headset icon-suporte"></i>
                        <h1 class="suporte-title">Central de Suporte</h1>
                        <p class="suporte-subtitle">
                            Estamos aqui para ajudar! Preencha o formulário abaixo e responderemos o mais rápido possível.
                        </p>
                    </div>

                    <form action="enviar_suporte.php" method="POST">

                        <?php if (!$logado) : ?>
                            <div class="alert alert-warning text-center p-2">
                                <i class="bi bi-exclamation-circle"></i> Você não está logado.
                            </div>
                        <?php endif; ?>
                        <?php if ($logado) : ?>
                          


                            <div class="mb-3">
                                <label class="form-label">Seu nome</label>
                                <input type="text" name="nome" class="form-control form-control-lg" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Seu e-mail</label>
                                <input type="email" name="email" class="form-control form-control-lg" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Assunto</label>
                                <input type="text" name="assunto" class="form-control form-control-lg" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mensagem</label>
                                <textarea name="mensagem" rows="5" class="form-control form-control-lg" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-suporte w-100 mt-3">
                                <i class="bi bi-send"></i> Enviar mensagem
                            </button>
                        <?php endif; ?>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>