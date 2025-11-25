<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "galeria_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Erro de Conexão com o Banco de Dados: " . $conn->connect_error);
}

$mensagem = '';
if (isset($_GET['status'])) {
    switch ($_GET['status']) {
        case 'success':
            $mensagem = "Imagem enviada com sucesso!";
            break;
        case 'db_error':
            $mensagem = "Erro ao salvar o registro no banco de dados.";
            break;
        case 'move_error':
            $mensagem = "Erro ao mover o arquivo para a pasta do servidor! (Verifique a permissão da pasta fotos/)";
            break;
        case 'upload_error':
            $mensagem = "Erro no envio do arquivo.";
            break;
    }
}

$galeria_html = "";
$sql_galeria = "SELECT id, nome_arquivo, curtidas FROM imagens ORDER BY curtidas DESC, id DESC";
$resultado_galeria = $conn->query($sql_galeria);

if ($resultado_galeria->num_rows > 0) {
    while($row = $resultado_galeria->fetch_assoc()) {
        $galeria_html .= "<div style='border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; display: inline-block; margin-right: 15px;'>";
        $galeria_html .= "<img src='{$row['nome_arquivo']}' width='200px' alt='Imagem da Galeria'>";
        $galeria_html .= "<p>Curtidas: {$row['curtidas']}</p>";
        $galeria_html .= "<a href='curtir_imagem.php?id={$row['id']}'>Curtir</a>"; 
        $galeria_html .= "</div>";
    }
} else {
    $galeria_html = "<p>Nenhuma imagem na galeria ainda.</p>";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4. Galeria de Imagens</title>
</head>
<body>

    <h2>Galeria de Imagens</h2>
    <p><a href="envia_foto.php">Voltar para Envio</a></p>

    <?php
    if (!empty($mensagem)) {
        echo "<p><strong>Status: " . $mensagem . "</strong></p><hr>";
    }
    ?>

    <?php echo $galeria_html; ?>

</body>
</html>