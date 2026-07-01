<?php
require_once 'db.php';

// Добавление в корзину
if (isset($_GET['add'])) {
    $product_id = intval($_GET['add']);
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    header("Location: shop.php?success=1");
    exit();
}

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';
$query = "SELECT * FROM Products WHERE quantity > 0";
if ($sort === 'price_asc') {
    $query .= " ORDER BY price ASC";
} elseif ($sort === 'price_desc') {
    $query .= " ORDER BY price DESC";
}

$products = $pdo->query($query)->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Магазин Пряжи — Knitting Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/shop.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="page-banner">
        <h1>Магазин</h1>
    </section>

    <main class="container">
        <?php if(isset($_GET['success'])): ?>
            <script>window.onload = () => showToast("Товар добавлен в корзину!");</script>
        <?php endif; ?>

        <div class="filters-bar">
            <h2>Фильтр</h2>
            <div class="filter-group">
                <a href="shop.php" class="filter-btn <?php echo $sort === 'default' ? 'active' : ''; ?>">В наличии</a>
                <a href="shop.php?sort=<?php echo $sort === 'price_asc' ? 'price_desc' : 'price_asc'; ?>" class="filter-btn <?php echo ($sort === 'price_asc' || $sort === 'price_desc') ? 'active' : ''; ?>">
                    По цене <?php echo $sort === 'price_asc' ? '▲' : ($sort === 'price_desc' ? '▼' : ''); ?>
                </a>
            </div>
        </div>

        <div class="grid-3">
            <?php foreach ($products as $prod): ?>
            <div class="product-card">
                <div class="product-img-wrapper">
                    <!-- Заглушка изображения по типу и цвету пряжи -->
                    <img src="img/image 23.png" alt="Пряжа">
                </div>
                <div class="product-details">
                    <h4 class="product-title"><?php echo htmlspecialchars($prod['name']); ?></h4>
                    <p class="product-specs">Цвет: <?php echo htmlspecialchars($prod['color']); ?><br>Тип: <?php echo htmlspecialchars($prod['type']); ?></p>
                    <div class="product-price-row">
                        <div>
                            <span class="price"><?php echo number_format($prod['price'], 0, '.', ' '); ?> ₽</span>
                            <span class="weight">Осталось: <?php echo $prod['quantity']; ?> шт</span>
                        </div>
                        <a href="shop.php?add=<?php echo $prod['product_id']; ?>" class="btn btn-outline" style="padding: 0.5rem 1.25rem; font-size: 0.85rem;">В корзину</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>