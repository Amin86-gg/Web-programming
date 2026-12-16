<?php
header("Content-Type: application/json; charset=utf-8");

$courses = require __DIR__ . "/data/courses.php";

echo json_encode([
  "total" => count($courses),
  "items" => $courses,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
