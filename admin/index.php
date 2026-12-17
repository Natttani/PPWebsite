<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('CSRF error');
    }

    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'status' && in_array($_POST['status'] ?? '', ['new', 'in_progress', 'done'], true)) {
        $q = db()->prepare('UPDATE messages SET status=? WHERE id=?');
        $q->execute([$_POST['status'], $id]);
    } elseif ($action === 'delete') {
        $q = db()->prepare('DELETE FROM messages WHERE id=?');
        $q->execute([$id]);
    }

    header('Location: index.php');
    exit;
}

$items = db()->query('SELECT * FROM messages ORDER BY id DESC')->fetchAll();
$labels = ['new' => 'Новое', 'in_progress' => 'В обработке', 'done' => 'Завершено'];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Обращения</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
<main class="container admin-page">
    <h1>Обращения родителей</h1>
    <p>
        Администратор: <?= htmlspecialchars($_SESSION['admin_name'], ENT_QUOTES, 'UTF-8') ?>
        · <a href="logout.php">Выйти</a>
        · <a href="../index.php">На сайт</a>
    </p>

    <?php if (!$items): ?>
        <p>Обращений пока нет.</p>
    <?php endif; ?>

    <?php foreach ($items as $m): ?>
        <article class="admin-message">
            <h2><?= htmlspecialchars($m['subject'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p>
                <b><?= htmlspecialchars($m['name'], ENT_QUOTES, 'UTF-8') ?></b>
                · <?= htmlspecialchars($m['email'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p><?= nl2br(htmlspecialchars($m['message'], ENT_QUOTES, 'UTF-8')) ?></p>
            <p>
                <?= htmlspecialchars($m['created_at'], ENT_QUOTES, 'UTF-8') ?>
                · <?= htmlspecialchars($labels[$m['status']] ?? $m['status'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <form class="admin-actions" method="post">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                <input type="hidden" name="action" value="status">
                <select name="status">
                    <?php foreach ($labels as $k => $v): ?>
                        <option value="<?= $k ?>" <?= $m['status'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="pill-button">Сохранить</button>
            </form>

            <form method="post" onsubmit="return confirm('Удалить обращение?')">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                <input type="hidden" name="action" value="delete">
                <button class="pill-button">Удалить</button>
            </form>
        </article>
    <?php endforeach; ?>
</main>
</body>
</html>
