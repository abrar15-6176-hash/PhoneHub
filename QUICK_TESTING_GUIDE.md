# Quick Testing Guide - Email Verification System

Follow these steps to test the SMTP-based email verification system.

---

## Pre-Test Checklist

- [ ] XAMPP running (Apache + MySQL)
- [ ] PhoneHub database created and populated
- [ ] SMTP credentials configured in `includes/email_config.php`
- [ ] Internet connection available
- [ ] Email account ready to receive test emails

---

## Test 1: Basic Registration with Email Verification

### Steps:

1. **Start Test:**
   - Open browser
   - Navigate to `http://localhost/Ecmerce/register.php`

2. **Fill Registration Form:**
   - First Name: `Test`
   - Last Name: `User`
   - Username: `testuser123` (use unique name each test)
   - Email: `your-email@gmail.com` (your real email)
   - Phone: `1234567890`
   - Address: `123 Test Street`
   - Password: `Test123456`
   - Confirm Password: `Test123456`

3. **Submit Registration:**
   - Click "Register" button
   - Should see: "Account created! Verification email sent..."
   - Page should auto-redirect to verify-email page after 2 seconds

4. **Check Email Inbox:**
   - Look for email from: `PhoneHub <your-configured-sender-email>`
   - Subject: `PhoneHub - Email Verification Code`
   - Email should contain: 6-digit code, account info, instructions

5. **Enter Verification Code:**
   - Copy 6-digit code from email
   - Paste into verification field
   - Click "Verify Email"

6. **Verify Success:**
   - Should see: "✓ Email verified successfully!"
   - Auto-redirect to dashboard after 2 seconds
   - Should be logged in as the new user
   - Page shows user name and account details

**Expected Result:** ✅ Email received with code, verification successful

---

## Test 2: Invalid Verification Code

### Steps:

1. **Start Test:**
   - Complete Test 1 up to "Enter Verification Code" step
   - Don't close the verification page yet

2. **Enter Wrong Code:**
   - Enter `000000` or any wrong 6-digit code
   - Click "Verify Email"

3. **Check Error Message:**
   - Should see: "Invalid code. Please try again."
   - Code input field should still be visible
   - Should still be on verify-email.php

**Expected Result:** ✅ Error shown, page remains on verification form

---

## Test 3: Code Expiration

### Steps:

1. **Start Registration:**
   - Go through registration steps
   - Receive verification email with code
   - **Wait 15 minutes** (or modify OTP_EXPIRY_MINUTES and restart)
   - Try to enter the old code

2. **Enter Expired Code:**
   - Enter the code from email (now expired)
   - Click "Verify Email"

3. **Check Error Message:**
   - Should see: "Code has expired. Please request a new one."
   - Should have "Resend Code" button available

**Expected Result:** ✅ Expired error shown

---

## Test 4: Resend Verification Code

### Steps:

1. **Start Verification:**
   - Have verification page visible
   - Not having received or lost first email

2. **Click Resend Button:**
   - Click "Resend Code" button
   - Should see: "New verification code sent..."

3. **Check Email Inbox:**
   - Look for new email from PhoneHub
   - Should have new 6-digit code (different from first)
   - Subject: `PhoneHub - Email Verification Code`

4. **Verify with New Code:**
   - Copy new 6-digit code
   - Paste into verification field
   - Click "Verify Email"
   - Should succeed with new code

**Expected Result:** ✅ New email received, new code works for verification

---

## Test 5: Rate Limiting on Resend

### Steps:

1. **Start Verification:**
   - Have verification page visible
   - Just received a verification code

2. **Click Resend Multiple Times:**
   - Click "Resend Code" button
   - Immediately click again
   - Should see: "Please wait X seconds before requesting a new code."

3. **Wait for Timer:**
   - Wait 60 seconds (OTP_RATE_LIMIT_SECONDS)
   - Try "Resend Code" again
   - Should now allow resend

**Expected Result:** ✅ Rate limiting prevents immediate resend

---

## Test 6: SMTP Configuration Validation

### Steps:

1. **Check Configuration File:**
   - Open `includes/email_config.php`
   - Verify these are configured:
     ```php
     SMTP_HOST - should NOT be 'smtp.gmail.com' placeholder
     SMTP_PORT - should be 587 or 465
     SMTP_USER - should be your actual email
     SMTP_PASSWORD - should be your app password (not placeholder)
     MAIL_FROM - should be your email
     ```

2. **Test with Wrong Credentials:**
   - Temporarily set SMTP_USER to invalid: `invalid@test.com`
   - Try to register
   - Should see: "Email service not configured" or similar error
   - Check logs/email.log for error details

3. **Restore Correct Credentials:**
   - Fix SMTP_USER back to correct email
   - Try registration again
   - Should work normally

**Expected Result:** ✅ Configuration validation working

---

## Test 7: Verify Database OTP Hashing

### Steps:

1. **Complete Registration:**
   - Register a new account (don't verify yet)
   - Note the email address used

2. **Check Database:**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Navigate to: Database > ecommerce_phone > users table
   - Find the newly created user record

3. **Inspect OTP Column:**
   - Look at the `otp` column
   - Should show: Long hexadecimal string (SHA256 hash)
   - Should NOT show: 6-digit plain text number
   - Example: `a3f8e9b2c1d4f6e7a8b9c0d1e2f3a4b5c6d7e8f9a0b1c2d3e4f5a6b7c8d9`

4. **Inspect Expiry:**
   - Look at `otp_expiry` column
   - Should show: Timestamp about 15 minutes in future
   - Format: `2024-01-15 14:30:23` (approximately current time + 15 min)

**Expected Result:** ✅ OTP stored as hash, not plain text

---

## Test 8: Email Logging

### Steps:

1. **Enable Email Logging:**
   - Open `includes/email_config.php`
   - Ensure: `define('LOG_EMAILS', true);`

2. **Complete Registration:**
   - Go through full registration with email verification
   - This should send at least one email

3. **Check Log File:**
   - Navigate to: `logs/email.log`
   - Should exist after first email sent
   - Example content:
     ```
     2024-01-15 14:15:23 - Email sent to: user@example.com
     2024-01-15 14:20:15 - Email sent to: another@example.com
     ```

4. **Verify Log Updates:**
   - Resend a code
   - Check email.log again
   - Should have new entry with current timestamp

**Expected Result:** ✅ Email logging working, file created and updated

---

## Test 9: Login with Email Verification Required

### Steps:

1. **Register New Account:**
   - Complete registration but DON'T verify email
   - Don't close verification page

2. **Try to Login:**
   - Open `http://localhost/Ecmerce/login.php`
   - Enter credentials from unverified account
   - Click "Login"

3. **Check Result:**
   - Should see error: "Please verify your email first"
   - OR redirected back to login
   - Should NOT be logged in

4. **Verify Email:**
   - Return to verify-email page
   - Enter correct verification code
   - Should now be logged in

5. **Re-Login After Verification:**
   - Logout
   - Login again with same credentials
   - Should succeed and be logged into dashboard

**Expected Result:** ✅ Login requires verified email

---

## Test 10: Multiple Failed Attempts

### Steps:

1. **Start Verification:**
   - Have verification page visible with valid code
   - (But you'll enter wrong codes)

2. **Enter Wrong Code 3 Times:**
   - First attempt: Enter `111111`, click verify
   - Should see: "Invalid code. Please try again."
   - Second attempt: Enter `222222`, click verify
   - Should see: "Invalid code. Please try again."
   - Third attempt: Enter `333333`, click verify
   - Should see error about too many attempts

3. **Check Behavior After Max Attempts:**
   - Should show: "Too many attempts" or similar
   - Should offer "Resend Code" to get new code

**Expected Result:** ✅ Failed attempt limiting works

---

## Troubleshooting Test Results

### Email Not Received

**Common Causes:**
- SMTP credentials incorrect
- Email filtered to spam folder
- Firewall blocking port 587/465
- Email provider rejecting emails

**Fix Steps:**
1. Check logs/email.log for error messages
2. Verify SMTP_USER and SMTP_PASSWORD in config
3. Check spam/junk folder in email
4. Verify internet connectivity

### "Email service not configured" Error

**Cause:** Configuration incomplete

**Fix:** 
1. Open includes/email_config.php
2. Replace placeholder values:
   - Change `your-email@gmail.com` to your real email
   - Change `xxxx xxxx xxxx xxxx` to real app password
3. Save and try again

### Database Shows Plain OTP Instead of Hash

**Cause:** Old registration function used

**Fix:**
1. Ensure auth.php is updated with hashOTP() calls
2. New registrations will hash OTP
3. Clear old test users from database

### Verification Code Never Expires

**Cause:** OTP_EXPIRY_MINUTES set to 0

**Fix:**
1. Check email_config.php
2. Set OTP_EXPIRY_MINUTES to 15 (or desired minutes)
3. New codes will have proper expiry

---

## Manual Testing via SQL

If you need to test without full registration flow:

### Test OTP Hashing:
```php
<?php
require_once 'includes/email_config.php';
require_once 'includes/auth.php';

$testOtp = '123456';
$hashedOtp = hashOTP($testOtp);

echo "Original OTP: " . $testOtp . "<br>";
echo "Hashed OTP: " . $hashedOtp . "<br>";

// Verify works
$testInput = '123456';
$inputHash = hashOTP($testInput);
if (hash_equals($hashedOtp, $inputHash)) {
    echo "✓ Hash comparison works!";
} else {
    echo "✗ Hash comparison failed!";
}
?>
```

### Test SMTP Connection:
```php
<?php
require_once 'includes/email_config.php';
require_once 'includes/smtp_helper.php';

$testEmail = 'test@example.com';
$testSubject = 'SMTP Test';
$testBody = '<h1>SMTP Test</h1><p>If you see this, SMTP is working!</p>';

$result = sendViaSMTP($testEmail, $testSubject, $testBody, MAIL_FROM, MAIL_FROM_NAME);

if ($result) {
    echo "✓ Email sent successfully!";
} else {
    echo "✗ Email send failed!";
}
?>
```

---

## Success Indicators

When everything is working correctly, you should see:

✅ Email arrives within 5-10 seconds of registration  
✅ Email contains 6-digit verification code  
✅ Email is professionally formatted HTML  
✅ From address shows "PhoneHub <your-email>"  
✅ Verification code works immediately  
✅ Code expires after 15 minutes  
✅ Wrong code shows error  
✅ Resend works with 60-second rate limit  
✅ Email contains sender contact info  
✅ Database stores OTP as SHA256 hash, not plain text  
✅ email.log file created with entries  
✅ User can't login before email verification  

---

## Performance Notes

Expected timing:
- Email delivery: 1-10 seconds (depends on provider)
- Verification processing: <1 second
- Database operations: <1 second
- Page redirects: 1-2 seconds (intentional delay for user clarity)

If operations take >15 seconds:
- Check MySQL connection
- Verify SMTP server connectivity
- Check server/internet bandwidth

---

## Next Steps After Successful Testing

1. **Enable for Production:**
   - Set DEBUG_MODE = false in email_config.php
   - Set VERIFY_EMAIL_REQUIRED = true
   - Verify all tests pass

2. **Configure Backup:**
   - Set up alternative SMTP provider
   - Test failover if primary fails

3. **Monitor Emails:**
   - Watch logs/email.log for errors
   - Set up alerts if emails fail
   - Monitor bounce rates

4. **User Communication:**
   - Add help text for verification issues
   - Create FAQ about email not arriving
   - Provide support contact info

---

## Testing Checklist

Print and check off as you complete tests:

- [ ] Test 1: Basic Registration & Verification
- [ ] Test 2: Invalid Code Rejection  
- [ ] Test 3: Code Expiration
- [ ] Test 4: Resend Code
- [ ] Test 5: Rate Limiting
- [ ] Test 6: SMTP Configuration Validation
- [ ] Test 7: Database OTP Hashing
- [ ] Test 8: Email Logging
- [ ] Test 9: Login with Verification Required
- [ ] Test 10: Multiple Failed Attempts

**Status:** All tests passing ✅ = Ready for production

---

## Support

For issues during testing:
1. Check logs/email.log for error messages
2. Enable DEBUG_MODE=true temporarily to see OTP values
3. Review SMTP_SETUP_GUIDE.md for provider-specific issues
4. Verify SMTP credentials are correct
5. Check email spam/junk folder

All documentation files:
- SMTP_SETUP_GUIDE.md - Configuration instructions
- SMTP_IMPLEMENTATION_SUMMARY.md - Technical details
- QUICK_TESTING_GUIDE.md - This file
