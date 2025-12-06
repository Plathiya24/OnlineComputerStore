<?php
require_once 'config.php';

$productId = $_GET['id'] ?? null;

if (!$productId) {
    header('Location: products.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

$pageTitle = $product['name'] . ' - TechStore';
include 'includes/header.php';
?>

<div class="container" style="padding: 2rem 1rem;">
    <a href="products.php" style="display: flex; align-items: center; gap: 0.5rem; color: #64748b; text-decoration: none; margin-bottom: 2rem; transition: color 0.3s;">
        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Products
    </a>

    <div style="background: white; border-radius: 1rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); overflow: hidden;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; padding: 2rem;">
            <div style="background: #f1f5f9; border-radius: 0.75rem; overflow: hidden;">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <div style="display: flex; flex-direction: column;">
                <div style="margin-bottom: 1rem;">
                    <span style="display: inline-block; padding: 0.25rem 0.75rem; background: #cffafe; color: #0e7490; border-radius: 9999px; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                        <?php echo ucfirst(str_replace('_', ' ', $product['category'])); ?>
                    </span>
                </div>

                <h1 style="font-size: 1.875rem; font-weight: bold; color: #0f172a; margin-bottom: 1rem;">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h1>

                <div style="display: flex; align-items: center; gap: 0.25rem; margin-bottom: 1.5rem;">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                    <svg style="width: 20px; height: 20px; fill: #facc15; color: #facc15;" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    <?php endfor; ?>
                    <span style="margin-left: 0.5rem; color: #64748b;">(4.8 / 5.0)</span>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <span style="font-size: 2.25rem; font-weight: bold; color: #06b6d4;">
                        $<?php echo number_format($product['price'], 2); ?>
                    </span>
                </div>

                <div style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #e2e8f0;">
                    <p style="color: #334155; line-height: 1.75;"><?php echo htmlspecialchars($product['description']); ?></p>
                </div>

                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                    <svg style="width: 20px; height: 20px; color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <span style="color: #334155;">
                        <?php if ($product['stock'] > 0): ?>
                            <span style="font-weight: 600; color: #059669;"><?php echo $product['stock']; ?> units</span> available
                        <?php else: ?>
                            <span style="font-weight: 600; color: #dc2626;">Out of stock</span>
                        <?php endif; ?>
                    </span>
                </div>

                <div style="margin-top: auto;">
                    <button onclick="addToCart(<?php echo $product['id']; ?>)"
                            class="btn-cart"
                            style="width: 100%; padding: 1rem; justify-content: center; font-size: 1rem;"
                            <?php echo $product['stock'] == 0 ? 'disabled' : ''; ?>>
                        <svg class="icon-small" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <?php echo $product['stock'] == 0 ? 'Out of Stock' : 'Add to Cart'; ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
