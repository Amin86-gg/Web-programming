<?php
require_once __DIR__ . "/includes/init.php";

if (current_user()) {
  header("Location: profile.php", true, 303);
  exit;
}

$email = "";
$error = "";
$registered = ($_GET["registered"] ?? "") === "1";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (!csrf_ok($_POST["token"] ?? null)) {
    show_error(403, "Форма устарела. Обновите страницу.");
  }
  $email = mb_strtolower(post_value("email"));
  $password = $_POST["password"] ?? "";
  if (!is_string($password)) {
    $password = "";
  }

  $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $found = $stmt->fetch();

  if ($found && password_verify($password, $found["password_hash"])) {
    session_regenerate_id(true);
    $_SESSION["user_id"] = (int) $found["id"];
    unset($_SESSION["token"]);
    header("Location: profile.php", true, 303);
    exit;
  }
  $error = "Неверный email или пароль.";
}

$page_title = "Вход";
require __DIR__ . "/includes/header.php";
?>
<h1>Вход</h1>
<?php if ($registered): ?>
  <p class="alert alert-ok">Аккаунт создан. Теперь войдите.</p>
<?php endif; ?>
<?php if ($error !== ""): ?>
  <p class="alert alert-error"><?= h($error) ?></p>
<?php endif; ?>

<form class="edit-form" method="post" action="login.php">
  <input type="hidden" name="token" value="<?= h(csrf_token()) ?>">
  <label for="email">Email</label>
  <input id="email" type="email" name="email" value="<?= h($email) ?>">
  <label for="password">Пароль</label>
  <input id="password" type="password" name="password">
  <div class="form-buttons">
    <button type="submit">Войти</button>
    <a href="register.php">Регистрация</a>
  </div>
</form>
<?php require __DIR__ . "/includes/footer.php"; ?>
