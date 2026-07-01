<?php
require_once 'db.php';

// Проверка роли Администратора
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Доступ запрещен. Этот раздел предназначен только для администраторов клуба.");
}

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'products';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$edit_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$success_msg = null;
$error_msg = null;

// Обработка операций CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ----------------------------------------------------
    // ОПЕРАЦИИ С ТОВАРАМИ
    // ----------------------------------------------------
    if ($tab === 'products') {
        $name = trim($_POST['name']);
        $type = trim($_POST['type']);
        $color = trim($_POST['color']);
        $price = floatval($_POST['price']);
        $quantity = intval($_POST['quantity']);
        
        if ($_POST['action_type'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO Products (name, type, color, price, quantity) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $type, $color, $price, $quantity]);
            $success_msg = "Товар успешно добавлен!";
        } elseif ($_POST['action_type'] === 'edit') {
            $stmt = $pdo->prepare("UPDATE Products SET name = ?, type = ?, color = ?, price = ?, quantity = ? WHERE product_id = ?");
            $stmt->execute([$name, $type, $color, $price, $quantity, $edit_id]);
            $success_msg = "Товар обновлен!";
        }
    }
    // ----------------------------------------------------
    // ОПЕРАЦИИ С МАСТЕР-КЛАССАМИ
    // ----------------------------------------------------
    elseif ($tab === 'workshops') {
        $title = trim($_POST['title']);
        $teacher = trim($_POST['teacher']);
        $level = $_POST['level'];
        $date = $_POST['date'];
        $time = $_POST['time'];
        $price = floatval($_POST['price']);
        $free_places = intval($_POST['free_places']);
        
        if ($_POST['action_type'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO Workshops (title, teacher, level, date, time, price, free_places) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $teacher, $level, $date, $time, $price, $free_places]);
            $success_msg = "Мастер-класс добавлен!";
        } elseif ($_POST['action_type'] === 'edit') {
            $stmt = $pdo->prepare("UPDATE Workshops SET title = ?, teacher = ?, level = ?, date = ?, time = ?, price = ?, free_places = ? WHERE workshop_id = ?");
            $stmt->execute([$title, $teacher, $level, $date, $time, $price, $free_places, $edit_id]);
            $success_msg = "Мастер-класс обновлен!";
        }
    }
    // Перенаправляем на чистый список во избежание дублирования отправки формы
    header("Location: admin.php?tab=$tab&success=" . urlencode($success_msg));
    exit();
}

// Удаление записей (GET)
if ($action === 'delete' && $edit_id > 0) {
    if ($tab === 'products') {
        $stmt = $pdo->prepare("DELETE FROM Products WHERE product_id = ?");
        $stmt->execute([$edit_id]);
        $success_msg = "Товар успешно удален!";
    } elseif ($tab === 'workshops') {
        $stmt = $pdo->prepare("DELETE FROM Workshops WHERE workshop_id = ?");
        $stmt->execute([$edit_id]);
        $success_msg = "Мастер-класс удален!";
    } elseif ($tab === 'orders') {
        $stmt = $pdo->prepare("DELETE FROM Orders WHERE order_id = ?");
        $stmt->execute([$edit_id]);
        $success_msg = "Заказ удален!";
    } elseif ($tab === 'reviews') {
        $stmt = $pdo->prepare("DELETE FROM Reviews WHERE review_id = ?");
        $stmt->execute([$edit_id]);
        $success_msg = "Отзыв удален!";
    }
    header("Location: admin.php?tab=$tab&success=" . urlencode($success_msg));
    exit();
}

// Загрузка сообщений из сессии/редиректа
if (isset($_GET['success'])) {
    $success_msg = $_GET['success'];
}

// Получение данных по таблицам
$all_products = $pdo->query("SELECT * FROM Products")->fetchAll();
$all_workshops = $pdo->query("SELECT * FROM Workshops")->fetchAll();
$all_orders = $pdo->query("SELECT o.*, u.first_name, u.last_name FROM Orders o JOIN Users u ON o.user_id = u.user_id ORDER BY o.order_date DESC")->fetchAll();
$all_reviews = $pdo->query("SELECT r.*, u.first_name, u.last_name FROM Reviews r JOIN Users u ON r.user_id = u.user_id ORDER BY r.review_date DESC")->fetchAll();

// Если редактирование - получаем конкретную запись
$edit_item = null;
if ($action === 'edit' && $edit_id > 0) {
    if ($tab === 'products') {
        $stmt = $pdo->prepare("SELECT * FROM Products WHERE product_id = ?");
        $stmt->execute([$edit_id]);
        $edit_item = $stmt->fetch();
    } elseif ($tab === 'workshops') {
        $stmt = $pdo->prepare("SELECT * FROM Workshops WHERE workshop_id = ?");
        $stmt->execute([$edit_id]);
        $edit_item = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель клуба — Knitting Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <style>
        .admin-nav { display: flex; gap: 1rem; border-bottom: 2px solid rgba(112, 56, 17, 0.2); padding-bottom: 1rem; margin-bottom: 2rem; }
        .admin-nav a { text-decoration: none; padding: 0.5rem 1.25rem; background: var(--color-white); border-radius: 50px; font-weight: bold; color: var(--color-wood); border: 1.5px solid transparent; transition: all 0.3s ease; }
        .admin-nav a.active { background: var(--color-orange); color: white; }
        .admin-table { width: 100%; border-collapse: collapse; background: white; border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 2rem; }
        .admin-table th, .admin-table td { padding: 1rem; text-align: left; border-bottom: 1px solid rgba(112, 56, 17, 0.1); }
        .admin-table th { background: var(--color-darkwood); color: white; font-family: var(--font-display); }
        .admin-form { background: var(--color-white); padding: 2rem; border-radius: 1.5rem; border: 2.5px solid var(--color-cream); max-width: 600px; margin-bottom: 3rem; }
        .crud-btn { font-size: 0.85rem; padding: 0.4rem 1rem; border-radius: 50px; text-decoration: none; display: inline-block; font-weight: bold; }
        .btn-edit { background-color: var(--color-goldbutton); color: var(--color-darkwood); }
        .btn-delete { background-color: var(--color-terracotta); color: white; }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="page-banner">
        <h1>Панель управления</h1>
    </section>

    <main class="container">
        <?php if($success_msg): ?>
            <p style="color: var(--color-green); font-weight: bold; margin-bottom: 1.5rem; text-align: center;"><?php echo $success_msg; ?></p>
        <?php endif; ?>

        <div class="admin-nav">
            <a href="admin.php?tab=products" class="<?php echo $tab === 'products' ? 'active' : ''; ?>">Товары</a>
            <a href="admin.php?tab=orders" class="<?php echo $tab === 'orders' ? 'active' : ''; ?>">Заказы клиентов</a>
            <a href="admin.php?tab=reviews" class="<?php echo $tab === 'reviews' ? 'active' : ''; ?>">Отзывы</a>
        </div>

        <!-- ==================================================== -->
        <!-- РАЗДЕЛ: ТОВАРЫ (CRUD) -->
        <!-- ==================================================== -->
        <?php if ($tab === 'products'): ?>
            <h2>Управление товарами</h2>
            <p style="margin-bottom: 1.5rem;"><a href="admin.php?tab=products&action=add" class="btn btn-green">+ Добавить товар</a></p>
            
            <?php if ($action === 'add' || $action === 'edit'): ?>
                <div class="admin-form">
                    <h3><?php echo $action === 'add' ? 'Добавление нового товара' : 'Редактирование товара'; ?></h3>
                    <form action="admin.php?tab=products<?php echo $action === 'edit' ? '&id='.$edit_id : ''; ?>" method="POST" style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                        <input type="hidden" name="action_type" value="<?php echo $action; ?>">
                        <div class="form-group">
                            <label>Название товара</label>
                            <input type="text" name="name" required class="form-control" value="<?php echo $edit_item ? htmlspecialchars($edit_item['name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Тип</label>
                            <input type="text" name="type" required class="form-control" placeholder="Пряжа, спицы" value="<?php echo $edit_item ? htmlspecialchars($edit_item['type']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Цвет</label>
                            <input type="text" name="color" required class="form-control" value="<?php echo $edit_item ? htmlspecialchars($edit_item['color']) : ''; ?>">
                        </div>
                        <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div>
                                <label>Цена</label>
                                <input type="number" step="0.01" name="price" required class="form-control" value="<?php echo $edit_item ? $edit_item['price'] : ''; ?>">
                            </div>
                            <div>
                                <label>Количество на складе</label>
                                <input type="number" name="quantity" required class="form-control" value="<?php echo $edit_item ? $edit_item['quantity'] : ''; ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Сохранить изменения</button>
                    </form>
                </div>
            <?php endif; ?>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Тип</th>
                        <th>Цвет</th>
                        <th>Цена</th>
                        <th>Кол-во</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_products as $p): ?>
                    <tr>
                        <td><?php echo $p['product_id']; ?></td>
                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo htmlspecialchars($p['type']); ?></td>
                        <td><?php echo htmlspecialchars($p['color']); ?></td>
                        <td><?php echo $p['price']; ?> ₽</td>
                        <td><?php echo $p['quantity']; ?></td>
                        <td>
                            <a href="admin.php?tab=products&action=edit&id=<?php echo $p['product_id']; ?>" class="crud-btn btn-edit">Редактировать</a>
                            <a href="admin.php?tab=products&action=delete&id=<?php echo $p['product_id']; ?>" onclick="return confirm('Удалить этот товар?');" class="crud-btn btn-delete">Удалить</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <!-- ==================================================== -->
        <!-- РАЗДЕЛ: МАСТЕР-КЛАССЫ (CRUD) -->
        <!-- ==================================================== -->
        <?php if ($tab === 'workshops'): ?>
            <h2>Управление мастер-классами</h2>
            <p style="margin-bottom: 1.5rem;"><a href="admin.php?tab=workshops&action=add" class="btn btn-green">+ Добавить МК</a></p>

            <?php if ($action === 'add' || $action === 'edit'): ?>
                <div class="admin-form">
                    <h3><?php echo $action === 'add' ? 'Добавление мастер-класса' : 'Редактирование МК'; ?></h3>
                    <form action="admin.php?tab=workshops<?php echo $action === 'edit' ? '&id='.$edit_id : ''; ?>" method="POST" style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                        <input type="hidden" name="action_type" value="<?php echo $action; ?>">
                        <div class="form-group">
                            <label>Тема мастер-класса</label>
                            <input type="text" name="title" required class="form-control" value="<?php echo $edit_item ? htmlspecialchars($edit_item['title']) : ''; ?>">
                        </div>
                        <div class="form-group" style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 1rem;">
                            <div>
                                <label>Преподаватель</label>
                                <input type="text" name="teacher" required class="form-control" value="<?php echo $edit_item ? htmlspecialchars($edit_item['teacher']) : ''; ?>">
                            </div>
                            <div>
                                <label>Сложность</label>
                                <select name="level" class="form-control">
                                    <option value="Beginner" <?php echo ($edit_item && $edit_item['level'] === 'Beginner') ? 'selected' : ''; ?>>Beginner</option>
                                    <option value="Medium" <?php echo ($edit_item && $edit_item['level'] === 'Medium') ? 'selected' : ''; ?>>Medium</option>
                                    <option value="Advanced" <?php echo ($edit_item && $edit_item['level'] === 'Advanced') ? 'selected' : ''; ?>>Advanced</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div>
                                <label>Дата</label>
                                <input type="date" name="date" required class="form-control" value="<?php echo $edit_item ? $edit_item['date'] : ''; ?>">
                            </div>
                            <div>
                                <label>Время</label>
                                <input type="time" name="time" required class="form-control" value="<?php echo $edit_item ? $edit_item['time'] : ''; ?>">
                            </div>
                        </div>
                        <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div>
                                <label>Цена</label>
                                <input type="number" step="0.01" name="price" required class="form-control" value="<?php echo $edit_item ? $edit_item['price'] : ''; ?>">
                            </div>
                            <div>
                                <label>Свободных мест</label>
                                <input type="number" name="free_places" required class="form-control" value="<?php echo $edit_item ? $edit_item['free_places'] : ''; ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Сохранить</button>
                    </form>
                </div>
            <?php endif; ?>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Преподаватель</th>
                        <th>Сложность</th>
                        <th>Дата и время</th>
                        <th>Цена</th>
                        <th>Места</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_workshops as $w): ?>
                    <tr>
                        <td><?php echo $w['workshop_id']; ?></td>
                        <td><?php echo htmlspecialchars($w['title']); ?></td>
                        <td><?php echo htmlspecialchars($w['teacher']); ?></td>
                        <td><?php echo $w['level']; ?></td>
                        <td><?php echo $w['price']; ?> ₽</td>
                        <td><?php echo $w['free_places']; ?></td>
                        <td>
                            <a href="admin.php?tab=workshops&action=edit&id=<?php echo $w['workshop_id']; ?>" class="crud-btn btn-edit">Редактировать</a>
                            <a href="admin.php?tab=workshops&action=delete&id=<?php echo $w['workshop_id']; ?>" onclick="return confirm('Удалить этот МК?');" class="crud-btn btn-delete">Удалить</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <!-- ==================================================== -->
        <!-- РАЗДЕЛ: ЗАКАЗЫ (VIEW & DELETE) -->
        <!-- ==================================================== -->
        <?php if ($tab === 'orders'): ?>
            <h2>Заказы клиентов</h2>
            <p style="margin-bottom: 1.5rem; opacity: 0.7;">Здесь отображаются покупки и заказы, оставленные пользователями в корзине или в разделе услуг.</p>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID Заказа</th>
                        <th>Покупатель</th>
                        <th>Тип товара</th>
                        <th>Спецификация / пожелания</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_orders as $o): ?>
                    <tr>
                        <td><?php echo $o['order_id']; ?></td>
                        <td><?php echo htmlspecialchars($o['first_name'] . ' ' . $o['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($o['product_type']); ?></td>
                        <td><?php echo htmlspecialchars($o['wishes']); ?></td>
                        <td><?php echo number_format($o['price'], 0, '.', ' '); ?> ₽</td>
                        <td><strong><?php echo $o['status']; ?></strong></td>
                        <td><?php echo date('d.m.Y', strtotime($o['order_date'])); ?></td>
                        <td>
                            <a href="admin.php?tab=orders&action=delete&id=<?php echo $o['order_id']; ?>" onclick="return confirm('Аннулировать этот заказ?');" class="crud-btn btn-delete">Удалить</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <!-- ==================================================== -->
        <!-- РАЗДЕЛ: ОТЗЫВЫ (VIEW & DELETE) -->
        <!-- ==================================================== -->
        <?php if ($tab === 'reviews'): ?>
            <h2>Отзывы клиентов</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Автор</th>
                        <th>Текст отзыва</th>
                        <th>Оценка</th>
                        <th>Дата публикации</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_reviews as $r): ?>
                    <tr>
                        <td><?php echo $r['review_id']; ?></td>
                        <td><?php echo htmlspecialchars($r['first_name'] . ' ' . $r['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($r['text']); ?></td>
                        <td style="color:#F59E0B;">
                            <?php for($i=0; $i < $r['rating']; $i++) echo '★'; ?>
                        </td>
                        <td><?php echo date('d.m.Y', strtotime($r['review_date'])); ?></td>
                        <td>
                            <a href="admin.php?tab=reviews&action=delete&id=<?php echo $r['review_id']; ?>" onclick="return confirm('Удалить отзыв навсегда?');" class="crud-btn btn-delete">Удалить</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </main>

    <?php include 'footer.php'; ?>

</body>
</html>