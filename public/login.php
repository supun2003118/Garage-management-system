<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare(
            'SELECT u.*, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.username = :username AND u.status = :status
             LIMIT 1'
        );
        $stmt->execute([
            ':username' => $username,
            ':status' => 'active',
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            loginUser($user);
            redirect('dashboard.php');
        } else {
            $error = 'Invalid username or password.';
        }
    }
}

ob_start();
?>
<div class="auth-shell">
    <section class="auth-brand">
        <div class="auth-brand-inner">
            <div class="brand-badge"><i class="bi bi-tools"></i></div>
            <h1>AutoCare Pro</h1>
            <p>Professional vehicle service center management for appointments, jobs, inspections, inventory, billing and reporting.</p>

            <div class="feature-list">
                <div class="feature-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Garage operations tracking</span>
                </div>
                <div class="feature-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Mechanic and service workflow</span>
                </div>
                <div class="feature-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Inventory and payment control</span>
                </div>
            </div>
        </div>
    </section>

    <section class="auth-form-panel">
        <div class="auth-card">
            <span class="eyebrow">Secure access</span>
            <h2>Welcome back</h2>
            <div class="subtitle">Sign in to continue to your AutoCare Pro dashboard.</div>

            <?php if ($error !== ''): ?>
                <div class="auth-alert"><?php echo e($error); ?></div>
            <?php endif; ?>

            <form method="post" action="login.php" novalidate>
                <div class="form-floating">
                    <input type="text" id="username" name="username" placeholder="Username" required>
                    <label for="username">Username</label>
                </div>

                <div class="form-floating">
                    <input type="password" id="password" name="password" placeholder="Password" required>
                    <label for="password">Password</label>
                </div>

                <button type="submit" class="btn-primary-custom">Login</button>
            </form>

            <div class="auth-meta">
                Default admin account: <strong>admin</strong> / <strong>Admin@123</strong>
            </div>
        </div>
    </section>
</div>
<?php
$content = ob_get_clean();
renderLayout('Login', 'login', $content, true);
