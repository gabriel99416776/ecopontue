<?php
include 'bd.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    die("❌ Usuário não logado");
}

$user_id = $_SESSION['id_user'];
$desafio_id = $_POST['desafio_id'];

// PROCESSA A IMAGEM BASE64
if (isset($_FILES['foto']) && $_FILES['foto']['tmp_name'] != "") {

    $img = file_get_contents($_FILES['foto']['tmp_name']);
    $base64 = base64_encode($img);

    $sql = $conn->prepare("
    INSERT INTO desafios_usuario (user_id, desafio_id, imagem_desafio, status) 
    VALUES (?,?,?,'pendente')
");

    $sql->bind_param("iis", $user_id, $desafio_id, $base64);

    if ($sql->execute()) {
        echo "🔥 DESAFIO ENVIADO COM SUCESSO!";
    } else {
        echo "❌ Erro ao salvar: " . $conn->error;
    }
} else {
    echo "⚠ Nenhuma imagem enviada!";
}
