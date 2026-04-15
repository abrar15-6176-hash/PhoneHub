<?php
/**
 * Email Service - PHPMailer Integration with SMTP Fallback
 * Sends OTP and verification emails
 */

require_once __DIR__ . '/email_config.php';

class EmailService {
    private $smtp_host;
    private $smtp_port;
    private $smtp_user;
    private $smtp_password;
    private $smtp_encryption;
    private $mail_from;
    private $mail_from_name;
    
    public function __construct() {
        $this->smtp_host = SMTP_HOST;
        $this->smtp_port = SMTP_PORT;
        $this->smtp_user = SMTP_USER;
        $this->smtp_password = SMTP_PASSWORD;
        $this->smtp_encryption = SMTP_ENCRYPTION;
        $this->mail_from = MAIL_FROM;
        $this->mail_from_name = MAIL_FROM_NAME;
    }
    
    /**
     * Send OTP Email
     */
    public function sendOTPEmail($toEmail, $otp, $firstName = '') {
        $subject = "PhoneHub - Email Verification Code";
        $body = $this->getOTPEmailBody($otp, $firstName, $toEmail);
        
        return $this->sendEmail($toEmail, $subject, $body);
    }
    
    /**
     * Main email sending method - tries PHPMailer first, falls back to SMTP
     */
    public function sendEmail($toEmail, $subject, $body) {
        // Validate email
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'error' => 'Invalid email address'];
        }
        
        // Check if local email mode is enabled (for testing/development)
        if (defined('ENABLE_LOCAL_EMAIL_MODE') && ENABLE_LOCAL_EMAIL_MODE) {
            $this->logEmail($toEmail, 'SUCCESS (LOCAL MODE - NO EMAIL SENT)');
            return ['success' => true, 'message' => 'Email logged to file (local mode enabled)'];
        }
        
        // Validate SMTP configuration
        if (empty($this->smtp_user) || empty($this->smtp_password)) {
            return ['success' => false, 'error' => 'SMTP not configured. Please set SMTP_USER and SMTP_PASSWORD in email_config.php'];
        }
        
        // Try PHPMailer first (if installed)
        if ($this->tryPHPMailer($toEmail, $subject, $body)) {
            $this->logEmail($toEmail, 'SUCCESS (PHPMailer)');
            return ['success' => true, 'message' => 'Email sent successfully'];
        }
        
        // Fallback to direct SMTP
        if ($this->sendViaSMTP($toEmail, $subject, $body)) {
            $this->logEmail($toEmail, 'SUCCESS (SMTP)');
            return ['success' => true, 'message' => 'Email sent successfully'];
        }
        
        // Both failed
        $this->logEmail($toEmail, 'FAILED - No working mailer');
        return ['success' => false, 'error' => 'Unable to send email. Please try again later.'];
    }
    
    /**
     * Try using PHPMailer if available
     */
    private function tryPHPMailer($toEmail, $subject, $body) {
        try {
            // Check if PHPMailer is available via Composer
            if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
                
                $mail->isSMTP();
                $mail->Host = $this->smtp_host;
                $mail->Port = $this->smtp_port;
                $mail->SMTPAuth = true;
                $mail->Username = $this->smtp_user;
                $mail->Password = $this->smtp_password;
                $mail->SMTPSecure = ($this->smtp_encryption === 'tls') ? 'tls' : 'ssl';
                $mail->SMTPAutoTLS = false;
                
                $mail->setFrom($this->mail_from, $this->mail_from_name);
                $mail->addAddress($toEmail);
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body = $body;
                
                return $mail->send();
            }
        } catch (Exception $e) {
            error_log("PHPMailer error: " . $e->getMessage());
        }
        
        return false;
    }
    
    /**
     * Direct SMTP Implementation
     */
    private function sendViaSMTP($toEmail, $subject, $body) {
        try {
            // Determine socket protocol
            $protocol = ($this->smtp_encryption === 'ssl') ? 'ssl://' : '';
            
            // Create socket connection
            $connection = @fsockopen(
                $protocol . $this->smtp_host,
                $this->smtp_port,
                $errno,
                $errstr,
                30
            );
            
            if (!$connection) {
                error_log("SMTP Connection failed: $errstr ($errno)");
                return false;
            }
            
            // Read initial response
            if (!$this->getResponse($connection, 220)) {
                fclose($connection);
                return false;
            }
            
            // STARTTLS if TLS encryption requested
            if ($this->smtp_encryption === 'tls') {
                fwrite($connection, "STARTTLS\r\n");
                if (!$this->getResponse($connection, 220)) {
                    fclose($connection);
                    return false;
                }
                
                stream_socket_enable_crypto($connection, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            }
            
            // Send EHLO
            fwrite($connection, "EHLO " . gethostname() . "\r\n");
            $this->readFullResponse($connection);
            
            // Authenticate
            fwrite($connection, "AUTH LOGIN\r\n");
            $this->getResponse($connection, 334);
            
            fwrite($connection, base64_encode($this->smtp_user) . "\r\n");
            $this->getResponse($connection, 334);
            
            fwrite($connection, base64_encode($this->smtp_password) . "\r\n");
            if (!$this->getResponse($connection, 235)) {
                fclose($connection);
                return false;
            }
            
            // Send email
            fwrite($connection, "MAIL FROM: <" . $this->mail_from . ">\r\n");
            $this->getResponse($connection, 250);
            
            fwrite($connection, "RCPT TO: <$toEmail>\r\n");
            $this->getResponse($connection, 250);
            
            fwrite($connection, "DATA\r\n");
            $this->getResponse($connection, 354);
            
            // Build email headers and body
            $headers = "From: {$this->mail_from_name} <{$this->mail_from}>\r\n";
            $headers .= "To: $toEmail\r\n";
            $headers .= "Subject: $subject\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            $headers .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
            
            $message = $headers . $body;
            
            // Replace single periods with double to avoid confusion with message end marker
            $message = str_replace("\r\n.", "\r\n..", $message);
            
            fwrite($connection, $message . "\r\n.\r\n");
            if (!$this->getResponse($connection, 250)) {
                fclose($connection);
                return false;
            }
            
            // Close connection
            fwrite($connection, "QUIT\r\n");
            fclose($connection);
            
            return true;
            
        } catch (Exception $e) {
            error_log("SMTP error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Read single SMTP response
     */
    private function getResponse($connection, $expectedCode = null) {
        $response = '';
        while ($line = fgets($connection, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) === ' ') break;
        }
        
        if ($expectedCode) {
            $code = substr($response, 0, 3);
            return $code == $expectedCode;
        }
        
        return $response;
    }
    
    /**
     * Read full SMTP response (multiple lines)
     */
    private function readFullResponse($connection) {
        $response = '';
        while ($line = fgets($connection, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) === ' ') break;
        }
        return $response;
    }
    
    /**
     * Get OTP Email Body - Professional HTML Template
     */
    private function getOTPEmailBody($otp, $firstName = '', $email = '') {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
                .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center; color: white; }
                .header h1 { font-size: 28px; margin: 0; }
                .content { padding: 40px 30px; }
                .greeting { font-size: 16px; color: #333; margin-bottom: 20px; }
                .message { color: #666; line-height: 1.6; margin-bottom: 25px; font-size: 14px; }
                .otp-container { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 8px; text-align: center; margin: 30px 0; }
                .otp-label { color: rgba(255,255,255,0.9); font-size: 12px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
                .otp-code { font-size: 48px; font-weight: bold; color: white; letter-spacing: 8px; font-family: 'Courier New', monospace; }
                .otp-expiry { color: rgba(255,255,255,0.8); font-size: 12px; margin-top: 10px; }
                .security-note { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; border-radius: 4px; color: #856404; font-size: 13px; }
                .security-note strong { display: block; margin-bottom: 5px; }
                .footer { background: #f9f9f9; padding: 20px 30px; text-align: center; color: #999; font-size: 12px; border-top: 1px solid #eee; }
                .footer p { margin: 5px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📱 PhoneHub</h1>
                </div>
                
                <div class='content'>
                    <div class='greeting'>Hello " . htmlspecialchars($firstName ?: 'User') . ",</div>
                    
                    <div class='message'>
                        Thank you for registering with PhoneHub! To verify your email and activate your account, please use the verification code below:
                    </div>
                    
                    <div class='otp-container'>
                        <div class='otp-label'>Your Verification Code</div>
                        <div class='otp-code'>" . $otp . "</div>
                        <div class='otp-expiry'>Code expires in 15 minutes</div>
                    </div>
                    
                    <div class='security-note'>
                        <strong>🔒 Security Notice</strong>
                        Never share this code with anyone. PhoneHub staff will never ask for your verification code. This email was requested from account registration.
                    </div>
                    
                    <div class='message'>
                        <strong>How to verify:</strong><br>
                        1. Copy the verification code above<br>
                        2. Return to the verification page<br>
                        3. Paste the code and click \"Verify Email\"<br>
                        4. Your account will be activated
                    </div>
                    
                    <div class='message' style='color: #999; font-size: 12px; margin-top: 30px;'>
                        If you didn't create this account, please ignore this email. No action is needed.
                    </div>
                </div>
                
                <div class='footer'>
                    <p>&copy; 2026 PhoneHub. All rights reserved.</p>
                    <p>Need help? Contact: support@phonehub.com</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Log email sends
     */
    private function logEmail($toEmail, $status) {
        if (!defined('LOG_EMAILS') || !LOG_EMAILS) {
            return;
        }
        
        $logDir = dirname(EMAIL_LOG_FILE);
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        
        $logMessage = date('Y-m-d H:i:s') . " - To: $toEmail - Status: $status\n";
        @file_put_contents(EMAIL_LOG_FILE, $logMessage, FILE_APPEND);
    }
    
    /**
     * Store OTP temporarily in local mode for testing
     */
    public function storeOTPForLocalMode($email, $otp) {
        if (defined('ENABLE_LOCAL_EMAIL_MODE') && ENABLE_LOCAL_EMAIL_MODE) {
            $localOTPFile = dirname(EMAIL_LOG_FILE) . '/local_otp.txt';
            $otpData = [
                'email' => $email,
                'otp' => $otp,
                'timestamp' => date('Y-m-d H:i:s'),
                'expires' => date('Y-m-d H:i:s', strtotime('+15 minutes'))
            ];
            file_put_contents($localOTPFile, json_encode($otpData, JSON_PRETTY_PRINT));
        }
    }
    
    /**
     * Get stored OTP from local mode (for testing)
     */
    public function getStoredOTPForLocalMode($email) {
        if (defined('ENABLE_LOCAL_EMAIL_MODE') && ENABLE_LOCAL_EMAIL_MODE) {
            $localOTPFile = dirname(EMAIL_LOG_FILE) . '/local_otp.txt';
            if (file_exists($localOTPFile)) {
                $data = json_decode(file_get_contents($localOTPFile), true);
                if ($data && $data['email'] === $email) {
                    return $data['otp'];
                }
            }
        }
        return null;
    }
}

// Create global email service instance
$emailService = new EmailService();
