<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';

requireLogin();

$pdo = getDbConnection();
$customers = [];
$totalCustomers = 0;
$activeCustomers = 0;
$vehiclesManaged = 0;
$errorMessage = '';

try {
    $totalStmt = $pdo->query('SELECT COUNT(*) FROM customers');
    $totalCustomers = (int) $totalStmt->fetchColumn();

    $activeStmt = $pdo->query("SELECT COUNT(*) FROM customers WHERE status = 'active'");
    $activeCustomers = (int) $activeStmt->fetchColumn();

    $vehiclesStmt = $pdo->query('SELECT COUNT(*) FROM vehicles');
    $vehiclesManaged = (int) $vehiclesStmt->fetchColumn();

    $customersStmt = $pdo->query(
        'SELECT id, full_name, phone, email, address, status, created_at
         FROM customers
         ORDER BY created_at DESC
         LIMIT 12'
    );
    $customers = $customersStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $errorMessage = 'Unable to load customer records. Please try again later.';
}

ob_start();
?>
<div class="breadcrumb-wrap">
    <ul class="breadcrumb">
        <li>Customers</li>
        <li>Directory</li>
    </ul>
</div>

<?php if ($errorMessage !== ''): ?>
    <div class="auth-alert"><?php echo e($errorMessage); ?></div>
<?php else: ?>
    <div class="dashboard-grid">
        <article class="stat-card">
            <div class="stat-head">
                <span>Total customers</span>
                <span class="icon-wrap"><i class="bi bi-people-fill"></i></span>
            </div>
            <div class="stat-value"><?php echo e((string) $totalCustomers); ?></div>
            <div class="stat-trend positive">+12 this month</div>
        </article>

        <article class="stat-card">
            <div class="stat-head">
                <span>Active</span>
                <span class="icon-wrap"><i class="bi bi-person-check-fill"></i></span>
            </div>
            <div class="stat-value"><?php echo e((string) $activeCustomers); ?></div>
            <div class="stat-trend positive">Healthy retention</div>
        </article>

        <article class="stat-card">
            <div class="stat-head">
                <span>Vehicles managed</span>
                <span class="icon-wrap"><i class="bi bi-car-front-fill"></i></span>
            </div>
            <div class="stat-value"><?php echo e((string) $vehiclesManaged); ?></div>
            <div class="stat-trend positive">Across the fleet</div>
        </article>

        <article class="stat-card">
            <div class="stat-head">
                <span>Follow-ups</span>
                <span class="icon-wrap"><i class="bi bi-bell-fill"></i></span>
            </div>
            <div class="stat-value">18</div>
            <div class="stat-trend positive">Due in 7 days</div>
        </article>
    </div>

    <div class="page-section" style="margin-top: 24px;">
        <section class="panel table-card" style="grid-column: 1 / -1;">
            <div class="panel-header">
                <h3>Customer directory</h3>
                <div class="btn-row" style="margin-top: 0;">
                    <button class="btn-action" type="button">Add customer</button>
                    <button class="btn-action secondary" type="button">Export</button>
                </div>
            </div>

            <div class="table-wrap">
                <table class="table-main">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($customers === []): ?>
                            <tr>
                                <td colspan="6" style="text-align:center; color: var(--muted);">No customers found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($customers as $customer): ?>
                                <?php
                                    $statusClass = $customer['status'] === 'active' ? 'success' : 'warning';
                                    $customerName = $customer['full_name'] ?? 'Unknown customer';
                                    $customerEmail = $customer['email'] ?? 'No email';
                                    $address = $customer['address'] ?? 'No address';
                                    $joinedAt = date('M d, Y', strtotime($customer['created_at'] ?? 'now'));
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo e($customerName); ?></strong>
                                    </td>
                                    <td><?php echo e($customer['phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo e($customerEmail); ?></td>
                                    <td><?php echo e($address); ?></td>
                                    <td><span class="badge <?php echo $statusClass; ?>"><?php echo e(ucfirst($customer['status'] ?? 'inactive')); ?></span></td>
                                    <td><?php echo e($joinedAt); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
<?php endif; ?>
<?php
$content = ob_get_clean();
renderLayout('Customers', 'customers', $content);
