<?php
$pasta_destino = 'fotos/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_FILES['figura']) && $_FILES['figura']['error'] === UPLOAD_ERR_OK) {
        
        $atual = $_FILES['figura']['tmp_name'];
        $nome_arquivo = $_FILES['figura']['name'];
        $destino = $pasta_destino . $nome_arquivo;
        
        $resultado = move_uploaded_file($atual, $destino);

        if ($resultado) {
            $mensagem = "Arquivo recebido com sucesso!";
            $caminho_imagem = $destino;
        } else {
            $mensagem = "Erro ao enviar o arquivo!";
        }
    } else {
        $mensagem = "Nenhum arquivo enviado ou erro no upload.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envio e Exibição</title>
</head>
<body>

    <?php
    if (isset($mensagem)) {
        echo "<p>" . $mensagem . "</p>";
    }
    
    if (isset($caminho_imagem)) {
        echo "<h2>Imagem Enviada:</h2>";
        echo "<img src='$caminho_imagem' style='max-width: 300px; height: auto;'>";
        echo "<hr>";
    }
    ?>

    <h2>Envio de Arquivo</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="figura">Imagem:</label>
        <input type="file" name="figura" id="figura" required><br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>