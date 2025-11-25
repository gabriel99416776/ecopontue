<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar Offcanvas</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/logo.png">

            </a>

            <!-- BOTÃO OFFCANVAS (aparece no mobile) -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMobile">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- MENU NORMAL (desktop) -->
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto align-items-center gap-3">
                    <li class="nav-item"><a class="nav-link" href="#">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Rank</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Desafios</a></li>
                    <li class="nav-item">
                        <a class="btn-login" href="#">Login</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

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

            <a href="#" class="btn btn-success btn-lg rounded-pill px-5 mt-3">Começar Agora</a>
        </div>
    </section>

    <!-- COMO FUNCIONA -->
    <section class="container my-5">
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
    </section>

    <!-- CONTADORES -->
    <section class="counter-area text-center">
        <div class="container">
            <h2 class="fw-bold mb-4">Impacto do EcoPontue</h2>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="counter-box">12.450</div>
                    <p>Itens coletados</p>
                </div>

                <div class="col-md-4">
                    <div class="counter-box">3.980</div>
                    <p>Usuários ativos</p>
                </div>

                <div class="col-md-4">
                    <div class="counter-box">27</div>
                    <p>Mutirões realizados</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>