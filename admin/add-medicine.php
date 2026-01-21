<?php
require_once '../php/auth.php';
require_once '../php/db.php';

if (!isAdmin()) {
    header("Location: ../index.php");
    exit();
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];
    
    // Image Upload
    $image = $_FILES['image']['name'];
    $target = "../images/" . basename($image);
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $pdo->prepare("INSERT INTO medicines (name, category_id, price, description, image, stock) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $category_id, $price, $description, $image, $stock])) {
            $success = "Medicine added successfully!";
        } else {
            $error = "Database error.";
        }
    } else {
        $error = "Failed to upload image.";
    }
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Medicine | PharmaCare Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-layout">
    
    <aside class="sidebar">
        <!-- Sidebar same as dashboard -->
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
        <h1>Add New Medicine</h1>
        
        <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: var(--shadow); max-width: 800px; margin-top: 2rem;">
            <?php if ($success): ?>
                <p style="color: var(--primary-color); background: #ecfdf5; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;"><?php echo $success; ?></p>
            <?php endif; ?>
            <?php if ($error): ?>
                <p style="color: var(--accent-color); background: #fef2f2; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;"><?php echo $error; ?></p>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label>Medicine Name</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" style="width: 100%; padding: 0.8rem; border: 1px solid var(--border-color); border-radius: 8px;">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price ($)</label>
                        <input type="number" step="0.01" name="price" required>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" name="stock" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" style="width: 100%; padding: 0.8rem; border: 1px solid var(--border-color); border-radius: 8px;" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>Medicine Image</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="margin-top: 1rem; padding: 1rem 2rem;">Save Medicine</button>
                <a href="medicines.php" class="btn" style="background: #f3f4f6; margin-left:1rem;">Cancel</a>
            </form>
        </div>
    </main>

</body>
</html>
