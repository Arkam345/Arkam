<?php
$page_title = 'My Orders';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php?redirect=orders.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>
<section class="orders-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Orders</span>
            <h2 class="section-title">My Orders</h2>
        </div>
        <?php if (empty($orders)): ?>
        <div class="cart-empty">
            <i class="fas fa-box"></i>
            <h2>No orders yet</h2>
            <p>Your first luxury timepiece awaits.</p>
            <a href="shop.php" class="btn btn-gold">Shop Now</a>
        </div>
        <?php else: ?>
        <?php foreach ($orders as $order): ?>
        <div class="order-card">
            <div class="order-header">
                <div>
                    <span class="order-id">Order #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></span>
                    <span style="color:var(--text-muted);font-size:0.85rem;margin-left:15px;"><?php echo date('F j, Y', strtotime($order['created_at'])); ?></span>
                </div>
                <span class="order-status <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                <span>Total: <strong style="color:var(--gold);"><?php echo formatPrice($order['total']); ?></strong></span>
                <span>Items: <?php
                    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM order_items WHERE order_id = ?");
                    $stmt->execute([$order['id']]);
                    echo $stmt->fetchColumn();
                ?></span>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
