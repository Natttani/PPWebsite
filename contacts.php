<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Контакты — Детский сад №154</title>
  <link rel="stylesheet" href="styles.css">
  <!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=115169729', 'ym');

    ym(115169729, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/115169729" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
</head>
<?php
require_once __DIR__ . '/includes/bootstrap.php';
$formError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/includes/submit_feedback.php';
}
?>
<body>
<header class="site-header"><div class="header-inner">
  <a class="brand" href="index.php"><span class="brand-mark">154</span><span class="brand-copy"><strong>Детский сад №154</strong><span>МАДОУ · Новосибирск</span></span></a>
  <button class="menu-toggle" aria-label="Открыть меню" aria-expanded="false">☰</button>
  <nav class="nav">
    <a href="index.php">Главная</a><a href="about.php">О детском саде</a><a href="education.php">Образование</a><a href="parents.php">Родителям</a><a class="active" href="contacts.php">Контакты</a>
  </nav>
</div></header>

<main class="container contacts-page">
  <section class="page-heading">
    <h1>Контакты</h1>
    <p>Здесь вы найдёте актуальную контактную информацию детского сада: адрес, телефон, электронную почту и схему проезда. По всем вопросам, связанным с приёмом, образовательным процессом и жизнью детского сада, вы можете обратиться к администрации удобным для вас способом.</p>
  </section>

  <section class="contact-cards">
    <article class="contact-card">
      <div class="card-heading">
        <svg class="card-icon" viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M24 43s15-13.2 15-25A15 15 0 0 0 9 18c0 11.8 15 25 15 25Z" fill="currentColor"/><circle cx="24" cy="18" r="5.5" fill="white"/><path d="M8 37c-2.2 1.2-3.5 2.7-3.5 4.2C4.5 45 13.2 48 24 48s19.5-3 19.5-6.8c0-1.5-1.3-3-3.5-4.2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        <h2>Адрес</h2>
      </div>
      <p><strong>Юридический и фактический адрес:</strong><br>Корпус 1: 630022, Новосибирская обл., ул. Виктора Шевелева, дом 17
Корпус 2: 630022, г. Новосибирск, ул. Виктора Шевелева, дом 14</p>
    </article>
    <article class="contact-card">
      <div class="card-heading">
        <svg class="card-icon" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true"><rect x="11" y="4" width="26" height="40" rx="2"/><rect x="17" y="10" width="14" height="2.5" rx="1.2" fill="white"/><circle cx="24" cy="37" r="2" fill="white"/></svg>
        <h2>Телефон</h2>
      </div>
      <p><strong>Телефон приёмной:</strong><br>(383) 227-45-00 (Приёмная)<br>(383) 227-40-47, 227-45-12(Отдел дошкольного образования)</p>
    </article>
  </section>

  
  <section class="feedback-section" id="feedback">
    <h2 class="text-feedback">Обратная связь</h2>
    <p class="text-feedback">Оставьте учебное обращение администрации. Не указывайте персональные данные детей.</p>
    <?php if (!empty($_GET['sent'])): ?><p class="form-success">Сообщение отправлено. Спасибо!</p><?php endif; ?>
    <?php if (!empty($formError)): ?><p class="form-error"><?= htmlspecialchars($formError, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <form class="feedback-form" method="post" action="contacts.php#feedback">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
      <label>Ваше имя<input name="name" maxlength="100" required></label>
      <label>Электронная почта<input type="email" name="email" maxlength="190" required></label>
      <label>Тема обращения<input name="subject" maxlength="150" required></label>
      <label>Сообщение<textarea name="message" rows="5" maxlength="5000" required></textarea></label>
      <button class="button" type="submit">Отправить сообщение</button>
    </form>
  </section>

</main>

<footer class="site-footer">© МАДОУ «Детский сад № 154»</footer>
<script src="script.js"></script>

<div class="admin-entry"><a href="/admin/login.php">Для администратора</a></div>
</body></html>
