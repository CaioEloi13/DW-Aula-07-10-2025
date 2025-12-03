<?php
$pdo = new PDO("mysql:host=localhost;dbname=imagens_galeria;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$sql = "SELECT * FROM imagens ORDER BY curtidas DESC, data_envio DESC";
$stmt = $pdo->query($sql);
$imagens = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($imagens)) {
    echo "<p>Ainda não há imagens. Seja o primeiro a enviar!</p>";
    return;
}

$mais_curtidas = $imagens;

$resultado = [];
$i = 0;
while ($i < count($mais_curtidas)) {
    if ($i < count($mais_curtidas)) $resultado[] = $mais_curtidas[$i];
    if ($i + 1 < count($imagens)) $resultado[] = $imagens[$i + 1];
    $i += 2;
}

$resultado = array_unique($resultado, SORT_REGULAR);
$resultado = array_values($resultado);

foreach ($resultado as $img) {
    $capa = htmlspecialchars('fotos/' . $img['nome_arquivo']);
    $id = $img['id'];
    $curtidas = $img['curtidas'];
    echo "<div style='display:inline-block; margin:15px; text-align:center;'>";
    echo "<a href='curtir.php?id=$id'><span class='like'>❤️</span></a> $curtidas<br>";
    echo "<img src='$capa' alt='Imagem enviada'><br>";
    echo "</div>";
}
?>