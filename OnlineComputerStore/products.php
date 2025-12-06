<?php
require_once 'config.php';
$pageTitle = 'Products - TechStore';
include 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY name");
$products = $stmt->fetchAll();

$categories = [
    'all' => 'All Products',
    'desktops' => 'Desktops',
    'laptops' => 'Laptops',
    'graphic_cards' => 'Graphics Cards',
    'memory' => 'Memory',
    'accessories' => 'Accessories'
];
?>

<div class="page-header">
    <div class="container">
        <h1>Browse Products</h1>
        <p>Find the perfect components for your setup</p>
    </div>
</div>

<div class="container" style="padding: 2rem 1rem;">
    <div class="search-bar">
        <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input type="text" id="search" placeholder="Search products...">
    </div>

    <div class="filters">
        <?php foreach ($categories as $key => $label): ?>
        <button class="filter-btn <?php echo $key === 'all' ? 'active' : ''; ?>"
                data-category="<?php echo $key; ?>"
                onclick="setFilter('<?php echo $key; ?>')">
            <?php echo $label; ?>
        </button>
        <?php endforeach; ?>
    </div>

    <div id="result-count" style="margin-bottom: 1rem; color: #64748b;">
        Showing <?php echo count($products); ?> product<?php echo count($products) !== 1 ? 's' : ''; ?>
    </div>

    <div class="products-grid">
        <?php foreach ($products as $product): ?>
        <div class="product-card"
             data-name="<?php echo htmlspecialchars($product['name']); ?>"
             data-description="<?php echo htmlspecialchars($product['description']); ?>"
             data-category="<?php echo htmlspecialchars($product['category']); ?>">
            <div class="product-image">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php if ($product['stock'] < 10): ?>
                <div class="product-badge" style="background: #dc2626; left: 0.75rem; right: auto;">Low Stock</div>
                <?php endif; ?>
                <div class="product-badge" style="background: #0f172a; right: 0.75rem; bottom: 0.75rem; top: auto;">
                    <?php echo $product['stock']; ?> in stock
                </div>
            </div>
            <div class="product-info">
                <div style="font-size: 0.75rem; color: #06b6d4; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">
                    <?php echo ucfirst(str_replace('_', ' ', $product['category'])); ?>
                </div>
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                <div class="product-actions">
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-secondary">Details</a>
                    <button onclick="addToCart(<?php echo $product['id']; ?>)"
                            class="btn-cart"
                            <?php echo $product['stock'] == 0 ? 'disabled' : ''; ?>>
                        <svg class="icon-small" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Add
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
