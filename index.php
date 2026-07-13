<?php
$page_title = 'Home';
require_once 'includes/header.php';

$featured_products = getProducts($pdo, ['featured' => true]);
$best_sellers = getProducts($pdo, ['best_seller' => true]);
$categories = getCategories($pdo);
?>
<section class="hero">
    <div class="hero-bg">
        <img src="https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=1920" alt="Luxury Watch">
    </div>
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge">Since 2026</span>
            <h1 class="hero-title">Time is the Ultimate <span>Luxury</span></h1>
            <p class="hero-desc">Discover our curated collection of the world's finest timepieces. From iconic Swiss craftsmanship to avant-garde designs, each watch tells a story of precision and elegance.</p>
            <div class="hero-actions">
                <a href="shop.php" class="btn btn-gold">Explore Collection <i class="fas fa-arrow-right"></i></a>
                <a href="shop.php?category=luxury" class="btn btn-outline">Luxury Watches</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Collections</span>
            <h2 class="section-title">Discover Our Curated Collections</h2>
            <p class="section-desc">From timeless classics to modern masterpieces, find the perfect timepiece for every occasion.</p>
        </div>
        <div class="categories-grid">
            <?php foreach ($categories as $cat): ?>
            <a href="shop.php?category=<?php echo $cat['slug']; ?>" class="category-card">
                <img src="<?php echo htmlspecialchars($cat['image']); ?>" alt="<?php echo htmlspecialchars($cat['name']); ?>">
                <div class="overlay"></div>
                <div class="content">
                    <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
                    <span>Explore Collection <i class="fas fa-arrow-right"></i></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Best Sellers</span>
            <h2 class="section-title">Most Coveted Timepieces</h2>
            <p class="section-desc">The watches that define our collection, chosen by connoisseurs worldwide.</p>
        </div>
        <div class="products-grid">
            <?php foreach ($best_sellers as $product): ?>
            <div class="product-card">
                <button class="wishlist-btn <?php echo in_array($product['id'], $wishlist_ids) ? 'active' : ''; ?>" data-id="<?php echo $product['id']; ?>">
                    <i class="fas fa-heart"></i>
                </button>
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

<section class="parallax-section">
    <div class="bg" style="background-image: url('https://images.unsplash.com/photo-1547996160-81dfa63595aa?w=1920');"></div>
    <div class="overlay"></div>
    <div class="container">
        <div class="parallax-content">
            <h2>Crafted for <span>Excellence</span></h2>
            <p>Every timepiece in our collection is handpicked for its exceptional craftsmanship, heritage, and timeless design. We partner with the world's most prestigious watchmakers to bring you horological masterpieces.</p>
            <a href="shop.php" class="btn btn-gold">View All Watches</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Featured</span>
            <h2 class="section-title">Featured Timepieces</h2>
            <p class="section-desc">Exclusive selections from the world's most prestigious watchmakers.</p>
        </div>
        <div class="products-grid">
            <?php foreach ($featured_products as $product): ?>
            <div class="product-card">
                <button class="wishlist-btn <?php echo in_array($product['id'], $wishlist_ids) ? 'active' : ''; ?>" data-id="<?php echo $product['id']; ?>">
                    <i class="fas fa-heart"></i>
                </button>
                <span class="badge-featured">Featured</span>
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

<section class="section testimonials">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">Testimonials</span>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-desc">Hear from our discerning clientele about their Velvet Timepieces experience.</p>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"Exceptional quality and service. My Royal Oak arrived in perfect condition with impeccable packaging. The team went above and beyond to ensure I was satisfied."</p>
                <div class="testimonial-author">
                    <img src="https://i.pravatar.cc/100?u=1" alt="Alexander Hamilton">
                    <div>
                        <h4>Alexander Hamilton</h4>
                        <span>Collector, New York</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"Velvet Timepieces made my first luxury watch purchase an unforgettable experience. Their expertise and guidance helped me find the perfect Patek Philippe."</p>
                <div class="testimonial-author">
                    <img src="https://i.pravatar.cc/100?u=2" alt="Victoria Chen">
                    <div>
                        <h4>Victoria Chen</h4>
                        <span>Entrepreneur, London</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"The attention to detail is remarkable. From the curated selection to the white-glove delivery, every aspect reflects true luxury. My third purchase and certainly not my last."</p>
                <div class="testimonial-author">
                    <img src="https://i.pravatar.cc/100?u=3" alt="Marcus Williams">
                    <div>
                        <h4>Marcus Williams</h4>
                        <span>Investor, Dubai</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
