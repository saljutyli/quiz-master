<?php
// Database connection.
// The defaults below match a fresh XAMPP install. To use other settings
// (another port, or your hosting database), copy config.example.php to
// config.local.php and edit it. config.local.php is ignored by Git, so
// your passwords never end up on GitHub.

$db = [
    'host' => 'localhost',
    'port' => 3306,
    'name' => 'quiz_master',
    'user' => 'root',
    'pass' => '',
];

if (file_exists(__DIR__ . '/config.local.php')) {
    $db = array_merge($db, require __DIR__ . '/config.local.php');
}

try {
    $conn = new PDO(
        "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4",
        $db['user'],
        $db['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    error_log('Quiz Master DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('تعذّر الاتصال بقاعدة البيانات. راجع إعدادات الاتصال في config.local.php.');
}
