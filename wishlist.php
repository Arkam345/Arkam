<?php
$page_title = 'Wishlist';
require_once 'includes/header.php';

$wishlist_items = [];
if (!empty($wishlist_ids)) {
    $placeholders = implode(',', array_fill(0, count($wishlist_ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($wishlist_ids);
    $wishlist_items = $stmt->fetchAll();
}
?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Wishlist</span>
            <h2 class="section-title">Your Saved Timepieces</h2>
            <p class="section-desc"><?php echo count($wishlist_items); ?> watch(es) saved</p>
        </div>
        <?php if (empty($wishlist_items)): ?>
        <div class="cart-empty">
            <i class="fas fa-heart"></i>
            <h2>Your wishlist is empty</h2>
            <p>Start saving your favorite timepieces.</p>
            <a href="shop.php" class="btn btn-gold">Browse Watches</a>
        </div>
        <?php else: ?>
        <div class="wishlist-grid">
            <?php foreach ($wishlist_items as $product): ?>
            <div class="product-card">
                <button class="wishlist-btn active" data-id="<?php echo $product['id']; ?>"><i class="fas fa-heart"></i></button>
                <?php if ($product['featured']): ?><span class="badge-featured">Featured</span><?php endif; ?>
                <a href="product.php?slug=<?php echo $product['slug']; ?>">
                    <div class="product-image"><img src="<?php echo htmlspecialchars($product['image']); ?>" alt=""></div>
                </a>
                <div class="product-info">
                    <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                    <a href="product.php?slug=<?php echo $product['slug']; ?>"><h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3></a>
                    <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                    <div class="product-actions">
                        <button class="btn btn-gold btn-sm add-to-cart" data-id="<?php echo $product['id']; ?>">Add to Cart</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
