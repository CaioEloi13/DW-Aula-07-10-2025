<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Envio de Imagens</title>
    <style>
        body { font-family: Arial; text-align: center; margin-top: 50px; }
        img { max-width: 400px; margin: 20px; border: 2px solid #ddd; }
        .like { font-size: 24px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Envio Anônimo de Imagens</h1>
    
    <form action="salva_fotos.php" method="post" enctype="multipart/form-data">
        <p>
            <input type="file" name="imagem" accept="image/*" required>
        </p>
        <p>
            <button type="submit">Enviar Imagem</button>
        </p>
    </form>

    <hr>
    <h2>Galeria</h2>
    <?php include 'galeria.php'; ?>
</body>
</html>