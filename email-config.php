<?php
/**
 * PhoneHub Email Configuration Guide
 * 
 * This page provides instructions for configuring SMTP email for OTP verification.
 * Accessible at: http://localhost/Ecmerce/email-config.php
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhoneHub Email Configuration</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; padding: 20px; }
        .card { background: white; padding: 30px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 10px; border-bottom: 3px solid #667eea; padding-bottom: 15px; }
        h2 { color: #667eea; margin-top: 20px; margin-bottom: 15px; }
        p { color: #666; line-height: 1.6; margin-bottom: 15px; }
        code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; font-family: 'Courier New', monospace; }
        .code-block { background: #f4f4f4; padding: 15px; border-left: 4px solid #667eea; overflow-x: auto; margin: 15px 0; }
        .code-block code { padding: 0; background: none; }
        .highlight { background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 15px 0; }
        .success { background: #d4edda; border-left-color: #28a745; color: #155724; }
        .error { background: #f8d7da; border-left-color: #dc3545; color: #721c24; }
        ul { margin: 15px 0; margin-left: 30px; }
        li { margin-bottom: 10px; }
        a { color: #667eea; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .step { background: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 15px; }
        .step-number { display: inline-block; background: #667eea; color: white; width: 30px; height: 30px; line-height: 30px; text-align: center; border-radius: 50%; margin-right: 10px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f4f4f4; font-weight: bold; color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>📧 PhoneHub Email Configuration</h1>
            <p>Configure SMTP email for OTP verification during registration.</p>
        </div>

        <div class="card">
            <h2>✅ Configuration File Location</h2>
            <p>Edit this file:</p>
            <div class="code-block"><code>includes/email_config.php</code></div>
        </div>

        <div class="card">
            <h2>🔧 Gmail Configuration (Recommended)</h2>
            <p>Gmail requires a 16-character app password for third-party applications.</p>
            
            <div class="step">
                <div class="step-number">1</div>
                <strong>Enable 2-Factor Authentication</strong>
                <ul>
                    <li>Go to: <a href="https://myaccount.google.com/security" target="_blank">Google Account Security</a></li>
                    <li>Click "2-Step Verification"</li>
                    <li>Follow the setup instructions</li>
                </ul>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <strong>Generate App Password</strong>
                <ul>
                    <li>Go to: <a href="https://myaccount.google.com/apppasswords" target="_blank">Google App Passwords</a></li>
                    <li>Select "Mail" and "Windows Computer"</li>
                    <li>Click "Generate"</li>
                    <li>Copy the 16-character password shown</li>
                </ul>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <strong>Update email_config.php</strong>
                <p>Find and update these lines:</p>
                <div class="code-block"><code>
define('SMTP_HOST', 'smtp.gmail.com');<br>
define('SMTP_PORT', 587);<br>
define('SMTP_USER', '<span style="background: #FFE6E6;">sabbiremon29sky@gmail.com</span>');<br>
define('SMTP_PASSWORD', '<span style="background: #FFE6E6;">gbbrfhrvlciqevcd</span>');<br>
define('SMTP_ENCRYPTION', 'tls');<br>
define('MAIL_FROM', '<span style="background: #FFE6E6;">sabbiremon29sky@gmail.com</span>');<br>
define('MAIL_FROM_NAME', 'PhoneHub');
                </code></div>
                <p style="margin-top: 15px;"><strong>Example:</strong></p>
                <div class="code-block"><code>
define('SMTP_USER', 'john@gmail.com');<br>
define('SMTP_PASSWORD', 'abcd efgh ijkl mnop');
                </code></div>
            </div>

            <div class="step">
                <div class="step-number">4</div>
                <strong>Test Configuration</strong>
                <ul>
                    <li>Go to: <a href="register.php">Register Page</a></li>
                    <li>Create a new account with your email</li>
                    <li>Check your email for verification code</li>
                    <li>If email arrives, configuration is successful! ✓</li>
                </ul>
            </div>
        </div>

        <div class="card">
            <h2>🔄 Alternative: Outlook SMTP</h2>
            <p>If using Outlook/Microsoft 365:</p>
            <div class="code-block"><code>
define('SMTP_HOST', 'smtp-mail.outlook.com');<br>
define('SMTP_PORT', 587);<br>
define('SMTP_USER', 'your-email@outlook.com');<br>
define('SMTP_PASSWORD', 'your-password');<br>
define('SMTP_ENCRYPTION', 'tls');
            </code></div>
        </div>

        <div class="card">
            <h2>🔒 Security Configuration</h2>
            <table>
                <tr>
                    <th>Setting</th>
                    <th>Value</th>
                    <th>Description</th>
                </tr>
                <tr>
                    <td><code>OTP_LENGTH</code></td>
                    <td>6</td>
                    <td>Number of digits in verification code</td>
                </tr>
                <tr>
                    <td><code>OTP_EXPIRY_MINUTES</code></td>
                    <td>15</td>
                    <td>Minutes until code expires</td>
                </tr>
                <tr>
                    <td><code>MAX_OTP_ATTEMPTS</code></td>
                    <td>3</td>
                    <td>Maximum wrong attempts per code</td>
                </tr>
                <tr>
                    <td><code>OTP_RATE_LIMIT_SECONDS</code></td>
                    <td>60</td>
                    <td>Seconds between resend requests</td>
                </tr>
            </table>
        </div>

        <div class="card">
            <h2>📋 Optional Settings</h2>
            <table>
                <tr>
                    <th>Setting</th>
                    <th>Default</th>
                    <th>Description</th>
                </tr>
                <tr>
                    <td><code>VERIFY_EMAIL_REQUIRED</code></td>
                    <td>true</td>
                    <td>Require email verification before login</td>
                </tr>
                <tr>
                    <td><code>LOG_EMAILS</code></td>
                    <td>true</td>
                    <td>Log all sent emails to email.log</td>
                </tr>
                <tr>
                    <td><code>DEBUG_MODE</code></td>
                    <td>false</td>
                    <td>Enable debug features (set to false in production)</td>
                </tr>
            </table>
        </div>

        <div class="card">
            <h2>🧪 Testing Registration</h2>
            <ol>
                <li>Go to: <a href="register.php">Registration Page</a></li>
                <li>Fill in the account details with your email</li>
                <li>Check your email inbox for verification code</li>
                <li>Inside 2 minutes, enter code on verification page</li>
                <li>Should complete registration and auto-login</li>
            </ol>
        </div>

        <div class="card">
            <h2>🐛 Troubleshooting</h2>
            
            <h3>Email Not Received</h3>
            <ul>
                <li>Check spam/junk folder</li>
                <li>Verify SMTP credentials are correct</li>
                <li>Check email.log file for errors: <code>email.log</code></li>
                <li>Ensure 2FA is enabled for Gmail</li>
            </ul>

            <h3>"Email service not configured" Error</h3>
            <ul>
                <li>Make sure SMTP_USER and SMTP_PASSWORD are set</li>
                <li>Don't use placeholder values like 'your-email@gmail.com'</li>
                <li>Check for typos in email_config.php</li>
            </ul>

            <h3>SMTP Connection Timeout</h3>
            <ul>
                <li>Verify SMTP host is correct</li>
                <li>Check port 587 (TLS) is not blocked</li>
                <li>Verify internet connection</li>
                <li>Try a different port (465 for SSL)</li>
            </ul>

            <h3>Authentication Failed</h3>
            <ul>
                <li>Double-check SMTP_USER and SMTP_PASSWORD</li>
                <li>For Gmail: Use 16-character app password, not regular password</li>
                <li>Ensure no extra spaces in credentials</li>
            </ul>
        </div>

        <div class="card">
            <h2>📊 Check Configuration</h2>
            <p><strong>Configuration Status:</strong></p>
<?php
    // Check configuration
    require_once 'includes/email_config.php';
    
    $status = [];
    $status['SMTP_HOST'] = !empty(SMTP_HOST) ? '✓ Configured' : '✗ Not set';
    $status['SMTP_PORT'] = !empty(SMTP_PORT) ? '✓ Configured' : '✗ Not set';
    $status['SMTP_USER'] = (SMTP_USER && SMTP_USER !== 'sabbiremon29sky@gmail.com') ? '✓ Configured' : '✗ Not set';
    $status['SMTP_PASSWORD'] = (SMTP_PASSWORD && SMTP_PASSWORD !== 'gbbr fhrv lciqevcd') ? '✓ Configured' : '✗ Not set';
    $status['MAIL_FROM'] = !empty(MAIL_FROM) ? '✓ Configured' : '✗ Not set';
?>
            <table>
                <tr>
                    <th>Setting</th>
                    <th>Status</th>
                    <th>Value</th>
                </tr>
<?php foreach ($status as $key => $value): ?>
                <tr>
                    <td><code><?php echo $key; ?></code></td>
                    <td><strong><?php echo $value; ?></strong></td>
                    <td><?php echo htmlspecialchars(constant($key) ?? 'N/A'); ?></td>
                </tr>
<?php endforeach; ?>
            </table>

<?php
    // Overall status
    $allConfigured = (SMTP_USER && SMTP_USER !== 'sabbiremon29sky@gmail.com') && 
                    (SMTP_PASSWORD && SMTP_PASSWORD !== 'gbbr fhrv lciq evcd') &&
                    !empty(SMTP_HOST) && !empty(SMTP_PORT) && !empty(MAIL_FROM);
    
    if ($allConfigured) {
        echo '<div class="highlight success">✓ Configuration appears complete! Ready to test.</div>';
    } else {
        echo '<div class="highlight error">✗ Configuration incomplete. Please update email_config.php</div>';
    }
?>
        </div>

        <div class="card">
            <h2>🔗 Quick Links</h2>
            <ul>
                <li><a href="register.php">Register New Account</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="includes/email_config.php" style="color: #dc3545;">Edit Configuration File</a></li>
                <li>View Logs: <code>email.log</code></li>
            </ul>
        </div>

        <div class="card">
            <h2>✨ Features</h2>
            <ul>
                <li>✓ PHPMailer integration (if available)</li>
                <li>✓ Direct SMTP fallback (no external dependencies)</li>
                <li>✓ TLS/SSL encryption support</li>
                <li>✓ OTP hashing for security</li>
                <li>✓ Rate limiting on resend (60 seconds)</li>
                <li>✓ Code expiration (15 minutes)</li>
                <li>✓ Email logging</li>
                <li>✓ Error handling with clear messages</li>
            </ul>
        </div>
    </div>
</body>
</html>
