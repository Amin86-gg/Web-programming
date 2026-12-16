<?php
require_once __DIR__ . "/includes/init.php";

$errors = [];
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (!csrf_ok($_POST["token"] ?? null)) {
    show_error(403, "Форма устарела. Обновите страницу.");
  }
  $name = post_value("name");
  $email = mb_strtolower(post_value("email"));
  $password = $_POST["password"] ?? "";
  $confirmation = $_POST["confirmation"] ?? "";
  if (!is_string($password)) {
    $password = "";
  }
  if (!is_string($confirmation)) {
    $confirmation = "";
  }

  if ($name === "" || mb_strlen($name) > 80) {
    $errors[] = "Введите имя длиной до 80 символов.";
  }
  if (strlen($email) > 191 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Введите правильный email.";
  }
  if (strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")) {
    $errors[] = "Пароль должен быть от 12 до 72 байт.";
  }
  if ($password !== $confirmation) {
    $errors[] = "Пароль и повтор не совпадают.";
  }

  if (count($errors) === 0) {
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) {
      $errors[] = "Пользователь с таким email уже зарегистрирован.";
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
      $stmt->execute([$name, $email, $hash, "user"]);
      header("Location: login.php?registered=1", true, 303);
      exit;
    }
  }
}

$page_title = "Регистрация";
require __DIR__ . "/includes/header.php";
?>
<h1>Регистрация</h1>
<?php foreach ($errors as $error): ?>
  <p class="alert alert-error"><?= h($error) ?></p>
<?php endforeach; ?>

<form class="edit-form" method="post" action="register.php">
  <input type="hidden" name="token" value="<?= h(csrf_token()) ?>">
  <label for="name">Имя</label>
  <input id="name" name="name" maxlength="80" value="<?= h($name) ?>">
  <label for="email">Email</label>
  <input id="email" type="email" name="email" maxlength="191" value="<?= h($email) ?>">
  <label for="password">Пароль (от 12 символов)</label>
  <input id="password" type="password" name="password">
  <label for="confirmation">Повторите пароль</label>
  <input id="confirmation" type="password" name="confirmation">
  <div class="form-buttons">
    <button type="submit">Создать аккаунт</button>
    <a href="login.php">У меня уже есть аккаунт</a>
  </div>
</form>
<?php require __DIR__ . "/includes/footer.php"; ?>
