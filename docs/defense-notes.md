# Заметки к защите

## Где что

- Название сайта — `includes/init.php`, `$site_title`.
- Список уровней — `includes/init.php`, `const LEVELS`.
- Статистика — `index.php`, `course_stats()`; уровни — `level_stats()`.
- id в `detail.php`: `$_GET["id"]` → проверка `ctype_digit` → `WHERE id = ?` → вывод через `h()`. 404 делает `show_error(404, …)`, когда `fetch()` ничего не вернул.
- POST → INSERT → 303 → GET: в `admin.php` после `INSERT` идёт `header("Location: admin.php", true, 303)`. F5 повторяет только GET.
- Удаление: ссылка «Удалить» ведёт на `admin.php?delete=N` — там только вопрос. Удаляет отдельная POST-форма с токеном. Перед удалением `find_course()` проверяет, что курс есть.
- Белый список сортировки — массив `$sorts` в `catalog.php`.
- COUNT и выборка используют одну и ту же `$where_sql`.
- Избранное: `$_SESSION["favorites"] = [3, 5]`. Дубли не попадают из-за `in_array`. Удалённые курсы вычищаются в `saved.php` через `array_intersect`.
- Роль при регистрации — всегда `"user"` в `INSERT`, поле `role` из формы не читается.
- PHP проверяет длину пароля и формат email, база — уникальность email (`unique key`).
- Текущий пользователь — `current_user()` по `$_SESSION["user_id"]`, роль из базы при каждом запросе.

## Изменения

Доля продвинутых вместо начальных — в `index.php`:
`level_stats($all_courses, "Начальный")` → `level_stats($all_courses, "Продвинутый")`.

Скрывать описание только у одной карточки — в `catalog.js` добавить:

```js
cards.forEach((card) => {
  card.addEventListener("click", () => {
    const text = card.querySelector(".course-text");
    text.hidden = !text.hidden;
  });
});
```

Размер страницы — `$per_page = 3;` в `catalog.php`.

## Свои проверки

- `q=Python` → 3 курса (id 1, 3, 8). `q=Rust` → ничего.
- `q=Python&level=Средний` → 1 курс (id 3).
- id 6 и 7 с одинаковой датой: при `new` выше 7, при `old` выше 6.
- Ошибочные вводы в admin: пустое название, название «ab», описание «коротко», уровень «Эксперт», `title[]=x` — все дают 422 и подсказку под полем.
