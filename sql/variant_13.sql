set names utf8mb4;

create database if not exists variant_13 default character set utf8mb4 collate utf8mb4_unicode_ci;
use variant_13;

create table if not exists courses (
  id int not null auto_increment,
  title varchar(120) not null,
  content text not null,
  created_at timestamp not null default current_timestamp,
  level varchar(20) not null default 'Начальный',
  primary key (id),
  check (level in ('Начальный', 'Средний', 'Продвинутый'))
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists contacts (
  id int not null auto_increment,
  name varchar(100) not null,
  email varchar(191) not null,
  address varchar(255) not null,
  working_hours varchar(100) not null,
  primary key (id)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

create table if not exists users (
  id int not null auto_increment,
  name varchar(80) not null,
  email varchar(191) not null,
  password_hash varchar(255) not null,
  role varchar(20) not null default 'user',
  created_at timestamp not null default current_timestamp,
  primary key (id),
  unique key email_unique (email)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;

insert into courses (title, content, created_at, level) values
('Python с нуля: переменные и типы', 'Первые программы на Python: числа, строки, списки и ввод с клавиатуры. Каждое занятие заканчивается маленькой задачей.', '2026-09-01 10:00:00', 'Начальный'),
('Вёрстка лендинга на Flexbox', 'Собираем одностраничный сайт по макету: шапка, карточки, подвал. Учимся выравнивать блоки без float.', '2026-09-03 12:00:00', 'Средний'),
('Python: работа с файлами и CSV', 'Читаем и записываем текстовые файлы, разбираем таблицы CSV и считаем по ним простую статистику.', '2026-09-05 09:30:00', 'Средний'),
('Git для начинающих: «коммит» без страха', 'Что такое репозиторий, «коммит» и ветка. Сохраняем историю учебного проекта и отправляем её на GitHub.', '2026-09-08 18:00:00', 'Начальный'),
('Экранирование в PHP: <b>Тест</b>', 'Почему строка <b>Тест</b> из базы должна выводиться как текст. Разбираем htmlspecialchars на примерах.', '2026-09-10 15:00:00', 'Продвинутый'),
('SQL-запросы: SELECT и JOIN', 'Выбираем данные из одной и нескольких таблиц, сортируем и группируем результат. Работаем в учебной базе.', '2026-09-12 11:00:00', 'Средний'),
('Основы Excel для учёбы', 'Формулы, автозаполнение и простые диаграммы. Подойдёт тем, кто открывает таблицы впервые.', '2026-09-12 11:00:00', 'Начальный'),
('Python и Telegram-бот', 'Пишем бота, который отвечает на команды и хранит заметки пользователя. Нужны базовые знания Python.', '2026-09-15 17:30:00', 'Продвинутый'),
('Figma: первый макет', 'Знакомимся с интерфейсом Figma и рисуем макет страницы курса: сетка, цвета, шрифты и кнопки.', '2026-09-18 14:00:00', 'Начальный'),
('JavaScript: события и DOM', 'Находим элементы на странице, меняем их текст и реагируем на нажатия. Делаем небольшой список задач.', '2026-09-21 16:00:00', 'Средний'),
('Docker для учебных проектов', 'Запускаем PHP и MySQL в контейнерах одной командой. Разбираем образы, тома и файл docker-compose.', '2026-09-24 19:00:00', 'Продвинутый'),
('Слепая печать за 10 занятий', 'Ставим руки на основной ряд и тренируем скорость. В конце курса — зачётный тест на 150 знаков в минуту.', '2026-09-27 10:00:00', 'Начальный');

insert into contacts (name, email, address, working_hours) values
('Учебный отдел', 'study@courses.example', 'Корпус Б, кабинет 114', 'Пн–Пт, 10:00–18:00'),
('Поддержка слушателей', 'help@courses.example', 'Онлайн-чат на сайте', 'Ежедневно, 09:00–21:00');
