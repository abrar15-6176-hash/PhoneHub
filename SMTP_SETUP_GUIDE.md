# SMTP Setup Guide - Email Verification Configuration

This guide explains how to configure the email verification system using SMTP. The system supports Gmail, Outlook, and custom SMTP providers.

## Quick Start - Gmail (Recommended)

### Step 1: Enable 2-Factor Authentication (Required)
1. Go to your [Google Account](https://myaccount.google.com/)
2. Click **Security** in the left menu
3. Enable **2-Step Verification** if not already enabled
4. Complete the verification process

### Step 2: Generate Gmail App Password
1. Visit [Google App Passwords](https://myaccount.google.com/apppasswords)
2. Select **Mail** and **Windows Computer** (or your device)
3. Click **Generate**
4. Copy the 16-character password generated (spaces included)

### Step 3: Update Configuration
Open `includes/email_config.php` and update:

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');                    // Your full Gmail address
define('SMTP_PASSWORD', 'xxxx xxxx xxxx xxxx');                 // The 16-character app password
define('SMTP_ENCRYPTION', 'tls');
define('MAIL_FROM', 'your-email@gmail.com');
define('MAIL_FROM_NAME', 'PhoneHub');
```

**Example:**
```php
define('SMTP_USER', 'john.doe@gmail.com');
define('SMTP_PASSWORD', 'abcd efgh ijkl mnop');  // 16-char app password
```

### Step 4: Test Configuration
1. Create a new account on your PhoneHub site
2. Enter an email address
3. Check the email inbox for verification code
4. If email arrives, configuration is successful!

---

## Outlook / Microsoft 365

### Configuration
Update `includes/email_config.php`:

```php
define('SMTP_HOST', 'smtp.office365.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@outlook.com');              // Full Outlook email
define('SMTP_PASSWORD', 'your-password');                   // Your Outlook password
define('SMTP_ENCRYPTION', 'tls');
define('MAIL_FROM', 'your-email@outlook.com');
define('MAIL_FROM_NAME', 'PhoneHub');
```

### Requirements
- Outlook account with email enabled
- Account password (not app password needed like Gmail)
- May need to enable "Less Secure App Access" depending on your Microsoft settings

---

## Custom SMTP Provider

### Configuration Template
```php
define('SMTP_HOST', 'smtp.yourdomain.com');                 // SMTP server address
define('SMTP_PORT', 587);                                     // Usually 587 (TLS) or 465 (SSL)
define('SMTP_USER', 'your-email@yourdomain.com');            // SMTP username
define('SMTP_PASSWORD', 'your-smtp-password');               // SMTP password
define('SMTP_ENCRYPTION', 'tls');                             // 'tls' or 'ssl'
define('MAIL_FROM', 'noreply@yourdomain.com');               // Sender email
define('MAIL_FROM_NAME', 'PhoneHub');
```

### Common Providers

**SendGrid:**
```php
define('SMTP_HOST', 'smtp.sendgrid.net');
define('SMTP_PORT', 587);
define('SMTP_USER', 'apikey');
define('SMTP_PASSWORD', 'SG.your-sendgrid-api-key');
```

**AWS SES:**
```php
define('SMTP_HOST', 'email-smtp.region.amazonaws.com');  // Replace 'region'
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-ses-username');
define('SMTP_PASSWORD', 'your-ses-password');
```

---

## Configuration Reference

### File Location
- **Main Config File:** `includes/email_config.php`

### SMTP Settings

| Setting | Purpose | Example |
|---------|---------|---------|
| `SMTP_HOST` | SMTP server address | `smtp.gmail.com` |
| `SMTP_PORT` | Connection port (587=TLS, 465=SSL) | `587` |
| `SMTP_USER` | Login username/email | `your-email@gmail.com` |
| `SMTP_PASSWORD` | Login password or app password | `xxxx xxxx xxxx xxxx` |
| `SMTP_ENCRYPTION` | Encryption type | `tls` or `ssl` |
| `MAIL_FROM` | Sender email address | `your-email@gmail.com` |
| `MAIL_FROM_NAME` | Sender display name | `PhoneHub` |

### OTP Security Settings

| Setting | Value | Purpose |
|---------|-------|---------|
| `OTP_LENGTH` | `6` | Number of digits in verification code |
| `OTP_EXPIRY_MINUTES` | `15` | Code expires after 15 minutes |
| `OTP_HASH_ALGORITHM` | `sha256` | Cryptographic algorithm for OTP storage |
| `MAX_OTP_ATTEMPTS` | `3` | Maximum verification attempts |
| `OTP_RATE_LIMIT_SECONDS` | `60` | Minimum seconds between resend requests |
| `VERIFY_EMAIL_REQUIRED` | `true` | Require email verification for login |
| `DEBUG_MODE` | `false` | Disable debug console display |
| `LOG_EMAILS` | `true` | Log email sends to email.log file |

---

## Troubleshooting

### Email Not Received

1. **Check credentials**
   - Verify SMTP_USER and SMTP_PASSWORD are correct
   - For Gmail, confirm you used the 16-character app password, not your regular password

2. **Check spam/junk folder**
   - Emails might be filtered as spam
   - Look for PhoneHub emails in spam

3. **Enable logging**
   - Set `LOG_EMAILS` to `true` in `email_config.php`
   - Check `logs/email.log` file for error messages
   - Logs show: timestamp, recipient email, and any error messages

4. **Firewall/Port issues**
   - Ensure port 587 (TLS) or 465 (SSL) is open
   - Ask your hosting provider if they block outgoing SMTP connections

### "Email service not configured" Error

- Verify SMTP credentials are set in `email_config.php`
- Ensure `SMTP_USER` and `SMTP_PASSWORD` are not empty
- Check that values don't still contain placeholder text like `your-email@gmail.com`

### Connection Timeout

- Verify correct SMTP_HOST and SMTP_PORT
- Try different port: 587 (TLS) or 465 (SSL)
- Check firewall settings
- Verify internet connectivity

### Authentication Failed

- Double-check SMTP_USER and SMTP_PASSWORD
- For Gmail, ensure you used app password (16 characters), not regular password
- Ensure credentials are typed exactly with no extra spaces

---

## Security Features

### OTP Hashing
- All OTP codes are hashed with SHA256 + salt before database storage
- Even if database is compromised, OTP codes cannot be recovered
- Prevents database breach from exposing active verification codes

### Secure Comparison
- Verification uses timing-attack resistant comparison (`hash_equals`)
- Protects against brute force attacks

### Rate Limiting
- Users limited to 3 verification attempts per code
- Minimum 60 seconds between resend requests
- Prevents abuse and brute force attacks

### Email Logging
- All email sends logged with timestamps
- Optional logging to `logs/email.log` for debugging
- Tracks which emails were sent and any errors

---

## Testing

### Manual Testing
1. Create a new account with your real email
2. Allow registration to complete
3. Should see "Verification code sent to your email"
4. Check email inbox for PhoneHub verification message
5. Copy the code and verify email
6. Should complete registration and auto-login

### Debug Mode
- For development, set `DEBUG_MODE` to `true` in `email_config.php`
- Creates debug page with OTP codes for testing without email
- Access: `otp-debug.php?user_id=1`
- **Never enable in production!**

---

## Production Checklist

Before going live:

- [ ] SMTP credentials configured and tested
- [ ] DEBUG_MODE set to `false`
- [ ] VERIFY_EMAIL_REQUIRED set to `true`
- [ ] Email template tested (recipient receives styled email)
- [ ] OTP expiry time appropriate (15 minutes recommended)
- [ ] Logs directory exists and is writable
- [ ] Email logging enabled for monitoring
- [ ] Backup SMTP provider configured (optional)
- [ ] SSL certificate valid
- [ ] Contact/support email updated

---

## Support

For issues with SMTP configuration:
1. Enable LOG_EMAILS in email_config.php
2. Check logs/email.log for error messages
3. Verify SMTP provider documentation
4. Test with a different email account if available
5. Contact your SMTP provider's support if issues persist

---

## More Information

- [Gmail App Passwords Help](https://support.google.com/accounts/answer/185833)
- [Outlook SMTP Settings](https://support.microsoft.com/en-us/office/pop-imap-and-smtp-settings-d088b986-291d-45a9-a720-fdad732b3ff1)
- [RFC 5321 - SMTP Protocol](https://tools.ietf.org/html/rfc5321)
