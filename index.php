<?php
require 'auth.php';

if (!is_logged_in()) {
    header('Location: login.php');
} elseif (is_coach()) {
    header('Location: admin.php');
} else {
    header('Location: home.php');
}
exit();
