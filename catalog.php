<?php 
// Сначала только config и helpers (без вывода HTML!)
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';

// Разрешённые значения поля level
$allowedLevels = ['Колледж', 'Город', 'Регион'];

// Белый список сортировок
$allowedSorts = [
    'new'   => 'created_at DESC, id DESC',
    'old'   => 'created_at ASC, id ASC',
    'title' => 'title ASC, id ASC',
];

// Размер страницы (вариант 4: 6 записей)
$perPage = 6;

// === ЧТЕНИЕ ПАРАМЕТРОВ ===
$rawQ = $_GET['q'] ?? '';
$rawLevel = $_GET['level'] ?? '';
$rawSort = $_GET['sort'] ?? '';
$rawPage = $_GET['page'] ?? '';

// === ПРОВЕРКИ (до любого вывода HTML!) ===
$errors = [];

if (!is_string($rawQ)) {
    http_response_code(400);
    $errors[] = 'Параметр поиска должен быть строкой.';
} elseif (mb_strlen($rawQ, 'UTF-8') > 100) {
    http_response_code(400);
    $errors[] = 'Поисковый запрос не должен превышать 100 символов.';
}

if (!is_string($rawLevel)) {
    http_response_code(400);
    $errors[] = 'Параметр уровня должен быть строкой.';
} elseif ($rawLevel !== '' && !in_array($rawLevel, $allowedLevels, true)) {
    http_response_code(400);
    $errors[] = 'Недопустимое значение уровня.';
}

if (!is_string($rawSort)) {
    http_response_code(400);
    $errors[] = 'Параметр сортировки должен быть строкой.';
} elseif ($rawSort !== '' && !isset($allowedSorts[$rawSort])) {
    http_response_code(400);
    $errors[] = 'Недопустимое значение сортировки. Допустимые: new, old, title.';
}

$page = filter_var($rawPage, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($rawPage !== '' && $page === false) {
    http_response_code(400);
    $errors[] = 'Номер страницы должен быть целым положительным числом.';
}

if (!empty($errors)) {
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title></head><body>';
    echo '<div style="background:#ffe0e0;padding:12px;margin:16px 0;">';
    foreach ($errors as $e) {
        echo '<p>' . htmlspecialchars($e) . '</p>';
    }
    echo '</div>';
    echo '<p><a href="/catalog.php">Вернуться в каталог</a></p>';
    echo '</body></html>';
    exit;
}

// Нормализуем значения
$q = trim($rawQ);
$level = $rawLevel;
$sort = $rawSort !== '' ? $rawSort : 'new';
if ($page === false) {
    $page = 1;
}

// === ПОСТРОЕНИЕ SQL-ЗАПРОСА ===
$sql = 'SELECT id, title, content, created_at, level FROM news WHERE 1=1';
$countSql = 'SELECT COUNT(*) AS cnt FROM news WHERE 1=1';
$params = [];
$countParams = [];

if ($q !== '') {
    $sql .= ' AND title LIKE ?';
    $countSql .= ' AND title LIKE ?';
    $params[] = '%' . $q . '%';
    $countParams[] = '%' . $q . '%';
}

if ($level !== '') {
    $sql .= ' AND level = ?';
    $countSql .= ' AND level = ?';
    $params[] = $level;
    $countParams[] = $level;
}

$sql .= ' ORDER BY ' . $allowedSorts[$sort];

// === ПОДСЧЁТ ОБЩЕГО КОЛИЧЕСТВА ===
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($countParams);
$totalCount = (int) $countStmt->fetchColumn();

// === ПАГИНАЦИЯ ===
$totalPages = max(1, (int) ceil($totalCount / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;
$sql .= ' LIMIT ' . (int) $perPage . ' OFFSET ' . (int) $offset;

// === ПОЛУЧЕНИЕ ЗАПИСЕЙ ===
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);

// === URL ДЛЯ ССЫЛОК ПАГИНАЦИИ ===
$baseUrl = '/catalog.php';
$queryParts = [];
if ($q !== '') $queryParts['q'] = $q;
if ($level !== '') $queryParts['level'] = $level;
if ($sort !== 'new') $queryParts['sort'] = $sort;

function buildPageUrl(string $baseUrl, array $baseParts, int $p): string {
    $parts = $baseParts;
    $parts['page'] = $p;
    return $baseUrl . '?' . http_build_query($parts, '', '&amp;', PHP_QUERY_RFC3986);
}

// === ПОДКЛЮЧАЕМ ШАБЛОН ===
require __DIR__ . '/includes/header.php';
?>

<h1>Научные новости</h1>

<?php if ($q !== '' || $level !== ''): ?>
    <p>Найдено новостей: <strong><?= $totalCount ?></strong></p>
    <?php if ($q !== ''): ?>
        <p>Поиск: <strong><?= htmlspecialchars($q) ?></strong></p>
    <?php endif; ?>
    <?php if ($level !== ''): ?>
        <p>Уровень: <strong><?= htmlspecialchars($level) ?></strong></p>
    <?php endif; ?>
<?php else: ?>
    <p>Всего новостей: <strong><?= $totalCount ?></strong></p>
<?php endif; ?>

<form class="filters" method="get" action="/catalog.php">
    <label>Поиск
        <input name="q" maxlength="100" placeholder="Слово в заголовке" value="<?= htmlspecialchars($q) ?>">
    </label>
    <label>Уровень
        <select name="level">
            <option value="">Все уровни</option>
            <?php foreach ($allowedLevels as $l): ?>
                <option value="<?= htmlspecialchars($l) ?>" <?= $level === $l ? 'selected' : '' ?>>
                    <?= htmlspecialchars($l) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Порядок
        <select name="sort">
            <?php
            $sortLabels = [
                'new'   => 'Сначала новые',
                'old'   => 'Сначала старые',
                'title' => 'По названию',
            ];
            foreach ($sortLabels as $key => $label): ?>
                <option value="<?= htmlspecialchars($key) ?>" <?= $sort === $key ? 'selected' : '' ?>>
                    <?= htmlspecialchars($label) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Найти</button>
    <a href="/catalog.php">Сбросить</a>
</form>

<!-- БЛОК ДЛЯ catalog.js: счётчик + общая кнопка скрытия описаний -->
<div class="notice" id="catalog-controls" style="margin: 16px 0;">
    <p>Видимых карточек: <strong id="card-count">0</strong></p>
    <button type="button" id="toggle-descriptions" style="margin-top: 8px;">Скрыть описания</button>
</div>

<?php if (empty($news)): ?>
    <p>Ничего не найдено. Попробуйте изменить параметры поиска.</p>
<?php else: ?>
    <div class="grid" id="news-grid">
        <?php foreach ($news as $item): ?>
            <article class="card" data-id="<?= (int) $item['id'] ?>">
                <h2 class="card-title"><?= htmlspecialchars($item['title']) ?></h2>
                <p class="meta"><?= htmlspecialchars($item['created_at']) ?></p>
                <p><span class="tag"><?= htmlspecialchars($item['level']) ?></span></p>
                <p><em><?= htmlspecialchars(levelBadge($item['level'])) ?></em></p>
                <p class="card-content"><?= htmlspecialchars($item['content']) ?></p>
                <a class="button" href="/detail.php?id=<?= (int) $item['id'] ?>">Подробнее</a>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" style="margin: 24px 0; display: flex; gap: 8px; flex-wrap: wrap;" aria-label="Навигация по страницам">
            <?php if ($page > 1): ?>
                <a href="<?= buildPageUrl($baseUrl, $queryParts, $page - 1) ?>" aria-label="Предыдущая страница">← Назад</a>
            <?php else: ?>
                <span style="opacity: 0.5;">← Назад</span>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <?php if ($p === $page): ?>
                    <strong aria-current="page" style="padding: 6px 12px; background: #2b4c8c; color: #fff; border-radius: 4px;"><?= $p ?></strong>
                <?php else: ?>
                    <a href="<?= buildPageUrl($baseUrl, $queryParts, $p) ?>" style="padding: 6px 12px; border: 1px solid #ccc; border-radius: 4px; text-decoration: none;"><?= $p ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="<?= buildPageUrl($baseUrl, $queryParts, $page + 1) ?>" aria-label="Следующая страница">Вперёд →</a>
            <?php else: ?>
                <span style="opacity: 0.5;">Вперёд →</span>
            <?php endif; ?>
        </nav>
        <p>Страница <?= $page ?> из <?= $totalPages ?></p>
    <?php endif; ?>
<?php endif; ?>

<script src="/catalog.js" defer></script>

<?php require __DIR__ . '/includes/footer.php'; ?>