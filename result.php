<?php
require 'auth.php';
require_login();
require 'config_db.php';

$user_id = (int) $_SESSION['user_id'];

/* ===== Grade a submitted scenario, save it, then show it ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $scenario_id = (int) ($_POST['scenario_id'] ?? 0);
    $answers = is_array($_POST['answer'] ?? null) ? $_POST['answer'] : [];

    $stmt = $conn->prepare('SELECT id FROM Questions WHERE scenario_id = ?');
    $stmt->execute([$scenario_id]);
    $question_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!$question_ids) {
        header('Location: scenarios.php');
        exit();
    }

    // A choice only counts if it really belongs to that question.
    $check = $conn->prepare('SELECT is_correct FROM Choices WHERE id = ? AND question_id = ?');
    $graded = [];
    foreach ($question_ids as $qid) {
        $choice_id = (int) ($answers[$qid] ?? 0);
        $check->execute([$choice_id, $qid]);
        $choice = $check->fetch();
        if ($choice) {
            $graded[] = [$qid, $choice_id, (int) $choice['is_correct'] === 1 ? 1 : 0];
        }
    }

    $total = count($question_ids);
    $correct = array_sum(array_column($graded, 2));
    $score = (int) round($correct / $total * 100);

    $conn->beginTransaction();
    $stmt = $conn->prepare('
        INSERT INTO Attempts (user_id, scenario_id, score, started_at, finished_at, passed)
        VALUES (?, ?, ?, NOW(), NOW(), ?)
    ');
    $stmt->execute([$user_id, $scenario_id, $score, $score >= 50 ? 1 : 0]);
    $attempt_id = (int) $conn->lastInsertId();

    $save = $conn->prepare('
        INSERT INTO Attempts_answers (attempt_id, question_id, choice_id, is_correct)
        VALUES (?, ?, ?, ?)
    ');
    foreach ($graded as [$qid, $choice_id, $is_correct]) {
        $save->execute([$attempt_id, $qid, $choice_id, $is_correct]);
    }
    $conn->commit();

    // Redirect so refreshing the page does not save the attempt twice.
    header('Location: result.php?attempt=' . $attempt_id);
    exit();
}

/* ===== Show one attempt ===== */
$attempt = null;
if (isset($_GET['attempt'])) {
    $stmt = $conn->prepare('
        SELECT Attempts.*, Scenarios.title,
               (SELECT COUNT(*) FROM Questions WHERE Questions.scenario_id = Attempts.scenario_id) AS total,
               (SELECT COALESCE(SUM(is_correct), 0) FROM Attempts_answers WHERE attempt_id = Attempts.id) AS correct
        FROM Attempts
        JOIN Scenarios ON Scenarios.id = Attempts.scenario_id
        WHERE Attempts.id = ?
    ');
    $stmt->execute([(int) $_GET['attempt']]);
    $attempt = $stmt->fetch();

    // Trainees may only see their own results.
    if ($attempt && !is_coach() && (int) $attempt['user_id'] !== $user_id) {
        $attempt = null;
    }
}

/* ===== Otherwise list the user's past attempts ===== */
$history = [];
if (!$attempt) {
    $stmt = $conn->prepare('
        SELECT Attempts.id, Attempts.score, Attempts.passed, Attempts.finished_at, Scenarios.title
        FROM Attempts
        JOIN Scenarios ON Scenarios.id = Attempts.scenario_id
        WHERE Attempts.user_id = ?
        ORDER BY Attempts.finished_at DESC, Attempts.id DESC
    ');
    $stmt->execute([$user_id]);
    $history = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <title>النتيجة | Quiz Master</title>
  <?php include 'head.php'; ?>
</head>

<body>

<?php include 'header.php'; ?>

<?php if ($attempt): ?>
  <?php
  $correct = (int) $attempt['correct'];
  $total = (int) $attempt['total'];
  $wrong = max($total - $correct, 0);
  ?>
  <div class="result-wrapper">

    <div class="result-icon">
      <i class="fa <?php echo $attempt['passed'] ? 'fa-trophy' : 'fa-rotate-right'; ?>"></i>
    </div>

    <h1 class="result-title">
      <?php echo $attempt['passed'] ? 'تهانينا! أنهيت السيناريو بنجاح' : 'أنهيت السيناريو، حاول مرة ثانية لرفع نتيجتك'; ?>
    </h1>
    <p class="result-label"><?php echo e($attempt['title']); ?></p>

    <div class="result-score"><?php echo $correct . '/' . $total; ?></div>
    <p class="result-label">النتيجة الإجمالية (<?php echo (int) $attempt['score']; ?>%)</p>

    <div class="result-stats">
      <div class="stat-card stat-wrong">
        <i class="fa fa-times-circle"></i>
        <span class="stat-num"><?php echo $wrong; ?></span>
        <span class="stat-text">إجابات خاطئة</span>
      </div>

      <div class="stat-card stat-right">
        <i class="fa fa-check-circle"></i>
        <span class="stat-num"><?php echo $correct; ?></span>
        <span class="stat-text">إجابات صحيحة</span>
      </div>
    </div>

    <div class="result-actions">
      <a class="btn btn-primary btn-lg" href="questions.php?id=<?php echo (int) $attempt['scenario_id']; ?>">
        <i class="fa fa-redo"></i> أعد المحاولة
      </a>
      <a class="btn btn-secondary btn-lg" href="home.php">
        <i class="fa fa-home"></i> الصفحة الرئيسية
      </a>
    </div>

  </div>

<?php else: ?>

  <main class="container page">
    <h3 class="title">نتائجي</h3>
    <p class="subtitle">كل السيناريوهات اللي أنهيتها ونتيجتك في كل محاولة</p>

    <?php if (!$history): ?>
      <p class="empty-state">ما عندك نتائج للحين. ابدأ أول سيناريو وبتظهر نتيجتك هنا.</p>
      <a class="btn btn-primary btn-lg results-cta" href="scenarios.php">استعراض السيناريوهات</a>
    <?php else: ?>
      <div class="history-list">
        <?php foreach ($history as $row): ?>
          <a class="history-item" href="result.php?attempt=<?php echo (int) $row['id']; ?>">
            <span class="history-title"><?php echo e($row['title']); ?></span>
            <span class="history-date"><?php echo e($row['finished_at']); ?></span>
            <span class="history-score <?php echo $row['passed'] ? 'pass' : 'fail'; ?>"><?php echo (int) $row['score']; ?>%</span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>

<?php endif; ?>

<?php include 'footer.php'; ?>
</body>
</html>
