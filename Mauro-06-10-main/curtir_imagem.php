<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "galeria_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Erro de Conexão com o Banco de Dados: " . $conn->connect_error);
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_curtida = (int)$_GET['id'];
    
    $stmt = $conn->prepare("UPDATE imagens SET curtidas = curtidas + 1 WHERE id = ?");
    $stmt->bind_param("i", $id_curtida);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: galeria.php");
exit();