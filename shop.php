<?php
$page_title = 'Shop';
require_once 'includes/header.php';

$categories = getCategories($pdo);
$brands = getBrands($pdo);

$filters = [];
if (!empty($_GET['category'])) $filters['category'] = $_GET['category'];
if (!empty($_GET['brand'])) $filters['brand'] = $_GET['brand'];
if (!empty($_GET['min_price'])) $filters['min_price'] = $_GET['min_price'];
if (!empty($_GET['max_price'])) $filters['max_price'] = $_GET['max_price'];
if (!empty($_GET['search'])) $filters['search'] = $_GET['search'];
if (!empty($_GET['featured'])) $filters['featured'] = true;

$products = getProducts($pdo, $filters);
$current_cat = $_GET['category'] ?? '';
$current_brand = $_GET['brand'] ?? '';
$current_min = $_GET['min_price'] ?? '';
$current_max = $_GET['max_price'] ?? '';
$current_search = $_GET['search'] ?? '';
?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Our Collection</span>
            <h2 class="section-title">Luxury Timepieces</h2>
            <p class="section-desc">Explore our meticulously curated selection of the world's finest watches.</p>
        </div>

        <form class="shop-filters" method="GET" action="shop.php">
            <?php if ($current_search): ?>
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($current_search); ?>">
            <?php endif; ?>
            <span class="filter-label">Filter by</span>
            <select name="category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['slug']; ?>" <?php echo $current_cat === $cat['slug'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="brand">
                <option value="">All Brands</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?php echo htmlspecialchars($brand); ?>" <?php echo $current_brand === $brand ? 'selected' : ''; ?>><?php echo htmlspecialchars($brand); ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="min_price" placeholder="Min Price" value="<?php echo htmlspecialchars($current_min); ?>" step="0.01">
            <input type="number" name="max_price" placeholder="Max Price" value="<?php echo htmlspecialchars($current_max); ?>" step="0.01">
            <button type="submit" class="btn btn-gold btn-sm">Apply Filters</button>
            <a href="shop.php" class="btn btn-dark btn-sm">Reset</a>
        </form>

        <div class="products-grid">
            <?php if (empty($products)): ?>
                <div class="no-products">
                    <i class="fas fa-search"></i>
                    <h3>No watches found</h3>
                    <p>Try adjusting your filters or browse our full collection.</p>
                </div>
            <?php endif; ?>
            <?php foreach ($products as $product): ?>
            <div class="product-card">
                <button class="wishlist-btn <?php echo in_array($product['id'], $wishlist_ids) ? 'active' : ''; ?>" data-id="<?php echo $product['id']; ?>">
                    <i class="fas fa-heart"></i>
                </button>
                <?php if ($product['featured']): ?>
                    <span class="badge-featured">Featured</span>
                <?php endif; ?>
                <a href="product.php?slug=<?php echo $product['slug']; ?>">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                </a>
                <div class="product-info">
                    <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                    <a href="product.php?slug=<?php echo $product['slug']; ?>">
                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                    </a>
                    <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                    <div class="product-actions">
                        <button class="btn btn-gold btn-sm add-to-cart" data-id="<?php echo $product['id']; ?>">Add to Cart</button>
                        <a href="product.php?slug=<?php echo $product['slug']; ?>" class="btn btn-dark btn-sm">Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
