<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        $error = 'Ошибка проверки формы.';
    } else {
        $q = db()->prepare('SELECT * FROM admins WHERE username=?');
        $q->execute([trim((string)($_POST['username'] ?? ''))]);
        $a = $q->fetch();

        if ($a && password_verify((string)($_POST['password'] ?? ''), $a['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $a['id'];
            $_SESSION['admin_name'] = $a['username'];
            header('Location: index.php');
            exit;
        }

        $error = 'Неверный логин или пароль.';
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Вход администратора</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
<main class="container admin-login">
    <h1>Вход администратора</h1>

    <?php if ($error): ?>
        <p class="form-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form class="feedback-form" method="post">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
        <label>Логин<input name="username" required></label>
        <label>Пароль<input type="password" name="password" required></label>
        <button class="button">Войти</button>
    </form>

    <p><a href="../index.php">На сайт</a></p>
</main>
</body>
</html>