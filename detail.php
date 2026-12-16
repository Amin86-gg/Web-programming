<?php
require_once __DIR__ . "/includes/init.php";

$id = $_GET["id"] ?? "";
if (!is_string($id) || !ctype_digit($id) || (int) $id < 1) {
  show_error(400, "Номер курса должен быть целым числом.");
}

$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([(int) $id]);
$course = $stmt->fetch();
if (!$course) {
  show_error(404, "Курс с таким номером не найден.");
}

$favorites = $_SESSION["favorites"] ?? [];
$in_favorites = in_array($course["id"], $favorites, true);

$page_title = $course["title"];
require __DIR__ . "/includes/header.php";
?>
<p><a href="catalog.php">← Все курсы</a></p>
<div class="course-page">
  <span class="level <?= level_class($course["level"]) ?>"><?= h($course["level"]) ?></span>
  <h1><?= h($course["title"]) ?></h1>
  <p class="date">Добавлен: <?= h(substr($course["created_at"], 0, 10)) ?></p>
  <p><?= nl2br(h($course["content"])) ?></p>

  <form method="post" action="favorite.php">
    <input type="hidden" name="token" value="<?= h(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= $course["id"] ?>">
    <?php if ($in_favorites): ?>
      <input type="hidden" name="action" value="remove">
      <button type="submit" class="btn-light">Убрать из избранного</button>
    <?php else: ?>
      <input type="hidden" name="action" value="add">
      <button type="submit">В избранное</button>
    <?php endif; ?>
  </form>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
