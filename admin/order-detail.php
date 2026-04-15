<?php
require_once '../includes/auth.php';
require_once '../includes/products.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: orders.php');
    exit();
}

$orderId = intval($_GET['id']);
$order = getOrderDetails($orderId);
$orderItems = getOrderItems($orderId);

if (!$order) {
    header('Location: orders.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Detail - PhoneHub Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background-color: #232F3E;
            color: white;
            padding: 20px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar h2 {
            margin-bottom: 30px;
            border-bottom: 2px solid #FF9900;
            padding-bottom: 15px;
        }
        .sidebar ul {
            list-style: none;
        }
        .sidebar li {
            margin-bottom: 10px;
        }
        .sidebar a {
            display: block;
            padding: 12px 15px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background-color: #FF9900;
        }
        .main-content {
            padding: 30px;
        }
        .header {
            margin-bottom: 30px;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .detail-section {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .detail-section h3 {
            margin-top: 0;
            margin-bottom: 15px;
            border-bottom: 2px solid #FF9900;
            padding-bottom: 10px;
        }
        .detail-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: bold;
            color: #666;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 4px;
            font-weight: bold;
            color: white;
        }
        .status-pending {
            background-color: #ffc107;
        }
        .status-processing {
            background-color: #146EB4;
        }
        .status-shipped {
            background-color: #17a2b8;
        }
        .status-delivered {
            background-color: #28a745;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #f0f0f0;
            padding: 15px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #ddd;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        .btn {
            padding: 10px 20px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
        }
        .btn-primary {
            background-color: #FF9900;
            color: white;
        }
        .btn-info {
            background-color: #146EB4;
            color: white;
        }
        select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        @media (max-width: 768px) {
            .detail-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <a href="../index.php" style="text-decoration: none; color: white;">
                <h2>📊 PhoneHub Admin</h2>
            </a>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="products.php">📦 Products</a></li>
                <li><a href="orders.php" class="active">📋 Orders</a></li>
                <li><a href="users.php">👥 Users</a></li>
                <li><a href="categories.php">🏷️ Categories</a></li>
                <li><a href="settings.php">⚙️ Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>📋 Order #<?php echo $order['id']; ?></h1>
                <a href="orders.php" style="color: #146EB4; text-decoration: none;">← Back to Orders</a>
            </div>

            <div class="detail-grid">
                <!-- Order Information -->
                <div class="detail-section">
                    <h3>📦 Order Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">Order ID:</span>
                        <span>#<?php echo $order['id']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Order Date:</span>
                        <span><?php echo date('d-m-Y H:i:s', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Total Amount:</span>
                        <span style="font-size: 18px; font-weight: bold; color: #FF9900;">৳ <?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Payment Method:</span>
                        <span>Cash on Delivery</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span><span class="status-badge status-<?php echo strtolower($order['order_status']); ?>"><?php echo ucfirst($order['order_status']); ?></span></span>
                    </div>
                    <div style="margin-top: 30px;">
                        <label for="status">Update Status:</label>
                        <select id="status" style="margin-top: 10px; margin-right: 10px;">
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <button class="btn btn-primary" onclick="updateStatus()">Update</button>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="detail-section">
                    <h3>👤 Customer Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span><?php echo htmlspecialchars($order['username']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span><?php echo htmlspecialchars($order['email']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Phone:</span>
                        <span><?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Shipping Address:</span>
                        <span><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></span>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="detail-section" style="margin-top: 30px;">
                <h3>📦 Order Items</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderItems as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>৳ <?php echo number_format($item['price'], 2); ?></td>
                            <td>৳ <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="text-align: right; margin-top: 20px; font-size: 18px; font-weight: bold;">
                    Total: ৳ <?php echo number_format($order['total_amount'], 2); ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateStatus() {
            const status = document.getElementById('status').value;
            const orderId = <?php echo $order['id']; ?>;
            
            fetch('../process_update_order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'order_id=' + orderId + '&status=' + status
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Order status updated successfully');
                    location.reload();
                } else {
                    alert('Failed to update order status');
                }
            });
        }
    </script>
</body>
</html>
