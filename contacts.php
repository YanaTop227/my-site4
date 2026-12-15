<?php 
require __DIR__ . '/includes/header.php'; 
require_once __DIR__ . '/config.php';

// Читаем контакты из базы
$stmt = $pdo->query('SELECT label, value FROM contacts ORDER BY id');
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Контакты</h1>

<h2>Команда проекта</h2>

<?php if (empty($contacts)): ?>
    <p>Контакты пока не добавлены.</p>
<?php else: ?>
    <ul>
        <?php foreach ($contacts as $contact): ?>
            <li>
                <strong><?= htmlspecialchars($contact['label']) ?>:</strong>
                <?php 
                if (filter_var($contact['value'], FILTER_VALIDATE_EMAIL)): ?>
                    <a href="mailto:<?= htmlspecialchars($contact['value']) ?>">
                        <?= htmlspecialchars($contact['value']) ?>
                    </a>
                <?php else: ?>
                    <?= htmlspecialchars($contact['value']) ?>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h2>Часы работы</h2>
<p>Понедельник — пятница: 09:00–16:00</p>

<?php require __DIR__ . '/includes/footer.php'; ?>