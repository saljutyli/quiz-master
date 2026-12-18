<?php
require 'auth.php';
require_coach();
require 'config_db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ===== ADD (a question with its four choices) ===== */
    if (isset($_POST['add'])) {
        $choices = array_map('trim', (array) ($_POST['choices'] ?? []));
        $correct = (int) ($_POST['correct'] ?? -1);

        if (count(array_filter($choices, 'strlen')) < 2 || !isset($choices[$correct]) || $choices[$correct] === '') {
            $error = 'أضف خيارين على الأقل وحدّد الإجابة الصحيحة.';
        } else {
            $conn->beginTransaction();
            $stmt = $conn->prepare('INSERT INTO Questions (scenario_id, question_text) VALUES (?, ?)');
            $stmt->execute([(int) $_POST['scenario_id'], trim($_POST['question_text'])]);
            $question_id = (int) $conn->lastInsertId();

            $add = $conn->prepare('INSERT INTO Choices (question_id, choice_text, is_correct) VALUES (?, ?, ?)');
            foreach ($choices as $i => $text) {
                if ($text !== '') {
                    $add->execute([$question_id, $text, $i === $correct ? 1 : 0]);
                }
            }
            $conn->commit();
        }
    }

    /* ===== UPDATE ===== */
    if (isset($_POST['update'])) {
        $stmt = $conn->prepare('UPDATE Questions SET question_text = ? WHERE id = ?');
        $stmt->execute([trim($_POST['question_text']), (int) $_POST['id']]);
    }

    /* ===== DELETE (with its choices and saved answers) ===== */
    if (isset($_POST['delete'])) {
        $id = (int) $_POST['id'];
        $conn->beginTransaction();
        $conn->prepare('DELETE FROM Attempts_answers WHERE question_id = ?')->execute([$id]);
        $conn->prepare('DELETE FROM Choices WHERE question_id = ?')->execute([$id]);
        $conn->prepare('DELETE FROM Questions WHERE id = ?')->execute([$id]);
        $conn->commit();
    }

    if ($error === '') {
        header('Location: manage_questions.php');
        exit();
    }
}

$questions = $conn->query('
    SELECT Questions.*, Scenarios.title AS scenario_title,
           (SELECT COUNT(*) FROM Choices WHERE Choices.question_id = Questions.id) AS choice_count
    FROM Questions
    JOIN Scenarios ON Questions.scenario_id = Scenarios.id
    ORDER BY Scenarios.id, Questions.id
')->fetchAll();

$scenarios = $conn->query('SELECT * FROM Scenarios ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <title>إدارة الأسئلة | Quiz Master</title>
  <?php include 'head.php'; ?>
</head>

<body>

<?php include 'header.php'; ?>

<main class="container page manage-page">

  <a class="back-link" href="admin.php#questions"><i class="fa fa-arrow-right"></i> لوحة المدرب</a>
  <h3 class="title">إدارة الأسئلة</h3>

  <?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
  <?php endif; ?>

  <!-- ADD -->
  <form method="POST" class="manage-card">
    <h4>سؤال جديد</h4>
    <div class="manage-row">
      <select name="scenario_id" class="form-select" required>
        <?php foreach ($scenarios as $s): ?>
          <option value="<?php echo (int) $s['id']; ?>"><?php echo e($s['title']); ?></option>
        <?php endforeach; ?>
      </select>
      <input type="text" name="question_text" class="form-control" placeholder="السؤال" required>
    </div>

    <p class="manage-hint">اكتب الخيارات وحدّد الإجابة الصحيحة:</p>
    <?php for ($i = 0; $i < 4; $i++): ?>
      <div class="choice-input">
        <input type="radio" name="correct" value="<?php echo $i; ?>" <?php echo $i === 0 ? 'required' : ''; ?>>
        <input type="text" name="choices[]" class="form-control" placeholder="الخيار <?php echo $i + 1; ?>">
      </div>
    <?php endfor; ?>

    <button name="add" class="dash-btn">إضافة</button>
  </form>

  <!-- LIST -->
  <?php foreach ($questions as $row): ?>
    <form method="POST" class="manage-card">
      <h4><?php echo e($row['scenario_title']); ?> <small>(<?php echo (int) $row['choice_count']; ?> خيارات)</small></h4>
      <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
      <input type="text" name="question_text" class="form-control" value="<?php echo e($row['question_text']); ?>" required>
      <div class="manage-actions">
        <button name="update" class="dash-btn">تعديل</button>
        <button name="delete" class="dash-btn danger" formnovalidate
                data-confirm="حذف السؤال وخياراته؟">حذف</button>
      </div>
    </form>
  <?php endforeach; ?>

</main>

<?php include 'footer.php'; ?>
</body>
</html>
