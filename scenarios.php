<?php
require 'auth.php';
require_login();
require 'config_db.php';

$scenarios = $conn->query("
    SELECT * FROM Scenarios
    WHERE is_active = 1
    ORDER BY FIELD(difficulty, 'easy', 'medium', 'hard'), id
")->fetchAll();

// How each difficulty level looks on its card.
$levels = [
    'easy' => ['label' => 'سهل', 'level' => 'مبتدئ 🧩', 'img' => 'img/img-Easy.jpeg', 'btn' => 'btn-success'],
    'medium' => ['label' => 'متوسط', 'level' => 'متقدم ⚡️', 'img' => 'img/img-Medium.jpeg', 'btn' => 'btn-warning'],
    'hard' => ['label' => 'صعب', 'level' => 'محترف 🔥', 'img' => 'img/img-Hard.jpeg', 'btn' => 'btn-danger'],
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <title>السيناريوهات | Quiz Master</title>
  <?php include 'head.php'; ?>
</head>

<body>

<?php include 'header.php'; ?>

<main class="container page">

  <h3 class="title">السيناريوهات التدريبية</h3>
  <p class="subtitle">اختر سيناريو وابدأ التدريب</p>

  <div class="search-box mb-4">
    <input type="search" id="scenario-search" class="form-control" placeholder="ابحث عن سيناريو...">
    <i class="fa fa-search"></i>
  </div>

  <?php if (!$scenarios): ?>
    <p class="empty-state">لا توجد سيناريوهات متاحة حاليًا.</p>
  <?php endif; ?>

  <div class="row g-4">
    <?php foreach ($scenarios as $s): ?>
      <?php $lv = $levels[$s['difficulty']] ?? $levels['easy']; ?>
      <div class="col-md-4 scenario-item">
        <div class="card shadow-sm p-3">
          <img src="<?php echo $lv['img']; ?>" alt="">
          <h5 class="card-title"><?php echo e($s['title']); ?></h5>
          <p class="card-text"><?php echo e($s['description']); ?></p>
          <div class="d-flex justify-content-between mb-3">
            <span class="badge badge-<?php echo e($s['difficulty']); ?>"><?php echo $lv['label']; ?> · <?php echo $lv['level']; ?></span>
            <?php $p = (int) $s['points']; ?>
            <span><?php echo $p . ($p >= 3 && $p <= 10 ? ' نقاط' : ' نقطة'); ?></span>
          </div>
          <a href="questions.php?id=<?php echo (int) $s['id']; ?>" class="btn <?php echo $lv['btn']; ?>">ابدأ السيناريو</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <p class="empty-state" id="no-match" hidden>لا يوجد سيناريو بهذا الاسم.</p>

</main>

<?php include 'footer.php'; ?>
</body>
</html>
