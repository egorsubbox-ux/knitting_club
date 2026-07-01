<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Услуги — Knitting Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <style>
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2.5rem; margin-top: 1.5rem; }
        .service-card { background-color: var(--color-cream); border: 2px solid rgba(112, 56, 17, 0.2); border-radius: 2rem; padding: 3rem 2rem; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 1.5rem; transition: all 0.3s ease; }
        .service-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(112, 56, 17, 0.08); }
        .service-icon { color: var(--color-orange); width: 80px; height: 80px; display: flex; align-items: center; justify-content: center; }
        .service-icon svg { width: 100%; height: 100%; }
        .service-title { font-family: var(--font-display); font-weight: 700; font-size: 1.5rem; color: var(--color-wood); }
        
        /* Управление генератором случайных палитр */
        .palette-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid rgba(112, 56, 17, 0.1);
            padding-bottom: 1.5rem;
        }
        
        .random-btn {
            background-color: var(--color-orange);
            color: white;
            border: none;
            font-family: var(--font-display);
            font-weight: bold;
            font-size: 0.9rem;
            padding: 0.8rem 1.8rem;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(223, 116, 34, 0.2);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .random-btn:hover {
            background-color: var(--color-wood);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(112, 56, 17, 0.2);
        }
        
        .random-btn:active {
            transform: translateY(0);
        }

        .random-badge {
            background-color: var(--color-green);
            color: white;
            font-size: 0.65rem;
            font-weight: bold;
            padding: 0.2rem 0.6rem;
            border-radius: 5px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: inline-block;
            margin-bottom: 0.5rem;
        }
        
        @media (max-width: 992px) { 
            .grid-3 { grid-template-columns: 1fr; }
            .palette-header-row { flex-direction: column; align-items: flex-start; }
            .random-btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="page-banner">
        <h1>Услуги</h1>
    </section>

    <main class="container">
        <div class="grid-3">
            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="12" r="8" stroke-dasharray="2 2" />
                        <path d="M4 4l16 16M20 4L4 20" />
                    </svg>
                </div>
                <h3 class="service-title">Вязание на заказ</h3>
                <p>Индивидуальное изделие по вашим меркам и пожеланиям</p>
                <button onclick="openModal('booking-modal')" class="btn btn-outline" style="width: 100%;">Заказать</button>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="6" cy="6" r="3" />
                        <circle cx="6" cy="18" r="3" />
                        <line x1="9.8" y1="8.2" x2="20" y2="17" />
                        <line x1="9.8" y1="15.8" x2="20" y2="7" />
                    </svg>
                </div>
                <h3 class="service-title">Мастер-классы</h3>
                <p>Обучаем с нуля и помогаем развить навыки вязания</p>
                <a href="workshops.php" class="btn btn-outline" style="width: 100%;">Расписание</a>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M12 2a10 10 0 0 1 10 10c0 5.5-4.5 10-10 10S2 17.5 2 12 6.5 2 12 2z" />
                        <path d="M12 6c3.3 0 6 2.7 6 6s-2.7 6-6 6-6-2.7-6-6 2.7-6 6-6z" />
                    </svg>
                </div>
                <h3 class="service-title">Магазин пряжи</h3>
                <p>Широкий выбор пряжи, спиц, крючков и аксессуаров</p>
                <a href="shop.php" class="btn btn-outline" style="width: 100%;">В магазин</a>
            </div>
        </div>
    </main>

    <!-- Раздел "Вдохновение цветом" на базе API ColourLovers -->
    <section class="container" style="padding-top: 0;">
        <div class="palette-header-row">
            <div>
                <h2 class="section-title" style="margin-bottom: 0.5rem; border-bottom: none;">Вдохновение цветом</h2>
                <p style="opacity: 0.8; max-width: 700px;">Выберите идеальное сочетание цветов для вашего будущего свитера или игрушки. Нажмите на цвет, чтобы скопировать его HEX-код!</p>
            </div>
            <button onclick="getRandomPalette()" class="random-btn" id="random-trigger">
                Мне повезет!
            </button>
        </div>
        
        <div id="palettes-container" class="palette-grid">
            <p style="opacity:0.6; grid-column: 1/-1; text-align: center;">Загрузка уютных сочетаний...</p>
        </div>
    </section>

    <div id="booking-modal" class="modal-overlay">
        <div class="modal-content">
            <button onclick="closeModal('booking-modal')" class="modal-close">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <h3 style="font-family: var(--font-display); font-weight: bold; font-size: 1.5rem; margin-bottom: 0.5rem;">Вязание на заказ</h3>
            <p style="font-size: 0.85rem; opacity: 0.7; margin-bottom: 1.5rem;">Заполните ваши требования для просчета индивидуального заказа.</p>
            <form action="services.php" method="POST" onsubmit="event.preventDefault(); showToast('Ваш заказ принят в обработку!'); closeModal('booking-modal');">
                <div class="form-group">
                    <label>Тип изделия</label>
                    <input type="text" required class="form-control" placeholder="Свитер, плед...">
                </div>
                <div class="form-group">
                    <label>Ваши пожелания</label>
                    <textarea class="form-control" placeholder="Цвет, узоры, размеры..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Отправить</button>
            </form>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        // Первоначальная загрузка новых палитр
        fetch('get_palettes.php')
            .then(response => response.json())
            .then(palettes => {
                const container = document.getElementById('palettes-container');
                if (!palettes || palettes.length === 0) {
                    container.innerHTML = '<p style="opacity:0.6; grid-column:1/-1; text-align: center;">Не удалось загрузить палитры. Попробуйте обновить страницу.</p>';
                    return;
                }
                
                container.innerHTML = '';
                palettes.forEach(p => {
                    renderPaletteCard(p, false);
                });
            })
            .catch(err => {
                console.error(err);
                document.getElementById('palettes-container').innerHTML = '<p style="opacity:0.6; grid-column:1/-1; text-align: center;">Ошибка подключения к API.</p>';
            });
    });

    // Функция отрисовки карточки палитры
    function renderPaletteCard(p, prepend = false, isRandom = false) {
        const container = document.getElementById('palettes-container');
        const card = document.createElement('div');
        card.className = 'palette-card';
        if (isRandom) {
            card.style.border = '2px solid var(--color-green)';
            card.style.transform = 'scale(0.95)';
            card.style.opacity = '0';
            card.style.transition = 'all 0.5s ease-out';
        }
        
        let colorsHtml = '';
        p.colors.forEach(color => {
            const cleanColor = String(color).replace('#', '');
            colorsHtml += `
                <div class="color-swatch" 
                     style="background-color: #${cleanColor}; flex: 1; height: 100%; min-height: 60px; cursor: pointer; position: relative;" 
                     data-hex="#${cleanColor}" 
                     onclick="copyHex('#${cleanColor}')" 
                     title="Нажмите, чтобы скопировать цвет">
                </div>`;
        });
        
        card.innerHTML = `
            <div>
                ${isRandom ? '<span class="random-badge">Случайный подбор</span>' : ''}
                <h4 class="palette-title">${p.title}</h4>
            </div>
            <div class="palette-colors-row" style="display: flex; height: 60px; border-radius: 0.75rem; overflow: hidden; box-shadow: inset 0 2px 5px rgba(0,0,0,0.1); width: 100%;">${colorsHtml}</div>
            <p style="font-size:0.75rem; opacity:0.6; text-align:center; margin-top: 0.5rem;">Автор: ${p.userName}</p>
        `;
        
        if (prepend) {
            container.insertBefore(card, container.firstChild);
            // Анимация плавного появления для случайно сгенерированной карточки
            setTimeout(() => {
                card.style.transform = 'scale(1)';
                card.style.opacity = '1';
            }, 50);
        } else {
            container.appendChild(card);
        }
    }

    // Запрос случайной палитры
    function getRandomPalette() {
        const btn = document.getElementById('random-trigger');
        btn.disabled = true;
        btn.style.opacity = '0.7';
        
        fetch('get_random_palette.php')
            .then(response => response.json())
            .then(data => {
                // API отдает массив с одним элементом
                const palette = Array.isArray(data) ? data[0] : data;
                if (palette) {
                    renderPaletteCard(palette, true, true);
                    showToast(`Палитра «${palette.title}» успешно добавлена!`);
                }
                btn.disabled = false;
                btn.style.opacity = '1';
            })
            .catch(err => {
                console.error(err);
                showToast('Ошибка при загрузке случайной палитры.');
                btn.disabled = false;
                btn.style.opacity = '1';
            });
    }

    function copyHex(hex) {
        const el = document.createElement('textarea');
        el.value = hex;
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);
        
        if (typeof showToast === 'function') {
            showToast(`Цвет ${hex} скопирован в буфер обмена!`);
        }
    }
    </script>
</body>
</html>