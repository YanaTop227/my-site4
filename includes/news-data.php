<?php
// Читаем новости из базы данных my_site4
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/helpers.php';

// Получаем все новости, отсортированные по id DESC (новые сверху)
$stmt = $pdo->query('SELECT id, title, content, created_at, level FROM news ORDER BY id DESC');
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);