<?php
$page_title = 'Product Details';
require_once 'includes/header.php';

$slug = $_GET['slug'] ?? '';
$product = getProduct($pdo, $slug);

if (!$product) {
    header('Location: shop.php');
    exit;
}

$images = [];
if ($product['images']) {
    $images = json_decode($product['images'], true) ?? [];
}
if (empty($images)) {
    $images = [$product['image']];
}

$specs = [];
if ($product['specifications']) {
    foreach (explode("\n", $product['specifications']) as $line) {
        $parts = explode(':', $line, 2);
        if (count($parts) === 2) {
            $specs[trim($parts[0])] = trim($parts[1]);
        }
    }
}

$related = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4");
$related->execute([$product['category_id'], $product['id']]);
$related_products = $related->fetchAll();
?>
<section class="section">
    <div class="container">
        <div class="product-detail">
            <div class="product-gallery">
                <div class="product-gallery-main">
                    <img src="<?php echo htmlspecialchars($images[0]); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <?php if (count($images) > 1): ?>
                <div class="product-gallery-thumbs">
                    <?php foreach ($images as $img): ?>
                    <img src="<?php echo htmlspecialchars($img); ?>" alt="" class="<?php echo $img === $images[0] ? 'active' : ''; ?>">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="product-info-section">
                <div class="product-breadcrumb">
                    <a href="index.php">Home</a> / <a href="shop.php">Shop</a> / <a href="shop.php?category=<?php echo $product['category_slug']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a> / <span><?php echo htmlspecialchars($product['name']); ?></span>
                </div>
                <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="product-price-large"><?php echo formatPrice($product['price']); ?></div>
                <div class="product-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></div>
                <?php if (!empty($specs)): ?>
                <div class="product-specs">
                    <h3>Technical Specifications</h3>
                    <?php foreach ($specs as $label => $value): ?>
                    <div class="spec-item">
                        <span class="spec-label"><?php echo htmlspecialchars($label); ?></span>
                        <span class="spec-value"><?php echo htmlspecialchars($value); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <div class="product-actions-lg">
                    <button class="btn btn-gold add-to-cart" data-id="<?php echo $product['id']; ?>"><i class="fas fa-shopping-bag"></i> Add to Cart</button>
                    <button class="btn btn-outline wishlist-btn <?php echo in_array($product['id'], $wishlist_ids) ? 'active' : ''; ?>" data-id="<?php echo $product['id']; ?>"><i class="fas fa-heart"></i> Wishlist</button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($related_products)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Related</span>
            <h2 class="section-title">You May Also Like</h2>
        </div>
        <div class="products-grid">
            <?php foreach ($related_products as $rp): ?>
            <div class="product-card">
                <button class="wishlist-btn <?php echo in_array($rp['id'], $wishlist_ids) ? 'active' : ''; ?>" data-id="<?php echo $rp['id']; ?>">
                    <i class="fas fa-heart"></i>
                </button>
                <?php if ($rp['featured']): ?><span class="badge-featured">Featured</span><?php endif; ?>
                <a href="product.php?slug=<?php echo $rp['slug']; ?>">
                    <div class="product-image"><img src="<?php echo htmlspecialchars($rp['image']); ?>" alt="<?php echo htmlspecialchars($rp['name']); ?>"></div>
                </a>
                <div class="product-info">
                    <div class="product-brand"><?php echo htmlspecialchars($rp['brand']); ?></div>
                    <a href="product.php?slug=<?php echo $rp['slug']; ?>"><h3 class="product-name"><?php echo htmlspecialchars($rp['name']); ?></h3></a>
                    <div class="product-price"><?php echo formatPrice($rp['price']); ?></div>
                    <div class="product-actions">
                        <button class="btn btn-gold btn-sm add-to-cart" data-id="<?php echo $rp['id']; ?>">Add to Cart</button>
                        <a href="product.php?slug=<?php echo $rp['slug']; ?>" class="btn btn-dark btn-sm">Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
