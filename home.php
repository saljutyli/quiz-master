<?php
require 'auth.php';
require_login();

$user_name = $_SESSION['name'] ?? 'مستخدم';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <title>الرئيسية | Quiz Master</title>
  <?php include 'head.php'; ?>
</head>

<body class="home-body">

<?php include 'header.php'; ?>

<div class="home-container">
  <div class="home-top">

    <div class="home-welcome">
      <h1>
        مرحباً بك،
        <span><?php echo e($user_name); ?></span> 👋
      </h1>

      <p>
        هنا تبدأ رحلتك نحو التعلم والتطور بأسلوب بسيط واحترافي،<br>
        نوفر لك بيئة متكاملة تساعدك على اكتساب المهارات، متابعة تقدمك،
        والوصول إلى أهدافك بثقة.
      </p>
    </div>

    <img class="home-avatar" src="img/img-Home.jpg" alt="">
  </div>

  <div class="home-grid">

    <?php if (is_coach()): ?>
      <div class="home-card">
        <img class="home-card-img" src="img/img-Dashboard-btn.jpg" alt="">
        <div class="home-card-content">
          <h2>لوحة المدرب</h2>
          <p>إدارة المحتوى + السيناريوهات + التقارير</p>
          <a class="home-btn" href="admin.php">الدخول إلى لوحة المدرب</a>
        </div>
      </div>
    <?php endif; ?>

    <div class="home-card">
      <img class="home-card-img" src="img/img-Start-btn.jpg" alt="">
      <div class="home-card-content">
        <h2>السيناريوهات</h2>
        <p>عرض السيناريوهات المتاحة</p>
        <a class="home-btn" href="scenarios.php">استعراض السيناريوهات</a>
      </div>
    </div>

    <div class="home-card">
      <img class="home-card-img" src="img/img-Result-btn.jpg" alt="">
      <div class="home-card-content">
        <h2>النتائج</h2>
        <p><?php echo is_coach() ? 'متابعة أداء المتدربين والاختبارات' : 'متابعة نتائج اختباراتك'; ?></p>
        <a class="home-btn" href="result.php">عرض النتائج</a>
      </div>
    </div>

  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
