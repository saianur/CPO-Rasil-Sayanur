<?php if ($page === 'home'): ?>
<h2>PHP тілінде веб-қосымша әзірлеу</h2><p>1-нұсқа: студенттер туралы мәліметтер жүйесі. Жоба PHP негіздерін, тіркеу формасын және MySQL дерекқорымен жұмысты біріктіреді.</p>
<div class="cards"><section><h3>01–03. PHP негіздері</h3><p>Айнымалылар, есептеулер, шарттар, циклдер, массивтер және функциялар.</p><a href="?page=task1">Тапсырмаларды көру →</a></section><section><h3>04. Тіркелу және кіру</h3><p>Серверлік валидация, құпиясөз хеші және сессия.</p><a href="?page=register">Тіркелу →</a></section><section><h3>05. Студенттер тізімі</h3><p>Қосу, іздеу, өңдеу және растаумен жою.</p><a href="?page=students">Тізімді ашу →</a></section></div>
<?php elseif ($page === 'task1'): ?>
<h2>1-тапсырма. Айнымалылар мен деректер типтері</h2>
<?php $name='Саянұр'; $age=21; $price=10000.0; $isStudent=true; $subjects=['PHP','MySQL']; ?>
<pre><?php ob_start(); var_dump($name, $age, $price, $isStudent, $subjects); echo e(ob_get_clean()); ?></pre>
<?php $width=8; $height=5; $area=$width*$height; $perimeter=2*($width+$height); $vatPrice=$price*1.12; ?>
<table><tr><th>Есеп</th><th>Нәтиже</th></tr><tr><td>Тіктөртбұрыш: 8 × 5</td><td>Аудан: <?= $area ?>; периметр: <?= $perimeter ?></td></tr><tr><td>10 000 ₸ + тапсырмадағы 12% ҚҚС</td><td><?= number_format($vatPrice,2,'.',' ') ?> ₸</td></tr></table>
<?php elseif ($page === 'task2'): ?>
<h2>2-тапсырма. Шарттар мен циклдер</h2>
<form method="get"><input type="hidden" name="page" value="task2"><label>Балл (0–100)<input name="score" type="number" min="0" max="100" value="<?= e($_GET['score'] ?? '85') ?>"></label><label>Факториал (0–20)<input name="n" type="number" min="0" max="20" value="<?= e($_GET['n'] ?? '5') ?>"></label><button>Есептеу</button></form>
<?php $score=filter_var($_GET['score'] ?? '85',FILTER_VALIDATE_INT); $n=filter_var($_GET['n'] ?? '5',FILTER_VALIDATE_INT);
try { if ($score === false || $n === false) throw new InvalidArgumentException('Бүтін сан енгізіңіз.'); echo '<p class="success">Балл: '.e($score).' → '.e(grade($score)).'; '.e($n).'! = '.e(factorial($n)).'</p>'; }
catch (InvalidArgumentException $exception) { echo '<p class="error">'.e($exception->getMessage()).'</p>'; } ?>
<p>Шкала: A — 90–100; B — 80–89; C — 70–79; D — 60–69; F — 0–59.</p>
<h3>1–10 көбейту кестесі (for циклі)</h3><div class="scroll"><table class="multiplication"><tr><th>×</th><?php for($j=1;$j<=10;$j++): ?><th><?= $j ?></th><?php endfor; ?></tr><?php for($i=1;$i<=10;$i++): ?><tr><th><?= $i ?></th><?php for($j=1;$j<=10;$j++): ?><td><?= $i*$j ?></td><?php endfor; ?></tr><?php endfor; ?></table></div>
<?php elseif ($page === 'task3'): $students=sampleStudents(); $best=bestStudent($students); ?>
<h2>3-тапсырма. Массивтер мен функциялар</h2><p class="success">Орташа балл: <?= number_format(averageScore($students),2) ?>. Ең жоғары нәтиже: <?= e($best['full_name']) ?> — <?= e($best['average_score']) ?>.</p>
<table><tr><th>Аты-жөні</th><th>Курс</th><th>Орташа балл ↓</th></tr><?php foreach(sortStudents($students) as $row): ?><tr><td><?= e($row['full_name']) ?></td><td><?= e($row['course']) ?></td><td><?= e($row['average_score']) ?></td></tr><?php endforeach; ?></table>
<?php elseif ($page === 'register' || $page === 'login'): ?>
<h2><?= $page === 'register' ? '4-тапсырма. Тіркелу' : 'Жүйеге кіру' ?></h2>
<form class="panel" method="post"><?php csrfField(); ?>
<?php if ($page === 'register'): ?><label>Аты-жөні<input name="full_name" maxlength="120" value="<?= e(input($values,'full_name')) ?>" required autocomplete="name"></label><?php endif; ?>
<label>Email<input type="email" name="email" maxlength="190" value="<?= e(input($values,'email')) ?>" required autocomplete="email"></label>
<label>Құпиясөз<input type="password" name="password" <?= $page === 'register' ? 'minlength="8" autocomplete="new-password"' : 'autocomplete="current-password"' ?> required></label>
<?php if ($page === 'register'): ?><label>Туған жылы<input type="number" name="birth_year" min="1900" max="<?= date('Y') ?>" value="<?= e(input($values,'birth_year')) ?>" required></label><?php endif; ?>
<button><?= $page === 'register' ? 'Тіркелу' : 'Кіру' ?></button></form>
<?php elseif ($page === 'students' || $page === 'edit'): ?>
<h2><?= $page === 'edit' ? 'Студент мәліметін өңдеу' : '5-тапсырма. Студенттер тізімі' ?></h2>
<?php if ($page === 'students'): ?><form method="get" class="search"><input type="hidden" name="page" value="students"><label>Аты-жөні бойынша іздеу<input name="q" value="<?= e(input($_GET,'q')) ?>"></label><button>Іздеу</button><a href="?page=students">Тазарту</a></form>
<div class="scroll"><table><tr><th>ID</th><th>Аты-жөні</th><th>Курс</th><th>Орташа балл</th><th>Әрекет</th></tr><?php foreach($rows as $row): ?><tr><td><?= e($row['id']) ?></td><td><?= e($row['full_name']) ?></td><td><?= e($row['course']) ?></td><td><?= e($row['average_score']) ?></td><td><a href="?page=edit&amp;id=<?= e($row['id']) ?>">Өңдеу</a> <a class="danger" href="?page=delete&amp;id=<?= e($row['id']) ?>">Жою</a></td></tr><?php endforeach; ?></table></div><?php if (!$rows): ?><p>Жазба табылмады.</p><?php endif; ?><h3>Жаңа студент қосу</h3><?php endif; ?>
<form class="panel" method="post"><?php csrfField(); ?><label>Аты-жөні<input name="full_name" maxlength="120" value="<?= e(input($values,'full_name')) ?>" required></label><label>Курс<input name="course" type="number" min="1" max="6" value="<?= e($values['course'] ?? '') ?>" required></label><label>Орташа балл<input name="average_score" type="number" min="0" max="100" step="0.01" value="<?= e($values['average_score'] ?? '') ?>" required></label><button><?= $page === 'edit' ? 'Сақтау' : 'Қосу' ?></button></form>
<?php elseif ($page === 'delete' && $student): ?>
<h2>Жоюды растау</h2><p><strong><?= e($student['full_name']) ?></strong> жазбасын жойғыңыз келе ме?</p><form method="post"><?php csrfField(); ?><button class="delete">Иә, жою</button> <a href="?page=students">Бас тарту</a></form>
<?php endif; ?>
