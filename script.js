// Состояние корзины из LocalStorage
let cart = JSON.parse(localStorage.getItem('cart_data')) || [];
// Состояние авторизации
let isLoggedIn = JSON.parse(localStorage.getItem('is_logged')) || false;

document.addEventListener("DOMContentLoaded", () => {
    updateCartBadge();
    checkActivePage();
    renderLocalCart();
    
    // Подгрузка профиля в шапку при авторизации
    const profileBtn = document.getElementById('profile-link');
    if (profileBtn && isLoggedIn) {
        profileBtn.href = "profile.html";
    }
});

// Подсветка активной ссылки в шапке
function checkActivePage() {
    const filename = window.location.pathname.split('/').pop() || 'index.html';
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === filename) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

// Всплывающие уведомления (Toast)
function showToast(message) {
    let toast = document.getElementById('toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'toast';
        toast.className = 'toast';
        toast.innerHTML = `
            <div class="toast-icon">✨</div>
            <p id="toast-message" style="font-weight: 600; font-size: 0.9rem;"></p>
        `;
        document.body.appendChild(toast);
    }
    
    document.getElementById('toast-message').textContent = message;
    toast.classList.add('show');
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 4000);
}

// Модальные окна
function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('open');
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.remove('open');
}

// Добавление в корзину
function addToCart(name, price, imgSymbol = '🧶') {
    const existing = cart.find(item => item.name === name);
    if (existing) {
        existing.qty++;
    } else {
        cart.push({ name, price, qty: 1, symbol: imgSymbol });
    }
    saveCart();
    updateCartBadge();
    showToast(`«${name}» успешно добавлен в корзину!`);
}

// Удаление из корзины
function removeFromCart(name) {
    cart = cart.filter(item => item.name !== name);
    saveCart();
    updateCartBadge();
    renderLocalCart();
    showToast('Товар удален из корзины.');
}

function saveCart() {
    localStorage.setItem('cart_data', JSON.stringify(cart));
}

// Бейдж на иконке корзины
function updateCartBadge() {
    const badge = document.getElementById('cart-badge');
    if (!badge) return;
    
    const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
    if (totalQty > 0) {
        badge.textContent = totalQty;
        badge.classList.remove('hidden');
    } else {
        badge.classList.add('hidden');
    }
}

// Рендеринг страницы корзины (cart.html)
function renderLocalCart() {
    const container = document.getElementById('full-cart-items');
    const calcList = document.getElementById('full-cart-calculation-list');
    const totalEl = document.getElementById('full-cart-total');
    
    if (!container) return;
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 5rem 2rem; background: rgba(255,255,255,0.4); border: 2px dashed rgba(112,56,17,0.1); border-radius: 2rem;">
                <h3 style="font-family: var(--font-display); font-weight: bold; font-size: 1.5rem; margin-bottom: 1rem;">Корзина пуста</h3>
                <p style="margin-bottom: 2rem; opacity: 0.7;">Добавьте нежнейшую альпаку или спицы в каталоге!</p>
                <a href="shop.html" class="btn btn-primary">В магазин</a>
            </div>
        `;
        calcList.innerHTML = `<p style="opacity: 0.5; font-size: 0.9rem;">Корзина пуста</p>`;
        totalEl.textContent = '0 ₽';
        return;
    }
    
    container.innerHTML = '';
    calcList.innerHTML = '';
    let totalSum = 0;
    
    cart.forEach(item => {
        const cost = item.price * item.qty;
        totalSum += cost;
        
        const div = document.createElement('div');
        div.className = 'cart-item';
        div.innerHTML = `
            <div class="cart-item-info">
                <div class="cart-item-preview">${item.symbol}</div>
                <div class="cart-item-details">
                    <h4>${item.name}</h4>
                    <p>Мягкая натуральная пряжа для лучших изделий</p>
                </div>
            </div>
            <div class="cart-item-actions">
                <span class="qty-counter">${item.qty} шт</span>
                <span style="font-weight: bold; font-size: 1.15rem;">${cost} ₽</span>
                <button onclick="removeFromCart('${item.name}')" class="trash-btn">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2M10 11v6M14 11v6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        `;
        container.appendChild(div);
        
        const calcDiv = document.createElement('div');
        calcDiv.className = 'summary-row';
        calcDiv.innerHTML = `
            <span>${item.name} (x${item.qty})</span>
            <span>${cost} ₽</span>
        `;
        calcList.appendChild(calcDiv);
    });
    
    totalEl.textContent = `${totalSum} ₽`;
}

// Оформление
function checkoutCartFull() {
    if (cart.length === 0) {
        showToast('Ваша корзина пуста!');
        return;
    }
    cart = [];
    saveCart();
    updateCartBadge();
    renderLocalCart();
    showToast('Успешно забронировано! Наш менеджер готовит заказ к отправке.');
    setTimeout(() => {
        window.location.href = "index.html";
    }, 2000);
}

// Имитация авторизации
function loginMock() {
    localStorage.setItem('is_logged', 'true');
    showToast('Успешный вход в систему!');
    setTimeout(() => {
        window.location.href = "profile.html";
    }, 1000);
}

// Лайки
function likeWork(btn) {
    btn.classList.toggle('active');
    if (btn.classList.contains('active')) {
        showToast('Работа добавлена в ваши избранные ❤️');
    } else {
        showToast('Работа удалена из избранного 🤍');
    }
}

// Запись на МК
function handleBookingSubmit(event) {
    event.preventDefault();
    closeModal('booking-modal');
    showToast('Вы успешно записались на мастер-класс! Наш менеджер перезвонит в течение 15 минут.');
    event.target.reset();
}

// Фильтрация Мастер-классов
function filterWorkshops(level) {
    const buttons = document.querySelectorAll('.filter-btn');
    buttons.forEach(b => b.classList.remove('active'));
    event.target.classList.add('active');
    
    const cards = document.querySelectorAll('.ws-card');
    cards.forEach(card => {
        const diff = card.getAttribute('data-difficulty');
        if (level === 'all' || diff === level) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}
