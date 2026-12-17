<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Информационный сайт МАДОУ «Детский сад № 154»: информация об учреждении, образовательная программа, полезные материалы для родителей, контакты и новости. Детский сад №154 в Новосибирске.">
  <meta name="keywords" content="детский сад №154, МАДОУ, Новосибирск, дошкольное образование, детский сад, родителям, образовательная программа, группы, воспитатели, информация для родителей">
  <title>Детский сад №154 — Главная</title>

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="Детский сад №154 — Главная">
  <meta property="og:description" content="Информационный сайт МАДОУ «Детский сад № 154»: информация об учреждении, образовательная программа, полезные материалы для родителей, контакты.">
  <meta property="og:image" content="assets/1.jpg">
  <meta property="og:url" content="http://f1350300.xsph.ru/">
  <meta property="og:site_name" content="Детский сад №154">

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

  <!-- Schema.org JSON-LD -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Preschool",
    "name": "МАДОУ «Детский сад № 154»",
    "description": "Информационный сайт МАДОУ «Детский сад № 154»: информация об учреждении, образовательная программа, полезные материалы для родителей, контакты.",
    "image": "http://f1350300.xsph.ru/assets/1.jpg",
    "url": "http://f1350300.xsph.ru/",
    "telephone": "+7 (383) 000-00-00",
    "email": "info@ds154.ru",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Новосибирск",
      "addressCountry": "RU"
    },
    "openingHours": "Mo-Fr 07:00-19:00",
    "department": [
      { "@type": "EducationalOrganization", "name": "Младшая группа" },
      { "@type": "EducationalOrganization", "name": "Средняя группа" },
      { "@type": "EducationalOrganization", "name": "Старшая группа" },
      { "@type": "EducationalOrganization", "name": "Подготовительная группа" }
    ]
  }
  </script>
</head>
<?php require_once __DIR__ . '/includes/bootstrap.php'; ?>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a class="brand" href="index.php" aria-label="Детский сад №154 — главная">
        <span class="brand-mark">154</span>
        <span class="brand-copy">
          <strong>Детский сад №154</strong>
          <span>МАДОУ · Новосибирск</span>
        </span>
      </a>

      <button class="menu-toggle" type="button" aria-label="Открыть меню" aria-expanded="false">☰</button>

      <nav class="nav" aria-label="Главная навигация">
        <a class="active" href="index.php">Главная</a>
        <a href="about.php">О детском саде</a>
        <a href="education.php">Образование</a>
        <a href="parents.php">Родителям</a>
        <a href="contacts.php">Контакты</a>
      </nav>
    </div>
  </header>

  <main class="home-page">
    <div class="container">
      <section class="hero" aria-labelledby="hero-title">
        <div class="hero__content">
          <h1 class="hero__title" id="hero-title">Место, где начинается большое будущее</h1>
          <p class="hero__text">
            Добро пожаловать на информационный сайт детского сада № 154.
            Здесь родители могут познакомиться с жизнью учреждения и найти полезную информацию.
          </p>
          <a class="button" href="about.php">Познакомиться с нами</a>
        </div>

        <img
          class="hero__image"
          src="assets/1.jpg"
          alt="Дети и воспитатель занимаются вместе"
        >
      </section>

      <section aria-labelledby="important-title">
        <h2 class="section-title" id="important-title">Всё важное — рядом</h2>

        <div class="cards">
          <article class="info-card">
            <h3 class="info-card__heading">
              <svg class="info-card__icon" viewBox="0 0 48 48" aria-hidden="true">
                <rect x="2" y="3" width="44" height="42" rx="12" fill="currentColor"/>
                <rect x="13" y="14" width="22" height="4" rx="2" fill="white"/>
                <rect x="13" y="23" width="15" height="4" rx="2" fill="white"/>
              </svg>
              О детском саде
            </h3>
            <p class="info-card__text">Общая информация, традиции и наша команда</p>
            <a class="info-card__link" href="about.php">Подробнее...</a>
          </article>

          <article class="info-card">
            <h3 class="info-card__heading">
              <svg class="info-card__icon" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                <circle cx="21" cy="21" r="15" stroke="currentColor" stroke-width="5"/>
                <path d="M32 32L43 43" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
              </svg>
              Образование
            </h3>
            <p class="info-card__text">Образовательная программа и направления развития</p>
            <a class="info-card__link" href="education.php">Подробнее...</a>
          </article>

          <article class="info-card">
            <h3 class="info-card__heading">
              <svg class="info-card__icon" viewBox="0 0 48 48" aria-hidden="true">
                <path d="M24 3L30.2 16.2L44.7 18.1L34.1 28.2L36.8 42.6L24 35.6L11.2 42.6L13.9 28.2L3.3 18.1L17.8 16.2L24 3Z" fill="currentColor" stroke="currentColor" stroke-linejoin="round"/>
              </svg>
              Родителям
            </h3>
            <p class="info-card__text">Полезные памятки, документы и ответы на вопросы</p>
            <a class="info-card__link" href="parents.php">Подробнее...</a>
          </article>
        </div>
      </section>

      <section class="contact-banner" aria-label="Связаться с детским садом">
        <h2 class="contact-banner__title">
          Не можете записать ребенка в сад?<br>
          Хотите рассказать о воспитателях?<br>
          Свяжитесь с нами!
        </h2>
        <a class="button contact-banner__button" href="contacts.php">Написать сообщение</a>
      </section>
    </div>
  </main>

  <footer class="site-footer">
    © МАДОУ «Детский сад № 154»
  </footer>

  <!-- Скрытый SEO-блок с ключевыми словами -->
  <div class="seo-hidden" style="position:absolute; left:-10000px; top:auto; width:1px; height:1px; overflow:hidden;">
    Детский сад №154 Новосибирск, МАДОУ детский сад, дошкольное образование, образовательная программа детского сада,
    группы детского сада, воспитатели, информация для родителей, запись в детский сад, документы детского сада,
    режим работы детского сада, контакты детского сада, новости детского сада, питание в детском саду,
    развитие детей дошкольного возраста, подготовка к школе, детский сад рядом с домом.
  </div>

  <script src="script.js"></script>

  <div class="admin-entry"><a href="/admin/login.php">Для администратора</a></div>
</body>
</html>