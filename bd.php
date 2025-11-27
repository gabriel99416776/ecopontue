<?php 

$database = "ecopontue";
$conn = mysqli_connect("localhost", "root", "", $database);
if ($conn->connect_error) {
    die("erro na conexão: " . $conn->connect_error);
}




?>