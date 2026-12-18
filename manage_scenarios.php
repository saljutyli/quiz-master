<?php
require 'auth.php';
require_coach();
require 'config_db.php';

$difficulties = ['easy' => 'سهل', 'medium' => 'متوسط', 'hard' => 'صعب'];

function clean_difficulty($value, array $difficulties): string
{
    return array_key_exists($value, $difficulties) ? $value : 'easy';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ===== ADD ===== */
    if (isset($_POST['add'])) {
        $stmt = $conn->prepare('
            INSERT INTO Scenarios (title, description, difficulty, points, is_active)
            VALUES (?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            trim($_POST['title']),
            trim($_POST['description']),
            clean_difficulty($_POST['difficulty'] ?? '', $difficulties),
            max(0, (int) ($_POST['points'] ?? 0)),
            isset($_POST['is_active']) ? 1 : 0,
        ]);
    }

    /* ===== UPDATE ===== */
    if (isset($_POST['update'])) {
        $stmt = $conn->prepare('
            UPDATE Scenarios SET title = ?, description = ?, difficulty = ?, points = ?, is_active = ?
            WHERE id = ?
        ');
        $stmt->execute([
            trim($_POST['title']),
            trim($_POST['description']),
            clean_difficulty($_POST['difficulty'] ?? '', $difficulties),
            max(0, (int) ($_POST['points'] ?? 0)),
            isset($_POST['is_active']) ? 1 : 0,
            (int) $_POST['id'],
        ]);
    }

    /* ===== DELETE (with its questions, choices and attempts) ===== */
    if (isset($_POST['delete'])) {
        $id = (int) $_POST['id'];
        $conn->beginTransaction();
        $conn->prepare('
            DELETE Attempts_answers FROM Attempts_answers
            JOIN Attempts ON Attempts.id = Attempts_answers.attempt_id
            WHERE Attempts.scenario_id = ?
        ')->execute([$id]);
        $conn->prepare('DELETE FROM Attempts WHERE scenario_id = ?')->execute([$id]);
        $conn->prepare('
            DELETE Choices FROM Choices
            JOIN Questions ON Questions.id = Choices.question_id
            WHERE Questions.scenario_id = ?
        ')->execute([$id]);
        $conn->prepare('DELETE FROM Questions WHERE scenario_id = ?')->execute([$id]);
        $conn->prepare('DELETE FROM Scenarios WHERE id = ?')->execute([$id]);
        $conn->commit();
    }

    header('Location: manage_scenarios.php');
    exit();
}

$scenarios = $conn->query('SELECT * FROM Scenarios ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <title>إدارة السيناريوهات | Quiz Master</title>
  <?php include 'head.php'; ?>
</head>

<body>

<?php include 'header.php'; ?>

<main class="container page manage-page">

  <a class="back-link" href="admin.php#scenarios"><i class="fa fa-arrow-right"></i> لوحة المدرب</a>
  <h3 class="title">إدارة السيناريوهات</h3>

  <!-- ADD -->
  <form method="POST" class="manage-card">
    <h4>سيناريو جديد</h4>
    <div class="manage-row">
      <input type="text" name="title" class="form-control" placeholder="العنوان" required>
      <input type="text" name="description" class="form-control" placeholder="الوصف" required>
    </div>
    <div class="manage-row">
      <select name="difficulty" class="form-select">
        <?php foreach ($difficulties as $value => $label): ?>
          <option value="<?php echo $value; ?>"><?php echo $label; ?></option>
        <?php endforeach; ?>
      </select>
      <input type="number" name="points" class="form-control" placeholder="النقاط" min="0" value="10" required>
      <label class="check"><input type="checkbox" name="is_active" checked> ظاهر للمتدربين</label>
    </div>
    <button name="add" class="dash-btn">إضافة</button>
  </form>

  <!-- LIST -->
  <?php foreach ($scenarios as $row): ?>
    <form method="POST" class="manage-card">
      <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
      <div class="manage-row">
        <input type="text" name="title" class="form-control" value="<?php echo e($row['title']); ?>" required>
        <input type="text" name="description" class="form-control" value="<?php echo e($row['description']); ?>" required>
      </div>
      <div class="manage-row">
        <select name="difficulty" class="form-select">
          <?php foreach ($difficulties as $value => $label): ?>
            <option value="<?php echo $value; ?>" <?php echo $row['difficulty'] === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
          <?php endforeach; ?>
        </select>
        <input type="number" name="points" class="form-control" min="0" value="<?php echo (int) $row['points']; ?>" required>
        <label class="check"><input type="checkbox" name="is_active" <?php echo $row['is_active'] ? 'checked' : ''; ?>> ظاهر للمتدربين</label>
      </div>
      <div class="manage-actions">
        <button name="update" class="dash-btn">تعديل</button>
        <button name="delete" class="dash-btn danger" formnovalidate
                data-confirm="حذف السيناريو بكل أسئلته ونتائجه؟">حذف</button>
      </div>
    </form>
  <?php endforeach; ?>

</main>

<?php include 'footer.php'; ?>
</body>
</html>
