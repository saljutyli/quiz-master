<?php
// Top bar. Include it right after <body>; auth.php must already be loaded.
$current_page = basename($_SERVER['PHP_SELF']);

function nav_link(string $href, string $label, string $current_page): string
{
    $active = $href === $current_page ? ' class="active"' : '';
    return '<li><a href="' . $href . '"' . $active . '>' . $label . '</a></li>';
}
?>
<header class="main-header">

  <div class="left-info">
    <h1 class="logo">Quiz Master</h1>

    <?php if (is_logged_in()): ?>
      <p class="user-name">
        <img class="logo-header" src="img/img-usser.png" width="35" height="35" alt="">
        <?php echo e($_SESSION['name'] ?? ''); ?>
      </p>
    <?php endif; ?>
  </div>

  <?php if (is_logged_in()): ?>
    <nav class="right-nav">
      <ul class="nav">
        <?php
        echo nav_link('home.php', 'الصفحة الرئيسية', $current_page);
        echo nav_link('scenarios.php', 'السيناريوهات', $current_page);
        echo nav_link('result.php', 'النتائج', $current_page);
        if (is_coach()) {
            echo nav_link('admin.php', 'لوحة المدرب', $current_page);
        }
        echo nav_link('logout.php', 'تسجيل الخروج', $current_page);
        ?>
      </ul>
    </nav>
  <?php endif; ?>

</header>
