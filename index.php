<?php
require_once __DIR__ . "/includes/init.php";

function course_stats($courses) {
  $total = count($courses);
  $letters = 0;
  foreach ($courses as $course) {
    $letters += mb_strlen($course["title"]);
  }
  $average = 0;
  if ($total > 0) {
    $average = round($letters / $total, 1);
  }
  return ["total" => $total, "average" => $average];
}

function level_stats($courses, $share_level) {
  $counts = [];
  foreach (LEVELS as $level) {
    $counts[$level] = 0;
  }
  foreach ($courses as $course) {
    if (isset($counts[$course["level"]])) {
      $counts[$course["level"]]++;
    }
  }
  $share = 0;
  if (count($courses) > 0) {
    $share = round($counts[$share_level] / count($courses) * 100);
  }
  return ["counts" => $counts, "share_level" => $share_level, "share" => $share];
}

$all_courses = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC, id DESC")->fetchAll();
$latest = array_slice($all_courses, 0, 3);
$stats = course_stats($all_courses);
$levels = level_stats($all_courses, "Начальный");

$page_title = "Главная";
require __DIR__ . "/includes/header.php";
?>
<section class="intro">
  <h1><?= h($site_title) ?></h1>
  <a class="btn" href="catalog.php">Найти курс</a>
</section>

<h2>Новые курсы</h2>
<?php if (count($latest) === 0): ?>
  <p>Курсов пока нет.</p>
<?php endif; ?>
<div class="courses">
  <?php foreach ($latest as $course): ?>
    <div class="course">
      <div class="course-top">
        <span class="level <?= level_class($course["level"]) ?>"><?= h($course["level"]) ?></span>
        <span class="date"><?= h(substr($course["created_at"], 0, 10)) ?></span>
      </div>
      <h3><a href="detail.php?id=<?= $course["id"] ?>"><?= h($course["title"]) ?></a></h3>
      <p><?= h($course["content"]) ?></p>
    </div>
  <?php endforeach; ?>
</div>

<div class="panels">
  <div class="panel">
    <h2>Статистика</h2>
    <ul>
      <li>Курсов в каталоге: <b><?= $stats["total"] ?></b></li>
      <li>Средняя длина названия: <b><?= $stats["average"] ?></b></li>
    </ul>
  </div>
  <div class="panel">
    <h2>Курсы по уровням</h2>
    <ul>
      <?php foreach ($levels["counts"] as $level => $count): ?>
        <li><span class="level <?= level_class($level) ?>"><?= h($level) ?></span> — <?= $count ?></li>
      <?php endforeach; ?>
    </ul>
    <p>Доля курсов уровня «<?= h($levels["share_level"]) ?>»: <b><?= $levels["share"] ?>%</b></p>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
