<?php 
require __DIR__ . '/includes/header.php'; 
require __DIR__ . '/includes/news-data.php';

// Получаем статистику
$stats = getNewsStats($news);

// Берём 3 последние новости (по id DESC)
$latest = array_slice(array_reverse($news), 0, 3);
?>

<section class="hero">
    <h1>Научные новости колледжа</h1>
    <p>Исследования, олимпиады и открытия уровня колледжа, города и региона.</p>
    <a class="button" href="/catalog.php">Открыть каталог новостей</a>
</section>

<h2>Последние обновления</h2>

<div class="grid">
    <?php foreach ($latest as $item): ?>
        <article class="card">
            <h2><?= htmlspecialchars($item['title']) ?></h2>
            <p class="meta"><?= htmlspecialchars($item['created_at']) ?></p>
            <p><span class="tag"><?= htmlspecialchars($item['level']) ?></span></p>
            <p><em><?= htmlspecialchars(levelBadge($item['level'])) ?></em></p>
            <p><?= htmlspecialchars($item['content']) ?></p>
            <a class="button" href="/detail.php?id=<?= (int) $item['id'] ?>">Подробнее</a>
        </article>
    <?php endforeach; ?>
</div>

<h2>Статистика</h2>
<p>Всего новостей: <strong><?= $stats['count'] ?></strong></p>
<p>Средняя длина заголовка: <strong><?= $stats['avgTitleLength'] ?></strong> символов</p>

<h2>О проекте</h2>
<p>«Пульс колледжа» — учебный сайт научных новостей. Все имена и записи вымышлены.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>