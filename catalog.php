<?php
require_once __DIR__ . "/includes/init.php";

$per_page = 3;
$sorts = [
  "new" => "created_at DESC, id DESC",
  "old" => "created_at ASC, id ASC",
  "title" => "title ASC, id ASC",
];

$q = $_GET["q"] ?? "";
$level = $_GET["level"] ?? "";
$sort = $_GET["sort"] ?? "new";
$page = $_GET["page"] ?? "1";

if (!is_string($q) || !is_string($level) || !is_string($sort) || !is_string($page)) {
  show_error(400, "Параметры поиска переданы неверно.");
}
$q = trim($q);
if (!mb_check_encoding($q, "UTF-8") || mb_strlen($q) > 100) {
  show_error(400, "Поисковый запрос должен быть не длиннее 100 символов.");
}
if ($level !== "" && !in_array($level, LEVELS, true)) {
  show_error(400, "Такого уровня нет. Выберите уровень из списка.");
}
if (!isset($sorts[$sort])) {
  show_error(400, "Неизвестная сортировка.");
}
if (!ctype_digit($page) || (int) $page < 1) {
  show_error(400, "Номер страницы должен быть целым числом от 1.");
}
$page = (int) $page;

$where = [];
$params = [];
if ($q !== "") {
  $where[] = "title LIKE ?";
  $params[] = "%" . $q . "%";
}
if ($level !== "") {
  $where[] = "level = ?";
  $params[] = $level;
}
$where_sql = "";
if (count($where) > 0) {
  $where_sql = " WHERE " . implode(" AND ", $where);
}

$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM courses" . $where_sql);
$count_stmt->execute($params);
$total = (int) $count_stmt->fetchColumn();

$pages = (int) ceil($total / $per_page);
if ($pages < 1) {
  $pages = 1;
}
if ($page > $pages) {
  $page = $pages;
}
$offset = ($page - 1) * $per_page;

$stmt = $pdo->prepare("SELECT * FROM courses" . $where_sql . " ORDER BY " . $sorts[$sort] . " LIMIT ? OFFSET ?");
$number = 1;
foreach ($params as $value) {
  $stmt->bindValue($number, $value);
  $number++;
}
$stmt->bindValue($number, $per_page, PDO::PARAM_INT);
$stmt->bindValue($number + 1, $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

function page_link($number, $q, $level, $sort) {
  $query = http_build_query(["q" => $q, "level" => $level, "sort" => $sort, "page" => $number]);
  return "catalog.php?" . $query;
}

$page_title = "Курсы";
require __DIR__ . "/includes/header.php";
?>
<h1>Курсы</h1>

<form class="search" method="get" action="catalog.php">
  <input type="text" name="q" maxlength="100" placeholder="Название курса" value="<?= h($q) ?>">
  <select name="level">
    <option value="">Все уровни</option>
    <?php foreach (LEVELS as $item): ?>
      <option value="<?= h($item) ?>" <?php if ($item === $level) echo "selected"; ?>><?= h($item) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="sort">
    <option value="new" <?php if ($sort === "new") echo "selected"; ?>>Сначала новые</option>
    <option value="old" <?php if ($sort === "old") echo "selected"; ?>>Сначала старые</option>
    <option value="title" <?php if ($sort === "title") echo "selected"; ?>>По алфавиту</option>
  </select>
  <button type="submit">Показать</button>
</form>

<p class="found">Найдено курсов: <?= $total ?></p>

<?php if ($total === 0): ?>
  <p class="alert">Ничего не найдено. Попробуйте другое слово или уровень.</p>
<?php else: ?>
  <div class="tools">
    <span id="visible-count"></span>
    <button type="button" id="toggle-text">Свернуть описания</button>
  </div>
  <div class="courses">
    <?php foreach ($courses as $course): ?>
      <div class="course">
        <div class="course-top">
          <span class="level <?= level_class($course["level"]) ?>"><?= h($course["level"]) ?></span>
          <span class="date"><?= h(substr($course["created_at"], 0, 10)) ?></span>
        </div>
        <h3><a href="detail.php?id=<?= $course["id"] ?>"><?= h($course["title"]) ?></a></h3>
        <p class="course-text"><?= h($course["content"]) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if ($pages > 1): ?>
  <div class="pages">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <?php if ($i === $page): ?>
        <span class="current"><?= $i ?></span>
      <?php else: ?>
        <a href="<?= h(page_link($i, $q, $level, $sort)) ?>"><?= $i ?></a>
      <?php endif; ?>
    <?php endfor; ?>
  </div>
<?php endif; ?>

<?php if ($total > 0): ?>
  <script src="catalog.js"></script>
<?php endif; ?>
<?php require __DIR__ . "/includes/footer.php"; ?>
