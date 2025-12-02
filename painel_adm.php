<?php
include 'bd.php';
session_start(); // precisa existir para acessar $_SESSION

$logado = isset($_SESSION['id_user']); // usuario_id é o id do login do usuário cadastrado
$permissao = $_SESSION['permissao'] ?? null;


$queryColetas = $conn->query("SELECT COUNT(*) AS total_pendente FROM coletas WHERE status = 'pendente'");
$totalColetas = $queryColetas->fetch_assoc()['total_pendente'];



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

        .topbar {
            background: #146c43;
            color: #fff;
            padding: 18px;
            font-size: 22px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .card-custom {
            border-radius: 18px;
            box-shadow: 0 5px 14px rgba(0, 0, 0, 0.08);
        }

        .table thead {
            background: #e9f5ee;
        }

        .btn-validar {
            background: #198754;
            color: #fff;
        }
    </style>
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

    <?php
    if (!$logado || $permissao !== 'admin') {
    ?>
        <div class="container mt-5">
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                    <use xlink:href="#exclamation-triangle-fill" />
                </svg>
                <div>
                    Acesso negado. Você não tem permissão para acessar esta página.
                </div>
            </div>
        </div>
    <?php
        exit;
    }
    ?>




    <!-- TOPO -->
    <div class="topbar text-center">Painel Administrativo</div>

    <div class="container my-4">

        <!-- MENU TABS -->
        <ul class="nav nav-tabs mb-4" id="adminTabs">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#coletasPendentes">
                    <i class="bi bi-hourglass-split"></i> Coletas Pendentes
                    <span class="badge bg-danger"><?= $totalColetas ?></span>
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#coletasConcluidas">
                    <i class="bi bi-check-circle-fill"></i> Coletas Concluídas
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#desafiosPendentes">
                    <i class="bi bi-flag-fill"></i> Desafios Pendentes
                    <span class="badge bg-warning text-dark">2</span>
                </button>
            </li>
        </ul>

        <!-- CONTEÚDO -->
        <div class="tab-content">


            <!-- ============================= -->
            <!-- COLETAS PENDENTES -->
            <!-- ============================= -->
            <div class="tab-pane fade show active" id="coletasPendentes">

                <div class="card card-custom p-4">
                    <h4 class="mb-3">
                        <i class="bi bi-hourglass-split"></i> Coletas Pendentes
                    </h4>

                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Material</th>
                                    <th>Data de Envio</th>
                                    <th>Foto</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $queryColetasPendentes = $conn->query("
                                                                                SELECT c.id, u.nome, c.tipo_material, c.data_envio 
                                                                                FROM coletas c 
                                                                                JOIN users u ON c.user_id = u.id 
                                                                                WHERE c.status = 'pendente'
                                                                            ");

                                while ($coleta = $queryColetasPendentes->fetch_assoc()) {
                                ?>
                                    <tr>
                                        <td><?= $coleta['id'] ?></td>
                                        <td><?= $coleta['nome'] ?></td>
                                        <td><?= $coleta['tipo_material'] ?></td>
                                        <td><?= $coleta['data_envio'] ?></td>
                                        <td>
                                            <button class="btn verFoto" style="font-size: 14px; padding: 7px; width: 50%; background-color: #00ADE6; color: #fff; font-weight: bold; letter-spacing: 1px;"
                                                data-foto="<?= $row['foto64'] ?>">
                                                Ver Foto
                                            </button>
                                        </td>

                                        <td>
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#validarModal">
                                                Validar
                                            </button>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>


            <!-- ============================= -->
            <!-- COLETAS CONCLUÍDAS -->
            <!-- ============================= -->
            <div class="tab-pane fade" id="coletasConcluidas">

                <div class="card card-custom p-4">
                    <h4 class="mb-3">
                        <i class="bi bi-check-circle-fill"></i> Coletas Concluídas
                    </h4>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Usuário</th>
                                    <th>Material</th>
                                    <th>Peso</th>
                                    <th>Pontos</th>
                                    <th>Validador</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>980</td>
                                    <td>Lucas Rocha</td>
                                    <td>Plástico</td>
                                    <td>4.2 Kg</td>
                                    <td><span class="badge bg-success">40 pts</span></td>
                                    <td>Admin</td>
                                </tr>

                                <tr>
                                    <td>981</td>
                                    <td>Ana Souza</td>
                                    <td>Papel</td>
                                    <td>12.7 Kg</td>
                                    <td><span class="badge bg-success">120 pts</span></td>
                                    <td>Admin</td>
                                </tr>

                                <tr>
                                    <td>982</td>
                                    <td>Ricardo Alves</td>
                                    <td>Metal</td>
                                    <td>3.5 Kg</td>
                                    <td><span class="badge bg-success">35 pts</span></td>
                                    <td>Supervisor</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            <!-- ============================= -->
            <!-- DESAFIOS PENDENTES -->
            <!-- ============================= -->
            <div class="tab-pane fade" id="desafiosPendentes">

                <div class="card card-custom p-4">
                    <h4 class="mb-3">
                        <i class="bi bi-flag-fill"></i> Desafios Pendentes para Validação
                    </h4>

                    <div class="list-group">

                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">Desafio "Coleta 10Kg de Plástico"</h5>
                                <small>Usuário: <strong>Thiago Melo</strong></small>
                            </div>
                            <button class="btn btn-sm btn-warning">Validar Desafio</button>
                        </div>

                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">Desafio "Reciclar Vidro por 7 dias seguidos"</h5>
                                <small>Usuário: <strong>Juliana Prado</strong></small>
                            </div>
                            <button class="btn btn-sm btn-warning">Validar Desafio</button>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>





    <!-- ============================= -->
    <!-- MODAL PARA VALIDAR COLETA -->
    <!-- ============================= -->
    <div class="modal fade" id="validarModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Validar Coleta</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label>Pontos da coleta:</label>
                    <input type="number" class="form-control mb-3" placeholder="Ex: 50">

                    <label>Observação (opcional):</label>
                    <textarea class="form-control" rows="3"></textarea>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-success">Confirmar Validação</button>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>