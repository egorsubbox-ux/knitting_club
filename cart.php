<?php
require_once 'db.php';

// Очистка или удаление позиций
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit();
}

// Оформление брони/заказа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'checkout') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: auth.php");
        exit();
    }
    
    if (empty($_SESSION['cart'])) {
        $error = "Ваша корзина пуста.";
    } else {
        $user_id = $_SESSION['user_id'];
        
        $pdo->beginTransaction();
        foreach ($_SESSION['cart'] as $prod_id => $qty) {
            $stmt = $pdo->prepare("SELECT * FROM Products WHERE product_id = ?");
            $stmt->execute([$prod_id]);
            $prod = $stmt->fetch();
            
            if ($prod) {
                // Создание записи в Orders
                $ins = $pdo->prepare("INSERT INTO Orders (user_id, product_type, wishes, price, order_date) VALUES (?, ?, ?, ?, CURDATE())");
                $ins->execute([$user_id, "Покупка: " . $prod['name'], "Количество: " . $qty . " шт., Цвет: " . $prod['color'], $prod['price'] * $qty]);
                
                // Уменьшение количества на складе
                $upd = $pdo->prepare("UPDATE Products SET quantity = quantity - ? WHERE product_id = ?");
                $upd->execute([$qty, $prod_id]);
            }
        }
        $pdo->commit();
        unset($_SESSION['cart']);
        $success_msg = "Заказ успешно оформлен и сохранен в базе данных!";
    }
}

// Извлечение товаров корзины из БД
$cart_products = [];
$total_sum = 0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $clause = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM Products WHERE product_id IN ($clause)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
    
    foreach ($products as $p) {
        $qty = $_SESSION['cart'][$p['product_id']];
        $total_sum += $p['price'] * $qty;
        $cart_products[] = array_merge($p, ['qty' => $qty]);
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина — Knitting Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/cart.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="page-banner">
        <h1>Корзина</h1>
    </section>

    <main class="container">
        <?php if(isset($success_msg)): ?>
            <script>window.onload = () => showToast("<?php echo $success_msg; ?>");</script>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <p style="color: var(--color-terracotta); text-align: center; font-weight: bold; margin-bottom: 1.5rem;"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="cart-layout">
            <div class="cart-items" id="full-cart-items">
                <?php if (empty($cart_products)): ?>
                    <div style="text-align: center; padding: 5rem 2rem; background: rgba(255,255,255,0.4); border: 2px dashed rgba(112,56,17,0.1); border-radius: 2rem;">
                        <h3 style="font-family: var(--font-display); font-weight: bold; font-size: 1.5rem; margin-bottom: 1rem;">Корзина пуста</h3>
                        <p style="margin-bottom: 2rem; opacity: 0.7;">Добавьте нежнейшую альпаку или спицы в каталоге!</p>
                        <a href="shop.php" class="btn btn-primary">В магазин</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($cart_products as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-preview">🧶</div>
                            <div class="cart-item-details">
                                <h4><?php echo htmlspecialchars($item['name']); ?> (<?php echo htmlspecialchars($item['color']); ?>)</h4>
                                <p>Мягкая натуральная пряжа для лучших изделий</p>
                            </div>
                        </div>
                        <div class="cart-item-actions">
                            <span class="qty-counter"><?php echo $item['qty']; ?> шт</span>
                            <span style="font-weight: bold; font-size: 1.15rem;"><?php echo number_format($item['price'] * $item['qty'], 0, '.', ' '); ?> ₽</span>
                            <a href="cart.php?remove=<?php echo $item['product_id']; ?>" class="trash-btn">
                                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2M10 11v6M14 11v6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="cart-summary">
                <h4 style="font-family: var(--font-display); font-weight: bold; font-size: 1.25rem;">Смета по заказу</h4>
                <div id="full-cart-calculation-list" style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <?php foreach ($cart_products as $item): ?>
                        <div class="summary-row">
                            <span><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['qty']; ?>)</span>
                            <span><?php echo number_format($item['price'] * $item['qty'], 0, '.', ' '); ?> ₽</span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="summary-total" style="border-top: 2px solid rgba(112, 56, 17, 0.15); padding-top: 1rem;">
                    <span>Итог</span>
                    <span id="full-cart-total"><?php echo number_format($total_sum, 0, '.', ' '); ?> ₽</span>
                </div>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="action" value="checkout">
                    <button type="submit" class="btn btn-outline" style="background: white; border-color: rgba(112, 56, 17, 0.4); border-width: 2px; width: 100%; margin-top: 1rem; font-family: var(--font-display); font-weight: bold;">
                        Забронировать
                    </button>
                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>