<?php

require_once __DIR__ . '/../includes/db.php';

$pdo = getDbConnection();

$defaultRoles = [
    ['name' => 'admin', 'description' => 'System administrator'],
    ['name' => 'receptionist', 'description' => 'Customer and appointment management'],
    ['name' => 'mechanic', 'description' => 'Inspection and repair work'],
    ['name' => 'cashier', 'description' => 'Billing and payments'],
];

foreach ($defaultRoles as $role) {
    $stmt = $pdo->prepare('SELECT id FROM roles WHERE name = :name LIMIT 1');
    $stmt->execute([':name' => $role['name']]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$existing) {
        $insert = $pdo->prepare('INSERT INTO roles (name, description) VALUES (:name, :description)');
        $insert->execute([
            ':name' => $role['name'],
            ':description' => $role['description'],
        ]);
    }
}

$adminRole = $pdo->query("SELECT id FROM roles WHERE name = 'admin' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if (!$adminRole) {
    echo "Admin role could not be found after seeding.\n";
    exit(1);
}

$adminCheck = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1');
$adminCheck->execute([
    ':username' => 'admin',
    ':email' => 'admin@autocarepro.local',
]);

if ($adminCheck->fetch()) {
    echo "Default admin account already exists.\n";
    exit(0);
}

$passwordHash = password_hash('Admin@123', PASSWORD_DEFAULT);

$insertUser = $pdo->prepare(
    'INSERT INTO users (role_id, full_name, username, email, phone, password_hash, status) VALUES (:role_id, :full_name, :username, :email, :phone, :password_hash, :status)'
);

$insertUser->execute([
    ':role_id' => (int) $adminRole['id'],
    ':full_name' => 'System Admin',
    ':username' => 'admin',
    ':email' => 'admin@autocarepro.local',
    ':phone' => '0771000001',
    ':password_hash' => $passwordHash,
    ':status' => 'active',
]);

echo "Default admin account created successfully.\n";
echo "Username: admin\n";
echo "Password: Admin@123\n";
