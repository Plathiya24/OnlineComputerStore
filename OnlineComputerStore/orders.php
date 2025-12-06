<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'My Orders - TechStore';
include 'includes/header.php';

$stmt = $pdo->prepare("
    SELECT o.*,
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
    FROM orders o
    WHERE o.user_id = ?
    ORDER BY o.order_date DESC
");
$stmt->execute([getUserId()]);
$orders = $stmt->fetchAll();
?>

<div class="page-header">
    <div class="container">
        <h1>My Orders</h1>
        <p>View your order history</p>
    </div>
</div>

<div class="container" style="padding: 2rem 1rem;">
    <?php if (empty($orders)): ?>
    <div class="empty-state">
        <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
        <h2>No orders yet</h2>
        <p>Start shopping to see your orders here</p>
        <a href="products.php" class="btn-large">Browse Products</a>
    </div>
    <?php else: ?>
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        <?php foreach ($orders as $order): ?>
        <?php
        $statusColors = [
            'pending' => ['bg' => '#fef3c7', 'text' => '#92400e'],
            'processing' => ['bg' => '#dbeafe', 'text' => '#1e3a8a'],
            'completed' => ['bg' => '#d1fae5', 'text' => '#065f46'],
            'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b']
        ];
        $color = $statusColors[$order['status']] ?? ['bg' => '#f1f5f9', 'text' => '#334155'];
        ?>
        <div style="background: white; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); overflow: hidden;">
            <div style="padding: 1.5rem; cursor: pointer; transition: background 0.3s;" onclick="this.nextElementSibling.style.display = this.nextElementSibling.style.display === 'none' ? 'block' : 'none'">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                            <h3 style="font-size: 1.125rem; font-weight: 600; color: #0f172a;">
                                Order #<?php echo substr($order['id'], 0, 8); ?>
                            </h3>
                            <span style="padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; background: <?php echo $color['bg']; ?>; color: <?php echo $color['text']; ?>;">
                                <?php echo $order['status']; ?>
                            </span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 1rem; font-size: 0.875rem; color: #64748b;">
                            <span><?php echo date('F j, Y', strtotime($order['order_date'])); ?></span>
                            <span>•</span>
                            <span><?php echo $order['item_count']; ?> item<?php echo $order['item_count'] !== 1 ? 's' : ''; ?></span>
                            <span>•</span>
                            <span style="font-weight: 600; color: #06b6d4;">$<?php echo number_format($order['total_price'], 2); ?></span>
                        </div>
                    </div>
                    <svg style="width: 24px; height: 24px; color: #94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>

            <div style="display: none; border-top: 1px solid #e2e8f0; padding: 1.5rem; background: #f8fafc;">
                <h4 style="font-weight: 600; color: #0f172a; margin-bottom: 1rem;">Order Items</h4>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php
                    $stmt = $pdo->prepare("
                        SELECT oi.*, p.name, p.image_url
                        FROM order_items oi
                        JOIN products p ON oi.product_id = p.id
                        WHERE oi.order_id = ?
                    ");
                    $stmt->execute([$order['id']]);
                    $items = $stmt->fetchAll();

                    foreach ($items as $item):
                    ?>
                    <div style="display: flex; gap: 1rem; background: white; padding: 1rem; border-radius: 0.5rem;">
                        <div style="width: 80px; height: 80px; background: #f1f5f9; border-radius: 0.5rem; overflow: hidden; flex-shrink: 0;">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>"
                                 alt="<?php echo htmlspecialchars($item['name']); ?>"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div style="flex: 1;">
                            <h5 style="font-weight: 600; color: #0f172a; margin-bottom: 0.25rem;">
                                <?php echo htmlspecialchars($item['name']); ?>
                            </h5>
                            <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                Quantity: <?php echo $item['quantity']; ?>
                            </p>
                            <p style="font-weight: 600; color: #06b6d4;">
                                $<?php echo number_format($item['price'], 2); ?> each
                            </p>
                        </div>
                        <div style="text-align: right;">
                            <p style="font-weight: bold; color: #0f172a;">
                                $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
