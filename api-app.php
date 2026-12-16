<?php
require_once __DIR__ . "/includes/init.php";

$page_title = "Курсы без перезагрузки";
require __DIR__ . "/includes/header.php";
?>
<h1>Курсы без перезагрузки</h1>

<form id="add-form" class="edit-form">
  <label for="new-title">Название</label>
  <input id="new-title" name="title" maxlength="120">
  <label for="new-content">Описание</label>
  <textarea id="new-content" name="content" rows="4" maxlength="3000"></textarea>
  <label for="new-level">Уровень</label>
  <select id="new-level" name="level">
    <?php foreach (LEVELS as $item): ?>
      <option value="<?= h($item) ?>"><?= h($item) ?></option>
    <?php endforeach; ?>
  </select>
  <div class="form-buttons">
    <button type="submit">Добавить</button>
    <button type="button" id="reload" class="btn-light">Обновить список</button>
  </div>
</form>

<p id="status" class="status"></p>
<div id="list"></div>

<script src="api-app.js"></script>
<?php require __DIR__ . "/includes/footer.php"; ?>
