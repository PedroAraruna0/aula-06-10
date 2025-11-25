<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "galeria_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Erro de Conexão com o Banco de Dados: " . $conn->connect_error);
}

$pasta_destino = 'fotos/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['figura'])) {
    
    if ($_FILES['figura']['error'] === UPLOAD_ERR_OK) {
        
        $nome_arquivo = $_FILES['figura']['name'];
        $atual = $_FILES['figura']['tmp_name'];
        $destino = $pasta_destino . $nome_arquivo;
        $caminho_bd = $destino;

        $resultado_movimento = move_uploaded_file($atual, $destino);

        if ($resultado_movimento) {
            $stmt = $conn->prepare("INSERT INTO imagens (nome_arquivo, curtidas) VALUES (?, 0)");
            $stmt->bind_param("s", $caminho_bd);
            
            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();
                header("Location: galeria.php?status=success");
                exit();
            } else {
                $stmt->close();
                $conn->close();
                header("Location: galeria.php?status=db_error");
                exit();
            }
        } else {
            $conn->close();
            header("Location: galeria.php?status=move_error");
            exit();
        }
    } else {
        $conn->close();
        header("Location: galeria.php?status=upload_error");
        exit();
    }
} else {
    header("Location: envia_foto.php");
    exit();
}