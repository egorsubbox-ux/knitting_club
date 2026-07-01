<?php
require_once 'db.php';
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}
?>
<header>
    <a href="index.php" class="logo">
        <img src="img/Group 5.svg" alt="">
    </a>
    <nav>
        <a href="index.php">Главная</a>
        <a href="services.php">Услуги</a>
        <a href="workshops.php">Мастер-классы</a>
        <a href="shop.php">Магазин</a>
        <a href="reviews.php">Отзывы</a>
        <a href="contacts.php">Контакты</a>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="admin.php" style="color: var(--color-terracotta);">Админ-панель</a>
        <?php endif; ?>
    </nav>
    <div class="header-actions">
        <a href="cart.php" class="action-btn" aria-label="Корзина">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            </svg>
            <span id="cart-badge" class="cart-badge <?php echo $cart_count > 0 ? '' : 'hidden'; ?>"><?php echo $cart_count; ?></span>
        </a>
        <a href="<?php echo isset($_SESSION['user_id']) ? 'profile.php' : 'auth.php'; ?>" class="action-btn" aria-label="Профиль">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span style="font-size: 10px; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); font-weight: bold; color: var(--color-green);">• OK</span>
            <?php endif; ?>
        </a>
    </div>
</header>