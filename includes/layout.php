<?php

function renderLayout(string $title, string $pageName, string $content, bool $isAuthPage = false): void
{
    $navItems = [
        ['label' => 'Dashboard', 'icon' => 'bi-grid-1x2-fill', 'href' => 'dashboard.php'],
        ['label' => 'Customers', 'icon' => 'bi-people-fill', 'href' => 'customers.php'],
        ['label' => 'Vehicles', 'icon' => 'bi-car-front-fill', 'href' => 'vehicles.php'],
        ['label' => 'Appointments', 'icon' => 'bi-calendar-event-fill', 'href' => '#'],
        ['label' => 'Service Jobs', 'icon' => 'bi-tools', 'href' => '#'],
        ['label' => 'Inspections', 'icon' => 'bi-search-heart-fill', 'href' => '#'],
        ['label' => 'Spare Parts & Inventory', 'icon' => 'bi-box-seam-fill', 'href' => '#'],
        ['label' => 'Invoices & Payments', 'icon' => 'bi-receipt-cutoff', 'href' => '#'],
        ['label' => 'Reports', 'icon' => 'bi-bar-chart-fill', 'href' => '#'],
        ['label' => 'Staff & Users', 'icon' => 'bi-person-badge-fill', 'href' => '#'],
        ['label' => 'Settings', 'icon' => 'bi-gear-fill', 'href' => '#'],
        ['label' => 'Logout', 'icon' => 'bi-box-arrow-right', 'href' => 'logout.php'],
    ];

    $active = $pageName;
    $userFullName = $_SESSION['full_name'] ?? 'Admin';
    $userRole = $_SESSION['role_name'] ?? 'Admin';
    $initials = strtoupper(substr($userFullName, 0, 1));
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="<?php echo $isAuthPage ? 'auth-page' : 'app-body'; ?>">
<?php if ($isAuthPage): ?>
    <?php echo $content; ?>
<?php else: ?>
    <div class="app-shell">
        <aside class="app-sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo"><i class="bi bi-tools"></i></div>
                <div class="sidebar-title">AutoCare Pro</div>
            </div>

            <nav class="sidebar-nav" aria-label="Main navigation">
                <?php foreach ($navItems as $item): ?>
                    <?php $isActive = ($active === strtolower(str_replace(' ', '', $item['label'])) || ($active === 'dashboard' && $item['label'] === 'Dashboard')); ?>
                    <a class="nav-item <?php echo $isActive ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>">
                        <i class="<?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>
                        <span><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="sidebar-footer">
                <div class="user-pill">
                    <div class="avatar"><?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></div>
                    <div>
                        <div><strong><?php echo htmlspecialchars($userFullName, ENT_QUOTES, 'UTF-8'); ?></strong></div>
                        <small><?php echo htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8'); ?></small>
                    </div>
                </div>
            </div>
        </aside>

        <div class="content-area">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="icon-button" type="button" data-sidebar-toggle aria-label="Toggle sidebar">
                        <i class="bi bi-list"></i>
                    </button>
                    <h1 class="page-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>
                </div>

                <div class="topbar-right">
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" placeholder="Search..." aria-label="Search" />
                    </div>

                    <div class="notification-badge">
                        <button class="icon-button" type="button" aria-label="Notifications">
                            <i class="bi bi-bell"></i>
                        </button>
                        <span class="count">3</span>
                    </div>

                    <div class="user-pill">
                        <div class="avatar"><?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></div>
                        <div>
                            <div><strong><?php echo htmlspecialchars($userFullName, ENT_QUOTES, 'UTF-8'); ?></strong></div>
                            <small><?php echo htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8'); ?></small>
                        </div>
                    </div>
                </div>
            </header>

            <main class="main-content">
                <?php echo $content; ?>
            </main>
        </div>
    </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/app.js"></script>
</body>
</html>
<?php }
