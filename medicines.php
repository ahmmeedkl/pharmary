<?php
include 'php/header.php';
require_once 'php/db.php';

// Fetch categories for filtering
$categoryStmt = $pdo->query("SELECT * FROM categories");
$categories = $categoryStmt->fetchAll();

// Fetch medicines (with optional category filter)
$catId = isset($_GET['category']) ? $_GET['category'] : null;
if ($catId) {
    $stmt = $pdo->prepare("SELECT * FROM medicines WHERE category_id = ?");
    $stmt->execute([$catId]);
} else {
    $stmt = $pdo->query("SELECT * FROM medicines");
}
$medicines = $stmt->fetchAll();
?>

<div style="padding: 2rem 5%; background: white; border-bottom: 1px solid var(--border-color);">
    <h1 style="margin-bottom: 1rem;">Browse Our Medicines</h1>
    <div style="display: flex; gap: 2rem; align-items: center; flex-wrap: wrap;">
        <div class="search-bar" style="max-width: 400px; margin-top: 0; border: 1px solid var(--border-color); box-shadow: none;">
            <input type="text" id="medicine-search" placeholder="Search by name...">
            <button><i class="fas fa-search"></i></button>
        </div>
        <div class="filters">
            <a href="medicines.php" class="btn <?php echo !$catId ? 'btn-primary' : ''; ?>" style="padding: 0.5rem 1rem; margin-right: 10px;">All</a>
            <?php foreach ($categories as $cat): ?>
                <a href="medicines.php?category=<?php echo $cat['id']; ?>" 
                   class="btn <?php echo $catId == $cat['id'] ? 'btn-primary' : ''; ?>" 
                   style="padding: 0.5rem 1rem; margin-right: 10px; border: 1px solid var(--border-color);">
                    <?php echo $cat['name']; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<section style="padding: 3rem 0;">
    <div class="medicines-grid">
        <?php if ($medicines): ?>
            <?php foreach ($medicines as $med): ?>
                <div class="medicine-card" onclick="window.location.href='medicine-details.php?id=<?php echo $med['id']; ?>'">
                    <img src="images/<?php echo $med['image']; ?>" alt="<?php echo $med['name']; ?>" class="medicine-image">
                    <div class="medicine-info">
                        <h3><?php echo $med['name']; ?></h3>
                        <p><?php echo substr($med['description'], 0, 80); ?>...</p>
                        <div class="medicine-footer">
                            <span class="medicine-price">$<?php echo number_format($med['price'], 2); ?></span>
                            <button class="btn btn-primary" onclick="event.stopPropagation(); addToCart(<?php echo $med['id']; ?>, '<?php echo $med['name']; ?>', <?php echo $med['price']; ?>, 'images/<?php echo $med['image']; ?>')">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
             <!-- Demo Data if DB is empty -->
             <div class="medicine-card">
                <img src="images/painkiller.png" alt="Panadol" class="medicine-image">
                <div class="medicine-info">
                    <h3>Panadol Extra</h3>
                    <p>Effective relief from headache, backache, and toothache.</p>
                    <div class="medicine-footer">
                        <span class="medicine-price">$12.50</span>
                        <button class="btn btn-primary" onclick="addToCart(1, 'Panadol Extra', 12.50, 'images/painkiller.png')">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="medicine-card">
                <img src="images/painkiller.png" alt="Zyrtec" class="medicine-image">
                <div class="medicine-info">
                    <h3>Zyrtec Allergy</h3>
                    <p>Fast relief from indoor and outdoor allergy symptoms.</p>
                    <div class="medicine-footer">
                        <span class="medicine-price">$18.20</span>
                        <button class="btn btn-primary" onclick="addToCart(3, 'Zyrtec Allergy', 18.20, 'images/painkiller.png')">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="medicine-card">
                <img src="images/painkiller.png" alt="Centrum" class="medicine-image">
                <div class="medicine-info">
                    <h3>Centrum Multivitamin</h3>
                    <p>Complete multivitamin for adults with essential nutrients.</p>
                    <div class="medicine-footer">
                        <span class="medicine-price">$25.00</span>
                        <button class="btn btn-primary" onclick="addToCart(4, 'Centrum Multivitamin', 25.00, 'images/painkiller.png')">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'php/footer.php'; ?>
