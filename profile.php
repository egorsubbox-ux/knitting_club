<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Извлечение данных пользователя
$stmt = $pdo->prepare("SELECT * FROM Users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Получение реальной статистики из БД
// 1. Количество заказов
$order_count_stmt = $pdo->prepare("SELECT COUNT(*) FROM Orders WHERE user_id = ?");
$order_count_stmt->execute([$user_id]);
$orders_count = $order_count_stmt->fetchColumn();

// 2. Количество записей на МК
$reg_count_stmt = $pdo->prepare("SELECT COUNT(*) FROM WorkshopRegistrations WHERE user_id = ?");
$reg_count_stmt->execute([$user_id]);
$workshops_count = $reg_count_stmt->fetchColumn();

// 3. Количество отзывов
$review_count_stmt = $pdo->prepare("SELECT COUNT(*) FROM Reviews WHERE user_id = ?");
$review_count_stmt->execute([$user_id]);
$reviews_count = $review_count_stmt->fetchColumn();

// Выборка зарегистрированных МК
$registrations_stmt = $pdo->prepare("
    SELECT wr.*, w.title, w.level, w.date, w.time, w.price, w.teacher
    FROM WorkshopRegistrations wr
    JOIN Workshops w ON wr.workshop_id = w.workshop_id
    WHERE wr.user_id = ?
    ORDER BY w.date ASC
");
$registrations_stmt->execute([$user_id]);
$my_registrations = $registrations_stmt->fetchAll();

// Корзина в сессии для вывода на странице
$cart_products = [];
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $clause = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM Products WHERE product_id IN ($clause)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
    
    foreach ($products as $p) {
        $cart_products[] = [
            'name' => $p['name'],
            'color' => $p['color'],
            'qty' => $_SESSION['cart'][$p['product_id']],
            'price' => $p['price']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный Кабинет — Knitting Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/profile.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="container">
        <div class="profile-layout">
            <!-- Левая карточка пользователя -->
            <div class="profile-card">
                <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&h=200&q=80" alt="Аватар" class="profile-avatar">
                <div>
                    <h3 style="font-family: var(--font-display); font-weight: bold; font-size: 1.5rem;"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h3>
                    <p style="font-size: 0.85rem; opacity: 0.8; margin-top: 4px;"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                
                <div class="profile-stats">
                    <div class="stat-row">
                        <span style="opacity: 0.8;">Заказов</span>
                        <strong><?php echo $orders_count; ?></strong>
                    </div>
                    <div class="stat-row">
                        <span style="opacity: 0.8;">Записей</span>
                        <strong><?php echo $workshops_count; ?></strong>
                    </div>
                    <div class="stat-row">
                        <span style="opacity: 0.8;">Отзывов</span>
                        <strong><?php echo $reviews_count; ?></strong>
                    </div>
                </div>

                <a href="auth.php" onclick="localStorage.setItem('is_logged', 'false');" class="btn" style="background: rgba(255,255,255,0.2); border: 1px solid white; color: white; width: 100%; font-size: 0.85rem; padding: 0.5rem; text-decoration: none;">Выйти из аккаунта</a>
            </div>

            <!-- Правый блок контента -->
            <div class="profile-content">
                <!-- Записи пользователя -->
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <a href="workshops.php" class="profile-section-header" style="text-decoration: none;">
                        <span>Записи</span>
                        <span>&gt;</span>
                    </a>

                    <?php if (empty($my_registrations)): ?>
                        <div style="text-align: center; padding: 3rem; background: rgba(255,255,255,0.4); border-radius: 2rem; border: 1px solid rgba(112,56,17,0.1); font-weight: bold; opacity: 0.7;">
                            Нет записей
                        </div>
                    <?php else: ?>
                        <div class="card-grid">
                            <?php foreach ($my_registrations as $reg): 
                                $level_ru = 'Нормальный'; $badge_class = 'badge-normal';
                                if ($reg['level'] === 'Medium') { $level_ru = 'Средний'; $badge_class = 'badge-medium'; }
                                if ($reg['level'] === 'Advanced') { $level_ru = 'Сложный'; $badge_class = 'badge-hard'; }
                            ?>
                            <div class="profile-item-card">
                                <h4><?php echo htmlspecialchars($reg['title']); ?></h4>
                                <div><span class="badge <?php echo $badge_class; ?>"><?php echo $level_ru; ?></span></div>
                                <div class="ws-datetime">
                                    <strong><?php echo date('d.m.Y', strtotime($reg['date'])); ?></strong> &nbsp; <?php echo date('H:i', strtotime($reg['time'])); ?><br>
                                    Преподаватель: <?php echo htmlspecialchars($reg['teacher']); ?>
                                </div>
                                <span class="ws-price"><?php echo number_format($reg['price'], 0, '.', ' '); ?> ₽</span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Корзина внутри личного кабинета -->
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <a href="cart.php" class="profile-section-header" style="text-decoration: none;">
                        <span>Корзина</span>
                        <span>&gt;</span>
                    </a>
                    
                    <?php if (empty($cart_products)): ?>
                        <div style="text-align: center; padding: 3rem; background: rgba(255,255,255,0.4); border-radius: 2rem; border: 1px solid rgba(112,56,17,0.1); font-weight: bold; opacity: 0.7;">
                            Корзина пуста
                        </div>
                    <?php else: ?>
                        <div class="card-grid" style="grid-template-columns: 1fr;">
                            <?php foreach ($cart_products as $cart_item): ?>
                            <div class="profile-item-card" style="display: flex; justify-content: space-between; align-items: center; flex-direction: row;">
                                <div>
                                    <h4 style="font-size: 1.15rem;"><?php echo htmlspecialchars($cart_item['name']); ?> (<?php echo htmlspecialchars($cart_item['color']); ?>)</h4>
                                    <p style="font-size: 0.8rem; opacity: 0.7;">Количество: <?php echo $cart_item['qty']; ?> шт.</p>
                                </div>
                                <span class="ws-price"><?php echo number_format($cart_item['price'] * $cart_item['qty'], 0, '.', ' '); ?> ₽</span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>