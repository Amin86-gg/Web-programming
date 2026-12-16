<?php
require_once __DIR__ . "/includes/init.php";
require_admin();
header("Cache-Control: no-store");

function find_course($pdo, $id) {
  $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
  $stmt->execute([$id]);
  return $stmt->fetch();
}

function read_id($value) {
  if (!is_string($value) || !ctype_digit($value) || (int) $value < 1) {
    return 0;
  }
  return (int) $value;
}

$errors = [];
$form = ["id" => 0, "title" => "", "content" => "", "level" => "Начальный"];
$mode = "create";
$to_delete = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (!csrf_ok($_POST["token"] ?? null)) {
    show_error(403, "Форма устарела. Обновите страницу и повторите.");
  }
  $action = $_POST["action"] ?? "";
  $id = read_id($_POST["id"] ?? "");

  if ($action === "delete") {
    if ($id === 0 || !find_course($pdo, $id)) {
      show_error(404, "Курс уже удалён или не существует.");
    }
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php", true, 303);
    exit;
  }

  if ($action !== "create" && $action !== "update") {
    show_error(400, "Неизвестное действие.");
  }
  if ($action === "update" && ($id === 0 || !find_course($pdo, $id))) {
    show_error(404, "Курс для редактирования не найден.");
  }

  $mode = $action;
  $form["id"] = $id;
  $form["title"] = post_value("title");
  $form["content"] = post_value("content");
  $form["level"] = post_value("level");

  $title_length = mb_strlen($form["title"]);
  if ($title_length < 3 || $title_length > 120) {
    $errors["title"] = "Название должно быть от 3 до 120 символов.";
  }
  $content_length = mb_strlen($form["content"]);
  if ($content_length < 20 || $content_length > 3000) {
    $errors["content"] = "Описание должно быть от 20 до 3000 символов.";
  }
  if (!in_array($form["level"], LEVELS, true)) {
    $errors["level"] = "Выберите уровень: Начальный, Средний или Продвинутый.";
  }

  if (count($errors) === 0) {
    if ($action === "create") {
      $stmt = $pdo->prepare("INSERT INTO courses (title, content, level) VALUES (?, ?, ?)");
      $stmt->execute([$form["title"], $form["content"], $form["level"]]);
    } else {
      $stmt = $pdo->prepare("UPDATE courses SET title = ?, content = ?, level = ? WHERE id = ?");
      $stmt->execute([$form["title"], $form["content"], $form["level"], $id]);
    }
    header("Location: admin.php", true, 303);
    exit;
  }
  http_response_code(422);
} elseif (isset($_GET["edit"])) {
  $id = read_id($_GET["edit"]);
  $course = $id > 0 ? find_course($pdo, $id) : false;
  if (!$course) {
    show_error(404, "Курс для редактирования не найден.");
  }
  $mode = "update";
  $form = $course;
} elseif (isset($_GET["delete"])) {
  $id = read_id($_GET["delete"]);
  $to_delete = $id > 0 ? find_course($pdo, $id) : false;
  if (!$to_delete) {
    show_error(404, "Курс уже удалён или не существует.");
  }
}

$all_courses = $pdo->query("SELECT id, title, level FROM courses ORDER BY id DESC")->fetchAll();

$page_title = "Управление";
require __DIR__ . "/includes/header.php";
?>
<h1>Управление курсами</h1>

<?php if ($to_delete): ?>
  <div class="confirm">
    <p>Удалить курс «<?= h($to_delete["title"]) ?>»? Восстановить его будет нельзя.</p>
    <form method="post" action="admin.php">
      <input type="hidden" name="token" value="<?= h(csrf_token()) ?>">
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="id" value="<?= $to_delete["id"] ?>">
      <button type="submit" class="btn-danger">Да, удалить</button>
      <a href="admin.php">Отмена</a>
    </form>
  </div>
<?php endif; ?>

<h2><?php if ($mode === "update"): ?>Изменить курс №<?= $form["id"] ?><?php else: ?>Новый курс<?php endif; ?></h2>
<form class="edit-form" method="post" action="admin.php">
  <input type="hidden" name="token" value="<?= h(csrf_token()) ?>">
  <input type="hidden" name="action" value="<?= $mode ?>">
  <input type="hidden" name="id" value="<?= $form["id"] ?>">

  <label for="title">Название</label>
  <input id="title" name="title" maxlength="120" value="<?= h($form["title"]) ?>">
  <?php if (isset($errors["title"])): ?>
    <span class="field-error"><?= h($errors["title"]) ?></span>
  <?php endif; ?>

  <label for="content">Описание</label>
  <textarea id="content" name="content" rows="6" maxlength="3000"><?= h($form["content"]) ?></textarea>
  <?php if (isset($errors["content"])): ?>
    <span class="field-error"><?= h($errors["content"]) ?></span>
  <?php endif; ?>

  <label for="level">Уровень</label>
  <select id="level" name="level">
    <?php foreach (LEVELS as $item): ?>
      <option value="<?= h($item) ?>" <?php if ($item === $form["level"]) echo "selected"; ?>><?= h($item) ?></option>
    <?php endforeach; ?>
  </select>
  <?php if (isset($errors["level"])): ?>
    <span class="field-error"><?= h($errors["level"]) ?></span>
  <?php endif; ?>

  <div class="form-buttons">
    <button type="submit">Добавить курс</button>
    <?php if ($mode === "update"): ?>
      <a href="admin.php">Отменить изменение</a>
    <?php endif; ?>
  </div>
</form>

<h2>Все курсы</h2>
<table class="table">
  <tr>
    <th>№</th>
    <th>Название</th>
    <th>Уровень</th>
    <th></th>
  </tr>
  <?php foreach ($all_courses as $course): ?>
    <tr>
      <td><?= $course["id"] ?></td>
      <td><?= h($course["title"]) ?></td>
      <td><?= h($course["level"]) ?></td>
      <td>
        <a href="admin.php?edit=<?= $course["id"] ?>">Изменить</a>
        <a href="admin.php?delete=<?= $course["id"] ?>" class="danger-link">Удалить</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
<?php require __DIR__ . "/includes/footer.php"; ?>
