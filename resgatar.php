<?php
include 'bd.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    echo json_encode(["status" => "error", "msg" => "Usuário não logado"]);
    exit;
}

$id  = $_POST['id'];
$uid = $_SESSION['id_user'];

// impedir resgate duas vezes
$check = mysqli_query($conn, "SELECT finalizado FROM desafios_usuario 
WHERE desafio_id='$id' AND user_id='$uid' AND finalizado=1");

if (mysqli_num_rows($check) > 0) {
    echo json_encode(["status" => "dupe", "msg" => "Você já resgatou esse desafio!"]);
    exit;
}

$busca = mysqli_query($conn, "SELECT pontos FROM desafios WHERE id='$id'");
$pontos = mysqli_fetch_assoc($busca)['pontos'];

mysqli_query($conn, "UPDATE users SET pontos_gerais = pontos_gerais + $pontos WHERE id='$uid'");
mysqli_query($conn, "UPDATE desafios_usuario SET finalizado=1 WHERE desafio_id='$id' AND user_id='$uid'");

echo json_encode(["status" => "ok", "pontos" => $pontos]);
