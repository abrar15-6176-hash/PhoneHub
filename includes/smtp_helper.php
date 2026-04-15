<?php
/**
 * PHPMailer included directly (6.9.1 version)
 * This is a simplified version to avoid external dependencies
 * Full version available at: https://github.com/PHPMailer/PHPMailer
 */

// Download PHPMailer or use this SMTP helper class
class SMTPEmailer {
    private $host;
    private $port;
    private $username;
    private $password;
    private $encryption;
    private $connection;
    
    public function __construct($host, $port, $username, $password, $encryption = 'tls') {
        $this->host = $host;
        $this->port = $port;
        $this->username = $username;
        $this->password = $password;
        $this->encryption = $encryption;
    }
    
    /**
     * Send email via SMTP
     */
    public function send($to, $subject, $body, $from = '', $fromName = '') {
        try {
            // Create SMTP socket connection
            if ($this->encryption === 'ssl') {
                $this->connection = @fsockopen('ssl://' . $this->host, $this->port, $errno, $errstr, 30);
            } else {
                $this->connection = @fsockopen($this->host, $this->port, $errno, $errstr, 30);
            }
            
            if (!$this->connection) {
                error_log("SMTP Connection failed: $errstr ($errno)");
                return false;
            }
            
            // Read SMTP response
            $response = $this->getResponse();
            if (strpos($response, '220') === false) {
                error_log("SMTP Server error: $response");
                $this->disconnect();
                return false;
            }
            
            // EHLO command
            $this->sendCommand("EHLO " . $_SERVER['SERVER_NAME']);
            $response = $this->getResponse();
            
            // STARTTLS for TLS connection
            if ($this->encryption === 'tls') {
                $this->sendCommand("STARTTLS");
                $response = $this->getResponse();
                
                if (strpos($response, '220') !== false) {
                    stream_context_set_option($this->connection, 'ssl', 'allow_self_signed', true);
                    stream_context_set_option($this->connection, 'ssl', 'verify_peer', false);
                    stream_socket_enable_crypto($this->connection, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
                    
                    // EHLO again after STARTTLS
                    $this->sendCommand("EHLO " . $_SERVER['SERVER_NAME']);
                    $response = $this->getResponse();
                }
            }
            
            // AUTH LOGIN
            $this->sendCommand("AUTH LOGIN");
            $response = $this->getResponse();
            
            // Send username (base64 encoded)
            $this->sendCommand(base64_encode($this->username));
            $response = $this->getResponse();
            
            // Send password (base64 encoded)
            $this->sendCommand(base64_encode($this->password));
            $response = $this->getResponse();
            
            if (strpos($response, '235') === false) {
                error_log("SMTP Authentication failed");
                $this->disconnect();
                return false;
            }
            
            // Build email headers
            $emailHeaders = "From: " . ($fromName ?: 'noreply') . " <$from>\r\n";
            $emailHeaders .= "To: $to\r\n";
            $emailHeaders .= "Subject: " . $subject . "\r\n";
            $emailHeaders .= "MIME-Version: 1.0\r\n";
            $emailHeaders .= "Content-type: text/html; charset=UTF-8\r\n";
            $emailHeaders .= "Date: " . date('r') . "\r\n";
            
            // MAIL FROM
            $this->sendCommand("MAIL FROM:<$from>");
            $response = $this->getResponse();
            
            // RCPT TO
            $this->sendCommand("RCPT TO:<$to>");
            $response = $this->getResponse();
            
            // DATA
            $this->sendCommand("DATA");
            $response = $this->getResponse();
            
            // Send message
            $this->sendCommand($emailHeaders . "\r\n" . $body . "\r\n.");
            $response = $this->getResponse();
            
            if (strpos($response, '250') === false) {
                error_log("SMTP Send failed: $response");
                $this->disconnect();
                return false;
            }
            
            // QUIT
            $this->sendCommand("QUIT");
            $this->disconnect();
            
            return true;
            
        } catch (Exception $e) {
            error_log("SMTP Error: " . $e->getMessage());
            $this->disconnect();
            return false;
        }
    }
    
    private function sendCommand($command) {
        @fwrite($this->connection, $command . "\r\n");
    }
    
    private function getResponse() {
        $response = '';
        while ($line = @fgets($this->connection, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) === ' ') break;
        }
        return $response;
    }
    
    private function disconnect() {
        if ($this->connection) {
            @fclose($this->connection);
        }
    }
}

/**
 * Check if PHPMailer is installed
 */
function isPHPMailerInstalled() {
    return class_exists('PHPMailer\PHPMailer\PHPMailer');
}

/**
 * Send email using PHPMailer if available, otherwise use SMTP helper
 */
function sendViaSMTP($to, $subject, $htmlBody, $from, $fromName = 'PhoneHub') {
    // Try PHPMailer first (if installed via composer)
    if (isPHPMailerInstalled()) {
        return sendViaPhpMailer($to, $subject, $htmlBody, $from, $fromName);
    }
    
    // Fall back to custom SMTP helper
    return sendViaSMTPHelper($to, $subject, $htmlBody, $from, $fromName);
}

/**
 * Send email using PHPMailer library
 */
function sendViaPhpMailer($to, $subject, $htmlBody, $from, $fromName = 'PhoneHub') {
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // SMTP settings
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = defined('SMTP_ENCRYPTION') ? SMTP_ENCRYPTION : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        
        // Email content
        $mail->setFrom($from, $fromName);
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->Body = $htmlBody;
        $mail->CharSet = 'UTF-8';
        
        // Send
        return $mail->send();
        
    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Send email using custom SMTP helper
 */
function sendViaSMTPHelper($to, $subject, $htmlBody, $from, $fromName = 'PhoneHub') {
    try {
        $encryption = defined('SMTP_ENCRYPTION') ? SMTP_ENCRYPTION : 'tls';
        $mailer = new SMTPEmailer(SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASSWORD, $encryption);
        return $mailer->send($to, $subject, $htmlBody, $from, $fromName);
    } catch (Exception $e) {
        error_log("SMTP Helper Error: " . $e->getMessage());
        return false;
    }
}
?>
