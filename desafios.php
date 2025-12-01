<?php
include 'bd.php';
session_start(); // precisa existir para acessar $_SESSION

$logado = isset($_SESSION['id_user']); // usuario_id é o id do login do usuário cadastrado





if (isset($_POST['finalizar'])) {

    $id = $_POST['finalizar'];
    $uid = $_SESSION['id_user'];

    // verifica se já está finalizado
    $check = mysqli_query($conn, "
        SELECT finalizado FROM desafios_usuario 
        WHERE desafio_id='$id' AND user_id='$uid' AND finalizado=1
    ");

    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Você já resgatou esses pontos!');</script>";
        exit;
    }

    // pega os pontos do desafio
    $busca = mysqli_query($conn, "SELECT pontos FROM desafios WHERE id='$id'");
    $pontos = mysqli_fetch_assoc($busca)['pontos'];

    // soma apenas 1 vez
    mysqli_query($conn, "
        UPDATE users 
        SET pontos_gerais = pontos_gerais + $pontos 
        WHERE id='$uid'
    ");

    // marca como concluído
    mysqli_query($conn, "
        UPDATE desafios_usuario 
        SET finalizado = 1 
        WHERE desafio_id='$id' AND user_id='$uid'
    ");

    // evita reenviar o formulário
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}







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
        .desafios-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 10px;
        }

        .titulo-desafios {
            font-size: 32px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 25px;
            color: #237A0C;
        }

        .card-desafio {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 0 20px rgba(0, 0, 0, .09);
            padding: 20px;
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: .3s;
        }

        .card-desafio:hover {
            transform: scale(1.02);
        }

        .card-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .card-left img {
            width: 60px;
        }

        .desafio-info h3 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
        }

        .desafio-info p {
            margin: 4px 0;
            color: #555;
        }

        .progress {
            height: 10px;
            border-radius: 10px;
            background: #dcdcdc;
            overflow: hidden;
        }

        .progress-bar {
            background: #28AB20;
            width: 40%;
            /* porcentagem do progresso do desafio */
        }

        .recompensa {
            font-size: 16px;
            font-weight: 600;
            background: #e6ffe3;
            padding: 6px 10px;
            border-radius: 10px;
            color: #1b7a00;
        }

        .btn-desafio {
            background: #28AB20;
            color: #fff;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            transition: .2s;
        }

        .btn-desafio:hover {
            background: #1d8b0c;
        }

        /* Quando completo */
        .completo {
            filter: grayscale(0) brightness(1.1);
            background: #c5ffc1;
            border: 2px solid #28AB20;
        }

        .completo .btn-desafio {
            background: #1b7a00 !important;
        }

        .tag-completo {
            background: #28AB20;
            padding: 4px 10px;
            color: white;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
        }

        .card-desafio.concluido {
            background: #28a74522;
            border: 2px solid #28a745;
            transition: 0.4s;
        }

        .pendente-card {
            background: #fff3cd;
            border: 2px solid #ffca2c;
        }

        .aprovado-card {
            background: #c8fcca;
            border: 2px solid #28a745;
        }

        .reprovado-card {
            background: #ffcccc;
            border: 2px solid #d62828;
        }

        #toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4CAF50;
            color: #fff;
            padding: 15px 25px;
            border-radius: 6px;
            font-size: 17px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .3);
            opacity: 0;
            transform: translateX(50px);
            transition: .4s;
            z-index: 99999;
        }

        #toast.show {
            opacity: 1;
            transform: translateX(0);
        }
    </style>

    <div id="toast"></div>
    <div class="desafios-container">
        <?php
        if ($logado) {
        ?>
            <h2 class="titulo-desafios">🔥 Desafios do Dia</h2>

            <!-- DESAFIO 1 -->
            <?php
            $query = "SELECT * FROM desafios";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {

                    $desafio_id = $row['id'];
                    $meta = $row['quantidade_minima'];

                    // Conta quantas vezes o usuário já enviou esse desafio
                    $user_id = $_SESSION['id_user'];
                    $sqlProgresso = mysqli_query(
                        $conn,
                        "SELECT COUNT(*) AS total FROM desafios_usuario 
                                    WHERE user_id = '$user_id' AND desafio_id = '$desafio_id'"
                    );
                    $dados = mysqli_fetch_assoc($sqlProgresso);

                    $concluido = $dados['total']; // progresso atual
                    $porcentagem = min(100, ($concluido / $meta) * 100); // barra não passa de 100%

                    $completo = ($concluido >= $meta); // true quando o desafio for finalizado

                    $sqlPontuacao = mysqli_query(
                        $conn,
                        "SELECT pontos FROM desafios WHERE id = '$desafio_id'"
                    );
                    $pontosDesafio = mysqli_fetch_assoc($sqlPontuacao)['pontos'];

                    $sqlStatus = mysqli_query($conn, "
    SELECT status FROM desafios_usuario 
    WHERE user_id='$user_id' AND desafio_id='$desafio_id' 
    ORDER BY id DESC LIMIT 1
");
                    $status = mysqli_fetch_assoc($sqlStatus)['status'] ?? null;

                    $classeCard = "";
                    $botao = "";
                    // ==================== STATUS ====================

                    // ainda não concluiu meta
                    if ($concluido < $meta) {
                        $classeCard = "";
                        $botao = '
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal' . $desafio_id . '">
            Enviar desafio
        </button>';
                    }
                    // concluiu meta mas ainda está em verificação
                    elseif ($status == "pendente" || !$status) {
                        $classeCard = "pendente-card";
                        $botao = '<button class="btn btn-warning w-100" disabled>⏳ Em análise</button>';
                    }
                    // aprovado → libera os pontos para resgatar
                    elseif ($status == "concluido") {
                        $classeCard = "aprovado-card";
                        $botao = "
        <button onclick=\"resgatarPontos($desafio_id, $pontosDesafio)\" class='btn btn-success'>
            Resgatar Pontos
        </button>
    ";
                    }

                    // reprovado
                    elseif ($status == "reprovado") {
                        $classeCard = "reprovado-card";
                        $botao = '<button class="btn btn-danger w-100" disabled>❌ Reprovado</button>';
                    }

            ?>
                    <div class="card-desafio <?= $classeCard ?> <?= $completo ? 'concluido' : '' ?>">
                        <div class="card-left">
                            <img src="<?= $row['imagem'] ?>" style="width: 30%;">
                            <div class="desafio-info">
                                <h3><?= $row['titulo'] ?></h3>
                                <p><?= $row['descricao'] ?></p>

                                <div class="progress">
                                    <div class="progress-bar" style="width: <?= $porcentagem ?>%;"></div>
                                </div>

                                <small><?= $concluido ?>/<?= $meta ?> concluídas</small>

                            </div>
                        </div>

                        <div>
                            <span class="recompensa">+ <?= $row['pontos'] ?> Pontos</span><br><br>

                            <?php if ($completo): ?>
                                <?= $botao ?>
                            <?php else: ?>

                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal<?= $desafio_id ?>">
                                    Ver desafio
                                </button>
                            <?php endif; ?>

                        </div>
                    </div>
                    <!-- Button trigger modal -->


                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal<?= $desafio_id ?>" tabindex="-1" aria-labelledby="exampleModalLabel<?= $desafio_id ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel<?= $desafio_id ?>"><?= $row['titulo'] ?></h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <form action="salvar_desafio.php" method="POST" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <input type="hidden" name="desafio_id" value="<?= $row['id'] ?>">

                                            <label class="form-label fw-bold">Foto da coleta</label><br>

                                            <!-- INPUT OCULTO -->
                                            <input type="file" name="foto" id="cameraInput" accept="image/*" style="display:none">

                                            <!-- BOTÃO QUE ABRE A CÂMERA -->
                                            <button type="button" class="btn btn-primary" id="btnAbrirCamera">
                                                📸 Tirar Foto
                                            </button>

                                            <!-- ÁREA DA PRÉ-VISUALIZAÇÃO -->
                                            <div id="previewArea" class="mt-3" style="display:none; position:relative; width:200px;">
                                                <img id="previewImg" src="" style="width:100%; border-radius:8px;">

                                                <!-- BOTÃO EXCLUIR FOTO -->
                                                <button type="button" id="btnExcluirFoto"
                                                    style="
                                                    position:absolute;
                                                    top:-8px; right:-8px;
                                                    background:red; 
                                                    color:#fff; 
                                                    border:none; 
                                                    border-radius:50%;
                                                    width:30px;
                                                    height:30px;
                                                    font-weight:bold;
                                                    cursor:pointer;
                                                    box-shadow:0 0 8px rgba(0,0,0,.5);
                                                ">
                                                    X
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Enviar</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "Nenhum desafio disponível no momento.";
            }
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

        <script>
            function showToast(msg) {
                const t = document.getElementById("toast");
                t.innerHTML = msg;
                t.classList.add("show");
                setTimeout(() => t.classList.remove("show"), 5000);
            }

            // AJAX RESGATE
            function resgatarPontos(id, pontos) {
                fetch("resgatar.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: "id=" + id
                    })
                    .then(r => r.json())
                    .then(ret => {
                        if (ret.status == "ok") {
                            showToast(`🎉 Parabéns! Você resgatou ${ret.pontos} pontos!`);
                        } else if (ret.status == "dupe") {
                            showToast("⚠ Você já resgatou este desafio.");
                        } else {
                            showToast("❌ Erro ao processar.");
                        }
                    });
            }


            document.getElementById("btnAbrirCamera").addEventListener("click", function() {
                document.getElementById("cameraInput").click();
            });

            document.getElementById("cameraInput").addEventListener("change", function(event) {
                const file = event.target.files[0];
                if (file) {
                    const imgURL = URL.createObjectURL(file);
                    document.getElementById("previewImg").src = imgURL;
                    document.getElementById("previewArea").style.display = "block";
                    document.getElementById("btnAbrirCamera").innerText = "📷 Tirar Novamente";
                }
            });
            if (/Mobi|Android|iPhone|iPad/i.test(navigator.userAgent)) {
                document.getElementById("cameraInput").setAttribute("capture", "environment");
            }

            // EXCLUIR FOTO
            document.getElementById("btnExcluirFoto").addEventListener("click", function() {
                document.getElementById("cameraInput").value = "";
                document.getElementById("previewArea").style.display = "none";
                document.getElementById("btnAbrirCamera").innerText = "📸 Tirar Foto";
            });
        </script>
</body>

</html>