<?php
require_once __DIR__ . '/../includes/db.php';

try {
    $pdo = getDbConnection();
    $hash = password_hash('Admin@123', PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE username = :username');
    $stmt->execute([
        ':hash' => $hash,
        ':username' => 'admin',
    ]);

    echo "Admin password updated successfully.\n";
    echo "Username: admin\n";
    echo "Password: Admin@123\n";
} catch (PDOException $e) {
    echo "DB_ERROR\n";
    echo $e->getMessage() . "\n";
    exit(1);
}
