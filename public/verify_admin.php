<?php
require_once __DIR__ . '/../includes/db.php';

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT id, username, full_name, password_hash, status FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => 'admin']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "ADMIN_NOT_FOUND\n";
        exit(1);
    }

    echo "username: " . $user['username'] . "\n";
    echo "full_name: " . $user['full_name'] . "\n";
    echo "status: " . $user['status'] . "\n";
    echo "password_verified: " . (password_verify('Admin@123', $user['password_hash']) ? 'true' : 'false') . "\n";
} catch (PDOException $e) {
    echo "DB_ERROR\n";
    echo $e->getMessage() . "\n";
    exit(1);
}
