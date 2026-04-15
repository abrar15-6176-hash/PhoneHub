<?php
require_once 'includes/auth.php';

$error = '';
$success = false;
$user_email = '';
$first_name = '';

// Check if there's a pending registration in session
if (!isset($_SESSION['pending_registration'])) {
    $error = 'No pending registration found. Please register first!';
} else {
    $user_email = $_SESSION['pending_registration']['email'];
    $first_name = $_SESSION['pending_registration']['firstName'];
}

// Handle OTP verification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['pending_registration'])) {
    $otp = trim($_POST['otp'] ?? '');
    
    if (empty($otp)) {
        $error = 'Please enter the verification code!';
    } else {
        // Use new completeRegistration function that saves to database after OTP verification
        $verifyResult = completeRegistration($otp);
        if ($verifyResult['success']) {
            $success = true;
            $success_message = '✅ Email verified successfully! Your account has been created and you are logged in.';
        } else {
            $error = $verifyResult['error'] ?? 'Invalid or expired verification code. Please try again.';
        }
    }
}

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - PhoneHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .verify-container {
            max-width: 450px;
            margin: 40px auto;
            background-color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .verify-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .verify-container h1 {
            color: #232F3E;
            margin-bottom: 10px;
        }
        .verify-container p {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .email-info {
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-weight: bold;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #333;
        }
        .otp-input-container {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        .otp-input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            border: 2px solid #ddd;
            border-radius: 6px;
            transition: border-color 0.3s;
        }
        .otp-input:focus {
            outline: none;
            border-color: #FF9900;
            box-shadow: 0 0 5px rgba(255, 153, 0, 0.3);
        }
        #otp {
            width: 100%;
            padding: 15px;
            font-size: 18px;
            letter-spacing: 5px;
            text-align: center;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-weight: bold;
        }
        #otp:focus {
            outline: none;
            border-color: #FF9900;
            box-shadow: 0 0 5px rgba(255, 153, 0, 0.3);
        }
        .btn-verify {
            width: 100%;
            padding: 14px;
            background-color: #FF9900;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .btn-verify:hover {
            background-color: #FF8C00;
        }
        .btn-verify:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
        .timer {
            color: #FF9900;
            font-weight: bold;
            margin-top: 15px;
            font-size: 18px;
        }
        .resend-section {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }
        .btn-resend {
            width: 100%;
            padding: 12px;
            background-color: #f0f0f0;
            color: #333;
            font-weight: bold;
            border: 2px solid #ddd;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s;
        }
        .btn-resend:hover {
            background-color: #e0e0e0;
        }
        .btn-resend:disabled {
            background-color: #f5f5f5;
            color: #999;
            cursor: not-allowed;
            border-color: #ccc;
        }
        .error-message {
            color: #dc3545;
            background-color: #f8d7da;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }
        .success-message {
            color: #155724;
            background-color: #d4edda;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        .info-box {
            background-color: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 14px;
            color: #0c5aa0;
        }
        .countdown {
            color: #FF9900;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-top">
            <div class="header-top-content">
                <span>Welcome to PhoneHub - Premium Phones at Best Prices</span>
            </div>
        </div>
        <div class="header-main">
            <a href="index.php" style="text-decoration: none; color: #FF9900;">
                <div class="logo">📱 PhoneHub</div>
            </a>
        </div>
    </header>

    <div class="verify-container">
        <div class="verify-icon">✉️</div>
        <h1>Verify Your Email</h1>
        <p>We've sent a verification code to your email. Please enter it below to complete registration.</p>

        <?php if ($error): ?>
            <div class="error-message">✗ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-message" style='background-color: #d4edda; border: 2px solid #28a745; color: #155724; padding: 20px; border-radius: 8px; font-size: 18px; font-weight: bold;'>
                ✅ <?php echo htmlspecialchars($success_message); ?><br><br>
                <a href="index.php" style="display: inline-block; margin-top: 15px; padding: 10px 25px; background-color: #28a745; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;'>
                    → Go to Dashboard
                </a>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['pending_registration']) && !$success): ?>
            <div class="email-info">
                📧 <?php echo htmlspecialchars($user_email); ?>
            </div>

            <div class="info-box">
                ℹ️ Check your spam/junk folder if you don't see the email in your inbox.
                <br>The code expires in <strong>15 minutes</strong>.
                <?php if (defined('DEBUG_MODE') && DEBUG_MODE) { ?>
                    <br><strong>💡 Debug Mode:</strong> <a href="otp-debug.php" target="_blank" style="color: #0066cc; text-decoration: underline;">View OTP codes here</a>
                <?php } ?>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label for="otp">Verification Code</label>
                    <input type="text" id="otp" name="otp" placeholder="Enter 6-digit code" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required autocomplete="off">
                    <small style="color: #666; display: block; margin-top: 5px;">Enter the 6-digit code sent to your email</small>
                </div>

                <button type="submit" class="btn-verify">Verify Email</button>
            </form>

            <div class="resend-section">
                <p style="color: #666; margin-bottom: 15px;"><a href="register.php" style="color: #146EB4; text-decoration: none; font-weight: bold;">← Back to Register</a></p>
            </div>
        <?php endif; ?>
    </div>

    <footer style="text-align: center; padding: 20px; color: #999; margin-top: 40px;">
        <p>&copy; 2026 PhoneHub. All rights reserved.</p>
    </footer>

    <script>
        // Auto-format numeric input
        document.getElementById('otp').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
        });

        // Auto-submit when 6 digits are entered (optional)
        document.getElementById('otp').addEventListener('input', function(e) {
            if (this.value.length === 6) {
                // Uncomment to auto-submit
                // this.form.submit();
            }
        });
    </script>
</body>
</html>
