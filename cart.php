<?php
include 'php/header.php';
?>

<div class="cart-container">
    <h1 style="margin-bottom: 2rem;">Your Shopping Cart</h1>
    
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
        <div>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="cart-items">
                    <!-- JS will render rows here -->
                </tbody>
            </table>
            <div style="margin-top: 2rem;">
                <a href="medicines.php" class="btn" style="background: #e5e7eb; color: var(--text-main);">
                    <i class="fas fa-arrow-left"></i> Continue Shopping
                </a>
            </div>
        </div>
        
        <div class="cart-summary">
            <h3>Order Summary</h3>
            <div style="margin: 2rem 0; border-top: 1px solid var(--border-color); padding-top: 1rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span>Subtotal</span>
                    <span id="cart-total-summary">$0.00</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span>Shipping</span>
                    <span>Free</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 1.2rem; margin-top: 1rem; border-top: 2px solid var(--border-color); padding-top: 1rem;">
                    <span>Total</span>
                    <span id="cart-total">$0.00</span>
                </div>
            </div>
            <a href="checkout.php" class="btn btn-primary" style="width: 100%; text-align: center; padding: 1.2rem;">
                Proceed to Checkout
            </a>
            <div style="margin-top: 1.5rem; display: flex; align-items: center; justify-content: center; gap: 10px; color: var(--text-muted); font-size: 0.9rem;">
                <i class="fas fa-lock"></i>
                <span>Secure Checkout</span>
            </div>
        </div>
    </div>
</div>

<script>
    // Specific script for cart page to sync summary
    document.addEventListener('DOMContentLoaded', () => {
        const total = document.getElementById('cart-total');
        const summaryTotal = document.getElementById('cart-total-summary');
        
        const observer = new MutationObserver(() => {
            summaryTotal.textContent = total.textContent;
        });
        
        observer.observe(total, { childList: true, characterData: true, subtree: true });
    });
</script>

<?php include 'php/footer.php'; ?>
