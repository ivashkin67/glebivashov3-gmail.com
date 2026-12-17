SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `shop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `shop`;

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `category` (`id`, `name`) VALUES
(1, 'Люкс'),
(2, 'Премиум'),
(3, 'Бизнес');

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`, `name`, `price`, `description`, `image`, `category_id`) VALUES
(1, 'Тормозные диски Carbon-Ceramic', '185000.00', 'Комплект передних карбон-керамических дисков для люксовых авто. Ресурс до 100 000 км.', NULL, 1),
(2, 'Подвеска Adaptive Air', '240000.00', 'Пневматическая адаптивная подвеска премиум-класса. Регулировка клиренса.', NULL, 2),
(3, 'Выхлопная система Sport', '96000.00', 'Спортивный выпуск из нержавеющей стали для бизнес-сегмента. Прирост +15 л.с.', NULL, 3),
(4, 'Кованые диски 20"', '145000.00', 'Комплект 4 шт., кованый алюминий, премиум-сегмент.', NULL, 2),
(5, 'Фильтр масляный OEM', '3200.00', 'Оригинальный масляный фильтр для люксовых моделей.', NULL, 1),
(6, 'Комплект сцепления', '78000.00', 'Усиленное сцепление для бизнес-класса, пробег до 80 000 км.', NULL, 3);

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,