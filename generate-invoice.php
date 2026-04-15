<?php
require_once 'includes/auth.php';
require_once 'includes/products.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$orderId = intval($_GET['id']);
$order = getOrderDetails($orderId);
$orderItems = getOrderItems($orderId);

if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    header('Location: index.php');
    exit();
}

$user = getUserProfile($_SESSION['user_id']);

// Calculate totals
$conn = getDBConnection();
$subtotal = 0;
$tax = 0;
$shipping = 0;

// Calculate subtotal from order items
if ($orderItems && count($orderItems) > 0) {
    foreach ($orderItems as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    $tax = ($subtotal * 18) / 100;
    $shipping = $subtotal > 999 ? 0 : 100;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $order['id']; ?> - PhoneHub</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f5f5f5;
        }
        .invoice-container {
            max-width: 900px;
            margin: 20px auto;
            padding: 40px;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 5px;
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #FF9900;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-logo {
            font-size: 32px;
            font-weight: bold;
            color: #FF9900;
        }
        .company-name {
            font-size: 28px;
            font-weight: bold;
            color: #232F3E;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-title h1 {
            font-size: 24px;
            color: #232F3E;
            margin-bottom: 5px;
        }
        .invoice-title p {
            color: #666;
            font-size: 14px;
        }
        .invoice-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        .detail-section h3 {
            color: #232F3E;
            margin-bottom: 10px;
            font-size: 14px;
            text-transform: uppercase;
            border-bottom: 2px solid #FF9900;
            padding-bottom: 8px;
        }
        .detail-section p {
            margin-bottom: 8px;
            font-size: 14px;
        }
        .detail-section strong {
            display: block;
            color: #232F3E;
            margin-bottom: 5px;
        }
        .order-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        .order-info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
        }
        .order-info-item strong {
            color: #232F3E;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        thead {
            background-color: #232F3E;
            color: white;
        }
        th {
            padding: 15px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .summary {
            width: 100%;
            max-width: 400px;
            margin-left: auto;
            margin-bottom: 40px;
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow: hidden;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
        }
        .summary-row:last-child {
            border-bottom: none;
            background-color: #FF9900;
            color: white;
            font-weight: bold;
            font-size: 16px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        .footer p {
            margin-bottom: 5px;
        }
        .print-button {
            text-align: center;
            margin-bottom: 20px;
        }
        .print-button button {
            background-color: #28a745;
            color: white;
            padding: 10px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }
        .print-button button:hover {
            background-color: #218838;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
                background: white;
            }
            .invoice-container {
                margin: 0;
                padding: 20px;
                box-shadow: none;
                border-radius: 0;
            }
            .print-button {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="print-button">
        <button onclick="window.print()">🖨️ Print / Save as PDF</button>
        <button onclick="window.history.back()" style="background-color: #666; margin-left: 10px;">← Back</button>
    </div>

    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div>
                <div class="company-logo">📱</div>
                <div class="company-name">PhoneHub</div>
            </div>
            <div class="invoice-title">
                <h1>INVOICE</h1>
                <p>Order #<?php echo $order['id']; ?></p>
            </div>
        </div>

        <!-- Customer & Order Info -->
        <div class="invoice-details">
            <div class="detail-section">
                <h3>Bill To:</h3>
                <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
                <p><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></p>
            </div>
            <div class="detail-section">
                <h3>Shipping To:</h3>
                <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
            </div>
        </div>

        <!-- Order Info -->
        <div class="order-info">
            <div>
                <div class="order-info-item">
                    <strong>Order Date:</strong>
                    <span><?php echo date('d-m-Y', strtotime($order['created_at'])); ?></span>
                </div>
                <div class="order-info-item">
                    <strong>Order Time:</strong>
                    <span><?php echo date('H:i A', strtotime($order['created_at'])); ?></span>
                </div>
            </div>
            <div>
                <div class="order-info-item">
                    <strong>Order Status:</strong>
                    <span style="color: #ffc107; font-weight: bold;">
                        <?php 
                        $status = strtoupper($order['status'] ?? 'Pending');
                        echo $status;
                        ?>
                    </span>
                </div>
                <div class="order-info-item">
                    <strong>Payment Method:</strong>
                    <span>Cash on Delivery</span>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <table>
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orderItems as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td class="text-right">৳ <?php echo number_format($item['price'], 2); ?></td>
                    <td class="text-right"><?php echo $item['quantity']; ?></td>
                    <td class="text-right">৳ <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Summary -->
        <div class="summary">
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>৳ <?php echo number_format($subtotal, 2); ?></span>
            </div>
            <div class="summary-row">
                <span>Tax (18%):</span>
                <span>৳ <?php echo number_format($tax, 2); ?></span>
            </div>
            <div class="summary-row">
                <span>Shipping:</span>
                <span>৳ <?php echo number_format($shipping, 2); ?></span>
            </div>
            <div class="summary-row">
                <span>TOTAL AMOUNT:</span>
                <span>৳ <?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Thank you for your purchase!</strong></p>
            <p>PhoneHub - Bangladesh's Premium Phone Store</p>
            <p>📞 Support: +880-1800-PHONEHUB | 📧 support@phonehub.com</p>
            <p>🔒 This invoice was generated automatically. No signature required.</p>
            <p style="margin-top: 15px; border-top: 1px solid #ddd; padding-top: 15px;">
                Generated on: <?php echo date('d-m-Y H:i:s'); ?>
            </p>
        </div>
    </div>
</body>
</html>
