<?php
require_once __DIR__ . '/../includes/db.php';

try {
    $pdo = getDbConnection();
    $database = $pdo->query('SELECT DATABASE() AS current_db')->fetchColumn();
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

    echo "DB_OK\n";
    echo "Connected database: {$database}\n";
    echo "Table count: " . count($tables) . "\n";

    foreach ($tables as $table) {
        echo "- {$table}\n";
    }
} catch (PDOException $e) {
    echo "DB_ERROR\n";
    echo $e->getMessage() . "\n";
    exit(1);
}
