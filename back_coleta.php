<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

include "bd.php";

// Dados recebidos do formulário
$tipo = $_POST['tipo'];
$data = $_POST['data'];
$id_usuario = $_SESSION['id_user']; // salva quem fez a coleta

// Verifica se a foto foi enviada
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {

    // Lê a imagem e converte para base64
    $fotoTmp = $_FILES['foto']['tmp_name'];
    $fotoBin = file_get_contents($fotoTmp);
    $fotoBase64 = base64_encode($fotoBin);

    // INSERE NO BANCO    
    $sql = $conn->prepare("INSERT INTO coletas (user_id, tipo_material, `data`, foto64) VALUES (?, ?, ?, ?)");
    $sql->bind_param("isss", $id_usuario, $tipo, $data, $fotoBase64);

    if ($sql->execute()) {
        echo "<script>alert('Coleta registrada com sucesso! 🌱');window.location='registrar_coleta.php';</script>";
    } else {
        echo "<script>alert('Erro ao salvar no banco.');window.history.back();</script>";
    }
} else {
    echo "<script>alert('Envie uma foto da coleta!');window.history.back();</script>";
}
