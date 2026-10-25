<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';

requireLogin();

$pdo = getDbConnection();
$vehicles = [];
$totalVehicles = 0;
$avgMileage = 0;
$needAttention = 0;
$errorMessage = '';

try {
    $totalStmt = $pdo->query('SELECT COUNT(*) FROM vehicles');
    $totalVehicles = (int) $totalStmt->fetchColumn();

    $avgStmt = $pdo->query('SELECT ROUND(AVG(mileage), 0) FROM vehicles');
    $avgMileage = (int) $avgStmt->fetchColumn();

    $attentionStmt = $pdo->query("SELECT COUNT(*) FROM vehicles WHERE mileage >= 150000");
    $needAttention = (int) $attentionStmt->fetchColumn();

    $vehiclesStmt = $pdo->query(
        'SELECT v.id, v.registration_no, v.make, v.model, v.year, v.fuel_type, v.mileage, v.color,
                c.full_name AS customer_name,
                v.created_at
         FROM vehicles v
         LEFT JOIN customers c ON c.id = v.customer_id
         ORDER BY v.created_at DESC
         LIMIT 12'
    );
    $vehicles = $vehiclesStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $errorMessage = 'Unable to load vehicle records. Please try again later.';
}

ob_start();
?>
<div class="breadcrumb-wrap">
    <ul class="breadcrumb">
        <li>Fleet</li>
        <li>Vehicles</li>
    </ul>
</div>

<?php if ($errorMessage !== ''): ?>
    <div class="auth-alert"><?php echo e($errorMessage); ?></div>
<?php else: ?>
    <div class="dashboard-grid">
        <article class="stat-card">
            <div class="stat-head">
                <span>Total vehicles</span>
                <span class="icon-wrap"><i class="bi bi-car-front-fill"></i></span>
            </div>
            <div class="stat-value"><?php echo e((string) $totalVehicles); ?></div>
            <div class="stat-trend positive">+6 new this quarter</div>
        </article>

        <article class="stat-card">
            <div class="stat-head">
                <span>Average mileage</span>
                <span class="icon-wrap"><i class="bi bi-speedometer2"></i></span>
            </div>
            <div class="stat-value"><?php echo e((string) $avgMileage); ?> km</div>
            <div class="stat-trend positive">Within target range</div>
        </article>

        <article class="stat-card">
            <div class="stat-head">
                <span>Due service</span>
                <span class="icon-wrap"><i class="bi bi-wrench-adjustable"></i></span>
            </div>
            <div class="stat-value"><?php echo e((string) $needAttention); ?></div>
            <div class="stat-trend positive">Vehicles need review</div>
        </article>

        <article class="stat-card">
            <div class="stat-head">
                <span>Service jobs</span>
                <span class="icon-wrap"><i class="bi bi-tools"></i></span>
            </div>
            <div class="stat-value">24</div>
            <div class="stat-trend positive">4 urgent repairs</div>
        </article>
    </div>

    <div class="page-section" style="margin-top: 24px;">
        <section class="panel table-card" style="grid-column: 1 / -1;">
            <div class="panel-header">
                <h3>Fleet overview</h3>
                <div class="btn-row" style="margin-top: 0;">
                    <button class="btn-action" type="button">Add vehicle</button>
                    <button class="btn-action secondary" type="button">Filter</button>
                </div>
            </div>

            <div class="table-wrap">
                <table class="table-main">
                    <thead>
                        <tr>
                            <th>Registration</th>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Fuel</th>
                            <th>Mileage</th>
                            <th>Color</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($vehicles === []): ?>
                            <tr>
                                <td colspan="6" style="text-align:center; color: var(--muted);">No vehicles found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($vehicles as $vehicle): ?>
                                <tr>
                                    <td><strong><?php echo e($vehicle['registration_no'] ?? 'N/A'); ?></strong></td>
                                    <td><?php echo e($vehicle['customer_name'] ?? 'Walk-in customer'); ?></td>
                                    <td><?php echo e(($vehicle['make'] ?? 'Unknown') . ' ' . ($vehicle['model'] ?? 'Vehicle') . ' (' . ($vehicle['year'] ?? 'N/A') . ')'); ?></td>
                                    <td><?php echo e(ucfirst((string) ($vehicle['fuel_type'] ?? 'unknown'))); ?></td>
                                    <td><?php echo e((string) ($vehicle['mileage'] ?? 0) . ' km'); ?></td>
                                    <td><?php echo e($vehicle['color'] ?? 'N/A'); ?></td>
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
renderLayout('Vehicles', 'vehicles', $content);
