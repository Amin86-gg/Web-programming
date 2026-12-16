<?php
require_once __DIR__ . "/includes/init.php";

if (!isset($_SESSION["favorites"]) || !is_array($_SESSION["favorites"])) {
  $_SESSION["favorites"] = [];
}

$saved = [];
if (count($_SESSION["favorites"]) > 0) {
  $marks = implode(", ", array_fill(0, count($_SESSION["favorites"]), "?"));
  $stmt = $pdo->prepare("SELECT * FROM courses WHERE id IN ($marks) ORDER BY title");
  $stmt->execute($_SESSION["favorites"]);
  $saved = $stmt->fetchAll();
  $found_ids = array_column($saved, "id");
  $_SESSION["favorites"] = array_values(array_intersect($_SESSION["favorites"], $found_ids));
}

$page_title = "Избранное";
require __DIR__ . "/includes/header.php";
?>
<h1>Избранное</h1>
<p>В избранном: <?= count($saved) ?></p>

<?php if (count($saved) === 0): ?>
  <p class="alert">Вы ещё ничего не сохранили. Откройте курс и нажмите «В избранное».</p>
<?php endif; ?>

<?php foreach ($saved as $course): ?>
  <div class="saved-row">
    <span class="level <?= level_class($course["level"]) ?>"><?= h($course["level"]) ?></span>
    <a href="detail.php?id=<?= $course["id"] ?>"><?= h($course["title"]) ?></a>
    <form method="post" action="favorite.php">
      <input type="hidden" name="token" value="<?= h(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= $course["id"] ?>">
      <input type="hidden" name="action" value="remove">
      <button type="submit" class="btn-light">Убрать</button>
    </form>
  </div>
<?php endforeach; ?>
<?php require __DIR__ . "/includes/footer.php"; ?>
