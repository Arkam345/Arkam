<?php
$page_title = 'Shopping Cart';
require_once 'includes/header.php';

$cart_items = getCartItems($pdo);
$cart_total = getCartTotal($pdo);
?>
<section class="cart-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Cart</span>
            <h2 class="section-title">Your Shopping Bag</h2>
            <p class="section-desc"><?php echo count($cart_items); ?> item(s) in your cart</p>
        </div>

        <?php if (empty($cart_items)): ?>
        <div class="cart-empty">
            <i class="fas fa-shopping-bag"></i>
            <h2>Your cart is empty</h2>
            <p>Explore our collection and add some luxury to your life.</p>
            <a href="shop.php" class="btn btn-gold">Browse Watches</a>
        </div>
        <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td data-label="Product">
                            <div class="cart-product">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <div class="cart-product-info">
                                    <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                    <span>Ref: #<?php echo str_pad($item['product_id'], 4, '0', STR_PAD_LEFT); ?></span>
                                </div>
                            </div>
                        </td>
                        <td data-label="Price" class="cart-total-cell"><?php echo formatPrice($item['price']); ?></td>
                        <td data-label="Quantity">
                            <div class="qty-control">
                                <button class="qty-minus">-</button>
                                <input type="number" value="<?php echo $item['quantity']; ?>" min="1" data-id="<?php echo $item['id']; ?>">
                                <button class="qty-plus">+</button>
                            </div>
                        </td>
                        <td data-label="Total" class="cart-total-cell"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                        <td data-label="">
                            <button class="cart-remove" data-id="<?php echo $item['id']; ?>"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <h3>Order Summary</h3>
            <div class="summary-row">
                <span>Subtotal</span>
                <span><?php echo formatPrice($cart_total); ?></span>
            </div>
            <div class="summary-row">
                <span>Shipping</span>
                <span><?php echo $cart_total > 500 ? 'Free' : '$25.00'; ?></span>
            </div>
            <div class="summary-row">
                <span>Tax (8%)</span>
                <span><?php echo formatPrice($cart_total * 0.08); ?></span>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <span><?php echo formatPrice($cart_total + ($cart_total > 500 ? 0 : 25) + $cart_total * 0.08); ?></span>
            </div>
            <button class="btn btn-gold" onclick="document.getElementById('checkoutModal').classList.add('active')">Proceed to Checkout</button>
            <a href="shop.php" class="btn btn-dark" style="width:100%;justify-content:center;margin-top:10px;">Continue Shopping</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<div class="modal" id="checkoutModal">
    <div class="modal-content">
        <h2>Checkout</h2>
        <?php if (!isLoggedIn()): ?>
            <p style="color:var(--text-muted);margin-bottom:20px;">Please <a href="login.php?redirect=cart.php" style="color:var(--gold);">sign in</a> to complete your order.</p>
        <?php else: ?>
        <form id="checkoutForm">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="tel" name="phone">
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3" required></textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" required>
                </div>
                <div class="form-group">
                    <label>ZIP Code</label>
                    <input type="text" name="zip">
                </div>
            </div>
            <button type="submit" class="btn btn-gold form-submit checkout-btn">Place Order</button>
        </form>
        <?php endif; ?>
        <button class="btn btn-dark form-submit" style="margin-top:10px;" onclick="document.getElementById('checkoutModal').classList.remove('active')">Cancel</button>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
