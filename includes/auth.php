<?php
function current_user() {
  global $pdo;
  if (!isset($_SESSION["user_id"])) {
    return null;
  }
  $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE id = ?");
  $stmt->execute([$_SESSION["user_id"]]);
  $user = $stmt->fetch();
  if (!$user) {
    unset($_SESSION["user_id"]);
    return null;
  }
  return $user;
}

function require_login() {
  $user = current_user();
  if ($user === null) {
    header("Location: login.php", true, 303);
    exit;
  }
  return $user;
}

function require_admin() {
  $user = require_login();
  if ($user["role"] !== "admin") {
    show_error(403, "Эта страница доступна только администратору.");
  }
  return $user;
}
