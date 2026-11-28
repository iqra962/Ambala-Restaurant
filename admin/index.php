<?php
/**
 * ---------------------------------------------------------------------
 * ADMIN DASHBOARD (admin/index.php)
 * Key stats + lightweight CSS-only charts (no external chart library,
 * per project constraint of "no libraries except Font Awesome/Fonts").
 * ---------------------------------------------------------------------
 */
require_once __DIR__ . '/../config/app.php';
requireAdminLogin();

$pdo = getDbConnection();

// ---- Handle order status update from the Recent Orders table ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order_status']) && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $orderId = (int) ($_POST['order_id'] ?? 0);
    $newStatus = $_POST['order_status'] ?? '';
    $validStatuses = ['placed', 'confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled'];

    if ($orderId > 0 && in_array($newStatus, $validStatuses, true)) {
        $pdo->prepare('UPDATE orders SET order_status = :status WHERE id = :id')
            ->execute(['status' => $newStatus, 'id' => $orderId]);

        // Log the change in delivery_tracking so tracking/index.php stays in sync
        $pdo->prepare(
            'INSERT INTO delivery_tracking (order_id, status, note, updated_by) VALUES (:oid, :status, :note, :admin)'
        )->execute([
            'oid'    => $orderId,
            'status' => $newStatus,
            'note'   => 'Updated from dashboard.',
            'admin'  => currentAdminId(),
        ]);
    }
    redirect('/admin/index.php');
}

$totalOrders       = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$totalRevenue      = (float) $pdo->query('SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status = "paid"')->fetchColumn();
$totalReservations = (int) $pdo->query('SELECT COUNT(*) FROM reservations')->fetchColumn();
$totalCustomers    = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

// Last 7 days revenue for the bar chart
$stmt = $pdo->query(
    "SELECT DATE(created_at) AS d, SUM(total) AS total FROM orders
     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
     GROUP BY DATE(created_at) ORDER BY d ASC"
);
$dailyRevenueRaw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
$last7Days = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $last7Days[$date] = (float) ($dailyRevenueRaw[$date] ?? 0);
}

$maxRevenue = max(1, max($last7Days));

// Order status breakdown for the donut
$statusCounts = $pdo->query('SELECT order_status, COUNT(*) AS c FROM orders GROUP BY order_status')->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
$statusColors = [
    'placed'           => '#D4AF37',
    'confirmed'        => '#1a5a8a',
    'preparing'        => '#a5540b',
    'out_for_delivery' => '#5a2a9c',
    'delivered'        => '#1d7a45',
    'cancelled'        => '#b3273f'
];

$recentOrders = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT 6')->fetchAll() ?: [];

$pageTitle = 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Ambala Restaurant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="/assets/icons/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="admin-body">
<?php require __DIR__ . '/includes/sidebar.php'; ?>

<main class="admin-main">
    <?php require __DIR__ . '/includes/admin-header.php'; ?>

    <div class="admin-content">
        <!-- Stat Cards -->
        <div class="grid grid-4 gap-md" style="margin-bottom: var(--space-lg);">
            <div class="stat-card">
                <div class="stat-card__icon"><i class="fa-solid fa-sack-dollar"></i></div>
                <div>
                    <div class="stat-card__value"><?= formatPrice($totalRevenue) ?></div>
                    <div class="stat-card__label">Total Revenue</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon"><i class="fa-solid fa-bag-shopping"></i></div>
                <div>
                    <div class="stat-card__value"><?= $totalOrders ?></div>
                    <div class="stat-card__label">Total Orders</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon"><i class="fa-solid fa-calendar-check"></i></div>
                <div>
                    <div class="stat-card__value"><?= $totalReservations ?></div>
                    <div class="stat-card__label">Reservations</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon"><i class="fa-solid fa-users"></i></div>
                <div>
                    <div class="stat-card__value"><?= $totalCustomers ?></div>
                    <div class="stat-card__label">Customers</div>
                </div>
            </div>
        </div>

        <div class="grid grid-2 gap-lg" style="margin-bottom: var(--space-lg); align-items:stretch;">
            <!-- Revenue Bar Chart (pure CSS) -->
            <div class="chart-card">
                <h4 style="margin-bottom: var(--space-md);">Revenue — Last 7 Days</h4>
                <div class="css-bar-chart">
                    <?php foreach ($last7Days as $date => $amount): 
                        $heightPct = round(($amount / $maxRevenue) * 100); 
                    ?>
                    <div class="css-bar-chart__col">
                        <div class="css-bar-chart__bar" style="height: <?= $heightPct ?>%;" title="<?= formatPrice($amount) ?>"></div>
                        <span class="css-bar-chart__label"><?= date('D', strtotime($date)) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Order Status Donut (pure CSS conic-gradient) -->
            <div class="chart-card">
                <h4 style="margin-bottom: var(--space-md);">Orders by Status</h4>
                <?php
                $total = array_sum($statusCounts);
                $gradientParts = [];
                
                if ($total > 0) {
                    $cumulative = 0;
                    foreach ($statusCounts as $status => $count) {
                        $start = round(($cumulative / $total) * 360);
                        $cumulative += $count;
                        $end = round(($cumulative / $total) * 360);
                        $color = $statusColors[$status] ?? '#999';
                        $gradientParts[] = "$color {$start}deg {$end}deg";
                    }
                    $gradientCss = implode(', ', $gradientParts);
                } else {
                    $gradientCss = '#eee 0deg 360deg';
                }
                ?>
                <div class="flex gap-md" style="align-items:center;">
                    <div class="css-donut" style="background: conic-gradient(<?= $gradientCss ?>);"></div>
                    <ul style="font-size: var(--fs-sm);">
                        <?php if (empty($statusCounts)): ?>
                            <li><em>No orders recorded yet.</em></li>
                        <?php else: ?>
                            <?php foreach ($statusCounts as $status => $count): ?>
                            <li style="margin-bottom:0.4rem;">
                                <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:<?= $statusColors[$status] ?? '#999' ?>;margin-right:6px;"></span>
                                <?= e(ucfirst(str_replace('_',' ',$status))) ?> (<?= $count ?>)
                            </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="admin-panel">
            <h4 style="margin-bottom: var(--space-md);">Recent Orders</h4>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($recentOrders)): ?>
                        <tr><td colspan="6" style="text-align:center;">No recent orders found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $o): ?>
                            <tr>
                                <td><a href="/admin/orders/view.php?id=<?= (int) $o['id'] ?>"><?= e($o['order_number']) ?></a></td>
                                <td><?= e($o['full_name']) ?></td>
                                <td><?= formatPrice($o['total']) ?></td>
                                <td><?= e(ucfirst($o['payment_method'])) ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <?php csrfField(); ?>
                                        <input type="hidden" name="order_id" value="<?= (int) $o['id'] ?>">
                                        <select name="order_status" class="form-control status-select status-select--<?= e($o['order_status']) ?>" onchange="this.form.submit()">
                                            <?php foreach (['placed','confirmed','preparing','out_for_delivery','delivered','cancelled'] as $s): ?>
                                                <option value="<?= $s ?>" <?= $o['order_status'] === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="hidden" name="update_order_status" value="1">
                                    </form>
                                </td>
                                <td><?= date('M j, g:i A', strtotime($o['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script src="/assets/js/admin.js"></script>
</body>
</html>
