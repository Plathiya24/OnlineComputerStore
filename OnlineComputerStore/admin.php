<?php
require_once 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: index.php');
    exit;
}

$activeTab = $_GET['tab'] ?? 'products';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_product' || $_POST['action'] === 'edit_product') {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $image_url = $_POST['image_url'];
        $category = $_POST['category'];
        $stock = $_POST['stock'];

        if ($_POST['action'] === 'add_product') {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image_url, category, stock) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $image_url, $category, $stock]);
        } else {
            $productId = $_POST['product_id'];
            $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, image_url = ?, category = ?, stock = ? WHERE id = ?");
            $stmt->execute([$name, $description, $price, $image_url, $category, $stock, $productId]);
        }

        header('Location: admin.php?tab=products');
        exit;
    }
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();

$stmt = $pdo->query("
    SELECT o.*, u.name as user_name,
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.order_date DESC
");
$orders = $stmt->fetchAll();

$pageTitle = 'Admin Dashboard - TechStore';
include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Admin Dashboard</h1>
        <p>Manage products and orders</p>
    </div>
</div>

<div class="container" style="padding: 2rem 1rem;">
    <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
        <a href="?tab=products" class="<?php echo $activeTab === 'products' ? 'btn-primary' : 'btn-secondary'; ?>" style="padding: 0.75rem 1.5rem; text-decoration: none;">
            Products (<?php echo count($products); ?>)
        </a>
        <a href="?tab=orders" class="<?php echo $activeTab === 'orders' ? 'btn-primary' : 'btn-secondary'; ?>" style="padding: 0.75rem 1.5rem; text-decoration: none;">
            Orders (<?php echo count($orders); ?>)
        </a>
    </div>

    <?php if ($activeTab === 'products'): ?>
        <div style="margin-bottom: 1.5rem;">
            <button onclick="document.getElementById('productModal').style.display='flex'; document.getElementById('modalTitle').textContent='Add Product'; document.getElementById('productForm').reset(); document.getElementById('productAction').value='add_product'; document.getElementById('productId').value='';"
                    class="btn-primary" style="padding: 0.75rem 1.5rem;">
                <svg style="width: 20px; height: 20px; display: inline; vertical-align: middle; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Product
            </button>
        </div>

        <div class="products-grid">
            <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                        <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                        <span style="font-size: 0.875rem; color: #64748b;">Stock: <?php echo $product['stock']; ?></span>
                    </div>
                    <div class="product-actions">
                        <button onclick="editProduct(<?php echo htmlspecialchars(json_encode($product)); ?>)" class="btn-secondary">
                            <svg style="width: 16px; height: 16px; display: inline; vertical-align: middle;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit
                        </button>
                        <button onclick="deleteProduct(<?php echo $product['id']; ?>)" style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.5rem 1rem; background: #dc2626; color: white; border: none; border-radius: 0.5rem; cursor: pointer; transition: background 0.3s;">
                            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php foreach ($orders as $order): ?>
            <div style="background: white; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); padding: 1.5rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                    <div>
                        <h3 style="font-size: 1.125rem; font-weight: 600; color: #0f172a;">
                            Order #<?php echo substr($order['id'], 0, 8); ?>
                        </h3>
                        <p style="font-size: 0.875rem; color: #64748b;">
                            Customer: <?php echo htmlspecialchars($order['user_name']); ?>
                        </p>
                        <p style="font-size: 0.875rem; color: #64748b;">
                            <?php echo date('F j, Y', strtotime($order['order_date'])); ?>
                        </p>
                    </div>
                    <div style="text-align: right;">
                        <p style="font-size: 1.5rem; font-weight: bold; color: #06b6d4;">
                            $<?php echo number_format($order['total_price'], 2); ?>
                        </p>
                        <span style="display: inline-block; padding: 0.25rem 0.75rem; background: #fef3c7; color: #92400e; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; margin-top: 0.5rem;">
                            <?php echo $order['status']; ?>
                        </span>
                    </div>
                </div>
                <div>
                    <h4 style="font-weight: 600; color: #0f172a; margin-bottom: 0.5rem;">Items:</h4>
                    <?php
                    $stmt = $pdo->prepare("
                        SELECT oi.*, p.name
                        FROM order_items oi
                        JOIN products p ON oi.product_id = p.id
                        WHERE oi.order_id = ?
                    ");
                    $stmt->execute([$order['id']]);
                    $items = $stmt->fetchAll();

                    foreach ($items as $item):
                    ?>
                    <div style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.875rem; padding: 0.5rem 0;">
                        <svg style="width: 16px; height: 16px; color: #94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span style="color: #334155;">
                            <?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?>
                        </span>
                        <span style="color: #64748b;">
                            $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div id="productModal" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; z-index: 9999; padding: 1rem;">
    <div style="background: white; border-radius: 1rem; box-shadow: 0 20px 25px rgba(0, 0, 0, 0.1); max-width: 42rem; width: 100%; max-height: 90vh; overflow-y: auto;">
        <div style="padding: 1.5rem; border-bottom: 1px solid #e2e8f0;">
            <h2 id="modalTitle" style="font-size: 1.5rem; font-weight: bold; color: #0f172a;">Add Product</h2>
        </div>
        <form id="productForm" method="POST" style="padding: 1.5rem;">
            <input type="hidden" name="action" id="productAction" value="add_product">
            <input type="hidden" name="product_id" id="productId">

            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" id="productName" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="productDescription" rows="3" style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: border-color 0.3s; resize: vertical;" required></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" step="0.01" name="price" id="productPrice" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" id="productStock" required>
                </div>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" id="productCategory" style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: border-color 0.3s;" required>
                    <option value="desktops">Desktops</option>
                    <option value="laptops">Laptops</option>
                    <option value="graphic_cards">Graphics Cards</option>
                    <option value="memory">Memory</option>
                    <option value="accessories">Accessories</option>
                </select>
            </div>

            <div class="form-group">
                <label>Image URL</label>
                <input type="url" name="image_url" id="productImageUrl" required>
            </div>

            <div style="display: flex; gap: 0.75rem; padding-top: 1rem;">
                <button type="submit" class="btn-primary" style="flex: 1; padding: 0.75rem;">Save Product</button>
                <button type="button" onclick="document.getElementById('productModal').style.display='none'" class="btn-secondary" style="flex: 1; padding: 0.75rem;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function editProduct(product) {
    document.getElementById('productModal').style.display = 'flex';
    document.getElementById('modalTitle').textContent = 'Edit Product';
    document.getElementById('productAction').value = 'edit_product';
    document.getElementById('productId').value = product.id;
    document.getElementById('productName').value = product.name;
    document.getElementById('productDescription').value = product.description;
    document.getElementById('productPrice').value = product.price;
    document.getElementById('productStock').value = product.stock;
    document.getElementById('productCategory').value = product.category;
    document.getElementById('productImageUrl').value = product.image_url;
}
</script>

<?php include 'includes/footer.php'; ?>
