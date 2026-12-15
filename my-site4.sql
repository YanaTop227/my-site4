-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 15 2026 г., 12:40
-- Версия сервера: 5.7.29-log
-- Версия PHP: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `my-site4`
--

-- --------------------------------------------------------

--
-- Структура таблицы `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `label` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `contacts`
--

INSERT INTO `contacts` (`id`, `label`, `value`) VALUES
(1, 'Email команды', 'science@example.test'),
(2, 'Адрес', 'Учебный корпус, лабораторный блок 205');

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `level` enum('Колледж','Город','Регион') COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `created_at`, `level`) VALUES
(1, 'Колледж вошёл в рейтинг робототехники', 'Студенческая команда заняла третье место на региональном конкурсе роботов.', '2026-11-14 05:00:00', 'Колледж'),
(2, 'Городская олимпиада по физике', 'Десять школьников представили проекты по оптике и механике.', '2026-11-13 10:30:00', 'Город'),
(3, 'Региональный форум молодых учёных', 'На форуме обсудили биотехнологии и зелёную энергетику области.', '2026-11-12 07:00:00', 'Регион'),
(4, 'Лаборатория колледжа получила новое оборудование', 'Закуплены 3D-принтеры для исследовательских работ студентов.', '2026-11-11 04:00:00', 'Колледж'),
(5, 'Город поддержал школьные исследования', 'Мэрия выделила гранты на экологические проекты школ.', '2026-11-10 09:00:00', 'Город'),
(6, 'Регион запускает обсерваторию', 'В обсерватории будут вести наблюдения за спутниками и астероидами.', '2026-11-09 11:00:00', 'Регион'),
(7, 'Колледж открыл клуб химиков', 'Клуб проводит безопасные демонстрации реакций по субботам.', '2026-11-08 06:00:00', 'Колледж'),
(8, 'Городской конкурс научных плакатов', 'Победителями стали работы по математическому моделированию.', '2026-11-07 08:00:00', 'Город'),
(9, 'Региональная экспедиция по биологии', 'Учёные исследовали флору и фауну заповедной зоны.', '2026-11-06 05:00:00', 'Регион'),
(10, 'Турнир \"Молодой исследователь\"', 'Ежегодное соревнование научных проектов студентов колледжа.', '2026-11-05 07:00:00', 'Колледж'),
(11, 'Город: итоги недели науки', 'Три лекции и два открытых урока прошли в библиотеках.', '2026-11-05 07:00:00', 'Город'),
(12, 'Регион: \"Наука рядом\" открылась в Уфе', 'В области запустили проект <b>популярной науки</b>. Учёные читают лекции в библиотеках', '2026-11-04 04:00:00', 'Регион');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Анна', 'anna@example.test', '$2y$10$.ZO3IopDoIPaaS8nb237lul96JYOVyPdutm55zSCN0aWvtqNFn286', 'user', '2026-12-15 09:29:34'),
(2, 'Редактор', 'editor@example.test', '$2y$10$fYRz/nsiVR1otmoo7NlQyOgN/V5mvwCuKCtBogobycvkMimiLoGZG', 'admin', '2026-12-15 09:30:08'),
(3, 'Читатель', 'reader@example.test', '$2y$10$X7NcJ63jZ/ziWn/uuQTlI.GMQ8PmgaxbjNqIcH0reHOZffXitwQTW', 'user', '2026-12-15 09:38:04');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
