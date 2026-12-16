# РГР. Вариант 13 — «Курсы для начинающих»

Основа — заготовка `04-courses`. База `variant_13`, главная таблица `courses`, своё поле — `level` (Начальный / Средний / Продвинутый). На странице каталога по 3 курса.

## Как запустить (Open Server Panel 6, Windows)

1. Папку `variant-13` переименовать в `variant-13.local` и положить в `C:\OSPanel\home\`.
   Внутри должна остаться скрытая папка `.osp` — по ней Open Server находит проект.
2. В меню Open Server → «Модули» включить веб-сервер (Apache или Nginx), PHP и MySQL-8.0. Перезапустить Open Server.
3. В phpMyAdmin → «Импорт» загрузить `sql/variant_13.sql`.
4. Открыть http://variant-13.local/
5. Администратор: зарегистрироваться на сайте и выполнить в phpMyAdmin
   `UPDATE users SET role = 'admin' WHERE email = 'свой email';`

Если модуль MySQL называется иначе, поправить `$db_host` в `config.php`.

## Что где лежит

- `includes/init.php` — сессия, подключение к базе, общие функции
- `includes/auth.php` — текущий пользователь и проверки доступа
- `includes/header.php`, `includes/footer.php` — шапка и подвал
- `data/courses.php` — массив из 12 курсов (для `api.php`)
- `index.php` — главная, статистика и курсы по уровням
- `catalog.php` + `catalog.js` — каталог с поиском, фильтром, сортировкой и страницами
- `detail.php` — страница курса
- `favorite.php` — добавление и удаление из избранного, `saved.php` — список избранного
- `admin.php` — управление курсами
- `api.php` — JSON из массива, `api-courses.php` + `api-app.php` + `api-app.js` — работа без перезагрузки
- `register.php`, `login.php`, `profile.php`, `logout.php` — аккаунт
- `sql/variant_13.sql` — структура базы и данные
- `docs/` — план, журнал, отчёт проверок, заметки к защите
