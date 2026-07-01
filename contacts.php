<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты — Knitting Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/contacts.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="page-banner">
        <h1>Контакты</h1>
    </section>

    <main class="container">
        <div class="contacts-grid">
            <div class="contacts-info">
                <h2>Мы всегда на связи</h2>
                <ul class="contacts-list">
                    <li class="contact-item">
                        <div class="contact-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <strong>г. Москва, ул. Сизам, д. 42</strong>
                    </li>
                    <li class="contact-item">
                        <div class="contact-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <strong>+7 (967) 123-42-67</strong>
                    </li>
                    <li class="contact-item">
                        <div class="contact-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <strong>knittingclub@gmail.com</strong>
                    </li>
                    <li class="contact-item" style="align-items: start;">
                        <div class="contact-icon" style="margin-top: 4px;">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <div>
                            <strong>Пн - Пт: 10:00 - 20:00</strong><br>
                            <strong style="opacity: 0.8;">Сб - Вс: 11:00 - 19:00</strong>
                        </div>
                    </li>
                </ul>
            </div>
            
            <div class="map-placeholder">
                <div class="map-bg"></div>
                <div style="position: relative; z-index: 10;">
                    <h3>Здесь карта</h3>
                    <p style="font-size: 0.85rem; opacity: 0.7; margin-bottom: 1.5rem;">Интерактивная карта проезда до студии</p>
                    <button onclick="showToast('Маршрут построен!')" class="btn btn-primary">Проложить маршрут</button>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>