# DOMO — интернет-магазин мебели для дома

Учебный fullstack-проект: интернет-магазин мебели на чистом PHP и MySQL с клиентской частью, личным кабинетом и панелью администратора.

---

## О проекте

DOMO — информационная система для продажи мебели для дома. Проект разработан в рамках курсовой работы и демонстрирует полный цикл создания интернет-магазина: от каталога и корзины до оформления заказов и административной панели.

### Возможности

- Каталог товаров с поиском и фильтрацией по цене и типу
- Регистрация, авторизация, восстановление пароля через секретное слово
- Личный кабинет с историей заказов и счётчиками
- Корзина с изменением количества, расчётом доставки и сборки
- Оформление заказа с сохранением в базу данных
- Страница поддержки с FAQ и формой обратной связи
- Панель администратора: управление товарами, пользователями и заявками
- Разграничение доступа по ролям (`user` / `admin`)

---

## Технологии

### Frontend
- HTML5
- CSS3 (Flexbox, Grid, адаптив)
- JavaScript (слайдер, подтверждения, уведомления, копирование в буфер)
- Font Awesome
- Google Fonts (Montserrat, GT Eesti Pro Display)

### Backend
- PHP 8.x
- MySQL (MariaDB)
- `mysqli` с подготовленными запросами
- Сессии PHP
- `password_hash` / `password_verify`

### Инструменты
- XAMPP / Open Server
- phpMyAdmin
- Git и GitHub
- VS Code
- Figma (макеты)

---

## Структура проекта
domo/
├── index.php
├── catalog.php
├── basket.php
├── profile.php
├── support.php
├── style.css
├── script.js
├── php/
│   ├── connect.php
│   ├── header.php
│   ├── footer.php
│   ├── logic_profile.php
│   ├── logic_basket.php
│   ├── logic_support.php
│   ├── add_to_basket.php
│   ├── basket_action.php
│   ├── block_profile_account.php
│   ├── block_profile_orders.php
│   ├── block_profile_admin.php
│   └── modal_profile_*.php
├── fonts/
├── image/
└── domo_db.sql

---

## База данных

База `domo_db` включает таблицы:

- `users` — пользователи (логин, пароль, секретное слово, ФИО, адрес, телефон, email, роль)
- `products` — товары (название, описание, цена, изображение, тип)
- `basket` — корзина (пользователь, товар, количество)
- `orders` — заказы (пользователь, сумма, способ получения, сборка, статус, дата)
- `order_items` — состав заказа (заказ, товар, количество, цена на момент покупки)
- `support_requests` — обращения в поддержку

---

## Установка

1. Установить XAMPP (или Open Server) и запустить Apache + MySQL.
2. Создать базу данных `domo_db` в phpMyAdmin.
3. Импортировать `domo_db.sql`.
4. Скопировать проект в `htdocs/domo`.
5. Проверить параметры подключения в `php/connect.php`.
6. Открыть `http://localhost/domo/index.php`.

---

## Безопасность

- Пароли хранятся в виде хеша (`password_hash`)
- Проверка пароля — `password_verify`
- SQL-запросы с пользовательским вводом — через `prepare` и `bind_param`
- Вывод данных — через `htmlspecialchars`
- Разграничение доступа по ролям
- HTML-валидация форм (`pattern`, `required`, `minlength`, `maxlength`)

---

## Автор

**StealFalse**
- GitHub: https://github.com/StealFalse

Год: 2026
