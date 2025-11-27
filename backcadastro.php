<?php
include "bd.php"; // conexão já pronta 

// RECEBENDO DADOS DO FORM
$nome  = trim($_POST['nome'] ?? "");
$email = trim($_POST['email'] ?? "");
$tel   = trim($_POST['tel'] ?? "");
$cpf   = trim($_POST['cpf'] ?? "");
$senha = trim($_POST['senha'] ?? "");

// VERIFICA SE EXISTEM CAMPOS VAZIOS
if ($nome == "" || $email == "" || $tel == "" || $cpf == "" || $senha == "") {
    echo "Preencha todos os campos!";
    exit;
}

// CRIPTOGRAFAR SENHA
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// VERIFICAR SE EMAIL OU CPF JÁ ESTÃO CADASTRADOS
$sqlCheck = "SELECT id FROM users WHERE email = ? OR cpf = ?";
$stmt = $conn->prepare($sqlCheck);
$stmt->bind_param("ss", $email, $cpf);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Email ou CPF já cadastrados!";
    exit;
}

// INSERIR NO BANCO COMO CLIENTE PADRÃO
$sql = "INSERT INTO users (nome, email, celular, cpf, senha_hash, permissao) 
        VALUES (?, ?, ?, ?, ?, 'cliente')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $nome, $email, $tel, $cpf, $senha_hash);

if ($stmt->execute()) {
    echo "Cadastro realizado com sucesso! <a href='login.php'>Entrar</a>";
} else {
    echo "Erro ao cadastrar!";
}

$stmt->close();
$conn->close();
