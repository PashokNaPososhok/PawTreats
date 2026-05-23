CREATE DATABASE IF NOT EXISTS `PawTreats` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `PawTreats`;
SET FOREIGN_KEY_CHECKS=0;


DROP TABLE IF EXISTS `site_settings`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `articles`;
DROP TABLE IF EXISTS `promotions`;
DROP TABLE IF EXISTS `faqs`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` varchar(255) DEFAULT NULL,
  `description` text,
  `composition` text,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `weight` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock` int NOT NULL DEFAULT 0,
  `pet_type` varchar(255) NOT NULL DEFAULT 'Собаки',
  `is_popular` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `products_slug_unique` (`slug`), KEY `products_category_id_foreign` (`category_id`), CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `comment` text,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'Новый',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `orders_user_id_foreign` (`user_id`), CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `order_items_order_id_foreign` (`order_id`), KEY `order_items_product_id_foreign` (`product_id`), CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE, CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `rating` tinyint NOT NULL DEFAULT 5,
  `text` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `reviews_user_id_foreign` (`user_id`), CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text,
  `content` longtext,
  `image` varchar(255) DEFAULT NULL,
  `published_at` date DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `articles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `promotions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text,
  `description` longtext,
  `image` varchar(255) DEFAULT NULL,
  `discount_label` varchar(255) DEFAULT NULL,
  `starts_at` date DEFAULT NULL,
  `ends_at` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `promotions_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `sort_order` int NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text,
  `group` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `city`, `address`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Администратор', 'admin@pawtreats.local', '8 (800) 555-45-67', 'Москва', 'ул. Лапкина, 15', '$2y$12$xt7xHwPB89uK/RFteSmdEu.7IPSqziA/doUIiY4DhL6DxxR3jRBOu', 'admin', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(2, 'Покупатель', 'user@pawtreats.local', '8 (999) 111-22-33', 'Москва', 'ул. Хвостатая, 8', '$2y$12$MRAyxIOHX0sEteiASgLWEuxcpPau3QaZqkXlww1fShUnKngaDm25m', 'user', '2026-05-22 12:00:00', '2026-05-22 12:00:00');

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Для собак', 'dogs', 'Лакомства для собак разных пород и возрастов.', 'Для собак — PawTreats', 'Лакомства для собак разных пород и возрастов.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(2, 'Для кошек', 'cats', 'Нежные лакомства для кошек с понятным составом.', 'Для кошек — PawTreats', 'Нежные лакомства для кошек с понятным составом.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(3, 'Для дрессировки', 'training', 'Маленькие кусочки, которые удобно брать на прогулку.', 'Для дрессировки — PawTreats', 'Маленькие кусочки, которые удобно брать на прогулку.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(4, 'Уход за зубами', 'dental-care', 'Палочки и снеки для ежедневного ухода.', 'Уход за зубами — PawTreats', 'Палочки и снеки для ежедневного ухода.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(5, 'Гипоаллергенные', 'hypoallergenic', 'Варианты для чувствительных питомцев.', 'Гипоаллергенные — PawTreats', 'Варианты для чувствительных питомцев.', '2026-05-22 12:00:00', '2026-05-22 12:00:00');

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `composition`, `price`, `old_price`, `weight`, `image`, `stock`, `pet_type`, `is_popular`, `is_active`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Говяжье лёгкое сушёное', 'beef-soft', 'Лёгкое натуральное лакомство для собак.', 'Лёгкое натуральное лакомство для собак. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 290, NULL, '100 г', '/assets/img/products/beef-soft.png', 34, 'Собаки', 1, 1, 'Говяжье лёгкое сушёное купить — PawTreats', 'Лёгкое натуральное лакомство для собак. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(2, 3, 'Куриные полоски', 'chicken-strips', 'Мягкие полоски из куриного филе.', 'Мягкие полоски из куриного филе. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 250, 310, '100 г', '/assets/img/products/chicken-strips.png', 45, 'Собаки', 1, 1, 'Куриные полоски купить — PawTreats', 'Мягкие полоски из куриного филе. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(3, 4, 'Ушки кроличьи', 'rabbit-ears', 'Хрустящее лакомство для собак.', 'Хрустящее лакомство для собак. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 350, NULL, '2 шт.', '/assets/img/products/rabbit-ears.png', 22, 'Собаки', 1, 1, 'Ушки кроличьи купить — PawTreats', 'Хрустящее лакомство для собак. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(4, 2, 'Кусочки лосося', 'salmon-cubes', 'Нежные кубики для кошек.', 'Нежные кубики для кошек. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 320, 390, '80 г', '/assets/img/products/salmon-cubes.png', 28, 'Кошки', 1, 1, 'Кусочки лосося купить — PawTreats', 'Нежные кубики для кошек. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(5, 3, 'Мини-кусочки индейки', 'turkey-training', 'Мелкие кусочки для дрессировки.', 'Мелкие кусочки для дрессировки. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 270, NULL, '90 г', '/assets/img/products/turkey-training.png', 51, 'Собаки', 0, 1, 'Мини-кусочки индейки купить — PawTreats', 'Мелкие кусочки для дрессировки. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(6, 1, 'Утиные стики', 'duck-sticks', 'Плотные стики с уткой.', 'Плотные стики с уткой. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 330, NULL, '100 г', '/assets/img/products/duck-sticks.png', 18, 'Собаки', 0, 1, 'Утиные стики купить — PawTreats', 'Плотные стики с уткой. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(7, 1, 'Сырные кусочки', 'cheese-bites', 'Небольшие кусочки с сыром.', 'Небольшие кусочки с сыром. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 230, NULL, '70 г', '/assets/img/products/cheese-bites.png', 39, 'Собаки', 0, 1, 'Сырные кусочки купить — PawTreats', 'Небольшие кусочки с сыром. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(8, 2, 'Тунец для кошек', 'cat-tuna', 'Мягкие снеки с тунцом.', 'Мягкие снеки с тунцом. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 310, NULL, '75 г', '/assets/img/products/cat-tuna.png', 26, 'Кошки', 0, 1, 'Тунец для кошек купить — PawTreats', 'Мягкие снеки с тунцом. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(9, 4, 'Dental палочки', 'dental-sticks', 'Палочки для ухода за зубами.', 'Палочки для ухода за зубами. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 280, 340, '7 шт.', '/assets/img/products/dental-sticks.png', 42, 'Собаки', 1, 1, 'Dental палочки купить — PawTreats', 'Палочки для ухода за зубами. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(10, 1, 'Puppy mini', 'puppy-mini', 'Мини-лакомства для щенков.', 'Мини-лакомства для щенков. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 260, NULL, '80 г', '/assets/img/products/puppy-mini.png', 33, 'Собаки', 0, 1, 'Puppy mini купить — PawTreats', 'Мини-лакомства для щенков. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(11, 5, 'Ягнёнок гипоаллергенный', 'hypo-lamb', 'Лакомство для чувствительных питомцев.', 'Лакомство для чувствительных питомцев. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 390, NULL, '100 г', '/assets/img/products/hypo-lamb.png', 16, 'Собаки', 0, 1, 'Ягнёнок гипоаллергенный купить — PawTreats', 'Лакомство для чувствительных питомцев. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(12, 3, 'Печёночные чипсы', 'liver-chips', 'Ароматные тонкие чипсы.', 'Ароматные тонкие чипсы. Подходит для ежедневного поощрения и занятий.', 'Натуральный состав, бережная сушка, без лишних красителей.', 240, NULL, '70 г', '/assets/img/products/liver-chips.png', 47, 'Собаки', 0, 1, 'Печёночные чипсы купить — PawTreats', 'Ароматные тонкие чипсы. Натуральные лакомства PawTreats.', '2026-05-22 12:00:00', '2026-05-22 12:00:00');

INSERT INTO `articles` (`id`, `title`, `slug`, `excerpt`, `content`, `image`, `published_at`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Как выбрать лакомство для чувствительного питомца', 'how-to-choose-treat', 'Разбираем состав, размер кусочков и частоту поощрения.', 'Выбор лакомства начинается с состава. Лучше выбирать продукты, где понятно указаны основные ингредиенты.', '/assets/img/articles/care-1.png', '2026-05-10', 'Как выбрать лакомство — PawTreats', 'Разбираем состав и выбор лакомств.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(2, 'Сколько лакомств можно давать в день', 'daily-treat-limit', 'Короткая памятка, чтобы вкусности не превращались в лишние калории.', 'Лакомства лучше давать умеренно и учитывать возраст, вес и активность питомца.', '/assets/img/articles/care-2.png', '2026-05-12', 'Сколько лакомств можно давать — PawTreats', 'Памятка по количеству лакомств.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(3, 'Лакомства для дрессировки: что удобно брать на прогулку', 'training-treats', 'Какие кусочки не крошатся и хорошо работают на улице.', 'Для прогулок удобнее брать маленькие кусочки, которые не пачкают руки и быстро съедаются.', '/assets/img/articles/care-3.png', '2026-05-16', 'Лакомства для дрессировки — PawTreats', 'Советы по выбору лакомств для дрессировки.', '2026-05-22 12:00:00', '2026-05-22 12:00:00');

INSERT INTO `promotions` (`id`, `title`, `slug`, `excerpt`, `description`, `image`, `discount_label`, `starts_at`, `ends_at`, `is_active`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Скидка 15% на первый заказ', 'first-order', 'Подпишитесь на новости и получите скидку на первый заказ.', 'Промо-предложение для новых покупателей PawTreats.', '/assets/img/banners/promo-first.png', '-15%', '2026-05-04', '2026-05-24', 1, 'Скидка 15% — PawTreats', 'Акция на первый заказ.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(2, 'Бесплатная доставка от 2000 ₽', 'free-delivery', 'Доставим заказ бесплатно при сумме от 2000 рублей.', 'Акция помогает выгодно собрать набор лакомств на несколько недель.', '/assets/img/banners/promo-delivery.png', 'доставка 0 ₽', '2026-05-04', '2026-05-24', 1, 'Бесплатная доставка — PawTreats', 'Доставка от 2000 рублей.', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(3, 'Набор для дрессировки', 'training-set', 'Соберите набор мини-лакомств для прогулок.', 'В набор можно добавить куриные полоски, индейку и печёночные чипсы.', '/assets/img/banners/promo-training.png', 'выгода', '2026-05-04', '2026-05-24', 1, 'Набор для дрессировки — PawTreats', 'Акция на набор для дрессировки.', '2026-05-22 12:00:00', '2026-05-22 12:00:00');

INSERT INTO `reviews` (`id`, `user_id`, `name`, `rating`, `text`, `is_approved`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Анна и Боня', 5, 'Пёс теперь внимательно слушает команды, потому что знает: в кармане есть куриные полоски. Доставка быстрая, упаковка аккуратная.', 1, '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(2, NULL, 'Марина', 5, 'Кошке понравились кусочки лосося. Состав понятный, запах нормальный, не химозный.', 1, '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(3, NULL, 'Игорь', 4, 'Брал dental палочки. Собака грызёт с удовольствием, заказ оформили быстро.', 1, '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(4, NULL, 'Светлана', 5, 'Очень приятный магазин. Всё просто: выбрала, добавила в корзину, менеджер позвонил.', 1, '2026-05-22 12:00:00', '2026-05-22 12:00:00');

INSERT INTO `faqs` (`id`, `question`, `answer`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Из чего сделаны ваши лакомства?', 'В карточке каждого товара указан состав. В основном это мясо, рыба, овощные компоненты и натуральная сушка.', 1, 1, '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(2, 'Есть ли гипоаллергенные продукты?', 'Да, в каталоге есть отдельная категория для чувствительных питомцев.', 2, 1, '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(3, 'Как правильно хранить лакомства?', 'Храните упаковку в сухом прохладном месте и закрывайте её после открытия.', 3, 1, '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(4, 'Как оформить заказ?', 'Добавьте товары в корзину, войдите в аккаунт и заполните форму оформления заказа.', 4, 1, '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(5, 'Можно ли изменить адрес доставки?', 'Да, адрес можно изменить в личном кабинете или прямо при оформлении заказа.', 5, 1, '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(6, 'Как узнать статус заказа?', 'Статус отображается в личном кабинете в разделе “Мои заказы”.', 6, 1, '2026-05-22 12:00:00', '2026-05-22 12:00:00');

INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'PawTreats', 'main', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(2, 'manager_phone', '8 (800) 555-45-67', 'main', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(3, 'email', 'info@pawtreats.ru', 'main', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(4, 'address', 'г. Москва, ул. Лапкина, 15', 'main', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(5, 'work_time', 'ежедневно с 9:00 до 21:00', 'main', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(6, 'meta_title', 'PawTreats — натуральные лакомства для питомцев', 'main', '2026-05-22 12:00:00', '2026-05-22 12:00:00'),
(7, 'meta_description', 'Интернет-магазин натуральных лакомств для собак и кошек PawTreats.', 'main', '2026-05-22 12:00:00', '2026-05-22 12:00:00');

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `email`, `phone`, `city`, `address`, `comment`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Покупатель', 'user@pawtreats.local', '8 (999) 111-22-33', 'Москва', 'ул. Хвостатая, 8', 'Тестовый заказ для демонстрации админ-панели', 580, 'В обработке', '2026-05-22 12:00:00', '2026-05-22 12:00:00');

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Говяжье лёгкое сушёное', 290, 2, 580, '2026-05-22 12:00:00', '2026-05-22 12:00:00');

SET FOREIGN_KEY_CHECKS=1;
