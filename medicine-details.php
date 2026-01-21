<?php
include 'php/header.php';
require_once 'php/db.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;
$med = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT medicines.*, categories.name as category_name FROM medicines LEFT JOIN categories ON medicines.category_id = categories.id WHERE medicines.id = ?");
    $stmt->execute([$id]);
    $med = $stmt->fetch();
}

// Demo data if not found
if (!$med) {
    $med = [
        'id' => 1,
        'name' => 'Panadol Extra',
        'category_name' => 'Painkillers',
        'price' => 12.50,
        'description' => 'Effective relief from headache, backache, and toothache. Panadol Extra contains caffeine which acts to further enhance the analgesic effect of paracetamol.',
        'image' => 'painkiller.png',
        'usage_instructions' => 'Take 1-2 tablets every 4-6 hours as needed. Do not exceed 8 tablets in 24 hours.',
        'side_effects' => 'Dizziness, nausea, allergic reactions in rare cases.',
        'stock' => 50
    ];
}
?>

<div class="cart-container">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: start;">
        <div style="background: white; padding: 2rem; border-radius: 20px; box-shadow: var(--shadow); text-align: center;">
            <img src="images/<?php echo $med['image']; ?>" alt="<?php echo $med['name']; ?>" style="width: 100%; max-width: 400px; border-radius: 12px;">
        </div>
        
        <div class="med-details-info">
            <span style="background: rgba(16, 185, 129, 0.1); color: var(--primary-color); padding: 5px 15px; border-radius: 20px; font-weight: 600; font-size: 0.9rem;">
                <?php echo $med['category_name']; ?>
            </span>
            <h1 style="font-size: 2.8rem; margin: 1rem 0;"><?php echo $med['name']; ?></h1>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary-color); margin-bottom: 2rem;">
                $<?php echo number_format($med['price'], 2); ?>
            </div>
            
            <p style="color: var(--text-muted); font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem;">
                <?php echo $med['description']; ?>
            </p>
            
            <div style="display: flex; gap: 1.5rem; margin-bottom: 3rem;">
                <div style="display: flex; align-items: center; border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden;">
                    <button class="quantity-btn" style="border:none; padding: 10px 15px;">-</button>
                    <input type="number" value="1" style="width: 50px; text-align: center; border: none; font-size: 1.1rem;" readonly>
                    <button class="quantity-btn" style="border:none; padding: 10px 15px;">+</button>
                </div>
                <button class="btn btn-primary" style="flex: 1; padding: 1rem;" onclick="addToCart(<?php echo $med['id']; ?>, '<?php echo $med['name']; ?>', <?php echo $med['price']; ?>, 'images/<?php echo $med['image']; ?>')">
                    <i class="fas fa-shopping-cart" style="margin-right: 10px;"></i> Add to Cart
                </button>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; border-top: 1px solid var(--border-color); padding-top: 2rem;">
                <div>
                    <h4 style="margin-bottom: 0.5rem;"><i class="fas fa-info-circle" style="color: var(--secondary-color);"></i> Usage Instructions</h4>
                    <p style="font-size: 0.9rem; color: var(--text-muted);"><?php echo $med['usage_instructions']; ?></p>
                </div>
                <div>
                    <h4 style="margin-bottom: 0.5rem;"><i class="fas fa-exclamation-triangle" style="color: var(--accent-color);"></i> Side Effects</h4>
                    <p style="font-size: 0.9rem; color: var(--text-muted);"><?php echo $med['side_effects']; ?></p>
                </div>
            </div>
            
            <div style="margin-top: 2rem; color: <?php echo $med['stock'] > 10 ? 'var(--primary-color)' : 'var(--accent-color)'; ?>; font-weight: 600;">
                <i class="fas fa-check-circle"></i> In Stock: <?php echo $med['stock']; ?> units
            </div>
        </div>
    </div>
</div>

<?php include 'php/footer.php'; ?>
