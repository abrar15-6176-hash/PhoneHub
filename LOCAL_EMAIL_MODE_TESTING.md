# Local Email Mode - Testing Guide

## Overview

The system is now configured to work in **LOCAL EMAIL MODE** for development and testing. This means OTP codes will be **logged to files instead of sent over SMTP**, allowing you to test the complete registration and email verification flow without needing real Gmail credentials.

## How It Works

### 1. **Registration Process**
When you register an account:
- System generates a 6-digit OTP code
- **LOCAL MODE**: OTP is stored in `local_otp.txt` file (in project root)
- **LOCAL MODE**: OTP is also logged to `email.log` file
- Registration completes successfully with redirect to verification page

### 2. **OTP Code Display**
After registration in local mode, you'll see:
```
✅ Account created successfully!

🔍 LOCAL MODE - Test OTP Code:
Your OTP: 123456

Redirecting to email verification in 3 seconds...
```

### 3. **Verification Process**
- Copy the displayed OTP code
- Proceed to email verification page
- Enter the OTP to verify your email
- Account becomes active upon successful verification

## Testing Steps

### Step 1: Register a New Account
1. Go to: `http://localhost/Ecmerce/register.php`
2. Fill in the form with test data:
   - **First Name**: John
   - **Last Name**: Doe
   - **Username**: johndoe
   - **Email**: john@example.com (any email works in local mode)
   - **Phone**: 123-456-7890 (optional)
   - **Address**: 123 Main St (optional)
   - **Password**: password123
   - **Confirm Password**: password123
3. Click "Register"

### Step 2: Copy the OTP Code
After submission, you'll see the success message with the OTP code displayed:
- **Option A**: Copy from the displayed code on screen
- **Option B**: Check `email.log` file in project root
- **Option C**: Check `local_otp.txt` file in project root

### Step 3: Verify Email
1. System automatically redirects to `verify-email.php`
2. Enter the OTP code you received
3. Click "Verify Email"
4. Upon success, you'll be automatically logged in

### Step 4: Confirm Success
After successful verification:
- User dashboard loads
- Email is marked as verified in database
- Account is fully operational

## File Locations

### OTP Storage Files
- **`email.log`** - Complete email send log (includes timestamp, email, status)
- **`local_otp.txt`** - Current OTP code in JSON format (useful for debugging)

### Example `local_otp.txt` Content
```json
{
    "email": "john@example.com",
    "otp": "123456",
    "timestamp": "2026-01-15 14:30:00",
    "expires": "2026-01-15 14:45:00"
}
```

### Example `email.log` Content
```
2026-01-15 14:30:00 - To: john@example.com - Status: SUCCESS (LOCAL MODE - NO EMAIL SENT)
2026-01-15 14:30:15 - To: jane@example.com - Status: SUCCESS (LOCAL MODE - NO EMAIL SENT)
```

## Configuration

### Current Setting
```php
// In includes/email_config.php
define('ENABLE_LOCAL_EMAIL_MODE', true); // ← Local mode ACTIVE
```

### To Switch to Real SMTP (Production)
When ready to use real Gmail SMTP:

1. **Open**: `includes/email_config.php`
2. **Comment out** local email mode:
   ```php
   define('ENABLE_LOCAL_EMAIL_MODE', false);
   ```
3. **Uncomment** Gmail configuration:
   ```php
   define('SMTP_HOST', 'smtp.gmail.com');
   define('SMTP_PORT', 587);
   define('SMTP_USER', 'your-email@gmail.com');      // ← Update with your email
   define('SMTP_PASSWORD', 'your-app-password');     // ← Update with app password
   define('SMTP_ENCRYPTION', 'tls');
   define('MAIL_FROM', 'your-email@gmail.com');      // ← Update with your email
   define('MAIL_FROM_NAME', 'PhoneHub');
   ```

4. **Obtain Gmail App Password**:
   - Go to: https://myaccount.google.com/apppasswords
   - Generate a new app password (16 characters)
   - Update `SMTP_PASSWORD` with this code

## Troubleshooting

### Registration Shows "Unable to send email"
**Cause**: SMTP configuration is invalid but local mode is disabled
**Solution**: 
- Enable local mode in `email_config.php`
- OR update real SMTP credentials

### OTP Code Not Showing on Success Page
**Cause**: Local OTP storage failed
**Solution**:
- Check file permissions on project root directory
- Ensure `local_otp.txt` can be created
- Check `email.log` file for OTP code

### Verification Page Not Loading
**Cause**: User ID not passed correctly
**Solution**:
- Check URL has `?user_id=X` parameter
- Try manual navigation to `verify-email.php`
- Check database for user creation

### OTP Verification Fails
**Cause 1**: Wrong OTP code entered
**Cause 2**: OTP expired (15 minutes default)
**Solution**: 
- Request a new OTP code
- Re-register if expired

## Key Features in Local Mode

✅ **Complete Flow Testing**
- Registration form validation
- Database user creation
- OTP generation and logging
- Email verification process
- Auto-login upon verification

✅ **No External Dependencies**
- No real SMTP server needed
- No Gmail account needed
- No network calls required
- Fast testing cycle

✅ **Production-Ready Code**
- Same infrastructure as production
- Just different email delivery method
- Easy switch to real SMTP

✅ **Audit Trail**
- All operations logged to `email.log`
- Full timestamps and status tracking
- Easy debugging and testing verification

## Testing Scenarios

### Scenario 1: Happy Path
1. Register valid user ✓
2. OTP displayed ✓
3. Enter OTP on verification page ✓
4. Email verified ✓
5. Auto-login to dashboard ✓

### Scenario 2: Wrong OTP
1. Register user
2. Enter wrong OTP code
3. System shows error
4. Request new OTP
5. Enter correct code
6. Verification succeeds

### Scenario 3: Expired OTP
1. Register user
2. Wait 15+ minutes
3. Try to verify with old OTP
4. System shows "OTP Expired"
5. Request new OTP
6. Verify with fresh code

### Scenario 4: Resend Code
1. Register user
2. Don't verify immediately
3. Click "Resend Code" button
4. New OTP generated
5. Verify with new code
6. Success

## Next Steps After Local Testing

1. **Verify All Flows Work**
   - ✓ Registration
   - ✓ OTP generation
   - ✓ Email verification
   - ✓ Auto-login

2. **Test User Dashboard**
   - Login works
   - User profile shows correct email
   - Email verification status shows "Verified"

3. **Configure Real SMTP** (when ready)
   - Obtain Gmail app password
   - Update credentials in `email_config.php`
   - Disable local mode
   - Test with real Gmail sending

4. **Monitor Production**
   - Check `email.log` for delivery status
   - Monitor OTP sending performance
   - Track user verification rates

## Support Files

- [PHPMAILER_SETUP.md](PHPMAILER_SETUP.md) - PHPMailer configuration guide
- [email-config.php](email-config.php) - Interactive setup wizard
- [IMPLEMENTATION_STATUS.md](IMPLEMENTATION_STATUS.md) - Implementation details
- [README_PHPMAILER.md](README_PHPMAILER.md) - Complete setup instructions

---

**Last Updated**: 2026-01-15  
**Status**: ✅ LOCAL MODE ACTIVE - TESTING READY
