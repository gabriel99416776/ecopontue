<?php
session_start();
include "bd.php"; // conexão

$email = trim($_POST['email'] ?? "");
$senha = trim($_POST['senha'] ?? "");

// VERIFICAR CAMPOS VAZIOS
if ($email == "" || $senha == "") {
    echo "Preencha email e senha!";
    exit;
}

// CONSULTAR USUÁRIO NO BANCO
$sql = "SELECT id, nome, email, senha_hash, permissao FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// SE NÃO ENCONTROU O EMAIL
if ($result->num_rows == 0) {
    echo "Email não cadastrado!";
    exit;
}

$user = $result->fetch_assoc();

// VALIDAR SENHA
if (password_verify($senha, $user['senha_hash'])) {

    // CRIAR SESSÃO
    $_SESSION['id_user']    = $user['id'];
    $_SESSION['nome_user']  = $user['nome'];
    $_SESSION['email_user'] = $user['email'];
    $_SESSION['permissao']  = $user['permissao'];

    echo "Login realizado com sucesso!";

    // REDIRECIONAR
    header("Location: index.php");
    exit;
} else {
    echo "Senha incorreta!";
}

$stmt->close();
$conn->close();
