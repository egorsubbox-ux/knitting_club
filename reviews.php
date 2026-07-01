<?php
require_once 'db.php';

// Добавление отзыва
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_review') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: auth.php");
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $text = trim($_POST['text']);
    $rating = intval($_POST['rating']);
    
    if (!empty($text) && $rating >= 1 && $rating <= 5) {
        $stmt = $pdo->prepare("INSERT INTO Reviews (user_id, text, rating, review_date) VALUES (?, ?, ?, CURDATE())");
        $stmt->execute([$user_id, $text, $rating]);
        $success_msg = "Ваш отзыв успешно опубликован!";
    }
}

// Запрос отзывов с авторами
$reviews = $pdo->query("
    SELECT r.*, u.first_name, u.last_name 
    FROM Reviews r 
    JOIN Users u ON r.user_id = u.user_id 
    ORDER BY r.review_date DESC, r.review_id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отзывы — Knitting Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/reviews.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="page-banner">
        <h1>Отзывы</h1>
    </section>

    <main class="container" style="display: flex; flex-direction: column; gap: 3rem;">
        <?php if(isset($success_msg)): ?>
            <script>window.onload = () => showToast("<?php echo $success_msg; ?>");</script>
        <?php endif; ?>

        <div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <button onclick="openModal('add-review-modal')" class="btn btn-green">Оставить отзыв</button>
            <?php else: ?>
                <a href="auth.php" class="btn btn-green">Войдите, чтобы оставить отзыв</a>
            <?php endif; ?>
        </div>

        <div class="grid-3" id="reviews-list">
            <?php foreach ($reviews as $rev): ?>
            <div class="review-card" style="border: 2px solid rgba(112,56,17,0.25);">
                <div class="quote-mark">“</div>
                <div class="review-footer" style="border-top: none; padding-top: 0;">
                    <div class="user-avatar" style="background-color: var(--color-orange); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-family: var(--font-display);">
                        <?php echo mb_substr($rev['first_name'], 0, 1); ?>
                    </div>
                    <div class="user-info">
                        <h4><?php echo htmlspecialchars($rev['first_name'] . ' ' . $rev['last_name']); ?></h4>
                        <div class="stars">
                            <?php for($i = 0; $i < $rev['rating']; $i++) echo '★'; ?>
                        </div>
                    </div>
                </div>
                <p class="review-text"><?php echo htmlspecialchars($rev['text']); ?></p>
                <div style="font-size: 0.75rem; opacity: 0.5; margin-top: 1rem; text-align: right;">
                    <?php echo date('d.m.Y', strtotime($rev['review_date'])); ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <div id="add-review-modal" class="modal-overlay">
        <div class="modal-content">
            <button onclick="closeModal('add-review-modal')" class="modal-close">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <h3 style="font-family: var(--font-display); font-weight: bold; font-size: 1.5rem; margin-bottom: 1.5rem;">Оставить отзыв</h3>
            <form action="reviews.php" method="POST">
                <input type="hidden" name="action" value="add_review">
                <div class="form-group">
                    <label>Оценка (1-5)</label>
                    <select name="rating" required class="form-control">
                        <option value="5">5 звезд</option>
                        <option value="4">4 звезды</option>
                        <option value="3">3 звезды</option>
                        <option value="2">2 звезды</option>
                        <option value="1">1 звезда</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Текст отзыва</label>
                    <textarea name="text" required class="form-control" rows="4" style="resize:none;" placeholder="Прекрасный клуб..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Отправить</button>
            </form>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>