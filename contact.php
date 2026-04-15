<?php
require_once 'includes/auth.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message_text = $_POST['message'] ?? '';
    
    if ($name && $email && $message_text) {
        // In a real application, you would send this to the database or via email
        $message = 'Thank you for contacting us! We will get back to you soon.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - PhoneHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin: 30px 0;
        }
        .contact-form {
            background-color: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .contact-info {
            background-color: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .contact-info h3 {
            margin-top: 20px;
            margin-bottom: 15px;
            border-bottom: 2px solid #FF9900;
            padding-bottom: 10px;
        }
        .message {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        @media (max-width: 768px) {
            .contact-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-top">
            <div class="header-top-content">
                <span>Welcome to PhoneHub</span>
            </div>
        </div>
        <div class="header-main">
            <a href="index.php" style="text-decoration: none; color: #FF9900;">
                <div class="logo">📱 PhoneHub</div>
            </a>
            <div class="header-links">
                <a href="shop.php">Shop</a>
                <a href="index.php">Home</a>
                <?php if (isLoggedIn()): ?>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="container">
        <h1 style="margin: 30px 0;">📞 Contact Us</h1>

        <div class="contact-container">
            <!-- Contact Form -->
            <div class="contact-form">
                <h2>Send us a Message</h2>
                <?php if ($message): ?>
                    <div class="message"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="contact-info">
                <h2>Get In Touch</h2>
                
                <h3>📍 Address</h3>
                <p>
                    PhoneHub Head Office<br>
                    123 E-Commerce Street<br>
                    Dhaka, 1207<br>
                    Bangladesh
                </p>

                <h3>📞 Phone</h3>
                <p>
                    <strong>Customer Care:</strong> +880-1800-DIUPHONE (3486-7466)<br>
                    <strong>Business Enquiry:</strong> +880-2-XXXX-XXXX<br>
                    <strong>Toll Free:</strong> 1800-PHONE-HUB
                </p>

                <h3>📧 Email</h3>
                <p>
                    <strong>Support:</strong> support@phonehub.com<br>
                    <strong>Business:</strong> business@phonehub.com<br>
                    <strong>Press:</strong> press@phonehub.com
                </p>

                <h3>🕒 Working Hours</h3>
                <p>
                    <strong>Monday - Friday:</strong> 10:00 AM - 7:00 PM<br>
                    <strong>Saturday:</strong> 10:00 AM - 6:00 PM<br>
                    <strong>Sunday:</strong> Closed
                </p>

                <h3>💬 Live Support</h3>
                <p>
                    Chat with our support team available 24/7 for immediate assistance
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-bottom">
            <p>&copy; 2024 DiuPhone. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
