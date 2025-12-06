<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.price, p.image_url
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([getUserId()]);
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) {
    header('Location: products.php');
    exit;
}

$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax = $subtotal * 0.1;
$total = $subtotal + $tax;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'pending')");
        $stmt->execute([getUserId(), $total]);
        $orderId = $pdo->lastInsertId();

        foreach ($cartItems as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);

            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['product_id']]);
        }

        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([getUserId()]);

        $pdo->commit();
        $_SESSION['order_placed'] = true;
        header('Location: checkout_success.php');
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = 'Failed to place order. Please try again.';
    }
}

$pageTitle = 'Checkout - TechStore';
include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Checkout</h1>
        <p>Complete your purchase</p>
    </div>
</div>

<div class="container" style="padding: 2rem 1rem;">
    <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div style="background: white; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); padding: 1.5rem;">
            <h2 style="font-size: 1.25rem; font-weight: bold; color: #0f172a; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
                Payment Information
            </h2>

            <?php if (isset($error)): ?>
            <div class="alert alert-error" style="margin-bottom: 1rem;"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label>Card Number</label>
                <input type="text" placeholder="1234 5678 9012 3456" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>Expiry Date</label>
                    <input type="text" placeholder="MM/YY" required>
                </div>
                <div class="form-group">
                    <label>CVV</label>
                    <input type="text" placeholder="123" required>
                </div>
            </div>

            <div class="form-group">
                <label>Cardholder Name</label>
                <input type="text" placeholder="John Doe" required>
            </div>

            <button type="submit" class="btn-submit" style="margin-top: 1.5rem;">
                Pay $<?php echo number_format($total, 2); ?>
            </button>
        </div>

        <div style="background: white; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); padding: 1.5rem;">
            <h2 style="font-size: 1.25rem; font-weight: bold; color: #0f172a; margin-bottom: 1.5rem;">Order Summary</h2>

            <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #e2e8f0;">
                <?php foreach ($cartItems as $item): ?>
                <div style="display: flex; gap: 1rem;">
                    <div style="width: 64px; height: 64px; background: #f1f5f9; border-radius: 0.5rem; overflow: hidden; flex-shrink: 0;">
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>"
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="flex: 1;">
                        <h3 style="font-weight: 600; color: #0f172a; font-size: 0.875rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            <?php echo htmlspecialchars($item['name']); ?>
                        </h3>
                        <p style="color: #64748b; font-size: 0.875rem;">Qty: <?php echo $item['quantity']; ?></p>
                        <p style="font-weight: 600; color: #06b6d4; font-size: 0.875rem;">
                            $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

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
                    <span>Tax (10%)</span>
                    <span style="font-weight: 600;">$<?php echo number_format($tax, 2); ?></span>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: bold; color: #0f172a;">
                <span>Total</span>
                <span style="color: #06b6d4;">$<?php echo number_format($total, 2); ?></span>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
