<?php
ini_set("session.use_strict_mode", "1");
session_set_cookie_params([
  "httponly" => true,
  "samesite" => "Lax",
  "path" => "/",
]);
session_start();

require_once __DIR__ . "/../config.php";

const LEVELS = ["Начальный", "Средний", "Продвинутый"];

$site_title = "Курсы для начинающих";

function h($text) {
  return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}

function level_class($level) {
  if ($level === "Начальный") {
    return "level-easy";
  }
  if ($level === "Средний") {
    return "level-middle";
  }
  return "level-hard";
}

function post_value($name) {
  $value = $_POST[$name] ?? "";
  if (!is_string($value)) {
    return "";
  }
  return trim($value);
}

function csrf_token() {
  if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
  }
  return $_SESSION["token"];
}

function csrf_ok($token) {
  return is_string($token) && hash_equals(csrf_token(), $token);
}

function show_error($code, $message) {
  global $pdo, $site_title;
  http_response_code($code);
  $page_title = "Ошибка " . $code;
  require __DIR__ . "/header.php";
  echo '<p class="alert alert-error">' . h($message) . '</p>';
  echo '<p><a href="catalog.php">Вернуться к курсам</a></p>';
  require __DIR__ . "/footer.php";
  exit;
}

require_once __DIR__ . "/auth.php";
