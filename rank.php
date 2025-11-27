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

    <!-- OFFCANVAS MENU MOBILE -->
    <?php

    $sql = "SELECT id, nome, pontos_gerais AS total_pontos 
        FROM users 
        ORDER BY pontos_gerais DESC 
        LIMIT 5";


    $result = $conn->query($sql);
    ?>

    <style>
        .ranking-card {
            max-width: 750px;
            margin: 40px auto;
            background: #ffffffbb;
            backdrop-filter: blur(6px);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 0 25px rgba(0, 0, 0, .12);
        }

        .ranking-header {
            background: linear-gradient(45deg, #28AB20, #6CE96C);
            color: #fff;
            padding: 18px;
            font-size: 26px;
            font-weight: 700;
        }

        .ranking-table tbody tr {
            transition: .2s;
        }

        .ranking-table tbody tr:hover {
            transform: scale(1.02);
            background: #f6fff5 !important;
        }

        .primeiro {
            background: #ffd70033 !important;
            font-weight: bold;
            font-size: 18px;
        }

        .segundo {
            background: #c0c0c033 !important;
            font-size: 17px;
        }

        .terceiro {
            background: #cd7f3233 !important;
            font-size: 17px;
        }

        .medalha {
            font-size: 25px;
        }
    </style>

    <div class="ranking-card">
        <div class="ranking-header">🏆 Ranking dos 5 que mais reciclam</div>

        <table class="table ranking-table text-center align-middle table-hover mb-0">
            <thead class="table-success">
                <tr>
                    <th>Posição</th>
                    <th>Usuário</th>
                    <th>Pontos</th>
                </tr>
            </thead>
            <tbody>
                <?php

                while ($row = $result->fetch_assoc()) {
                    $classePosicao = "";
                    if ($row['id'] == 1) {
                        $classePosicao = "🥇";
                    } elseif ($row['id'] == 2) {
                        $classePosicao = "🥈";
                    } elseif ($row['id'] == 3) {
                        $classePosicao = "🥉";
                    }

                ?>
                    <tr class="">
                        <td><span class="medalha"><?= $classePosicao ?><?= $row['id'] ?></span></td>
                        <td><b><?= $row['nome'] ?></b></td>
                        <td><b><?= $row['total_pontos'] ?></b></td>
                    </tr>
                <?php 
                } ?>
            </tbody>
        </table>
    </div>


    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>