<?php
include 'php/header.php';
require_once 'php/db.php';

// Fetch categories
$stmt = $pdo->query("SELECT * FROM categories LIMIT 4");
$categories = $stmt->fetchAll();

// Fetch featured medicines
$stmt = $pdo->query("SELECT * FROM medicines LIMIT 4");
$featured_medicines = $stmt->fetchAll();
?>

<section class="hero">
    <div class="hero-content">
        <h1>Your Health, Our Priority. <br><span style="color:var(--primary-color)">Fast & Reliable.</span></h1>
        <p>Order your medicines online and get them delivered to your doorstep. Browse our wide range of healthcare products and medical supplies.</p>
        <div class="search-bar">
            <input type="text" id="medicine-search-home" placeholder="Search for medicines, vitamins, etc...">
            <button><i class="fas fa-search"></i></button>
        </div>
        <div style="margin-top: 2rem;">
            <a href="medicines.php" class="btn btn-primary">Shop Now</a>
            <a href="contact.php" class="btn" style="background: white; border: 1px solid var(--primary-color); color: var(--primary-color); margin-left:1rem;">Contact Us</a>
        </div>
    </div>
    <div class="hero-image">
        <img src="images/banner.png" alt="Pharmacy Banner" style="width: 100%; max-width: 600px; border-radius: 20px; box-shadow: var(--shadow);">
    </div>
</section>

<section class="categories">
    <h2 class="section-title">Shop by Category</h2>
    <div class="categories-grid">
        <div class="category-card">
            <i class="fas fa-pills"></i>
            <h3>Painkillers</h3>
            <p>Relief from all types of pain</p>
        </div>
        <div class="category-card">
            <i class="fas fa-vial"></i>
            <h3>Vitamins</h3>
            <p>Boost your immunity</p>
        </div>
        <div class="category-card">
            <i class="fas fa-spa"></i>
            <h3>Skin Care</h3>
            <p>Healthy and glowy skin</p>
        </div>
        <div class="category-card">
            <i class="fas fa-band-aid"></i>
            <h3>Medical Supplies</h3>
            <p>First aid and medical equipment</p>
        </div>
    </div>
</section>

<section class="featured-medicines">
    <h2 class="section-title">Featured Medicines</h2>
    <div class="medicines-grid">
        <?php if ($featured_medicines): ?>
            <?php foreach ($featured_medicines as $med): ?>
                <div class="medicine-card">
                    <img src="images/<?php echo $med['image']; ?>" alt="<?php echo $med['name']; ?>" class="medicine-image">
                    <div class="medicine-info">
                        <h3><?php echo $med['name']; ?></h3>
                        <p><?php echo substr($med['description'], 0, 60); ?>...</p>
                        <div class="medicine-footer">
                            <span class="medicine-price">$<?php echo number_format($med['price'], 2); ?></span>
                            <button class="btn btn-primary" onclick="addToCart(<?php echo $med['id']; ?>, '<?php echo $med['name']; ?>', <?php echo $med['price']; ?>, 'images/<?php echo $med['image']; ?>')">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Fallback for demonstration -->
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
            <!-- Repeat for demo -->
             <div class="medicine-card">
                <img src="images/painkiller.png" alt="Panadol" class="medicine-image">
                <div class="medicine-info">
                    <h3>Vitamin C 1000mg</h3>
                    <p>Supports immune health and provides antioxidant support.</p>
                    <div class="medicine-footer">
                        <span class="medicine-price">$15.00</span>
                        <button class="btn btn-primary" onclick="addToCart(2, 'Vitamin C', 15.00, 'images/painkiller.png')">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="offers" style="background: var(--primary-color); padding: 4rem 5%; color: white; display: flex; align-items: center; gap: 3rem; margin: 4rem 0; border-radius: 20px; width: 90%; margin-left: auto; margin-right: auto;">
    <div style="flex: 1;">
        <span style="background: white; color: var(--primary-color); padding: 5px 15px; border-radius: 20px; font-weight: 700;">Special Offer</span>
        <h2 style="font-size: 2.5rem; margin: 1rem 0;">Get 20% Discount on Your First Order!</h2>
        <p style="margin-bottom: 2rem; opacity: 0.9;">Subscribe to our newsletter and stay updated with the latest offers and health tips.</p>
        <div class="search-bar" style="max-width: 400px; box-shadow: none;">
            <input type="email" placeholder="Your email address">
            <button>Subscribe</button>
        </div>
    </div>
    <div style="flex: 1; text-align: center;">
        <img src="images/painkiller.png" alt="offer" style="width: 100%; max-width: 300px;">
    </div>
</section>

<?php include 'php/footer.php'; ?>
