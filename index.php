<?php
include 'bd.php';
session_start(); // precisa existir para acessar $_SESSION

$logado = isset($_SESSION['id_user']); // usuario_id é o id do login do usuário cadastrado
$permissao = $_SESSION['permissao'] ?? null;




$queryColetas = $conn->query("SELECT COUNT(*) AS total_coletas FROM coletas");
$totalColetas = $queryColetas->fetch_assoc()['total_coletas'];

// total de usuários
$queryUsuarios = $conn->query("SELECT COUNT(*) AS total_usuarios FROM users");
$totalUsuarios = $queryUsuarios->fetch_assoc()['total_usuarios'];
?>



<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar Offcanvas</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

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


        /* HERO */
        .hero {
            background: url("assets/section-primaria.jpg") center/cover no-repeat;
            height: 70vh;
            display: flex;
            align-items: center;
            color: #fff;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
        }

        .hero .content {
            position: relative;
            z-index: 10;
        }

        /* CARDS */
        .info-card {
            border-radius: 20px;
            padding: 25px;
            background: #ffffff;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .info-card:hover {
            transform: translateY(-6px);
        }

        .counter-area {
            background: #eafee5;
            padding: 60px 0;
        }

        .counter-box {
            font-size: 40px;
            font-weight: 800;
            color: #2ecc71;
        }

        .registrar-coleta {
            text-align: center;

            margin: 50px auto 50px;


        }

        .registrar-coleta a {
            background-color: #0d6efd;
            color: #fff;
            padding: 12px 24px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            font-size: 20px;
            box-shadow: -10px 10px 0px -6px rgba(0, 0, 0, 1);
            -webkit-box-shadow: -10px 10px 0px -6px rgba(0, 0, 0, 1);
            -moz-box-shadow: -10px 10px 0px -6px rgba(0, 0, 0, 1);
        }

        .registrar-coleta a:hover {
            background-color: #28AB20;
            color: #fff;
            transition: .2s ease-in-out;
            box-shadow: 10px 10px 0px -6px rgba(0, 0, 0, 1);
            -webkit-box-shadow: 10px 10px 0px -6px rgba(0, 0, 0, 1);
            -moz-box-shadow: 10px 10px 0px -6px rgba(0, 0, 0, 1);
        }

        .alert {

            width: 40%;
            margin: 30px auto 30px;
        }

        @media (max-width: 900px) {
            .alert {
                width: 100%;
            }

        }


        @-webkit-keyframes scroll {
            0% {
                -webkit-transform: translateX(0);
                transform: translateX(0);
            }

            100% {
                -webkit-transform: translateX(calc(-250px * 7));
                transform: translateX(calc(-250px * 7));
            }
        }

        @keyframes scroll {
            0% {
                -webkit-transform: translateX(0);
                transform: translateX(0);
            }

            100% {
                -webkit-transform: translateX(calc(-250px * 7));
                transform: translateX(calc(-250px * 7));
            }
        }

        .client-slider {
            background: white;
            box-shadow: 0px 0px 30px -1px rgba(0, 0, 0, 0.75);
            -webkit-box-shadow: 0px 0px 30px -1px rgba(0, 0, 0, 0.75);
            -moz-box-shadow: 0px 0px 30px -1px rgba(0, 0, 0, 0.75);
            height: 100px;
            margin: auto;
            overflow: hidden;
            border-radius: 30px;
            position: relative;
        }

        .client-slider::before,
        .client-slider::after {
            background: -webkit-gradient(linear, left top, right top, from(white), to(rgba(255, 255, 255, 0)));
            background: linear-gradient(to right, white 0%, rgba(255, 255, 255, 0) 100%);
            content: "";
            height: 100px;
            position: absolute;
            width: 200px;
            z-index: 2;
        }

        .client-slider::after {
            right: 0;
            top: 0;
            -webkit-transform: rotateZ(180deg);
            transform: rotateZ(180deg);
        }

        .client-slider::before {
            left: 0;
            top: 0;
        }

        .client-slider .client-slide-track {
            -webkit-animation: scroll 40s linear infinite;
            animation: scroll 40s linear infinite;
            display: -webkit-box;
            display: flex;
            width: calc(250px * 14);
        }

        .client-slider .client-slide {
            height: 100px;
            width: 250px;
        }

        .counter-section-parceiro {

            padding: 60px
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

    <!-- OFFCANVAS MENU MOBILE -->
    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="menuMobile">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            <ul class="navbar-nav gap-3">
                <li class="nav-item"><a class="nav-link text-white" href="#">Início</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Rank</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Desafios</a></li>
                <li class="nav-item">
                    <a class="btn-login mt-3 d-inline-block" href="#">Login</a>
                </li>
            </ul>
        </div>
    </div>
    <!-- HERO -->
    <section class="hero">
        <div class="container text-center content">
            <h1 class="display-4 fw-bold">Ajude o planeta. Ganhe pontos.</h1>
            <p class="lead">
                Registre coletas de lixo, complete desafios e suba no ranking eco!
            </p>

            <a href="#como-funciona" class="btn btn-success btn-lg rounded-pill px-5 mt-3">Começar Agora</a>
        </div>
    </section>

    <!-- COMO FUNCIONA -->
    <section class="container my-5" id="como-funciona">
        <h2 class="text-center fw-bold mb-4">Como Funciona?</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card text-center">
                    <img
                        src="https://cdn-icons-png.flaticon.com/512/3062/3062634.png"
                        width="70" />
                    <h4 class="mt-3 fw-bold">1. Recolha o Lixo</h4>
                    <p>Ajude o meio ambiente coletando resíduos recicláveis.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card text-center">
                    <img
                        src="https://cdn-icons-png.flaticon.com/512/1048/1048941.png"
                        width="70" />
                    <h4 class="mt-3 fw-bold">2. Envie uma Foto</h4>
                    <p>
                        Tire uma foto comprovando a coleta. Nossa equipe valida a foto em até 1 hora.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card text-center">
                    <img
                        src="https://cdn-icons-png.flaticon.com/512/9298/9298980.png"
                        width="70" />
                    <h4 class="mt-3 fw-bold">3. Ganhe Pontos</h4>
                    <p>Suba no ranking, complete desafios e resgate prêmios.</p>
                </div>
            </div>
        </div>
        <div class="registrar-coleta">

            <div class="registrar-coleta">
                <?php if ($logado) { ?>
                    <a href="registrar_coleta.php">Registre aqui sua coleta</a>
                <?php } else { ?>
                    <a href="login.php" style="background:#6c757d; cursor:not-allowed;">Faça login para registrar</a>

                    <!-- ALERTA BOOTSTRAP -->
                    <div class="alert alert-danger d-flex align-items-center" role="alert" style="">
                        <svg class="bi flex-shrink-0 me-2" width="20" height="20" role="img" aria-label="Danger:">
                            <use xlink:href="#exclamation-triangle-fill" />
                        </svg>
                        <div>
                            Você precisa estar logado para registrar coletas.
                        </div>
                    </div>

                <?php } ?>
            </div>


        </div>

    </section>

    <!-- CONTADORES -->
    <!-- CONTADORES -->
    <section class="counter-area text-center">
        <div class="container">
            <h2 class="fw-bold mb-4">Impacto do EcoPontue</h2>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="counter-box">
                        <?= number_format($totalColetas, 0, ',', '.'); ?>
                    </div>
                    <p style="font-weight: bold;">Itens Reciclados</p>
                </div>

                <div class="col-md-6">
                    <div class="counter-box">
                        <?= number_format($totalUsuarios, 0, ',', '.'); ?>
                    </div>
                    <p style="font-weight: bold;">Usuários cadastrados</p>
                </div>
            </div>
        </div>
    </section>



    <section class="counter-section-parceiro text-center">
        <div class="container">
            <h2 class="fw-bold mb-4">Nossas Parceiras</h2>

            <div class="client-slider">
                <div class="client-slide-track">

                    <div class="client-slide">
                        <img src="assets/empresa1.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa2.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa3.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa4.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa5.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa6.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa7.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa1.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa2.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa3.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa4.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa5.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa6.png" height="100" width="250" alt="" />
                    </div>
                    <div class="client-slide">
                        <img src="assets/empresa7.png" height="100" width="250" alt="" />
                    </div>

                </div>
            </div>
        </div>
    </section>


    <?php include 'footer.php'; ?>
    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>