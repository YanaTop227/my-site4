<?php 
// Защита: только admin может зайти на эту страницу
require_once __DIR__ . '/access.php';
auth_require_admin();

// Подключаем helpers для функции levelBadge() и getNewsStats()
require_once __DIR__ . '/includes/helpers.php';

// Разрешённые значения поля level
$allowedLevels = ['Колледж', 'Город', 'Регион'];

// Состояние формы
$errors = [];
$id = 0;
$title = '';
$content = '';
$level = '';
$editing = false;

// === ОБРАБОТКА POST (создание + редактирование + удаление) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Проверка CSRF ДО чтения полей
    auth_check_post();

    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $rawId = $_POST['id'] ?? '';
    $rawTitle = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
    $rawContent = is_string($_POST['content'] ?? null) ? trim($_POST['content']) : '';
    $rawLevel = is_string($_POST['level'] ?? null) ? trim($_POST['level']) : '';

    $id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $editing = ($action === 'update');

    // Сохраняем введённые значения для возврата в форму
    $title = $rawTitle;
    $content = $rawContent;
    $level = $rawLevel;

    // Проверка операции
    if (!in_array($action, ['create', 'update', 'delete'], true)) {
        $errors[] = 'Неизвестная операция.';
    }

    // Для update и delete — проверяем существование записи
    if (in_array($action, ['update', 'delete'], true)) {
        if ($id === false) {
            $errors[] = 'Некорректный идентификатор.';
        } else {
            $stmt = $pdo->prepare('SELECT id, title FROM news WHERE id = ?');
            $stmt->execute([$id]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$existing) {
                http_response_code(404);
                $errors[] = 'Новость не найдена. Возможно, она уже удалена.';
            }
        }
    }

    // Проверка полей для create и update
    if (in_array($action, ['create', 'update'], true) && empty($errors)) {
        $titleLength = mb_strlen($title, 'UTF-8');
        if ($titleLength < 3 || $titleLength > 120) {
            $errors[] = 'Заголовок должен содержать от 3 до 120 символов (сейчас: ' . $titleLength . ').';
        }

        $contentLength = mb_strlen($content, 'UTF-8');
        if ($contentLength < 20 || $contentLength > 3000) {
            $errors[] = 'Текст должен содержать от 20 до 3000 символов (сейчас: ' . $contentLength . ').';
        }

        if (!in_array($level, $allowedLevels, true)) {
            $errors[] = 'Выберите уровень из списка: Колледж, Город или Регион.';
        }
    }

    // Если ошибок нет — выполняем операцию
    if (empty($errors)) {
        try {
            if ($action === 'create') {
                $stmt = $pdo->prepare('INSERT INTO news (title, content, level) VALUES (?, ?, ?)');
                $stmt->execute([$title, $content, $level]);
            } elseif ($action === 'update') {
                $stmt = $pdo->prepare('UPDATE news SET title = ?, content = ?, level = ? WHERE id = ?');
                $stmt->execute([$title, $content, $level, $id]);
            } else {
                $stmt = $pdo->prepare('DELETE FROM news WHERE id = ?');
                $stmt->execute([$id]);
            }

            // POST → 303 → GET
            header('Location: /admin.php?saved=1', true, 303);
            exit;
        } catch (PDOException $e) {
            error_log((string) $e);
            $errors[] = 'Ошибка при сохранении в базу данных.';
        }
    }
}

// === ОБРАБОТКА GET ?edit=id (открытие формы редактирования) ===
if (!$errors && isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($editId === false) {
        http_response_code(400);
        $errors[] = 'Некорректный идентификатор для редактирования.';
    } else {
        $stmt = $pdo->prepare('SELECT id, title, content, level FROM news WHERE id = ?');
        $stmt->execute([$editId]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$item) {
            http_response_code(404);
            $errors[] = 'Новость не найдена.';
        } else {
            $editing = true;
            $id = $item['id'];
            $title = $item['title'];
            $content = $item['content'];
            $level = $item['level'];
        }
    }
}

// === ЧТЕНИЕ СПИСКА НОВОСТЕЙ ===
$stmt = $pdo->query('SELECT id, title, content, created_at, level FROM news ORDER BY id DESC');
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);

// === ПОДКЛЮЧАЕМ ШАБЛОН (после всей обработки) ===
require __DIR__ . '/includes/header.php';
?>

<h1>Управление новостями</h1>

<?php if (isset($_GET['saved'])): ?>
    <p style="color: green; font-weight: bold;">Операция выполнена успешно.</p>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div style="background: #ffe0e0; border-left: 4px solid #c00; padding: 12px; margin: 16px 0;">
        <strong>Ошибки:</strong>
        <ul style="margin: 8px 0 0 20px;">
            <?php foreach ($errors as $error): ?>
                <li><?= auth_e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<h2><?= $editing ? 'Редактирование новости' : 'Добавить новость' ?></h2>

<form class="form" method="post" action="/admin.php">
    <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>">
    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <p>
        <label>Заголовок (3–120 символов)
            <input name="title" maxlength="120" required value="<?= auth_e($title) ?>">
        </label>
    </p>
    <p>
        <label>Текст (20–3000 символов)
            <textarea name="content" maxlength="3000" required><?= auth_e($content) ?></textarea>
        </label>
    </p>
    <p>
        <label>Уровень
            <select name="level" required>
                <option value="">— выберите —</option>
                <?php foreach ($allowedLevels as $l): ?>
                    <option value="<?= auth_e($l) ?>" <?= $level === $l ? 'selected' : '' ?>>
                        <?= auth_e($l) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </p>
    <button type="submit">Сохранить</button>
    <a href="/admin.php">Отмена</a>
</form>

<h2>Список новостей</h2>

<?php if (empty($news)): ?>
    <p>Новостей пока нет.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($news as $item): ?>
            <article class="card">
                <h3><?= auth_e($item['title']) ?></h3>
                <p class="meta"><?= auth_e($item['created_at']) ?></p>
                <p><span class="tag"><?= auth_e($item['level']) ?></span></p>
                <p><em><?= auth_e(levelBadge($item['level'])) ?></em></p>
                <p><?= auth_e(mb_substr($item['content'], 0, 100)) ?><?= mb_strlen($item['content']) > 100 ? '...' : '' ?></p>
                <div class="actions">
                    <a class="button" href="/admin.php?edit=<?= (int) $item['id'] ?>">Редактировать</a>
                    <form method="post" action="/admin.php" style="display: inline;" onsubmit="return confirm('Удалить «<?= auth_e($item['title']) ?>»? Это действие нельзя отменить.');">
                        <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                        <button type="submit" style="background: #c00;">Удалить</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>