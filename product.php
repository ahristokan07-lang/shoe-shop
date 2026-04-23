<?php require 'config.php';

$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy'])) {
    $stmt = $pdo->prepare("UPDATE products SET stock = stock - 1 WHERE id = ? AND stock > 0");
    $stmt->execute([$id]);
    header("Location: product.php?id=$id");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) die("Товар не найден");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $product['name'] ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1><?= $product['name'] ?></h1>
    <p class="price">💰 Цена: <?= $product['price'] ?> ₽</p>
    <p class="stock">📦 Остаток: <?= $product['stock'] ?> шт.</p>
    <?php if ($product['stock'] > 0): ?>
        <form method="post">
            <button type="submit" name="buy">🛒 Купить</button>
        </form>
    <?php else: ?>
        <p class="out-of-stock">😢 Нет в наличии</p>
    <?php endif; ?>
    <br>
    <a href="index.php">← Назад в магазин</a>
</body>
</html>