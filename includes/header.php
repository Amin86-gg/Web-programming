<?php
$user_now = current_user();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($page_title) ?> | <?= h($site_title) ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="topbar">
    <div class="wrap topbar-inner">
      <a class="logo" href="index.php"><?= h($site_title) ?></a>
      <nav class="menu">
        <a href="index.php">Главная</a>
        <a href="catalog.php">Курсы</a>
        <a href="saved.php">Избранное</a>
        <a href="contacts.php">Контакты</a>
        <?php if ($user_now): ?>
          <?php if ($user_now["role"] === "admin"): ?>
            <a href="admin.php">Управление</a>
          <?php endif; ?>
          <a href="profile.php"><?= h($user_now["name"]) ?></a>
        <?php else: ?>
          <a href="login.php">Войти</a>
        <?php endif; ?>
      </nav>
    </div>
  </div>
  <main class="wrap">
