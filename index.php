<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knitting Club — Тепло. Творчество. Вдохновение.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <style>
        /* Стили главной страницы */
        .hero {
            background-image: linear-gradient(rgba(53, 28, 15, 0.45), rgba(53, 28, 15, 0.45)), url('https://images.unsplash.com/photo-1584992791193-5dec183a7c7c?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            min-height: 550px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 4rem 1.5rem;
        }
        .hero-content { max-width: 800px; }
        .hero h1 {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 3.5rem;
            color: var(--color-white);
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        .hero p { font-size: 1.2rem; color: #F3F4F6; margin-bottom: 2.5rem; }
        .hero-buttons { display: flex; justify-content: center; gap: 1.5rem; }
        .about-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 4rem; align-items: center; }
        .about-text { display: flex; flex-direction: column; gap: 1.5rem; }
        .about-highlight { font-size: 1.2rem; font-weight: 600; color: var(--color-wood-light); }
        .about-img-container { border-radius: 2rem; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.15); border: 4px solid var(--color-white); aspect-ratio: 1; }
        .about-img-container img { width: 100%; height: 100%; object-fit: cover; }
        .works-section { background-color: rgba(252, 239, 210, 0.5); border-top: 1px solid rgba(112, 56, 17, 0.1); text-align: center; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem; margin-bottom: 3rem; }
        .card { background-color: var(--color-white); border-radius: 1.5rem; overflow: hidden; display: flex; flex-direction: column; height: 100%; transition: all 0.3s ease; }
        .card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0,0,0,0.1); }
        .card-img-wrapper { position: relative; aspect-ratio: 4/5; overflow: hidden; }
        .card-img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .card-body { padding: 1.5rem; text-align: left; }
        .card-tag { font-size: 0.75rem; font-weight: bold; color: var(--color-orange); text-transform: uppercase; }
        .card-title { font-family: var(--font-display); font-weight: 700; font-size: 1.1rem; margin: 0.25rem 0 0.75rem 0; }
        @media (max-width: 992px) { .grid-4 { grid-template-columns: repeat(2, 1fr); } .about-grid { grid-template-columns: 1fr; } }
        @media (max-width: 576px) { .grid-4 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="hero">
        <div class="hero-content">
            <h1>Тепло. Творчество.<br>Вдохновение.</h1>
            <p>Клуб вязания для тех, кто любит создавать красоту своими руками</p>
            <div class="hero-buttons">
                <a href="workshops.php" class="btn btn-primary">Записаться на мастер-класс</a>
                <a href="shop.php" class="btn btn-secondary">Смотреть каталог</a>
            </div>
        </div>
    </section>

    <section class="container">
        <div class="about-grid">
            <div class="about-text">
                <h2 class="section-title">О нашей студии</h2>
                <p class="about-highlight">Мы объединяем вязание на заказ, мастер-классы и продажу качественной пряжи. Наша цель - вдохновлять, обучать и создавать уютное сообщество единомышленников.</p>
                <p>Knitting Club - это не просто магазин пряжи, а полноценное креативное сообщество для вязальщиц и мастеров. Ключевая идея пространства - создать место, где люди могут не только покупать материалы, но и собираться вместе, учиться и находить вдохновение. Дизайн интерьера специально спроектирован так, чтобы он был тёплым и минималистичным, создавая ощущение уюта и спокойствия.</p>
            </div>
            <div class="about-img-container">
                <img src="img/image 12.png" alt="Пряжа на столе">
            </div>
        </div>
    </section>

    <section class="works-section container">
        <h2 class="section-title">Последние работы клиентов</h2>
        <div class="grid-4">
            <div class="card">
                <div class="card-img-wrapper">
                    <img src="img/image 13.png" alt="Тоторо">
                </div>
                <div class="card-body">
                    <span class="card-tag">Амигуруми</span>
                    <h3 class="card-title">Игрушка «Тоторо»</h3>
                    <p style="font-size: 0.85rem; opacity: 0.8;">Связала Мария С. на курсе по игрушкам за 2 занятия.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-img-wrapper">
                    <img src="img/image 14.png" alt="Котята">
                </div>
                <div class="card-body">
                    <span class="card-tag">Игрушки</span>
                    <h3 class="card-title">Пара Котят</h3>
                    <p style="font-size: 0.85rem; opacity: 0.8;">Работа Елены Д. из остатков шерсти премиум-класса.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-img-wrapper">
                    <img src="img/image 15.png" alt="Шарф">
                </div>
                <div class="card-body">
                    <span class="card-tag">Одежда</span>
                    <h3 class="card-title">Кошачий Шарф</h3>
                    <p style="font-size: 0.85rem; opacity: 0.8;">Эксклюзивный теплый шарф от Светланы В.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-img-wrapper">
                    <img src="img/image 16.png" alt="Топ">
                </div>
                <div class="card-body">
                    <span class="card-tag">Крючок</span>
                    <h3 class="card-title">Розовый Топ-Платок</h3>
                    <p style="font-size: 0.85rem; opacity: 0.8;">Легкий ажурный топ-платок, связанный Ольгой К.</p>
                </div>
            </div>
        </div>
        <a href="reviews.php" class="btn btn-green">Смотреть все отзывы</a>
    </section>

    <?php include 'footer.php'; ?>

</body>
</html>