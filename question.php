<?php
// Old page, replaced by questions.php. Kept so old links still work.
$id = (int) ($_GET['id'] ?? 0);
header('Location: ' . ($id > 0 ? 'questions.php?id=' . $id : 'scenarios.php'));
exit();
