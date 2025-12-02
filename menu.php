<style>
    @media (max-width: 900px) {
        body {
            padding-top: 100px;
        }

        .navbar .navbar-brand img {
            width: 250px;
        }

        .navbar-toggler {
            background-color: #21561F;
        }
    }
</style>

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
                <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
                <li class="nav-item"><a class="nav-link" href="rank.php">Rank</a></li>
                <li class="nav-item"><a class="nav-link" href="desafios.php">Desafios</a></li>
                <li class="nav-item"><a class="nav-link" href="recompensas.php">Recompensas</a></li>
                <li class="nav-item dropdown">
                    <?php 
                    
                    
                    if ($logado) { ?>

                        <a class="btn-login dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <?= $_SESSION['nome_user'] ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="painel.php">Painel</a></li>
                            <?php if ($permissao === 'admin') { ?>
                                <li><a class="dropdown-item" href="painel_adm.php">Painel ADM</a></li>
                            <?php } ?>
                            <li><a class="dropdown-item text-danger" href="logout.php">Sair</a></li>
                        </ul>

                    <?php } else { ?>

                        <a class="btn-login" href="login.php">Login</a>

                    <?php } ?>
                </li>

            </ul>
        </div>

    </div>
</nav>