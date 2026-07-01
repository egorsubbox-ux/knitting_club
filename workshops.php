<?php
require_once 'db.php';

// Обработка записи на МК
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_ws') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: auth.php");
        exit();
    }
    
    $ws_id = intval($_POST['workshop_id']);
    $user_id = $_SESSION['user_id'];
    
    // Проверка мест
    $stmt = $pdo->prepare("SELECT free_places FROM Workshops WHERE workshop_id = ?");
    $stmt->execute([$ws_id]);
    $ws = $stmt->fetch();
    
    if ($ws && $ws['free_places'] > 0) {
        // Проверка на дубликат записи
        $check = $pdo->prepare("SELECT * FROM WorkshopRegistrations WHERE user_id = ? AND workshop_id = ?");
        $check->execute([$user_id, $ws_id]);
        if ($check->fetch()) {
             $error_msg = "Вы уже записаны на этот мастер-класс!";
        } else {
             // Начинаем транзакцию
             $pdo->beginTransaction();
             $reg = $pdo->prepare("INSERT INTO WorkshopRegistrations (user_id, workshop_id, registration_date) VALUES (?, ?, CURDATE())");
             $reg->execute([$user_id, $ws_id]);
             
             $upd = $pdo->prepare("UPDATE Workshops SET free_places = free_places - 1 WHERE workshop_id = ?");
             $upd->execute([$ws_id]);
             
             $pdo->commit();
             $success_msg = "Успешная запись на мастер-класс!";
        }
    } else {
        $error_msg = "К сожалению, свободные места закончились.";
    }
}

// Фильтр по сложности
$level_filter = isset($_GET['level']) ? $_GET['level'] : 'all';
if ($level_filter !== 'all') {
    $stmt = $pdo->prepare("SELECT * FROM Workshops WHERE level = ?");
    $stmt->execute([ucfirst($level_filter)]);
} else {
    $stmt = $pdo->query("SELECT * FROM Workshops");
}
$workshops = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мастер-классы — Knitting Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/workshops.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="page-banner">
        <h1>Мастер-классы</h1>
    </section>

    <main class="container">
        <?php if(isset($success_msg)): ?>
            <script>window.onload = () => showToast("<?php echo $success_msg; ?>");</script>
        <?php endif; ?>
        <?php if(isset($error_msg)): ?>
            <p style="color: var(--color-terracotta); font-weight: bold; margin-bottom: 1rem; text-align: center;"><?php echo $error_msg; ?></p>
        <?php endif; ?>

        <div class="filters-bar">
            <h2>Уровень сложности</h2>
            <div class="filter-group">
                <a href="workshops.php?level=all" class="filter-btn <?php echo $level_filter === 'all' ? 'active' : ''; ?>">Все</a>
                <a href="workshops.php?level=beginner" class="filter-btn <?php echo $level_filter === 'beginner' ? 'active' : ''; ?>">Нормальный</a>
                <a href="workshops.php?level=medium" class="filter-btn <?php echo $level_filter === 'medium' ? 'active' : ''; ?>">Средний</a>
                <a href="workshops.php?level=advanced" class="filter-btn <?php echo $level_filter === 'advanced' ? 'active' : ''; ?>">Сложный</a>
            </div>
        </div>

        <div class="grid-3">
            <?php if (empty($workshops)): ?>
                <p style="text-align: center; grid-column: span 3; opacity: 0.6;">Мастер-классы выбранной сложности не найдены.</p>
            <?php else: ?>
                <?php foreach ($workshops as $ws): 
                    $badge_class = 'badge-normal';
                    $level_ru = 'Нормальный';
                    if ($ws['level'] === 'Medium') { $badge_class = 'badge-medium'; $level_ru = 'Средний'; }
                    if ($ws['level'] === 'Advanced') { $badge_class = 'badge-hard'; $level_ru = 'Сложный'; }
                ?>
                <div class="card ws-card">
                    <div class="card-img-wrapper">
                        <img src="img/image 20.png" alt="Лягушка">
                    </div>
                    <div class="card-body">
                        <span class="badge <?php echo $badge_class; ?>"><?php echo $level_ru; ?></span>
                        <h3 class="card-title"><?php echo htmlspecialchars($ws['title']); ?></h3>
                        <div class="ws-info">
                            <p><strong><?php echo date('d.m.Y', strtotime($ws['date'])); ?></strong> &nbsp; <?php echo date('H:i', strtotime($ws['time'])); ?></p>
                            <p>Преподаватель: <?php echo htmlspecialchars($ws['teacher']); ?></p>
                            <p>Свободных мест: <strong><?php echo $ws['free_places']; ?></strong></p>
                        </div>
                        <div class="ws-price-row">
                            <span class="price"><?php echo number_format($ws['price'], 0, '.', ' '); ?> ₽</span>
                            <?php if ($ws['free_places'] > 0): ?>
                                <form action="workshops.php?level=<?php echo $level_filter; ?>" method="POST">
                                    <input type="hidden" name="action" value="register_ws">
                                    <input type="hidden" name="workshop_id" value="<?php echo $ws['workshop_id']; ?>">
                                    <button type="submit" class="btn btn-outline" style="padding: 0.5rem 1.5rem; font-size: 0.9rem;">
                                        <?php echo isset($_SESSION['user_id']) ? 'Записаться' : 'Войти и записаться'; ?>
                                    </button>
                                </form>
                            <?php else: ?>
                                <button disabled class="btn btn-outline" style="opacity: 0.5; cursor: not-allowed; padding: 0.5rem 1.5rem; font-size: 0.9rem;">Мест нет</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>