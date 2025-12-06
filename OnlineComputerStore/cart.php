<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Shopping Cart - TechStore';
include 'includes/header.php';

$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.description, p.price, p.image_url, p.stock
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([getUserId()]);
$cartItems = $stmt->fetchAll();

$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax = $subtotal * 0.1;
$total = $subtotal + $tax;
?>

<div class="page-header">
    <div class="container">
        <h1>Shopping Cart</h1>
        <p><?php echo count($cartItems); ?> item<?php echo count($cartItems) !== 1 ? 's' : ''; ?> in your cart</p>
    </div>
</div>

<div class="container" style="padding: 2rem 1rem;">
    <?php if (empty($cartItems)): ?>
    <div class="empty-state">
        <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <h2>Your cart is empty</h2>
        <p>Add some products to get started</p>
        <a href="products.php" class="btn-large">Browse Products</a>
    </div>
    <?php else: ?>
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php foreach ($cartItems as $item): ?>
            <div style="background: white; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); padding: 1.5rem; transition: box-shadow 0.3s;">
                <div style="display: flex; gap: 1.5rem;">
                    <div style="width: 128px; height: 128px; background: #f1f5f9; border-radius: 0.5rem; overflow: hidden; flex-shrink: 0;">
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>"
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             style="width: 100%; height: 100%; object-fit: cover;">
                    </div>

                    <div style="flex: 1;">
                        <h3 style="font-size: 1.125rem; font-weight: 600; color: #0f172a; margin-bottom: 0.25rem;">
                            <?php echo htmlspecialchars($item['name']); ?>
                        </h3>
                        <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.75rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?php echo htmlspecialchars($item['description']); ?>
                        </p>
                        <p style="font-size: 1.5rem; font-weight: bold; color: #06b6d4; margin-bottom: 1rem;">
                            $<?php echo number_format($item['price'], 2); ?>
                        </p>

                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <button onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)"
                                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 2px solid #cbd5e1; border-radius: 0.5rem; background: white; cursor: pointer; transition: border-color 0.3s;">
                                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                    </svg>
                                </button>
                                <span style="width: 48px; text-align: center; font-weight: 600;"><?php echo $item['quantity']; ?></span>
                                <button onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)"
                                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 2px solid #cbd5e1; border-radius: 0.5rem; background: white; cursor: pointer; transition: border-color 0.3s;"
                                        <?php echo $item['quantity'] >= $item['stock'] ? 'disabled' : ''; ?>>
                                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>

                            <button onclick="removeCartItem(<?php echo $item['id']; ?>)"
                                    style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; color: #dc2626; background: transparent; border: none; border-radius: 0.5rem; cursor: pointer; transition: background 0.3s;">
                                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Remove
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div>
            <div style="background: white; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); padding: 1.5rem; position: sticky; top: 96px;">
                <h2 style="font-size: 1.25rem; font-weight: bold; color: #0f172a; margin-bottom: 1.5rem;">Order Summary</h2>

                <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #e2e8f0;">
                    <div style="display: flex; justify-content: space-between; color: #64748b;">
                        <span>Subtotal</span>
                        <span style="font-weight: 600;">$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: #64748b;">
                        <span>Shipping</span>
                        <span style="font-weight: 600;">Free</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: #64748b;">
                        <span>Tax</span>
                        <span style="font-weight: 600;">$<?php echo number_format($tax, 2); ?></span>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: bold; color: #0f172a; margin-bottom: 1.5rem;">
                    <span>Total</span>
                    <span style="color: #06b6d4;">$<?php echo number_format($total, 2); ?></span>
                </div>

                <a href="checkout.php" class="btn-primary" style="width: 100%; padding: 0.75rem; text-align: center; display: block; margin-bottom: 0.75rem;">
                    Proceed to Checkout
                </a>

                <a href="products.php" class="btn-secondary" style="width: 100%; padding: 0.75rem; text-align: center; display: block;">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
