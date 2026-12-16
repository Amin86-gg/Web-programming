# План

## Страницы

- `index.php` — 3 новых курса, статистика, курсы по уровням
- `catalog.php` — все курсы: поиск `q`, фильтр `level`, сортировка `sort`, страница `page`
- `detail.php?id=…` — один курс и кнопка «В избранное» (форма → `favorite.php`)
- `saved.php` — избранное из сессии
- `contacts.php` — контакты из таблицы `contacts`
- `register.php` → `login.php` → `profile.php` → `logout.php`
- `admin.php` — только для admin: добавить, изменить, удалить (через страницу подтверждения)
- `api-app.php` — то же без перезагрузки, данные из `api-courses.php`
- `api.php` — JSON из массива `data/courses.php`

Общие части: `includes/header.php` и `includes/footer.php`. Общие переменные шаблона: `$site_title` (название, задаётся в `includes/init.php`) и `$page_title` (задаёт каждая страница).

Путь GET-запроса: браузер просит `/catalog.php` → Open Server передаёт файл PHP → PHP делает запрос в MySQL → собирает HTML → ответ 200 `text/html`. Потом браузер отдельно просит `styles.css` → 200 `text/css`.

## База variant_13

`courses`: id INT AUTO_INCREMENT PK; title VARCHAR(120) NOT NULL; content TEXT NOT NULL; created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP; level VARCHAR(20) NOT NULL.

`contacts`: id, name, email, address, working_hours — всё NOT NULL.

`users`: id, name, email (UNIQUE), password_hash, role (по умолчанию `user`), created_at.

Почему `level` — VARCHAR: по условию перечисления хранятся строкой, а допустимые значения проверяются белым списком в PHP (`LEVELS`). Дополнительно в таблице стоит `CHECK`, чтобы через phpMyAdmin нельзя было записать «Эксперт».
Не выбрал: тип `ENUM('Начальный','Средний','Продвинутый')`. Он короче, но чтобы добавить новый уровень, придётся менять структуру таблицы, а условие РГР просит VARCHAR.

## Что поменял в интерфейсе

1. Название: «Новый навык» → «Курсы для начинающих» — сразу видно, для кого сайт.
2. Подписи кнопок: «Открыть каталог» → «Найти курс», «Сохранить запись» → «Добавить курс» — понятно, что произойдёт.
3. Уровень: был серый ярлык, стал цветной — зелёный начальный, жёлтый средний, красный продвинутый. Сложность видна без чтения.
