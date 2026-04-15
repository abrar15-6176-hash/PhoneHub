<?php
/**
 * Test Email Viewer - View OTP codes sent in test mode
 * This page is only accessible in test/development mode
 */

require_once 'includes/email_config.php';

// Check if in test mode
$testMode = defined('SMTP_PROVIDER') && SMTP_PROVIDER === 'test';

if (!$testMode) {
    echo "<h1>Error</h1>";
    echo "<p>This page is only available in TEST MODE.</p>";
    echo "<p>To enable test mode, set SMTP_PROVIDER = 'test' in includes/email_config.php</p>";
    exit;
}

// Get log file
$logFile = 'logs/email-test.log';
$emails = [];

if (file_exists($logFile)) {
    $content = file_get_contents($logFile);
    $entries = explode("============================================================", $content);
    $emails = array_filter($entries, function($entry) { return !empty(trim($entry)); });
} else {
    $emails = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Email Viewer</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #333;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        .mode-badge {
            display: inline-block;
            background: #FFC107;
            color: #333;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
            margin-top: 10px;
        }
        .no-emails {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        .no-emails p {
            font-size: 16px;
            margin-bottom: 10px;
        }
        .email-entry {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            background: #f9f9f9;
            transition: all 0.3s;
        }
        .email-entry:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            background: #fff;
        }
        .email-header {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .email-field {
            font-size: 13px;
        }
        .email-field label {
            font-weight: bold;
            color: #667eea;
            display: block;
            margin-bottom: 3px;
        }
        .email-field value {
            display: block;
            color: #333;
            word-break: break-all;
        }
        .otp-code {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 5px;
            font-family: 'Courier New', monospace;
            text-align: center;
            min-width: 250px;
        }
        .copy-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin-top: 10px;
            transition: all 0.3s;
        }
        .copy-btn:hover {
            background: #764ba2;
        }
        .copy-btn.copied {
            background: #28a745;
        }
        .instructions {
            background: #E3F2FD;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 30px;
            color: #1565C0;
            font-size: 14px;
            line-height: 1.6;
        }
        .timestamp {
            color: #999;
            font-size: 12px;
        }
        .refresh-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            float: right;
            transition: all 0.3s;
        }
        .refresh-btn:hover {
            background: #218838;
        }
        .clear-btn {
            background: #DC3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 10px;
            transition: all 0.3s;
        }
        .clear-btn:hover {
            background: #C82333;
        }
        .actions {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .back-link {
            display: inline-block;
            color: #667eea;
            text-decoration: none;
            margin-top: 20px;
            font-size: 14px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📧 Test Email Viewer</h1>
            <p>View verification codes sent in test mode</p>
            <div class="mode-badge">⚡ TEST MODE ACTIVE</div>
        </div>

        <div class="instructions">
            <strong>📋 How to use:</strong>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li>Register a new account at <a href="register.php" style="color: #1565C0; text-decoration: underline;">register.php</a></li>
                <li>The OTP code will appear below automatically</li>
                <li>Copy the code and use it in the verification form</li>
                <li>Click "Copy" button or select the code manually</li>
            </ul>
        </div>

        <?php if (count($emails) > 0): ?>
            <div class="actions">
                <form method="POST" style="display: inline;">
                    <button type="submit" name="clear_logs" class="clear-btn" onclick="return confirm('Clear all test emails? This cannot be undone.');">Clear All Emails</button>
                </form>
                <button class="refresh-btn" onclick="location.reload();">↻ Refresh</button>
            </div>

            <?php foreach (array_reverse($emails) as $email): ?>
                <?php 
                    $lines = array_filter(array_map('trim', explode("\n", $email)));
                    $emailData = [];
                    foreach ($lines as $line) {
                        if (strpos($line, ':') !== false) {
                            list($key, $value) = explode(':', $line, 2);
                            $emailData[trim($key)] = trim($value);
                        }
                    }
                ?>
                <?php if (!empty($emailData)): ?>
                    <div class="email-entry">
                        <div class="email-header">
                            <div class="email-field">
                                <label>📧 To:</label>
                                <value><?php echo htmlspecialchars($emailData['To'] ?? 'N/A'); ?></value>
                            </div>
                            <div class="email-field">
                                <label>👤 User:</label>
                                <value><?php echo htmlspecialchars($emailData['User'] ?? 'N/A'); ?></value>
                            </div>
                        </div>

                        <div style="text-align: center; margin: 20px 0;">
                            <div style="font-size: 12px; color: #999; margin-bottom: 10px;">Verification Code:</div>
                            <div class="otp-code" onclick="copyToClipboard(this)">
                                <?php echo htmlspecialchars($emailData['OTP Code'] ?? '000000'); ?>
                            </div>
                            <button class="copy-btn" onclick="copyCode('<?php echo htmlspecialchars($emailData['OTP Code'] ?? '000000'); ?>')">📋 Copy Code</button>
                        </div>

                        <div style="text-align: center; font-size: 12px; color: #999;">
                            <span class="timestamp"><?php echo htmlspecialchars($emailData['Date'] ?? 'N/A'); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

        <?php else: ?>
            <div class="no-emails">
                <p>📨 No test emails yet</p>
                <p style="font-size: 14px;">Register a new account to see verification codes here</p>
            </div>
        <?php endif; ?>

        <div class="actions">
            <a href="register.php" class="back-link">← Back to Registration</a>
        </div>
    </div>

    <script>
        function copyCode(code) {
            navigator.clipboard.writeText(code).then(() => {
                alert('✓ Code copied: ' + code);
            }).catch(err => {
                console.error('Failed to copy:', err);
                prompt('Copy this code:', code);
            });
        }

        function copyToClipboard(element) {
            const code = element.textContent.trim();
            navigator.clipboard.writeText(code).then(() => {
                const btn = element.nextElementSibling;
                btn.textContent = '✓ Copied!';
                btn.classList.add('copied');
                setTimeout(() => {
                    btn.textContent = '📋 Copy Code';
                    btn.classList.remove('copied');
                }, 2000);
            });
        }
    </script>
</body>
</html>

<?php
// Handle clear logs
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_logs'])) {
    if (file_exists($logFile)) {
        unlink($logFile);
        echo "<script>alert('All test emails cleared!'); location.reload();</script>";
    }
}
?>
