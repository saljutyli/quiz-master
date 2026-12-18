<?php
require 'auth.php';

if (is_logged_in()) {
    header('Location: home.php');
    exit();
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'config_db.php';

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    $valid = false;
    if ($user && $password !== '') {
        $stored = $user['password_hash'];
        if (password_verify($password, $stored)) {
            $valid = true;
        } elseif (hash_equals($stored, $password)) {
            // Older accounts were saved with a plain-text password.
            // Accept it once, then replace it with a proper hash.
            $valid = true;
            $update = $conn->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $update->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        }
    }

    if ($valid) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        header('Location: home.php');
        exit();
    }

    $error = 'الإيميل أو كلمة المرور غير صحيحة';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <title>تسجيل الدخول | Quiz Master</title>
  <?php include 'head.php'; ?>
</head>

<body>

<?php include 'header.php'; ?>

<section id="login">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 col-xl-9">
        <div class="card shadow login-box">

          <div class="login-img">
            <img src="img/img_Login.jpg" alt="">
          </div>

          <div class="login-form">
            <h3 class="text-center mb-4">تسجيل الدخول</h3>

            <?php if ($error !== ''): ?>
              <div class="alert alert-danger"><?php echo e($error); ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
              <div class="mb-3 user">
                <label class="form-label" for="email">البريد الإلكتروني</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="ادخل بريدك"
                       value="<?php echo e($email); ?>" autocomplete="username" required>
                <i class="fa-solid fa-user"></i>
              </div>

              <div class="mb-3 pass">
                <label class="form-label" for="password">كلمة المرور</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="كلمة المرور"
                       autocomplete="current-password" required>
                <i class="fa-solid fa-eye eye open" title="إظهار كلمة المرور"></i>
                <i class="fa-solid fa-eye-slash eye close" title="إخفاء كلمة المرور"></i>
              </div>

              <button type="submit" class="btn btn-primary w-100">دخول</button>
            </form>

            <p class="login-note">الحسابات يجهزها المدرب. لإنشاء حساب أو استعادة كلمة المرور تواصل مع مدربك.</p>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>
