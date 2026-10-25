<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
requireLogin();

$user = currentUser();

$stats = [
    ['label' => 'Revenue', 'value' => '$45.8K', 'delta' => '+12.4%', 'icon' => 'bi-currency-dollar', 'trend' => 'positive'],
    ['label' => 'Appointments', 'value' => '128', 'delta' => '+8.1%', 'icon' => 'bi-calendar-event', 'trend' => 'positive'],
    ['label' => 'Active Jobs', 'value' => '24', 'delta' => '+3', 'icon' => 'bi-wrench-adjustable', 'trend' => 'positive'],
    ['label' => 'Parts Stock', 'value' => '92%', 'delta' => '-1.8%', 'icon' => 'bi-box-seam', 'trend' => 'negative'],
];

$appointments = [
    ['customer' => 'Alex Johnson', 'vehicle' => 'BMW X5', 'service' => 'Brake Inspection', 'slot' => '09:30 AM', 'status' => 'Confirmed'],
    ['customer' => 'Priya Shah', 'vehicle' => 'Toyota Corolla', 'service' => 'Oil Change', 'slot' => '11:15 AM', 'status' => 'In Progress'],
    ['customer' => 'Daniel Lewis', 'vehicle' => 'Ford Ranger', 'service' => 'Diagnostics', 'slot' => '02:00 PM', 'status' => 'Pending'],
];

$serviceMix = [
    ['label' => 'Maintenance', 'value' => '38%', 'color' => 'var(--blue-600)'],
    ['label' => 'Diagnostics', 'value' => '27%', 'color' => 'var(--navy-700)'],
    ['label' => 'Repairs', 'value' => '22%', 'color' => 'var(--success)'],
    ['label' => 'Detailing', 'value' => '13%', 'color' => 'var(--warning)'],
];

$inventory = [
    ['item' => 'Engine Oil 5W-30', 'stock' => '42 units', 'status' => 'In stock'],
    ['item' => 'Brake Pads', 'stock' => '18 units', 'status' => 'Low'],
    ['item' => 'Headlight Assemblies', 'stock' => '9 units', 'status' => 'Critical'],
];

ob_start();
?>
<div class="breadcrumb-wrap">
    <ul class="breadcrumb">
        <li>Overview</li>
        <li>Operations</li>
    </ul>
</div>

<div class="dashboard-grid">
    <?php foreach ($stats as $stat): ?>
        <article class="stat-card">
            <div class="stat-head">
                <span><?php echo e($stat['label']); ?></span>
                <span class="icon-wrap"><i class="bi <?php echo e($stat['icon']); ?>"></i></span>
            </div>
            <div class="stat-value"><?php echo e($stat['value']); ?></div>
            <div class="stat-trend <?php echo $stat['trend'] === 'positive' ? 'positive' : ''; ?>"><?php echo e($stat['delta']); ?> versus last month</div>
        </article>
    <?php endforeach; ?>
</div>

<div class="page-section" style="margin-top: 24px;">
    <section class="panel" style="grid-column: 1 / -1;">
        <div class="panel-header">
            <h3>Service performance</h3>
            <span class="badge primary">Live</span>
        </div>

        <div class="chart-box">
            <div style="display:grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 18px; align-items:end; height: 220px;">
                <?php $bars = [48, 62, 58, 76, 82, 96]; foreach ($bars as $bar): ?>
                    <div style="display:flex; flex-direction:column; align-items:center; justify-content:flex-end; gap:10px; height:100%;">
                        <div style="width:100%; max-width:52px; height: <?php echo (int) $bar; ?>%; background: linear-gradient(180deg, #93c5fd 0%, #2563eb 100%); border-radius: 12px 12px 0 0;"></div>
                        <small style="color: var(--muted);">W<?php echo (string) ($bar % 7 + 1); ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="panel table-card">
        <div class="panel-header">
            <h3>Upcoming appointments</h3>
            <span class="badge primary">Today</span>
        </div>

        <div class="table-wrap">
            <table class="table-main">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Service</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td><?php echo e($appointment['customer']); ?></td>
                            <td><?php echo e($appointment['vehicle']); ?></td>
                            <td><?php echo e($appointment['service']); ?></td>
                            <td><?php echo e($appointment['slot']); ?></td>
                            <td>
                                <?php
                                    $badgeClass = 'primary';
                                    if ($appointment['status'] === 'Confirmed') $badgeClass = 'success';
                                    if ($appointment['status'] === 'In Progress') $badgeClass = 'warning';
                                    if ($appointment['status'] === 'Pending') $badgeClass = 'danger';
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>"><?php echo e($appointment['status']); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel table-card">
        <div class="panel-header">
            <h3>Service mix</h3>
            <span class="badge success">This month</span>
        </div>

        <div style="display:grid; gap: 14px; margin-top: 8px;">
            <?php foreach ($serviceMix as $service): ?>
                <div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:8px; color:var(--muted); font-size:0.9rem;">
                        <span><?php echo e($service['label']); ?></span>
                        <strong style="color:var(--text);"><?php echo e($service['value']); ?></strong>
                    </div>
                    <div style="height:10px; width:100%; background:#eef2ff; border-radius:999px; overflow:hidden;">
                        <div style="width:<?php echo e($service['value']); ?>; height:100%; background:<?php echo e($service['color']); ?>; border-radius:999px;"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="panel table-card" style="grid-column: 1 / -1;">
        <div class="panel-header">
            <h3>Inventory snapshot</h3>
            <span class="badge warning">Needs check</span>
        </div>

        <div class="table-wrap">
            <table class="table-main">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inventory as $item): ?>
                        <tr>
                            <td><?php echo e($item['item']); ?></td>
                            <td><?php echo e($item['stock']); ?></td>
                            <td>
                                <?php
                                    $statusClass = 'primary';
                                    if ($item['status'] === 'In stock') $statusClass = 'success';
                                    if ($item['status'] === 'Low') $statusClass = 'warning';
                                    if ($item['status'] === 'Critical') $statusClass = 'danger';
                                ?>
                                <span class="badge <?php echo $statusClass; ?>"><?php echo e($item['status']); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php
$content = ob_get_clean();
renderLayout('Dashboard', 'dashboard', $content);
