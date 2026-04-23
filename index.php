<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Магазин обуви</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>👟 Магазин кроссовок</h1>
    <div class="product-grid">
        <?php
        $stmt = $pdo->query("SELECT id, name, price, stock FROM products");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<div class='product-card'>";
            echo "<h2>{$row['name']}</h2>";
            echo "<p class='price'>{$row['price']} ₽</p>";
            echo "<p class='stock'>Остаток: {$row['stock']} шт.</p>";
            echo "<a href='product.php?id={$row['id']}'>Подробнее</a>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>