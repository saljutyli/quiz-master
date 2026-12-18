<?php
require 'auth.php';
require_login();
require 'config_db.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare('SELECT * FROM Scenarios WHERE id = ?');
$stmt->execute([$id]);
$scenario = $stmt->fetch();

if (!$scenario) {
    header('Location: scenarios.php');
    exit();
}

$stmt = $conn->prepare('SELECT * FROM Questions WHERE scenario_id = ? ORDER BY order_no IS NULL, order_no, id');
$stmt->execute([$id]);
$questions = $stmt->fetchAll();

$choiceStmt = $conn->prepare('SELECT id, choice_text FROM Choices WHERE question_id = ? ORDER BY id');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <title><?php echo e($scenario['title']); ?> | Quiz Master</title>
  <?php include 'head.php'; ?>
</head>

<body>

<?php include 'header.php'; ?>

<main class="container page quiz-page">

  <h3 class="title"><?php echo e($scenario['title']); ?></h3>
  <p class="subtitle"><?php echo e($scenario['description']); ?></p>

  <?php if (!$questions): ?>
    <p class="empty-state">لا توجد أسئلة في هذا السيناريو بعد.</p>
    <a class="btn btn-secondary btn-lg" href="scenarios.php">الرجوع إلى السيناريوهات</a>
  <?php else: ?>

    <form action="result.php" method="POST" class="quiz-form">
      <input type="hidden" name="scenario_id" value="<?php echo (int) $scenario['id']; ?>">

      <?php foreach ($questions as $index => $row): ?>
        <?php
        $choiceStmt->execute([$row['id']]);
        $choices = $choiceStmt->fetchAll();
        ?>
        <fieldset class="question-card">
          <legend>
            <span class="question-num"><?php echo $index + 1; ?>/<?php echo count($questions); ?></span>
            <?php echo e($row['question_text']); ?>
          </legend>

          <?php foreach ($choices as $choice): ?>
            <label class="choice">
              <input type="radio" name="answer[<?php echo (int) $row['id']; ?>]"
                     value="<?php echo (int) $choice['id']; ?>" required>
              <span><?php echo e($choice['choice_text']); ?></span>
            </label>
          <?php endforeach; ?>
        </fieldset>
      <?php endforeach; ?>

      <button type="submit" class="btn btn-primary btn-lg">عرض النتيجة</button>
    </form>

  <?php endif; ?>

</main>

<?php include 'footer.php'; ?>
</body>
</html>
