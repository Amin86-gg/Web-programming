<?php
ini_set("display_errors", "0");
require_once __DIR__ . "/includes/init.php";
header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

function send_json($data, $code = 200) {
  http_response_code($code);
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}

function json_text($body, $key) {
  if (!isset($body[$key]) || !is_string($body[$key])) {
    return "";
  }
  return trim($body[$key]);
}

$user = current_user();

if ($_SERVER["REQUEST_METHOD"] === "GET") {
  $courses = $pdo->query("SELECT id, title, content, level, created_at FROM courses ORDER BY created_at DESC, id DESC")->fetchAll();
  $token = null;
  if ($user && $user["role"] === "admin") {
    $token = csrf_token();
  }
  send_json(["ok" => true, "courses" => $courses, "token" => $token]);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  send_json(["ok" => false, "error" => "Метод не поддерживается."], 405);
}
if (!$user) {
  send_json(["ok" => false, "error" => "Сначала войдите на сайт."], 401);
}
if ($user["role"] !== "admin") {
  send_json(["ok" => false, "error" => "Менять курсы может только администратор."], 403);
}
if (!csrf_ok($_SERVER["HTTP_X_CSRF_TOKEN"] ?? null)) {
  send_json(["ok" => false, "error" => "Неверный токен. Обновите страницу."], 403);
}

$body = json_decode(file_get_contents("php://input"), true);
if (!is_array($body)) {
  send_json(["ok" => false, "error" => "Тело запроса должно быть в формате JSON."], 400);
}
$action = $body["action"] ?? "";

if ($action === "create") {
  $title = json_text($body, "title");
  $content = json_text($body, "content");
  $level = json_text($body, "level");
  $title_length = mb_strlen($title);
  $content_length = mb_strlen($content);
  if ($title_length < 3 || $title_length > 120) {
    send_json(["ok" => false, "error" => "Название должно быть от 3 до 120 символов."], 422);
  }
  if ($content_length < 20 || $content_length > 3000) {
    send_json(["ok" => false, "error" => "Описание должно быть от 20 до 3000 символов."], 422);
  }
  if (!in_array($level, LEVELS, true)) {
    send_json(["ok" => false, "error" => "Неверный уровень курса."], 422);
  }
  $stmt = $pdo->prepare("INSERT INTO courses (title, content, level) VALUES (?, ?, ?)");
  $stmt->execute([$title, $content, $level]);
  $new_id = (int) $pdo->lastInsertId();
  send_json([
    "ok" => true,
    "course" => ["id" => $new_id, "title" => $title, "content" => $content, "level" => $level],
  ], 201);
}

if ($action === "delete") {
  $id = $body["id"] ?? 0;
  if (!is_int($id) || $id < 1) {
    send_json(["ok" => false, "error" => "Неверный номер курса."], 422);
  }
  $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
  $stmt->execute([$id]);
  if ($stmt->rowCount() === 0) {
    send_json(["ok" => false, "error" => "Курс не найден, обновите список."], 404);
  }
  send_json(["ok" => true, "deleted" => $id]);
}

send_json(["ok" => false, "error" => "Неизвестное действие."], 400);
