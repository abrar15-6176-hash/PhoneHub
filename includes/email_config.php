<?php
/**
 * SMTP Email Configuration for PhoneHub
 * Real email sending via SMTP servers
 */

// ═══════════════════════════════════════════════════════════════
// SMTP SERVER CONFIGURATION
// ═══════════════════════════════════════════════════════════════

/**
 * GMAIL SMTP (Recommended for testing)
 * 
 * Steps to enable:
 * 1. Enable 2-Factor Authentication on Gmail account
 * 2. Generate App Password: https://myaccount.google.com/apppasswords
 * 3. Select "Mail" and "Windows Computer" (or custom device)
 * 4. Copy the 16-character password
 * 5. Paste below as SMTP_PASSWORD
 * 6. Keep SMTP_USER as your Gmail email address
 */
define('SMTP_PROVIDER', 'gmail'); // Options: gmail, outlook, custom

/**
 * GMAIL SMTP Configuration (DEFAULT)
 * ═══════════════════════════════════════════════════════════════
 * To use GMAIL: Get app password from https://myaccount.google.com/apppasswords
 * Then uncomment the lines below and update with your credentials
 * AND set ENABLE_LOCAL_EMAIL_MODE = false at bottom
 */

// OPTION 1: Gmail (ACTIVE - Using real email)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'sabbiremon29sky@gmail.com');
define('SMTP_PASSWORD', 'gbbr fhrv lciq evcd');
define('SMTP_ENCRYPTION', 'tls');
define('MAIL_FROM', 'sabbiremon29sky@gmail.com');
define('MAIL_FROM_NAME', 'PhoneHub');

// OPTION 2: Local Email Mode (DISABLED - Not in use)
// define('SMTP_HOST', 'localhost');
// define('SMTP_PORT', 25);
// define('SMTP_USER', 'test@phonehub.local');
// define('SMTP_PASSWORD', 'test-mode');
// define('SMTP_ENCRYPTION', 'none');
// define('MAIL_FROM', 'noreply@phonehub.local');
// define('MAIL_FROM_NAME', 'PhoneHub');

/**
 * ALTERNATIVE: Outlook SMTP
 * 
 * define('SMTP_HOST', 'smtp-mail.outlook.com');
 * define('SMTP_PORT', 587);
 * define('SMTP_USER', 'your-email@outlook.com');
 * define('SMTP_PASSWORD', 'your-password');
 * define('SMTP_ENCRYPTION', 'tls');
 */

/**
 * ALTERNATIVE: Custom SMTP Server
 * 
 * define('SMTP_HOST', 'mail.yourserver.com');
 * define('SMTP_PORT', 587);
 * define('SMTP_USER', 'your-email@yourserver.com');
 * define('SMTP_PASSWORD', 'your-password');
 * define('SMTP_ENCRYPTION', 'tls'); // or 'ssl'
 */

// ═══════════════════════════════════════════════════════════════
// SECURITY & STORAGE SETTINGS
// ═══════════════════════════════════════════════════════════════

/**
 * OTP Security Settings
 */
define('OTP_LENGTH', 6);                          // 6-digit OTP
define('OTP_EXPIRY_MINUTES', 15);                 // Expires in 15 minutes
define('OTP_HASH_ALGORITHM', 'sha256');           // Hash algorithm for secure storage
define('MAX_OTP_ATTEMPTS', 3);                    // Max wrong attempts before lockout
define('OTP_RATE_LIMIT_SECONDS', 60);             // Resend limit to 1 per 60 seconds

/**
 * Email Configuration
 */
define('VERIFY_EMAIL_REQUIRED', true);            // Require email verification
define('DEBUG_MODE', true);                       // DEVELOPMENT: Enabled for testing OTP
define('LOG_EMAILS', true);                       // Log all sent emails
define('EMAIL_LOG_FILE', __DIR__ . '/../email.log');

/**
 * LOCAL EMAIL MODE - For testing without real SMTP
 * Set to true to log emails to file instead of sending
 * Set to false when using real SMTP credentials (CURRENT: Real SMTP Active)
 */
define('ENABLE_LOCAL_EMAIL_MODE', false);

/**
 * Get OTP debug info for admin/testing
 */
function getOTPDebugInfo() {
    if (!DEBUG_MODE) return '';
    
    $logFile = __DIR__ . '/../otp_debug.log';
    if (file_exists($logFile)) {
        $lines = file($logFile);
        return array_slice($lines, -10); // Last 10 entries
    }
    return '';
}
?>
