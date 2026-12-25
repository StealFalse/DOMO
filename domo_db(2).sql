-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Дек 25 2026 г., 08:56
-- Версия сервера: 10.11.19-MariaDB
-- Версия PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `domo_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `basket`
--

CREATE TABLE `basket` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `basket`
--

INSERT INTO `basket` (`id`, `user_id`, `product_id`, `quantity`) VALUES
(19, 1, 4, 4),
(20, 1, 51, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_price` int(11) NOT NULL,
  `delivery_type` varchar(50) NOT NULL,
  `assembly` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'В обработке',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_price`, `delivery_type`, `assembly`, `status`, `created_at`) VALUES
(4, 1, 323900, 'delivery', 'yes', 'Доставлен', '2026-12-14 19:16:27');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(6, 4, 2, 6, 52900);

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price` int(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `type`) VALUES
(1, 'Кровать «Emerald»', 'Двуспальная кровать с мягким изголовьем и глубоким изумрудным оттенком. Создаёт атмосферу уюта и спокойствия в современной спальне.', 54900, 'image/bed_emerald.png', 'beds'),
(2, 'Кровать «Oslo»', 'Двуспальная кровать с мягким изголовьем и строгим серым основанием. Идеально вписывается в современный интерьер, даря ощущение спокойствия и комфорта. В комплекте — анатомический матрас.', 52900, 'image/bed_oslo.jpg', 'beds'),
(3, 'Кровать «Nordic»', 'Двуспальная кровать с элегантным деревянным каркасом и эффектом «парения». Массивная спинка из натурального дерева и строгое текстильное основание создают ощущение надежности и воздушности одновременно.', 46900, 'image/bed_nordic.jpg', 'beds'),
(4, 'Кровать «Loft»', 'Стильная кровать в индустриальном стиле с металлическим каркасом и деревянными полками. Отличный выбор для ценителей современного лофт-дизайна.', 38900, 'image/bed_loft.jpg', 'beds'),
(5, 'Кровать «Classic»', 'Классическая деревянная кровать с высоким изголовьем. Выполнена из массива дуба, покрыта защитным лаком. Прослужит долгие годы.', 61500, 'image/bed_classic.jpg', 'beds'),
(6, 'Кровать «Soft»', 'Мягкая кровать с велюровой обивкой и объемным изголовьем. Идеально подходит для любителей почитать перед сном, опершись на мягкую спинку.', 48500, 'image/bed_soft.jpg', 'beds'),
(7, 'Диван «Осло»', 'Уютный трехместный диван с мягкой тканью. Раскладной механизм «дельфин» позволяет легко превратить его в полноценное спальное место. Вместительный ящик для белья.', 42900, 'image/sofa_oslo.jpg', 'sofas'),
(8, 'Диван «Рио»', 'Современный диван с эффектом парения и стильными металлическими ножками. Обивка из износостойкой рогожки — идеальный выбор для семей с детьми.', 58900, 'image/sofa_rio.jpg', 'sofas'),
(9, 'Угловой диван «Милан»', 'Просторный угловой диван для большой гостиной. Широкие сиденья и удобные подлокотники создают максимальный комфорт для всей семьи.', 75400, 'image/sofa_milan.jpg', 'sofas'),
(10, 'Диван-кровать «Люкс»', 'Практичный вариант для гостей с ящиком для белья. Легко раскладывается, имеет прочное основание и ортопедический матрас.', 39900, 'image/sofa_lux.jpg', 'sofas'),
(11, 'Диван «Скандик»', 'Светлый диван в скандинавском стиле. Минималистичный дизайн, натуральное дерево в отделке и приятная на ощупь ткань.', 34900, 'image/sofa_scandi.jpg', 'sofas'),
(12, 'Кресло-кровать «Компакт»', 'Удобное кресло-кровать для небольших квартир. Днем — стильное место для отдыха, ночью — дополнительное спальное место.', 21900, 'image/sofa_compact.jpg', 'sofas'),
(13, 'Шкаф «Вена»', 'Классический шкаф из массива дерева с распашными дверями. Внутри — штанга для одежды и несколько полок для белья.', 31200, 'image/cabinet_vienna.jpg', 'cabinets'),
(14, 'Шкаф-купе «Модерн»', 'Вместительный шкаф с зеркальными дверями и системой плавного закрывания. Визуально расширяет пространство и добавляет света в комнату.', 45600, 'image/cabinet_modern.webp', 'cabinets'),
(15, 'Стеллаж «Лофт»', 'Открытый стеллаж в стиле лофт. Металлический каркас и деревянные полки идеально впишутся в интерьер гостиной или кабинета.', 12400, 'image/cabinet_loft.jpg', 'cabinets'),
(16, 'Шкаф «Скандик»', 'Светлый деревянный шкаф в скандинавском стиле. Лаконичный дизайн без лишних деталей подчеркивает естественную красоту дерева.', 28900, 'image/cabinet_scandi.webp', 'cabinets'),
(17, 'Гардеробная система', 'Модульная гардеробная система с возможностью настройки под ваши нужды. Включает штанги, полки и ящики для хранения.', 52000, 'image/cabinet_system.jpg', 'cabinets'),
(18, 'Комод «Верона»', 'Элегантный комод с резными фасадами и пятью ящиками. Отлично подойдет для хранения постельного белья и одежды.', 24500, 'image/cabinet_verona.png', 'commode'),
(19, 'Стол «Токио»', 'Обеденный стол из дуба на прочных металлических опорах. Рассчитан на 6 персон, идеально подходит для больших семейных ужинов.', 18500, 'image/table_tokyo.jpg', 'tables'),
(20, 'Журнальный столик «Волна»', 'Стеклянный столик с необычной формой. Станет стильным акцентом в гостиной и добавит легкости интерьеру.', 8900, 'image/table_wave.jpg', 'tables'),
(21, 'Письменный стол «Офис»', 'Удобный стол для работы с выдвижными ящиками и местом под системный блок. Эргономичный дизайн для продуктивной работы.', 14500, 'image/table_office.jpg', 'tables'),
(22, 'Стол «Лофт»', 'Брутальный стол с металлическими ножками и столешницей из массива. Стильный и надежный вариант для кухни-гостиной.', 21000, 'image/table_loft.jpg', 'tables'),
(23, 'Стол-трансформер', 'Умный стол, который легко превращается из журнального в обеденный. Экономит место в небольших квартирах.', 27500, 'image/table_transform.jpg', 'tables'),
(24, 'Барная стойка «Барселона»', 'Высокая барная стойка со столешницей из искусственного камня. Отличное решение для зонирования кухни и гостиной.', 32800, 'image/table_bar.jpg', 'tables'),
(25, 'Комод «Классик»', 'Деревянный комод с 4 ящиками на надежных направляющих. Классический дизайн, который подойдет к любому интерьеру спальни.', 15400, 'image/commode_classic.jpg', 'commode'),
(26, 'Комод «Модерн»', 'Белый комод с лаконичным дизайном и вместительными ящиками. Идеально подходит для хранения одежды и аксессуаров.', 12200, 'image/commode_modern.jpg', 'commode'),
(27, 'Комод «Токио»', 'Комод с зеркалом для спальни. Практичное решение для хранения вещей и утренних сборов.', 18700, 'image/commode_tokyo.png', 'commode'),
(28, 'Комод «Детский»', 'Яркий комод для детской комнаты. Безопасные материалы, скругленные углы и вместительные ящики.', 11500, 'image/commode_kids.webp', 'commode'),
(29, 'Комод «Прихожая»', 'Узкий комод для прихожей с обувницей. Практичный и стильный помощник для поддержания порядка.', 13900, 'image/commode_hallway.jpg', 'commode'),
(30, 'Комод «Винтаж»', 'Комод из массива с эффектом состаривания. Винтажный стиль и надежная фурнитура.', 22800, 'image/commode_vintage.jpg', 'commode'),
(31, 'Кухонный гарнитур «Модерн»', 'Современная кухня с матовыми фасадами. Включает в себя шкафы, ящики с доводчиками и продуманную систему хранения.', 125000, 'image/kitchen_modern.jpg', 'kitchens'),
(32, 'Кухня «Скандинавская»', 'Светлый гарнитур с деревянными элементами. Эргономичная планировка и качественная фурнитура обеспечат комфорт на вашей кухне.', 98000, 'image/kitchen_scandi.png', 'kitchens'),
(33, 'Кухня «Лофт»', 'Комплект мебели для кухни-гостиной. Темные фасады, открытые полки и металлические ручки создают брутальный образ.', 114000, 'image/kitchen_loft.jpg', 'kitchens'),
(34, 'Кухня «Классика»', 'Классическая кухня с фасадами из массива. Резные детали и элегантная фурнитура для любителей традиционного стиля.', 156000, 'image/kitchen_classic.jpg', 'kitchens'),
(35, 'Кухня «Мини»', 'Компактная кухня для небольших помещений. Максимально эффективное использование пространства.', 76000, 'image/kitchen_mini.jpg', 'kitchens'),
(36, 'Кухня «Остров»', 'Современная кухня с островом. Идеально подходит для просторных помещений и любителей готовить.', 185000, 'image/kitchen_island.jpg', 'kitchens'),
(37, 'Детская кроватка «Облачко»', 'Белая кроватка для самых маленьких. Маятниковый механизм и колесики для удобства родителей.', 18900, 'image/kids_bed_cloud.jpg', 'childrens'),
(38, 'Детский шкаф «Сказка»', 'Яркий шкаф для детской комнаты с безопасными углами и красочными фасадами.', 14500, 'image/kids_cabinet_fairytale.jpg', 'childrens'),
(39, 'Пеленальный столик', 'Удобный столик с бортиками и полками для хранения всех необходимых вещей.', 8900, 'image/kids_table.webp', 'childrens'),
(40, 'Детский стул «Радуга»', 'Эргономичный стул для школьника. Регулировка высоты и наклона спинки для правильной осанки.', 7500, 'image/kids_chair_rainbow.jpg', 'childrens'),
(41, 'Комплект «Лесная школа»', 'Набор мебели для детской (стол, стул, полка). Сделает учебу и творчество ребенка комфортным.', 24500, 'image/kids_set_forest.webp', 'childrens'),
(42, 'Домик-кровать', 'Кровать в виде домика для увлекательных детских снов. Изготовлена из экологичных материалов.', 32000, 'image/kids_bed_house.jpg', 'childrens'),
(43, 'Зеркало в раме «Винтаж»', 'Напольное зеркало с деревянной рамой. Отличный акцент в спальне или прихожей.', 11200, 'image/decor_mirror_vintage.jpg', 'decors'),
(44, 'Ваза «Абстракция»', 'Керамическая ваза для сухоцветов или живых цветов. Причудливая форма привлечет внимание гостей.', 3400, 'image/decor_vase_abstract.jpg', 'decors'),
(45, 'Торшер «Свет»', 'Стильный светильник на треноге. Создает мягкий и уютный свет в гостиной.', 6700, 'image/decor_lamp_light.jpg', 'decors'),
(46, 'Панно «Листья»', 'Декоративное панно на стену из натуральных материалов. Придаст интерьеру живости и текстуры.', 4500, 'image/decor_panel_leaves.jpg', 'decors'),
(47, 'Часы «Минимализм»', 'Настенные часы с лаконичным дизайном. Белый циферблат и минималистичные стрелки.', 2900, 'image/decor_clock_minimal.jpg', 'decors'),
(48, 'Набор картин «Абстракция»', 'Комплект из трех постеров в рамках для оживления пустой стены.', 5600, 'image/decor_paintings_set.jpg', 'decors'),
(50, 'banan', 'asd', 123123123, 'image', 'sofas'),
(51, 'apple', 'gold', 999999, 'img', 'sofas');

-- --------------------------------------------------------

--
-- Структура таблицы `support_requests`
--

CREATE TABLE `support_requests` (
  `id` int(11) NOT NULL,
  `fio` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `support_requests`
--

INSERT INTO `support_requests` (`id`, `fio`, `address`, `phone`, `email`, `message`, `created_at`) VALUES
(5, 'Иванов Иван Иванович', 'Иркутск, ул Сибирская 15, кв. 22', '89956104444', 'ivanovivan@gmail.com', 'Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение СообщениеСообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение Сообщение', '2026-12-13 23:54:29');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `secret_word` varchar(255) NOT NULL,
  `fio` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `password`, `secret_word`, `fio`, `address`, `phone`, `email`, `role`) VALUES
(1, 'ivanoww', '$2y$12$r0h9uqZGzNe6FdGzGCi1PuIKAvZk2TDOn3Y9fXClZVAnEKx8kRqyO', 'собака', 'Иванов Иван Иванович', 'Иркутск, бульвар Гагарина 24, кв. 15', '89198923110', 'ivanov@mail.ru', 'user'),
(2, 'petrova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'кошка', 'Петрова Анна Сергеевна', 'Иркутск, ул. Ленина 10, кв. 4', '89021112233', 'petrova@yandex.ru', 'user'),
(3, 'smirnov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'город', 'Смирнов Алексей Викторович', 'Иркутск, ул. Карла Маркса 1, кв. 20', '89834445566', 'smirnov@gmail.com', 'user'),
(4, 'kuznetsova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'машина', 'Кузнецова Мария Андреевна', 'Иркутск, ул. Байкальская 122, кв. 8', '89507778899', 'kuznetsova@mail.ru', 'user'),
(5, 'popov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'дерево', 'Попов Дмитрий Олегович', 'Иркутск, ул. Розы Люксембург 152, кв. 11', '89141234567', 'popov@inbox.ru', 'user'),
(6, 'vasilieva', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'солнце', 'Васильева Екатерина Игоревна', 'Иркутск, ул. Академическая 28, кв. 3', '89029876543', 'vasilieva@list.ru', 'user'),
(7, 'sokolov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'море', 'Соколов Артем Максимович', 'Иркутск, ул. Верхняя набережная 10, кв. 45', '89835556677', 'sokolov@bk.ru', 'user'),
(8, 'mikhailova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'лес', 'Михайлова Ольга Павловна', 'Иркутск, ул. Партизанская 15, кв. 7', '89143332211', 'mikhailova@mail.ru', 'user'),
(9, 'novikov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'книга', 'Новиков Сергей Денисович', 'Иркутск, ул. Декабрьских Событий 5, кв. 12', '89508889900', 'novikov@yandex.ru', 'user'),
(10, 'fedorova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'стол', 'Федорова Виктория Алексеевна', 'Иркутск, ул. Марата 33, кв. 2', '89027771122', 'fedorova@gmail.com', 'user'),
(11, 'morozov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'окно', 'Морозов Никита Андреевич', 'Иркутск, ул. Красного Восстания 14, кв. 88', '89832223344', 'morozov@mail.ru', 'user'),
(12, 'volkova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ключ', 'Волкова Анастасия Дмитриевна', 'Иркутск, ул. Степана Разина 21, кв. 16', '89145554433', 'volkova@inbox.ru', 'user'),
(13, 'alekseev', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ручка', 'Алексеев Павел Сергеевич', 'Иркутск, ул. Гоголя 40, кв. 9', '89501115566', 'alekseev@list.ru', 'user'),
(14, 'lebedeva', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'стена', 'Лебедева Дарья Ильинична', 'Иркутск, ул. Чехова 8, кв. 31', '89029998877', 'lebedeva@bk.ru', 'user'),
(15, 'semenov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'пол', 'Семенов Максим Витальевич', 'Иркутск, ул. Киевская 12, кв. 5', '89837776655', 'semenov@mail.ru', 'user'),
(16, 'egorova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'лампа', 'Егорова Полина Романовна', 'Иркутск, ул. Пушкина 19, кв. 22', '89144443322', 'egorova@yandex.ru', 'user'),
(17, 'pavlov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'стул', 'Павлов Илья Дмитриевич', 'Иркутск, ул. Пролетарская 7, кв. 14', '89506667788', 'pavlov@gmail.com', 'user'),
(18, 'kozlov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ковер', 'Козлов Егор Алексеевич', 'Иркутск, ул. Урицкого 11, кв. 6', '89023334455', 'kozlov@mail.ru', 'user'),
(19, 'stepanova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'дверь', 'Степанова Софья Максимовна', 'Иркутск, ул. Сурикова 25, кв. 19', '89831112233', 'stepanova@inbox.ru', 'user'),
(20, 'nikolaev', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'часы', 'Николаев Арсений Олегович', 'Иркутск, ул. Дзержинского 36, кв. 10', '89148887766', 'nikolaev@list.ru', 'user'),
(21, 'orlova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'снег', 'Орлова Алиса Павловна', 'Иркутск, ул. Каландаришвили 2, кв. 4', '89502221100', 'orlova@bk.ru', 'user'),
(22, 'andreev', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'поле', 'Андреев Тимофей Игоревич', 'Иркутск, ул. Желябова 18, кв. 25', '89025550011', 'andreev@mail.ru', 'user'),
(23, 'makarova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'цветок', 'Макарова Ева Денисовна', 'Иркутск, ул. Халтурина 4, кв. 8', '89834449988', 'makarova@yandex.ru', 'user'),
(24, 'nikitin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'огонь', 'Никитин Лев Сергеевич', 'Иркутск, ул. Богдана Хмельницкого 9, кв. 3', '89141110099', 'nikitin@gmail.com', 'user'),
(25, 'zakharova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'вода', 'Захарова Варвара Антоновна', 'Иркутск, ул. Рабочего Штаба 44, кв. 12', '89509990088', 'zakharova@mail.ru', 'user'),
(26, 'zaitsev', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'дом', 'Зайцев Матвей Викторович', 'Иркутск, ул. Помяловского 1, кв. 5', '89027778899', 'zaitsev@inbox.ru', 'user'),
(27, 'soloveva', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'рука', 'Соловьева Милана Дмитриевна', 'Иркутск, ул. Фурье 13, кв. 21', '89833334455', 'soloveva@list.ru', 'user'),
(28, 'bogdanov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'нога', 'Богданов Кирилл Алексеевич', 'Иркутск, ул. Грязнова 6, кв. 7', '89145556677', 'bogdanov@bk.ru', 'user'),
(29, 'vorobyova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'глаз', 'Воробьева Есения Ильинична', 'Иркутск, ул. Кожова 15, кв. 18', '89502223344', 'vorobyova@mail.ru', 'user'),
(30, 'fedorov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'нос', 'Федоров Даниил Романович', 'Иркутск, ул. 5-й Армии 20, кв. 9', '89028887766', 'fedorov@yandex.ru', 'user'),
(31, 'mironova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'рот', 'Миронова Алина Максимовна', 'Иркутск, ул. Ядринцева 2, кв. 14', '89831112233', 'mironova@gmail.com', 'user'),
(32, 'belov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ухо', 'Белов Арсений Павлович', 'Иркутск, ул. Тимирязева 35, кв. 11', '89144445566', 'belov@mail.ru', 'user'),
(33, 'komarova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'зуб', 'Комарова Ксения Денисовна', 'Иркутск, ул. Мухиной 8, кв. 2', '89507776655', 'komarova@inbox.ru', 'user'),
(34, 'orlov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'волосы', 'Орлов Марк Витальевич', 'Иркутск, ул. Трилиссера 17, кв. 30', '89023332211', 'orlov@list.ru', 'user'),
(35, 'kiseleva', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'палец', 'Киселева Арина Алексеевна', 'Иркутск, ул. Володарского 1, кв. 6', '89838889900', 'kiseleva@bk.ru', 'user'),
(36, 'makurin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'земля', 'Макурин Олег Иванович', 'Иркутск, ул. Донская 12, кв. 4', '89141115588', 'makurin@mail.ru', 'user'),
(37, 'danilova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'небо', 'Данилова Таисия Максимовна', 'Иркутск, ул. Сибирская 22, кв. 15', '89504443322', 'danilova@yandex.ru', 'user'),
(38, 'egorov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'звезда', 'Егоров Савелий Романович', 'Иркутск, ул. Кольцова 7, кв. 8', '89026665544', 'egorov@gmail.com', 'user'),
(39, 'pavlova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'луна', 'Павлова Ульяна Артемовна', 'Иркутск, ул. Щедрина 4, кв. 19', '89832221100', 'pavlova@mail.ru', 'user'),
(40, 'kuzmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'птица', 'Кузьмин Глеб Ильич', 'Иркутск, ул. 1-я Советская 19, кв. 21', '89149998877', 'kuzmin@inbox.ru', 'user'),
(42, 'vasiliev', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'зверь', 'Васильев Федор Алексеевич', 'Иркутск, ул. Баррикад 45, кв. 5', '89021112233', 'vasiliev@bk.ru', 'user'),
(43, 'novikova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'трава', 'Новикова Елизавета Павловна', 'Иркутск, ул. Александра Невского 9, кв. 12', '89837778811', 'novikova@mail.ru', 'user'),
(44, 'sokolova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'лист', 'Соколова Полина Сергеевна', 'Иркутск, ул. Полярная 16, кв. 7', '89144445599', 'sokolova@yandex.ru', 'user'),
(45, 'popova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'корень', 'Попова Кира Денисовна', 'Иркутск, ул. Толевая 2, кв. 18', '89502223388', 'popova@gmail.com', 'user'),
(46, 'karpov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'свет', 'Карпов Роман Витальевич', 'Иркутск, ул. Маяковского 22, кв. 4', '89028887722', 'karpov@mail.ru', 'user'),
(47, 'maksimova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'тень', 'Максимова Алиса Олеговна', 'Иркутск, ул. Ударника 14, кв. 9', '89833334411', 'maksimova@inbox.ru', 'user'),
(48, 'andreeva', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'туча', 'Андреева София Максимовна', 'Иркутск, ул. Култукская 8, кв. 15', '89145556600', 'andreeva@list.ru', 'user'),
(49, 'gusev', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'дождь', 'Гусев Дмитрий Артемович', 'Иркутск, ул. Станиславского 5, кв. 3', '89501112299', 'gusev@bk.ru', 'user'),
(50, 'titova', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ветер', 'Титова Мария Игоревна', 'Иркутск, ул. Омулевского 11, кв. 8', '89027776655', 'titova@mail.ru', 'user'),
(51, 'StealFalse', '$2y$12$Bj9LrVbU2Oca.ljnNMmSe.eymvMz4rqbay5ArbdFs2/Tcvupnb6Gy', 'box', 'Коротков Вадим Алексеевич', 'Иркутск, ул. Волжская 62, кв. 67', '89956667777', 'vadimkorotkov@gmail.com', 'admin');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `basket`
--
ALTER TABLE `basket`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `support_requests`
--
ALTER TABLE `support_requests`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `basket`
--
ALTER TABLE `basket`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT для таблицы `support_requests`
--
ALTER TABLE `support_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
