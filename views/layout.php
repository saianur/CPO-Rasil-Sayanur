<!doctype html>
<html lang="kk"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Студенттер жүйесі — PHP СӨЖ</title><link rel="stylesheet" href="style.css"></head>
<body><header><div class="wrap"><p class="eyebrow">АТУ · ВТиПО 23-14 · Рәсіл Саянұр</p><h1>Студенттер жүйесі</h1>
<nav><a href="?page=home">Басты бет</a><a href="?page=task1">1-тапсырма</a><a href="?page=task2">2-тапсырма</a><a href="?page=task3">3-тапсырма</a><a href="?page=students">Студенттер</a>
<?php if (isset($_SESSION['user_id'])): ?><span><?= e($_SESSION['name']) ?></span><form method="post" action="?page=logout"><?php csrfField(); ?><button>Шығу</button></form>
<?php else: ?><a href="?page=register">Тіркелу</a><a href="?page=login">Кіру</a><?php endif; ?></nav></div></header>
<main class="wrap"><?php foreach ($errors as $error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endforeach; ?>
<?php if ($success): ?><p class="success" role="status"><?= e($success) ?></p><?php endif; ?>
<?php require __DIR__ . '/pages.php'; ?></main><footer class="wrap">PHP және MySQL · СӨЖ · 1-нұсқа</footer></body></html>
