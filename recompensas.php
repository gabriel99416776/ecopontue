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

    <style>
        body {
            background: #f4f9f7;
            font-family: Arial, Helvetica, sans-serif;
        }

        .container-recompensas {
            max-width: 900px;
            margin: auto;
            padding: 30px 20px;
        }

        /* Saldo */
        .saldo-box {
            background: linear-gradient(135deg, #00a65a, #03c77c);
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }

        .saldo-box h1 {
            font-size: 48px;
            margin: 0;
            font-weight: bold;
        }

        .saldo-box p {
            font-size: 15px;
            margin-top: 5px;
        }

        /* Grid de recompensas */
        .rewards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 18px;
        }

        .reward-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            padding: 15px;
            text-align: center;
            transition: .2s;
            cursor: pointer;
        }

        .reward-card:hover {
            transform: scale(1.04);
        }

        .reward-card img {
            max-width: 100%;
            border-radius: 8px;
            height: 150px;
            object-fit: cover;
        }

        .reward-title {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
        }

        .reward-points {
            color: #08a15c;
            font-size: 15px;
            font-weight: bold;
            margin: 6px 0;
        }

        .btn-resgatar {
            background: #08a15c;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 8px;
            width: 100%;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-resgatar:hover {
            background: #07d06f;
        }
    </style>

    <div class="container-recompensas">
        <?php
        if ($logado) {
            $query = $conn->prepare("SELECT * FROM users WHERE id = ?");;
            $query->bind_param("i", $_SESSION['id_user']);
            $query->execute();
            $result = $query->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {



        ?>
                    <!-- SALDO DO USUÁRIO -->
                    <div class="saldo-box">
                        <p>Seu saldo de pontos</p>
                        <h1><?= $row['pontos_gerais'] ?> pts</h1>
                    </div>
            <?php }
            } ?>
            <!-- LISTA DE RECOMPENSAS -->
            <div class="rewards-grid">

                <div class="reward-card">
                    <img src="https://i.imgur.com/Rn2fTJD.jpg">
                    <div class="reward-title">TV LG 55"</div>
                    <div class="reward-points">10.000 pontos</div>
                    <button class="btn-resgatar">Resgatar</button>
                </div>

                <div class="reward-card">
                    <img src="https://i.imgur.com/S2qv7UB.jpg">
                    <div class="reward-title">PlayStation 5</div>
                    <div class="reward-points">14.500 pontos</div>
                    <button class="btn-resgatar">Resgatar</button>
                </div>

                <div class="reward-card">
                    <img src="https://i.imgur.com/6wFJ3Jr.jpg">
                    <div class="reward-title">AirFryer Mondial</div>
                    <div class="reward-points">3.200 pontos</div>
                    <button class="btn-resgatar">Resgatar</button>
                </div>

                <div class="reward-card">
                    <img src="https://i.imgur.com/gKwpJ5w.jpg">
                    <div class="reward-title">Echo Dot Alexa</div>
                    <div class="reward-points">5.000 pontos</div>
                    <button class="btn-resgatar">Resgatar</button>
                </div>

                <div class="reward-card">
                    <img src="https://i.imgur.com/IwcNEoi.jpg">
                    <div class="reward-title">Vale compras R$100</div>
                    <div class="reward-points">2.000 pontos</div>
                    <button class="btn-resgatar">Resgatar</button>
                </div>

                <div class="reward-card">
                    <img src="https://i.imgur.com/e3RW7ng.jpg">
                    <div class="reward-title">Fone Bluetooth</div>
                    <div class="reward-points">1.400 pontos</div>
                    <button class="btn-resgatar">Resgatar</button>
                </div>

            </div>
    </div>
<?php
        } else {
?>
    <div class="alert alert-warning d-flex align-items-center" role="alert">
        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Warning:">
            <use xlink:href="#exclamation-triangle-fill" />
        </svg>
        <div>
            Por favor, faça login para acessar suas recompensas.
        </div>
    </div>
<?php
        }
?>



<!-- Bootstrap 5.3 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>