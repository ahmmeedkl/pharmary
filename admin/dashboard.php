<?php
require_once '../php/auth.php';
require_once '../php/db.php';

if (!isAdmin()) {
    header("Location: ../index.php");
    exit();
}

// Stats
$orderCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$medCount = $pdo->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(total_price) FROM orders WHERE status = 'completed'")->fetchColumn() ?: 0;

// Recent Orders
$recentOrders = $pdo->query("SELECT orders.*, users.full_name FROM orders JOIN users ON orders.user_id = users.id ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | PharmaCare</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-layout">
    
    <aside class="sidebar">
        <div class="sidebar-logo">
            <i class="fas fa-hand-holding-medical"></i> PharmaCare
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a></li>
            <li><a href="medicines.php"><i class="fas fa-pills"></i> Medicines</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Orders</a></li>
            <li><a href="categories.php"><i class="fas fa-list"></i> Categories</a></li>
            <li><a href="../index.php"><i class="fas fa-external-link-alt"></i> View Site</a></li>
            <li style="margin-top: auto;"><a href="../php/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="admin-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Dashboard Overview</h1>
            <div style="color: var(--text-muted);">Welcome, Admin!</div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 3rem;">
            <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow);">
                <div style="color: var(--primary-color); font-size: 2rem; margin-bottom: 0.5rem;"><i class="fas fa-shopping-cart"></i></div>
                <div style="color: var(--text-muted); font-size: 0.9rem;">Total Orders</div>
                <div style="font-size: 1.8rem; font-weight: 700;"><?php echo $orderCount; ?></div>
            </div>
            <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow);">
                <div style="color: var(--secondary-color); font-size: 2rem; margin-bottom: 0.5rem;"><i class="fas fa-pills"></i></div>
                <div style="color: var(--text-muted); font-size: 0.9rem;">Medicines</div>
                <div style="font-size: 1.8rem; font-weight: 700;"><?php echo $medCount; ?></div>
            </div>
            <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow);">
                <div style="color: var(--accent-color); font-size: 2rem; margin-bottom: 0.5rem;"><i class="fas fa-users"></i></div>
                <div style="color: var(--text-muted); font-size: 0.9rem;">Users</div>
                <div style="font-size: 1.8rem; font-weight: 700;"><?php echo $userCount; ?></div>
            </div>
            <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow);">
                <div style="color: #f59e0b; font-size: 2rem; margin-bottom: 0.5rem;"><i class="fas fa-dollar-sign"></i></div>
                <div style="color: var(--text-muted); font-size: 0.9rem;">Revenue</div>
                <div style="font-size: 1.8rem; font-weight: 700;">$<?php echo number_format($revenue, 2); ?></div>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; box-shadow: var(--shadow); padding: 1.5rem;">
            <h3 style="margin-bottom: 1.5rem;">Recent Orders</h3>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recentOrders): ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo $order['full_name']; ?></td>
                                <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                                <td><span style="padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; background: #fef3c7; color: #92400e;"><?php echo ucfirst($order['status']); ?></span></td>
                                <td><?php echo date('Y-m-d', strtotime($order['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align: center;">No orders found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
