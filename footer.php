<div class="button-belt">
    <?php for ($i = 0; $i < 6; $i++): ?>
    <svg viewBox="0 0 100 100" class="button-item">
        <circle cx="50" cy="50" r="45" stroke="currentColor" stroke-width="6" fill="#E8CDA9"/>
        <circle cx="50" cy="50" r="35" stroke="currentColor" stroke-width="4"/>
        <circle cx="36" cy="36" r="6" fill="currentColor"/><circle cx="64" cy="36" r="6" fill="currentColor"/>
        <circle cx="36" cy="64" r="6" fill="currentColor"/><circle cx="64" cy="64" r="6" fill="currentColor"/>
    </svg>
    <?php endfor; ?>
</div>

<footer>
    <div class="footer-grid">
        <div class="footer-col">
            <a href="index.php" class="logo" style="color: var(--color-cream);">
                <img src="img/Group 5.svg" alt="">
            </a>
            <p style="font-size: 0.85rem; opacity: 0.7;">Создаем уютное пространство для всех любителей ручной работы, вязания и душевного тепла.</p>
        </div>
        <div class="footer-col">
            <h3>Навигация</h3>
            <ul>
                <li><a href="index.php">Главная</a></li>
                <li><a href="services.php">Услуги</a></li>
                <li><a href="workshops.php">Мастер-классы</a></li>
                <li><a href="shop.php">Магазин</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Услуги</h3>
            <ul>
                <li><a href="services.php">Вязание на заказ</a></li>
                <li><a href="workshops.php">Мастер-классы</a></li>
                <li><a href="shop.php">Магазин пряжи</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Контакты</h3>
            <ul style="font-size: 0.9rem; opacity: 0.9;">
                <li>г. Москва, ул. Сизам, д. 42</li>
                <li>+7 (967) 123-42-67</li>
                <li>knittingclub@gmail.com</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 Knitting Club. Все права защищены.</p>
        <p>Политика конфиденциальности</p>
    </div>
</footer>

<div id="toast" class="toast">
    <div class="toast-icon">✨</div>
    <p id="toast-message" style="font-weight: 600; font-size: 0.9rem;"></p>
</div>

<script>
// Общий скрипт для обработки уведомлений Toast
function showToast(message) {
    const toast = document.getElementById('toast');
    const toastMsg = document.getElementById('toast-message');
    if (toast && toastMsg) {
        toastMsg.textContent = message;
        toast.classList.add('show');
        setTimeout(() => {
            toast.classList.remove('show');
        }, 4000);
    }
}

function openModal(id) {
    const modal = document.getElementById(id);
    if(modal) modal.classList.add('open');
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if(modal) modal.classList.remove('open');
}
</script>