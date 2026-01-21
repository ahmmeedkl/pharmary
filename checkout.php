<?php
include 'php/header.php';

if (!isLoggedIn()) {
    header("Location: login.php?redirect=checkout.php");
    exit();
}
?>

<div class="cart-container">
    <h1 style="margin-bottom: 2rem;">Checkout</h1>
    
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
        <div class="auth-form" style="max-width: 100%; margin: 0; box-shadow: var(--shadow);">
            <h3>Shipping Information</h3>
            <form action="php/process-order.php" method="POST" id="checkout-form">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1.5rem;">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" value="<?php echo $_SESSION['user_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" required placeholder="+1 234 567 890">
                    </div>
                </div>
                <div class="form-group">
                    <label>Shipping Address</label>
                    <textarea name="address" style="width: 100%; padding: 0.8rem; border: 1px solid var(--border-color); border-radius: 8px; font-family: inherit;" rows="4" required placeholder="Enter your full address here..."></textarea>
                </div>
                <div class="form-group">
                    <label>Payment Method</label>
                    <div style="display: flex; gap: 2rem; margin-top: 0.5rem;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="radio" name="payment" value="cod" checked> Cash on Delivery
                        </label>
                        <label style="display: flex; align-items: center; gap: 10px; opacity: 0.5;">
                            <input type="radio" name="payment" value="card" disabled> Card (Coming Soon)
                        </label>
                    </div>
                </div>
                
                <!-- Hidden inputs for cart data -->
                <input type="hidden" name="cart_data" id="cart-data-input">
                <input type="hidden" name="total_price" id="total-price-input">
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1.2rem; margin-top: 1rem;">
                    Confirm Order
                </button>
            </form>
        </div>
        
        <div>
            <div class="cart-summary" style="margin-top: 0;">
                <h3>Your Order</h3>
                <div id="checkout-items" style="margin: 1.5rem 0;">
                    <!-- JS will render mini items here -->
                </div>
                <div style="border-top: 2px solid var(--border-color); padding-top: 1rem; margin-top: 1rem;">
                    <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 1.2rem;">
                        <span>Final Total</span>
                        <span id="checkout-total">$0.00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const cart = JSON.parse(localStorage.getItem('pharmacy_cart')) || [];
        const checkoutItems = document.getElementById('checkout-items');
        const checkoutTotal = document.getElementById('checkout-total');
        const cartDataInput = document.getElementById('cart-data-input');
        const totalPriceInput = document.getElementById('total-price-input');
        
        if (cart.length === 0) {
            window.location.href = 'cart.php';
            return;
        }

        let total = 0;
        checkoutItems.innerHTML = cart.map(item => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            return `
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.8rem; font-size: 0.9rem;">
                    <span>${item.name} x ${item.quantity}</span>
                    <span>$${itemTotal.toFixed(2)}</span>
                </div>
            `;
        }).join('');

        checkoutTotal.textContent = `$${total.toFixed(2)}`;
        cartDataInput.value = JSON.stringify(cart);
        totalPriceInput.value = total.toFixed(2);
    });
</script>

<?php include 'php/footer.php'; ?>
