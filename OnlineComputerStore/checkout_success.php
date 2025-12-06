<?php
require_once 'config.php';

if (!isLoggedIn() || !isset($_SESSION['order_placed'])) {
    header('Location: index.php');
    exit;
}

unset($_SESSION['order_placed']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Placed - TechStore</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="icon" href="icon.png" type="image/x-icon">
</head>
<body>
    <div style="min-height: 100vh; background: #f8fafc; display: flex; align-items: center; justify-content: center; padding: 1rem;">
        <div style="max-width: 448px; width: 100%;">
            <div style="background: white; border-radius: 1rem; box-shadow: 0 20px 25px rgba(0, 0, 0, 0.1); padding: 2rem; text-align: center;">
                <div style="width: 80px; height: 80px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <svg style="width: 48px; height: 48px; color: #059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 style="font-size: 1.875rem; font-weight: bold; color: #0f172a; margin-bottom: 0.75rem;">Order Placed Successfully!</h1>
                <p style="color: #64748b; margin-bottom: 2rem; line-height: 1.75;">
                    Thank you for your purchase. Your order has been confirmed and will be processed shortly.
                </p>
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <a href="orders.php" class="btn-primary" style="width: 100%; padding: 0.75rem; text-align: center; display: block;">
                        View My Orders
                    </a>
                    <a href="index.php" class="btn-secondary" style="width: 100%; padding: 0.75rem; text-align: center; display: block;">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
