<?php
require_once 'includes/auth.php';

$error = '';
$needs_verification_user_id = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $result = loginUser($username, $password);
    
    if ($result['success']) {
        header('Location: index.php');
        exit();
    } else {
        if ($result['user_id']) {
            $needs_verification_user_id = $result['user_id'];
            $error = $result['message'] . ' <a href="verify-email.php?user_id=' . $result['user_id'] . '" style="color: #0066cc;">Go to verification page</a>';
        } else {
            $error = $result['message'];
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
    <title>Login - PhoneHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .auth-container {
            max-width: 400px;
            margin: 50px auto;
            background-color: white;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .auth-container h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #232F3E;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #FF9900;
            box-shadow: 0 0 5px rgba(255, 153, 0, 0.3);
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: #FF9900;
            color: white;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }
        .btn-login:hover {
            background-color: #FF8C00;
        }
        .auth-link {
            text-align: center;
            margin-top: 20px;
        }
        .auth-link a {
            color: #146EB4;
            text-decoration: none;
            font-weight: bold;
        }
        .auth-link a:hover {
            text-decoration: underline;
        }
        .error-message {
            color: #dc3545;
            background-color: #f8d7da;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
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
        </div>
    </header>

    <div class="auth-container">
        <h1>Login</h1>
        <?php if (isset($error) && !empty($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
        <div class="auth-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>

    <footer style="margin-top: 50px;">
        <div class="footer-bottom" style="padding: 20px;">
            <p>&copy; 2024 DiuPhone. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
