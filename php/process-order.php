<?php
require_once 'auth.php';
require_once 'db.php';

if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$total_price = $_POST['total_price'];
$cart_data = json_decode($_POST['cart_data'], true);

try {
    $pdo->beginTransaction();

    // Insert into orders
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, address, phone) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $total_price, $address, $phone]);
    $order_id = $pdo->lastInsertId();

    // Insert items
    $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, medicine_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cart_data as $item) {
        $itemStmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
    }

    $pdo->commit();

    // Success - Clear cart in JS via script output
    echo "<script>
        localStorage.removeItem('pharmacy_cart');
        alert('Order placed successfully! Order ID: #$order_id');
        window.location.href = '../index.php';
    </script>";
} catch (Exception $e) {
    $pdo->rollBack();
    die("Error processing order: " . $e->getMessage());
}
?>
