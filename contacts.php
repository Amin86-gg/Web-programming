<?php
require_once __DIR__ . "/includes/init.php";

$contacts = $pdo->query("SELECT * FROM contacts ORDER BY id")->fetchAll();

$page_title = "Контакты";
require __DIR__ . "/includes/header.php";
?>
<h1>Контакты</h1>
<?php foreach ($contacts as $contact): ?>
  <div class="panel">
    <h2><?= h($contact["name"]) ?></h2>
    <dl>
      <dt>Email</dt>
      <dd><?= h($contact["email"]) ?></dd>
      <dt>Адрес</dt>
      <dd><?= h($contact["address"]) ?></dd>
      <dt>Часы работы</dt>
      <dd><?= h($contact["working_hours"]) ?></dd>
    </dl>
  </div>
<?php endforeach; ?>
<?php if (count($contacts) === 0): ?>
  <p>Контактов пока нет.</p>
<?php endif; ?>
<?php require __DIR__ . "/includes/footer.php"; ?>
