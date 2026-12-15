<?php
// Общие helper-функции для варианта 4

// Функция статистики: количество записей и средняя длина заголовка
function getNewsStats(array $news): array {
    $count = count($news);
    $totalLength = 0;
    foreach ($news as $item) {
        $totalLength += mb_strlen($item['title'], 'UTF-8');
    }
    $avgLength = $count > 0 ? round($totalLength / $count, 1) : 0;
    return [
        'count' => $count,
        'avgTitleLength' => $avgLength
    ];
}

// Самостоятельное задание варианта 4: текстовая отметка уровня
function levelBadge(string $level): string {
    return match ($level) {
        'Колледж' => 'Локальное событие',
        'Город'   => 'Городской масштаб',
        'Регион'  => 'Региональный уровень',
        default   => 'Неизвестный уровень',
    };
}