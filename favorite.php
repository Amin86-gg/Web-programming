<?php
require_once __DIR__ . "/includes/init.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  show_error(405, "Избранное меняется только через кнопку на странице курса.");
}
if (!csrf_ok($_POST["token"] ?? null)) {
  show_error(403, "Форма устарела. Обновите страницу и попробуйте ещё раз.");
}

$id = $_POST["id"] ?? "";
$action = $_POST["action"] ?? "";
if (!is_string($id) || !ctype_digit($id) || (int) $id < 1) {
  show_error(400, "Некорректный номер курса.");
}
$id = (int) $id;

if (!isset($_SESSION["favorites"]) || !is_array($_SESSION["favorites"])) {
  $_SESSION["favorites"] = [];
}

if ($action === "add") {
  $stmt = $pdo->prepare("SELECT id FROM courses WHERE id = ?");
  $stmt->execute([$id]);
  if (!$stmt->fetch()) {
    show_error(404, "Такого курса нет.");
  }
  if (!in_array($id, $_SESSION["favorites"], true)) {
    $_SESSION["favorites"][] = $id;
  }
} elseif ($action === "remove") {
  $_SESSION["favorites"] = array_values(array_diff($_SESSION["favorites"], [$id]));
} else {
  show_error(400, "Неизвестное действие.");
}

header("Location: saved.php", true, 303);
exit;
