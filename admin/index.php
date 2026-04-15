<?php
require_once '../includes/auth.php';
require_once '../includes/products.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$conn = getDBConnection();

// Get statistics
$usersCount = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
$productsCount = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$ordersCount = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$totalRevenue = $conn->query("SELECT SUM(total_amount) as total FROM orders")->fetch_assoc()['total'] ?? 0;

// Get recent orders
$recentOrders = $conn->query("SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PhoneHub</title>
    <link rel="stylesheet" href="css/admin.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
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
            margin-top: 0;
            margin-bottom: 30px;
            border-bottom: 2px solid #FF9900;
            padding-bottom: 15px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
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
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .dashboard-header h1 {
            margin: 0;
        }
        .admin-logout {
            background-color: #dc3545;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 {
            margin-top: 0;
            color: #666;
            font-size: 14px;
        }
        .stat-card .value {
            font-size: 32px;
            font-weight: bold;
            color: #FF9900;
        }
        .stat-card .icon {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .content-section {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .content-section h2 {
            margin-top: 0;
            border-bottom: 2px solid #FF9900;
            padding-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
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
        tr:hover {
            background-color: #f9f9f9;
        }
        .btn {
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            margin-right: 5px;
        }
        .btn-primary {
            background-color: #FF9900;
            color: white;
        }
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        .btn-info {
            background-color: #146EB4;
            color: white;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending {
            background-color: #ffc107;
            color: white;
        }
        .status-processing {
            background-color: #146EB4;
            color: white;
        }
        .status-shipped {
            background-color: #17a2b8;
            color: white;
        }
        .status-delivered {
            background-color: #28a745;
            color: white;
        }
        @media (max-width: 768px) {
            .admin-container {
                grid-template-columns: 1fr;
            }
            .sidebar {
                height: auto;
                position: relative;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <a href="../index.php" style="text-decoration: none; color: white;">
                <h2>📊 PhoneHub Admin</h2>
            </a>
            <ul>
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="products.php">📦 Products</a></li>
                <li><a href="orders.php">📋 Orders</a></li>
                <li><a href="users.php">👥 Users</a></li>
                <li><a href="categories.php">🏷️ Categories</a></li>
                <li><a href="settings.php">⚙️ Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="dashboard-header">
                <h1>📊 Admin Dashboard</h1>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! | <a href="../logout.php" class="admin-logout">Logout</a></span>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon">👥</div>
                    <h3>Total Users</h3>
                    <div class="value"><?php echo $usersCount; ?></div>
                </div>
                <div class="stat-card">
                    <div class="icon">📦</div>
                    <h3>Total Products</h3>
                    <div class="value"><?php echo $productsCount; ?></div>
                </div>
                <div class="stat-card">
                    <div class="icon">📋</div>
                    <h3>Total Orders</h3>
                    <div class="value"><?php echo $ordersCount; ?></div>
                </div>
                <div class="stat-card">
                    <div class="icon">💰</div>
                    <h3>Total Revenue</h3>
                    <div class="value">৳ <?php echo number_format($totalRevenue, 0); ?></div>
                </div>
            </div>

            <!-- Recent Orders Section -->
            <div class="content-section">
                <h2>📋 Recent Orders</h2>
                <?php if ($recentOrders->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $recentOrders->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                <td>৳ <?php echo number_format($order['total_amount'], 2); ?></td>
                                <td><span class="status-badge status-<?php echo strtolower($order['order_status']); ?>"><?php echo ucfirst($order['order_status']); ?></span></td>
                                <td><?php echo date('d-m-Y', strtotime($order['created_at'])); ?></td>
                                <td><a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-info">View</a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No recent orders</p>
                <?php endif; ?>
                <a href="orders.php" class="btn btn-primary" style="margin-top: 15px; display: inline-block;">View All Orders</a>
            </div>

            <!-- Quick Actions -->
            <div class="content-section">
                <h2>⚡ Quick Actions</h2>
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
                    <a href="add-product.php" class="btn btn-primary" style="display: block; text-align: center; padding: 15px;">➕ Add New Product</a>
                    <a href="products.php" class="btn btn-info" style="display: block; text-align: center; padding: 15px;">📦 Manage Products</a>
                    <a href="orders.php" class="btn btn-info" style="display: block; text-align: center; padding: 15px;">📋 Manage Orders</a>
                    <a href="users.php" class="btn btn-info" style="display: block; text-align: center; padding: 15px;">👥 Manage Users</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
