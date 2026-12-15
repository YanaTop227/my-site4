<?php
// Шаблон конфигурации. Скопируй в config.php и заполни свои данные.
$pdo = new PDO(
    'mysql:host=localhost;dbname=my_site4;charset=utf8mb4',
    'root',       // замени на свой логин
    'root',           // замени на свой пароль
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);