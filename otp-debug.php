<?php
require_once 'includes/auth.php';

// Only show in debug mode
if (!defined('DEBUG_MODE') || !DEBUG_MODE) {
    die('Debug mode is disabled');
}

// Get current pending OTP from session
$currentOTP = null;
$currentEmail = null;
if (isset($_SESSION['pending_registration'])) {
    $currentOTP = $_SESSION['pending_registration']['otp'];
    $currentEmail = $_SESSION['pending_registration']['email'];
}

// Get latest OTP entries from log file
$logFile = __DIR__ . '/otp_debug.log';
$otpEntries = array();

if (file_exists($logFile)) {
    $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $otpEntries = array_slice($lines, -20); // Last 20 entries
    $otpEntries = array_reverse($otpEntries); // Most recent first
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Debug - PhoneHub</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 30px;
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #FF9900;
            padding-bottom: 15px;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .otp-log {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
            margin: 20px 0;
        }
        .otp-entry {
            background: white;
            border-left: 4px solid #FF9900;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 3px;
        }
        .otp-time {
            color: #666;
            font-size: 12px;
        }
        .otp-email {
            font-weight: bold;
            color: #333;
            margin: 5px 0;
        }
        .otp-code {
            background: #e7f3ff;
            border: 1px solid #2196F3;
            padding: 10px;
            border-radius: 3px;
            margin-top: 8px;
            font-family: monospace;
            font-size: 18px;
            color: #0c5aa0;
        }
        .copy-btn {
            background: #FF9900;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            margin-left: 10px;
        }
        .copy-btn:hover {
            background: #FF8C00;
        }
        .info {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-link:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 OTP Debug Console</h1>
        
        <div class="warning">
            ⚠️ <strong>Debug Mode Enabled</strong> - This page should only be visible during development/testing.
            Disable DEBUG_MODE in includes/email_config.php for production.
        </div>

        <div class="info">
            ℹ️ Since email might not be configured on your local system, this page displays the OTP codes sent during registration.
            The codes are only shown here for testing purposes.
        </div>

        <?php if ($currentOTP): ?>
            <div style="background: #d4edda; border: 3px solid #28a745; padding: 20px; border-radius: 8px; margin: 20px 0;">
                <h2 style="margin-top: 0; color: #155724;">✅ CURRENT ACTIVE OTP</h2>
                <p style="color: #155724; font-size: 16px;"><strong>Email:</strong> <?php echo htmlspecialchars($currentEmail); ?></p>
                <div style="background: white; border: 2px solid #28a745; padding: 15px; border-radius: 5px; margin: 10px 0; text-align: center;">
                    <div style="font-size: 14px; color: #666; margin-bottom: 8px;">Your Verification Code:</div>
                    <div style="font-size: 48px; font-weight: bold; color: #28a745; letter-spacing: 8px; font-family: 'Courier New', monospace;">
                        <?php echo $currentOTP; ?>
                    </div>
                </div>
                <p style="color: #155724; font-size: 14px; margin: 10px 0;">✓ Copy this code and paste it in the verification form</p>
                <p style="color: #155724; font-size: 12px; margin: 5px 0;">⏱️ Code will expire in 15 minutes</p>
            </div>
        <?php else: ?>
            <div style="background: #fff3cd; border: 1px solid #ffc107; color: #856404; padding: 15px; border-radius: 5px; margin: 20px 0;">
                ℹ️ <strong>No pending registration</strong> - Please complete registration first
            </div>
        <?php endif; ?>

        <h2>Recent OTP Codes</h2>
        
        <div class="otp-log">
            <?php if (empty($otpEntries)): ?>
                <p style="color: #999; text-align: center;">No OTP entries yet. Register a new account to generate an OTP.</p>
            <?php else: ?>
                <?php foreach ($otpEntries as $entry): 
                    // Parse the log entry
                    // Format: YYYY-MM-DD HH:mm:ss - User: email (ID: id) - OTP: code
                    if (preg_match('/(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}) - User: (.+?) \(ID: (\d+)\) - OTP: (.+)/', $entry, $matches)) {
                        $time = $matches[1];
                        $email = $matches[2];
                        $userId = $matches[3];
                        $otp = $matches[4];
                    ?>
                    <div class="otp-entry">
                        <div class="otp-time">📅 <?php echo htmlspecialchars($time); ?></div>
                        <div class="otp-email">👤 <?php echo htmlspecialchars($email); ?> (ID: <?php echo htmlspecialchars($userId); ?>)</div>
                        <div class="otp-code">
                            OTP: <strong><?php echo htmlspecialchars($otp); ?></strong>
                            <button class="copy-btn" onclick="copyToClipboard('<?php echo $otp; ?>')">Copy</button>
                        </div>
                    </div>
                    <?php }
                endforeach; ?>
            <?php endif; ?>
        </div>

        <h2>How to Test:</h2>
        <ol>
            <li>Go to <a href="register.php" target="_blank">Register Page</a></li>
            <li>Fill in all the registration details</li>
            <li>Click "Create Account"</li>
            <li>You'll be redirected to the verification page</li>
            <li>Copy the OTP code from above and paste it on the verification page</li>
            <li>Click "Verify Email"</li>
            <li>You should now be logged in!</li>
        </ol>

        <h2>Test Accounts:</h2>
        <p><strong>Admin Account:</strong></p>
        <ul>
            <li>Username: admin</li>
            <li>Password: admin123</li>
            <li><a href="login.php" target="_blank">Login</a> | <a href="admin/index.php" target="_blank">Admin Panel</a></li>
        </ul>

        <a href="index.php" class="back-link">← Back to Home</a>
    </div>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('OTP copied to clipboard: ' + text);
            }, function(err) {
                console.error('Could not copy text: ', err);
            });
        }
    </script>
</body>
</html>
