<?php
if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
    $formError = 'Ошибка проверки формы. Обновите страницу.';
} else {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $subject = trim((string)($_POST['subject'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
        $formError = 'Проверьте заполнение полей и адрес электронной почты.';
    } elseif (mb_strlen($name) > 100 || mb_strlen($subject) > 150 || mb_strlen($message) > 5000) {
        $formError = 'Превышена допустимая длина одного из полей.';
    } else {
        $q = db()->prepare('INSERT INTO messages(name,email,subject,message) VALUES(?,?,?,?)');
        $q->execute([$name, $email, $subject, $message]);
        header('Location: contacts.php?sent=1#feedback');
        exit;
    }
}
