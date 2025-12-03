<?php
$host = 'localhost';
$db   = 'imagens_galeria';
$user = 'root';
$pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pasta = 'fotos/';
if (!is_dir($pasta)) mkdir($pasta, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['imagem'])) {
    $arquivo = $_FILES['imagem'];

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        die("Erro no upload: " . $arquivo['error']);
    }

    $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $extensoes_permitidas)) {
        die("Tipo de arquivo não permitido.");
    }

    if ($arquivo['size'] > 5 * 1024 * 1024) {
        die("Arquivo muito grande (máximo 5MB).");
    }

    $nome_novo = uniqid('img_') . '.' . $ext;
    $destino = $pasta . $nome_novo;

    if (move_uploaded_file($arquivo['tmp_name'], $destino)) {
        $sql = "INSERT INTO imagens (nome_arquivo) VALUES (?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome_novo]);

        header("Location: index.php");
        exit;
    } else {
        echo "Erro ao mover o arquivo.";
    }
}
?>