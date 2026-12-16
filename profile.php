<?php
require_once __DIR__ . "/includes/init.php";

$user = require_login();
header("Cache-Control: no-store");

$page_title = "Профиль";
require __DIR__ . "/includes/header.php";
?>
<h1>Профиль</h1>
<table class="table profile">
  <tr>
    <th>Имя</th>
    <td><?= h($user["name"]) ?></td>
  </tr>
  <tr>
    <th>Email</th>
    <td><?= h($user["email"]) ?></td>
  </tr>
  <tr>
    <th>Роль</th>
    <td><?= $user["role"] === "admin" ? "администратор" : "слушатель" ?></td>
  </tr>
</table>

<form method="post" action="logout.php">
  <input type="hidden" name="token" value="<?= h(csrf_token()) ?>">
  <button type="submit" class="btn-light">Выйти из аккаунта</button>
</form>
<?php require __DIR__ . "/includes/footer.php"; ?>
