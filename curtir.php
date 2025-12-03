<?php
$pdo = new PDO("mysql:host=localhost;dbname=imagens_galeria;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $pdo->prepare("UPDATE imagens SET curtidas = curtidas + 1 WHERE id = ?")->execute([$id]);
}

header("Location: index.php");
exit;
?>