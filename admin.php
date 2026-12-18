<?php
require 'auth.php';
// Only a logged-in coach can open the dashboard; trainees go back to home.php.
require_coach();
require 'config_db.php';

$stats = [
    'users' => (int) $conn->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'scenarios' => (int) $conn->query('SELECT COUNT(*) FROM Scenarios')->fetchColumn(),
    'questions' => (int) $conn->query('SELECT COUNT(*) FROM Questions')->fetchColumn(),
    'attempts' => (int) $conn->query('SELECT COUNT(*) FROM Attempts')->fetchColumn(),
];

$results = $conn->query('
    SELECT Attempts.score, Attempts.finished_at, users.name, users.role, Scenarios.title
    FROM Attempts
    JOIN users ON users.id = Attempts.user_id
    JOIN Scenarios ON Scenarios.id = Attempts.scenario_id
    ORDER BY Attempts.finished_at DESC, Attempts.id DESC
    LIMIT 24
')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <title>لوحة المدرب | Quiz Master</title>
  <?php include 'head.php'; ?>
</head>

<body class="dash-body">

<?php include 'header.php'; ?>

<div class="dash-layout">

  <aside class="dash-sidebar">
    <h2 class="dash-sidebar-title">Dashboard</h2>
    <a class="dash-sidebar-link active" data-page="home" href="#home">Home</a>
    <a class="dash-sidebar-link" data-page="scenarios" href="#scenarios">Scenarios</a>
    <a class="dash-sidebar-link" data-page="questions" href="#questions">Questions</a>
    <a class="dash-sidebar-link" data-page="results" href="#results">Results</a>
  </aside>

  <main class="dash-main">

    <section id="home" class="dash-page active">
      <h2 class="dash-title">Home</h2>
      <div class="dash-grid">
        <div class="dash-card">
          <h3>المستخدمين</h3>
          <p class="dash-num"><?php echo $stats['users']; ?></p>
        </div>
        <div class="dash-card">
          <h3>السيناريوهات</h3>
          <p class="dash-num"><?php echo $stats['scenarios']; ?></p>
        </div>
        <div class="dash-card">
          <h3>الأسئلة</h3>
          <p class="dash-num"><?php echo $stats['questions']; ?></p>
        </div>
        <div class="dash-card">
          <h3>النتائج</h3>
          <p class="dash-num"><?php echo $stats['attempts']; ?></p>
        </div>
      </div>
    </section>

    <section id="scenarios" class="dash-page">
      <h2 class="dash-title">Scenarios</h2>
      <div class="dash-card">
        <h3>إدارة السيناريوهات</h3>
        <p>إضافة / تعديل / حذف السيناريوهات</p>
        <a class="dash-btn" href="manage_scenarios.php">الدخول</a>
      </div>
    </section>

    <section id="questions" class="dash-page">
      <h2 class="dash-title">Questions</h2>
      <div class="dash-card">
        <h3>إدارة الأسئلة</h3>
        <p>إضافة / تعديل / حذف الأسئلة</p>
        <a class="dash-btn" href="manage_questions.php">الدخول</a>
      </div>
    </section>

    <section id="results" class="dash-page">
      <h2 class="dash-title">Results</h2>

      <?php if (!$results): ?>
        <div class="dash-card">
          <p>لا توجد نتائج بعد. ستظهر هنا بعد أن يُنهي المتدربون أول سيناريو.</p>
        </div>
      <?php else: ?>
        <div class="dash-grid">
          <?php foreach ($results as $row): ?>
            <div class="dash-card result-card">
              <div class="dash-result-top">
                <img src="img/img-usser.png" alt="" width="35" height="35">
                <div>
                  <h3><?php echo e($row['name']); ?></h3>
                  <p><?php echo e($row['title']); ?></p>
                </div>
              </div>
              <div class="dash-result-score"><?php echo (int) $row['score']; ?>%</div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

  </main>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
