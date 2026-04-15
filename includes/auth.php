<?php
// Session handling and authentication functions

session_start();

require_once __DIR__ . '/email_config.php';
require_once __DIR__ . '/email_service.php';

// ═══════════════════════════════════════════════════════════════
// SECURITY & CONSTANTS
// ═══════════════════════════════════════════════════════════════

// Secret salt for hashing OTP (keep this secret in production)
define('SECRET_SALT', 'PhoneHub_OTP_Secret_2026_' . md5('phonehub-ecommerce-verified-2026'));

// Get database connection
function getDBConnection() {
    $conn = new mysqli('localhost', 'root', '', '');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Create database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS ecommerce_phone";
    $conn->query($sql);
    
    // Select the database
    $conn->select_db('ecommerce_phone');
    
    return $conn;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Login user
function loginUser($username, $password) {
    $conn = getDBConnection();
    $username = $conn->real_escape_string($username);
    
    $query = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Check if email is verified
        if ($user['email_verified'] === 0) {
            $conn->close();
            return array('success' => false, 'message' => 'Please verify your email first', 'user_id' => $user['id']);
        }
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $conn->close();
            return array('success' => true, 'message' => 'Login successful');
        }
    }
    
    $conn->close();
    return array('success' => false, 'message' => 'Invalid credentials', 'user_id' => null);
}

// Generate OTP (One Time Password)
function generateOTP() {
    $length = defined('OTP_LENGTH') ? OTP_LENGTH : 6;
    
    // Generate cryptographically secure random bytes
    $bytes = random_bytes(ceil($length / 2));
    $number = 0;
    
    // Convert bytes to a random number
    for ($i = 0; $i < strlen($bytes); $i++) {
        $number = ($number << 8) | ord($bytes[$i]);
    }
    
    // Ensure it's the right length
    $otp = substr(str_pad(abs($number), $length, '0', STR_PAD_LEFT), -$length);
    
    // If still not right length or too small, use mt_rand as fallback
    if (strlen($otp) !== $length) {
        $min = pow(10, $length - 1);
        $max = pow(10, $length) - 1;
        $otp = str_pad(mt_rand($min, $max), $length, '0', STR_PAD_LEFT);
    }
    
    return $otp;
}

/**
 * Hash OTP for secure database storage
 */
function hashOTP($otp) {
    $algorithm = defined('OTP_HASH_ALGORITHM') ? OTP_HASH_ALGORITHM : 'sha256';
    return hash($algorithm, $otp . SECRET_SALT);
}

/**
 * Get OTP HTML body for email
 */
function getOTPEmailBody($otp, $firstName = '', $email = '') {
    return "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 0; }
            .container { max-width: 600px; margin: 20px auto; background-color: white; padding: 40px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.15); }
            .header { color: #FF9900; text-align: center; font-size: 28px; margin-bottom: 30px; font-weight: bold; }
            .greeting { color: #333; font-size: 16px; margin-bottom: 20px; }
            .message { color: #666; line-height: 1.6; margin-bottom: 20px; }
            .otp-box { background: linear-gradient(135deg, #FF9900 0%, #FF8C00 100%); border: none; padding: 30px; text-align: center; border-radius: 10px; margin: 30px 0; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
            .otp-code { font-size: 48px; font-weight: bold; color: white; letter-spacing: 8px; font-family: 'Courier New', monospace; }
            .otp-label { color: rgba(255,255,255,0.9); font-size: 12px; margin-top: 10px; }
            .warning { color: white; font-size: 13px; margin-top: 15px; background-color: rgba(0,0,0,0.1); padding: 10px; border-radius: 5px; }
            .security-note { background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; border-radius: 4px; color: #856404; font-size: 13px; }
            .footer { text-align: center; color: #999; font-size: 12px; margin-top: 40px; border-top: 1px solid #eee; padding-top: 20px; }
            .support { color: #146EB4; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>📱 PhoneHub</div>
            
            <div class='greeting'>Hello " . htmlspecialchars($firstName ?: 'User') . ",</div>
            
            <div class='message'>
                Thank you for registering with PhoneHub! To complete your email verification and activate your account, please use the following code:
            </div>
            
            <div class='otp-box'>
                <div class='otp-code'>" . htmlspecialchars($otp) . "</div>
                <div class='otp-label'>Verification Code</div>
                <div class='warning'>⏱️ This code expires in 15 minutes</div>
            </div>
            
            <div class='security-note'>
                🔒 <strong>Security Notice:</strong> Never share this code with anyone. PhoneHub staff will never ask for your verification code.
            </div>
            
            <div class='message'>
                <strong>What's next?</strong><br>
                1. Copy the code above<br>
                2. Go back to the verification page<br>
                3. Paste the code in the input field<br>
                4. Click \"Verify Email\"
            </div>
            
            <div class='message' style='color: #999; font-size: 13px;'>
                If you didn't create this account, please ignore this email. The account will not be activated until verified.
            </div>
            
            <div class='footer'>
                <p>Questions? <a href='http://localhost/Ecmerce/contact.php' class='support'>Contact Support</a></p>
                <p>&copy; 2026 PhoneHub. All rights reserved.</p>
                <p style='font-size: 11px; margin-top: 10px;'>Email: " . htmlspecialchars($email ?: 'support@phonehub.com') . "</p>
            </div>
        </div>
    </body>
    </html>
    ";
}

/**
 * Send OTP via Email using EmailService
 */
function sendOTPEmail($email, $otp, $firstName = '') {
    global $emailService;
    
    if (!isset($emailService)) {
        error_log("Email service not initialized");
        return array('success' => false, 'error' => 'Email service error. Please try again.');
    }
    
    // Store OTP for local mode (development/testing)
    $emailService->storeOTPForLocalMode($email, $otp);
    
    // Use the email service to send OTP
    $result = $emailService->sendOTPEmail($email, $otp, $firstName);
    
    return $result;
}

// Register new user - Store credentials in SESSION, DO NOT save to database yet
function registerUser($username, $email, $password, $firstName = '', $lastName = '', $phone = '', $address = '') {
    $conn = getDBConnection();
    
    // Sanitize inputs
    $username = $conn->real_escape_string(trim($username));
    $email = $conn->real_escape_string(trim(strtolower($email)));
    $firstName = $conn->real_escape_string(trim($firstName));
    $lastName = $conn->real_escape_string(trim($lastName));
    $phone = $conn->real_escape_string(trim($phone));
    $address = $conn->real_escape_string(trim($address));
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return array('success' => false, 'error' => 'Invalid email format');
    }
    
    // Check if user already exists
    $query = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $conn->close();
        return array('success' => false, 'error' => 'Username or email already registered');
    }
    
    // Generate OTP (but DO NOT save user to database yet)
    $otp = generateOTP();
    
    if (DEBUG_MODE) {
        error_log("🔍 DEBUG REGISTER: Generated OTP=$otp for $email");
    }
    
    // Clear any old pending registration first
    if (isset($_SESSION['pending_registration'])) {
        unset($_SESSION['pending_registration']);
    }
    
    // Store registration data in SESSION for later completion
    $_SESSION['pending_registration'] = array(
        'username' => $username,
        'email' => $email,
        'password' => $password,
        'firstName' => $firstName,
        'lastName' => $lastName,
        'phone' => $phone,
        'address' => $address,
        'otp' => $otp,
        'otp_created' => time()
    );
    
    $conn->close();
    
    // Log OTP to debug file if debug mode enabled
    if (DEBUG_MODE) {
        $debugFile = __DIR__ . '/../otp_debug.log';
        $timestamp = date('Y-m-d H:i:s');
        $debugEntry = "[$timestamp] NEW OTP GENERATED - Email: $email | User: $firstName $lastName | OTP: $otp\n";
        @file_put_contents($debugFile, $debugEntry, FILE_APPEND);
        // Also log to PHP error log (visible in console)
        error_log("🔍 NEW OTP: Email=$email | OTP=$otp | UniqueID=" . uniqid());
    }
    
    // Send OTP email via SMTP
    $emailResult = sendOTPEmail($email, $otp, $firstName);
    
    // In debug mode, success even if email fails (for testing)
    if ($emailResult['success'] || DEBUG_MODE) {
        return array('success' => true, 'email' => $email, 'message' => 'Registration initiated. Verification code sent to your email.');
    } else {
        // Email failed
        unset($_SESSION['pending_registration']);
        error_log("Email failed for: $email. Error: " . $emailResult['error']);
        return array('success' => false, 'error' => $emailResult['error']);
    }
}

/**
 * Complete registration - Save user to database after OTP verification succeeds
 */
function completeRegistration($otp) {
    // Get pending registration from session
    if (!isset($_SESSION['pending_registration'])) {
        error_log("❌ DEBUG: No pending_registration in session");
        return array('success' => false, 'error' => 'No pending registration found');
    }
    
    $pending = $_SESSION['pending_registration'];
    
    // Sanitize input - remove all whitespace
    $otp = preg_replace('/\s+/', '', $otp);
    $otp = trim($otp);
    
    if (DEBUG_MODE) {
        error_log("🔍 DEBUG VERIFY: Input OTP='$otp' (length=" . strlen($otp) . ")");
        error_log("🔍 DEBUG VERIFY: Stored OTP='" . $pending['otp'] . "' (length=" . strlen($pending['otp']) . ")");
    }
    
    // Verify OTP matches - case sensitive exact match
    if (strcmp($pending['otp'], $otp) !== 0) {
        error_log("❌ OTP MISMATCH: Input='$otp' vs Stored='" . $pending['otp'] . "'");
        return array('success' => false, 'error' => 'Invalid verification code. Please check and try again.');
    }
    
    // Check if OTP expired (15 minutes)
    $otp_age = time() - $pending['otp_created'];
    $otp_expiry_seconds = OTP_EXPIRY_MINUTES * 60;
    
    if ($otp_age > $otp_expiry_seconds) {
        unset($_SESSION['pending_registration']);
        $minutes_expired = ceil(($otp_age - $otp_expiry_seconds) / 60);
        error_log("❌ OTP EXPIRED: Age=$otp_age seconds, Expiry=$otp_expiry_seconds seconds");
        return array('success' => false, 'error' => "Verification code has expired. Please register again.");
    }
    
    // Now save user to database
    $conn = getDBConnection();
    
    $username = $conn->real_escape_string($pending['username']);
    $email = $conn->real_escape_string($pending['email']);
    $hashedPassword = password_hash($pending['password'], PASSWORD_BCRYPT);
    $firstName = $conn->real_escape_string($pending['firstName']);
    $lastName = $conn->real_escape_string($pending['lastName']);
    $phone = $conn->real_escape_string($pending['phone']);
    $address = $conn->real_escape_string($pending['address']);
    
    $query = "INSERT INTO users (username, email, password, first_name, last_name, phone, address, email_verified) 
              VALUES ('$username', '$email', '$hashedPassword', '$firstName', '$lastName', '$phone', '$address', 1)";
    
    if ($conn->query($query) === TRUE) {
        $userId = $conn->insert_id;
        $conn->close();
        
        // Clear session data
        unset($_SESSION['pending_registration']);
        
        // Auto login user
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = 'user';
        
        if (DEBUG_MODE) {
            error_log("✅ User registered successfully after verification: UserID=$userId, Email=$email");
        }
        
        return array('success' => true, 'userId' => $userId, 'message' => 'Email verified successfully! Account created and you are logged in.');
    }
    
    $conn->close();
    return array('success' => false, 'error' => 'Failed to complete registration. Please try again.');
}

/**
 * Verify OTP - Secure comparison
 */
function verifyOTP($userId, $otp) {
    $conn = getDBConnection();
    $userId = intval($userId);
    
    // Trim and validate OTP format
    $otp = trim($otp);
    
    if (DEBUG_MODE) {
        error_log("🔍 DEBUG VERIFY: OTP received='$otp' | Length=" . strlen($otp) . " | UserID=$userId");
    }
    
    // Validate OTP format - must be exactly OTP_LENGTH digits
    if (!preg_match('/^\d{' . OTP_LENGTH . '}$/', $otp)) {
        error_log("OTP format check failed for: $otp");
        return array('success' => false, 'error' => 'Invalid code format');
    }
    
    $query = "SELECT otp, otp_expiry, email_verified FROM users WHERE id = $userId";
    $result = $conn->query($query);
    
    if (!$result || $result->num_rows === 0) {
        $conn->close();
        return array('success' => false, 'error' => 'User not found');
    }
    
    $user = $result->fetch_assoc();
    
    // Check if already verified
    if ($user['email_verified'] == 1) {
        $conn->close();
        return array('success' => false, 'error' => 'Email already verified');
    }
    
    // Check if OTP expired
    if (strtotime($user['otp_expiry']) < time()) {
        $conn->close();
        return array('success' => false, 'error' => 'Code has expired. Please request a new one.');
    }
    
    // Hash the provided OTP and compare securely
    $providedOtpHash = hashOTP($otp);
    
    if (DEBUG_MODE) {
        error_log("🔍 DEBUG HASH: Input OTP Hash=" . substr($providedOtpHash, 0, 20) . "... | DB Hash=" . substr($user['otp'], 0, 20) . "...");
    }
    
    // Use hash_equals for timing attack resistance
    if (hash_equals($user['otp'], $providedOtpHash)) {
        // Mark email as verified and clear OTP
        $updateQuery = "UPDATE users SET email_verified = 1, otp = NULL, otp_expiry = NULL WHERE id = $userId";
        if ($conn->query($updateQuery) === TRUE) {
            $conn->close();
            error_log("✅ OTP Verified Successfully for UserID: $userId");
            return array('success' => true, 'message' => 'Email verified successfully.');
        }
    }
    
    error_log("❌ OTP Verification Failed for UserID: $userId");
    $conn->close();
    return array('success' => false, 'error' => 'Invalid code. Please try again.');
}

/**
 * Resend OTP with rate limiting
 */
function resendOTP($userId) {
    $conn = getDBConnection();
    $userId = intval($userId);
    
    $query = "SELECT email, first_name, otp_expiry, email_verified FROM users WHERE id = $userId";
    $result = $conn->query($query);
    
    if (!$result || $result->num_rows === 0) {
        $conn->close();
        return array('success' => false, 'error' => 'User not found');
    }
    
    $user = $result->fetch_assoc();
    
    // Check if already verified
    if ($user['email_verified'] == 1) {
        $conn->close();
        return array('success' => false, 'error' => 'Email already verified');
    }
    
    // Rate limiting - prevent too frequent resends
    $lastRequestTime = strtotime($user['otp_expiry']) - (OTP_EXPIRY_MINUTES * 60);
    $timeSinceLastRequest = time() - $lastRequestTime;
    
    if ($timeSinceLastRequest < OTP_RATE_LIMIT_SECONDS) {
        $waitTime = OTP_RATE_LIMIT_SECONDS - $timeSinceLastRequest;
        $conn->close();
        return array('success' => false, 'error' => "Please wait $waitTime seconds before requesting a new code.");
    }
    
    // Generate new OTP
    $otp = generateOTP();
    $otpHash = hashOTP($otp);
    $otpExpiry = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY_MINUTES . ' minutes'));
    
    // Update OTP
    $updateQuery = "UPDATE users SET otp = '$otpHash', otp_expiry = '$otpExpiry' WHERE id = $userId";
    
    if ($conn->query($updateQuery) === TRUE) {
        $conn->close();
        
        // Send new OTP email
        $emailResult = sendOTPEmail($user['email'], $otp, $user['first_name']);
        
        if ($emailResult['success']) {
            return array('success' => true, 'message' => 'New verification code sent to your email.');
        } else {
            return array('success' => false, 'error' => 'Failed to send email: ' . $emailResult['error']);
        }
    }
    
    $conn->close();
    return array('success' => false, 'error' => 'Failed to resend code. Please try again.');
}

// Logout user
function logoutUser() {
    session_destroy();
    unset($_SESSION['user_id']);
    unset($_SESSION['username']);
    unset($_SESSION['email']);
    unset($_SESSION['role']);
}

// Get user profile
function getUserProfile($userId) {
    $conn = getDBConnection();
    $query = "SELECT * FROM users WHERE id = $userId";
    $result = $conn->query($query);
    $user = null;
    if ($result) {
        $user = $result->fetch_assoc();
    }
    $conn->close();
    return $user;
}

// Update user profile
function updateUserProfile($userId, $phone, $address, $city, $zipcode) {
    $conn = getDBConnection();
    $phone = $conn->real_escape_string($phone);
    $address = $conn->real_escape_string($address);
    $city = $conn->real_escape_string($city);
    $zipcode = $conn->real_escape_string($zipcode);
    
    $query = "UPDATE users SET phone = '$phone', address = '$address', city = '$city', zipcode = '$zipcode' WHERE id = $userId";
    
    $result = $conn->query($query);
    $conn->close();
    return $result;
}
?>
