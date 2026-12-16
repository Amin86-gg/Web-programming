<?php
require_once __DIR__ . "/includes/init.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  show_error(405, "Выйти можно только кнопкой в профиле.");
}
if (!csrf_ok($_POST["token"] ?? null)) {
  show_error(403, "Форма устарела. Обновите страницу.");
}

$_SESSION = [];
session_destroy();
setcookie(session_name(), "", time() - 3600, "/");

header("Location: login.php", true, 303);
exit;
