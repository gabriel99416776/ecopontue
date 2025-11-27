<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style_login.css">
</head>

<body>
    <div class="container" id="container">

        <div class="form-container signup-container">
            <form action="backcadastro.php" method="POST">
                <h1>Criar Conta</h1>
                <div id="social-container">
                    <a class="social" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="social" href="#"><i class="fab fa-google-plus-g"></i></a>
                    <a class="social" href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
                
                <input type="text" placeholder="Nome" name="nome">
                <input type="email" placeholder="Email" name="email">
                <input type="text" placeholder="Celular" name="tel">
                <input type="text" placeholder="CPF" name="cpf">
                <input type="password" placeholder="Senha" name="senha">
                <button>Cadastrar</button>
            </form>
        </div>
        <div class="form-container signin-container">
            <form action="backlogin.php" method="POST">
                <h1>Login</h1>
                <div id="social-container">
                    <a class="social" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="social" href="#"><i class="fab fa-google-plus-g"></i></a>
                    <a class="social" href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>                
                <input type="email" placeholder="Email" name="email">
                <input type="password" placeholder="Password" name="senha">
                <a href="#">Esqueceu sua senha ?</a>
                <button>Entrar</button>
            </form>
        </div>
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Faça seu login</h1>
                    <p>Se você já tem conta, clique no botão abaixo</p>
                    <button class="ghost" id="signin">Entrar</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Não tem cadastro ?</h1>
                    <p>Clique no botão e faça seu cadastro</p>
                    <button class="ghost" id="signup">
                        Fazer Cadastro
                    </button>
                </div>
            </div>
        </div>
    </div>



    <script>
        let signUpBtn = document.getElementById("signup");

        let signInBtn = document.getElementById("signin");

        let container = document.getElementById("container");

        signUpBtn.addEventListener("click", function() {
            container.classList.add("right-panel-active");
        });
        signInBtn.addEventListener("click", function() {
            container.classList.remove("right-panel-active");
        });
    </script>
</body>

</html>