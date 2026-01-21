<?php
require_once '../php/auth.php';
require_once '../php/db.php';

if (!isAdmin()) {
    header("Location: ../index.php");
    exit();
}

$medicines = $pdo->query("SELECT medicines.*, categories.name as category_name FROM medicines LEFT JOIN categories ON medicines.category_id = categories.id ORDER BY medicines.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Medicines | PharmaCare Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-layout">
    
    <aside class="sidebar">
        <div class="sidebar-logo"><i class="fas fa-hand-holding-medical"></i> PharmaCare</div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
            <li><a href="medicines.php" class="active"><i class="fas fa-pills"></i> Medicines</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Orders</a></li>
            <li><a href="categories.php"><i class="fas fa-list"></i> Categories</a></li>
            <li><a href="../index.php"><i class="fas fa-external-link-alt"></i> View Site</a></li>
            <li style="margin-top: auto;"><a href="../php/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="admin-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Medicines Inventory</h1>
            <a href="add-medicine.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Medicine</a>
        </div>

        <div style="background: white; border-radius: 12px; box-shadow: var(--shadow); padding: 1.5rem;">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($medicines): ?>
                        <?php foreach ($medicines as $med): ?>
                            <tr>
                                <td>#<?php echo $med['id']; ?></td>
                                <td><img src="../images/<?php echo $med['image']; ?>" style="width: 40px; border-radius: 4px;"></td>
                                <td><?php echo $med['name']; ?></td>
                                <td><?php echo $med['category_name']; ?></td>
                                <td>$<?php echo number_format($med['price'], 2); ?></td>
                                <td><?php echo $med['stock']; ?></td>
                                <td>
                                    <div style="display: flex; gap: 10px;">
                                        <a href="edit-medicine.php?id=<?php echo $med['id']; ?>" style="color: var(--secondary-color);"><i class="fas fa-edit"></i></a>
                                        <a href="delete-medicine.php?id=<?php echo $med['id']; ?>" style="color: var(--accent-color);" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align: center;">No medicines found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
