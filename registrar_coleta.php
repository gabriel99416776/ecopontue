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




    <div class="container mt-5">

        <?php if ($logado) { ?>

            <h2 class="text-center fw-bold mb-4">Registrar nova coleta</h2>

            <form action="back_coleta.php" method="POST" enctype="multipart/form-data" class="p-4 shadow rounded bg-white">

                <div class="mb-3">
                    <label class="form-label">Tipo de material</label>
                    <select name="tipo" class="form-select" required>
                        <option>Papel</option>
                        <option>Plástico</option>
                        <option>Vidro</option>
                        <option>Metal</option>
                        <option>Orgânico</option>
                        <option>Eletrônico</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Data da Coleta</label>
                    <input type="date" name="data" class="form-control" required>
                </div>

                <div class="mb-3">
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


                <button class="btn btn-success w-100 fw-bold fs-5">Enviar Coleta 🚀</button>

            </form>

            <hr class="my-5">

            <h4 class="fw-bold">Últimas coletas registradas</h4>
            <p class="text-muted">Aqui você acompanha sua evolução 🌱</p>

            <!-- LISTA DAS COLETAS DO BANCO -->
            <div id="ultimasColetas">
                <?php
                $query = $conn->prepare("SELECT * FROM coletas WHERE user_id = ? ORDER BY id");
                $query->bind_param("i", $_SESSION['id_user']);
                $query->execute();
                $result = $query->get_result();

                if ($result->num_rows > 0) {
                ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Tipo de Coleta</th>
                                <th scope="col">Data da Coleta</th>
                                <th scope="col">Foto da Coleta</th>
                                <th scope="col">Pontos Ganhos</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>

                        <tbody class="table-group-divider">
                            <?php while ($row = $result->fetch_assoc()) {

                                if ($row['status'] === 'aprovado') {
                                    $row['cor'] = 'table-success';
                                } elseif ($row['status'] === 'pendente') {
                                    $row['cor'] = 'table-warning';
                                } elseif ($row['status'] === 'reprovado') {
                                    $row['cor'] = 'table-danger';
                                }
                            ?>

                                <tr class="<?= $row['cor'] ?>">
                                    <th scope="row"><?= $row['id'] ?></th>
                                    <td><?= $row['tipo_material'] ?></td>
                                    <td><?= $row['data'] ?></td>
                                    <td>
                                        <button class="btn verFoto" style="font-size: 14px; padding: 7px; width: 50%; background-color: #00ADE6; color: #fff; font-weight: bold; letter-spacing: 1px;"
                                            data-foto="<?= $row['foto64'] ?>">
                                            Ver Foto
                                        </button>
                                    </td>
                                    <td><?= $row['pontos_ganhos'] ?></td>
                                    <?php if ($row['status'] === 'reprovado') { ?>
                                        <td><?= $row['status'] ?><button type="button" id="liveToastBtn" class="btn btn-danger btn-sm" style="margin-left:30px;">
                                                Ver Motivo da Reprovação
                                            </button>


                                            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                                                <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                                                    <div class="toast-header">
                                                        <img src="assets/logo.png" class="rounded me-2" alt="..." style="width: 100px; height: 30px;">
                                                        <strong class="me-auto">Motivo</strong>
                                                        <small>11 mins ago</small>
                                                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                                    </div>
                                                    <div class="toast-body">
                                                        <?= $row['obs_status'] ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    <?php } else { ?>
                                        <td><?= $row['status'] ?></td>
                                    <?php } ?>


                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                <?php } else { ?>

                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <svg class="bi flex-shrink-0 me-2" width="20" height="20" role="img" aria-label="Danger:">
                            <use xlink:href="#exclamation-triangle-fill" />
                        </svg>
                        <div>Você ainda não possui coletas registradas.</div>
                    </div>

                <?php } ?>
            </div>


        <?php } else { ?>

            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <svg class="bi flex-shrink-0 me-2" width="20" height="20" role="img" aria-label="Danger:">
                    <use xlink:href="#exclamation-triangle-fill" />
                </svg>
                <div>Você precisa estar logado para registrar coletas.</div>
            </div>

            <a href="login.php" class="btn btn-secondary w-100">Fazer login</a>

        <?php } ?>

    </div>



    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        document.querySelectorAll(".verFoto").forEach(btn => {
            btn.addEventListener("click", function() {
                let base64 = this.getAttribute("data-foto");

                if (!base64) {
                    Swal.fire("Sem foto registrada!");
                    return;
                }

                Swal.fire({
                    title: "Foto da Coleta",
                    imageUrl: "data:image/jpeg;base64," + base64,
                    imageWidth: 300,
                    imageHeight: 300,
                    confirmButtonText: "Fechar"
                });
            })
        });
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



        document.querySelectorAll("#liveToastBtn").forEach(botao => {
            botao.addEventListener("click", function() {
                const toastLive = document.getElementById("liveToast");
                const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastLive);
                toastBootstrap.show();
            });
        });
    </script>

</body>

</html>