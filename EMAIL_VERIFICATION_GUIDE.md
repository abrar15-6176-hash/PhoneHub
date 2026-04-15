# 📧 Email Verification & Enhanced Registration System

## ✅ What's New

Your PhoneHub e-commerce platform now has:

1. **Enhanced Registration** - Collect more user information:
   - First Name ✅
   - Last Name ✅
   - Phone Number ✅
   - Address ✅
   - Username ✅
   - Email ✅
   - Password ✅

2. **Email Verification System** - 6-digit OTP codes:
   - Automatic OTP generation
   - Email sending with HTML templates
   - 15-minute expiration
   - Resend OTP functionality
   - Debug mode for testing

3. **Database Changes** - User table now includes:
   - `first_name` - User's first name
   - `last_name` - User's last name
   - `email_verified` - Email verification status (0=not verified, 1=verified)
   - `otp` - Current OTP code (6 digits)
   - `otp_expiry` - OTP expiration timestamp

---

## 🚀 How It Works

### Registration Flow

```
1. User visits /register.php
   ↓
2. Fills in enhanced form (name, email, password, etc.)
   ↓
3. System validates all fields
   ↓
4. Creates user account with email_verified = 0
   ↓
5. Generates 6-digit OTP
   ↓
6. Sends OTP via email (or shows in debug mode)
   ↓
7. Redirects to /verify-email.php?user_id=X
   ↓
8. User enters OTP code
   ↓
9. System validates OTP and expiry
   ↓
10. Marks email as verified (email_verified = 1)
    ↓
11. Logs user in automatically
    ↓
12. Redirects to dashboard
```

### Login Requirements

- **Username/Email**: Correct credentials ✓
- **Password**: Correct password ✓
- **Email Status**: Must be verified (email_verified = 1)
- **Result**: If email not verified, user is directed to verification page

---

## 📝 Registration Form Fields

### Required Fields (*)
| Field | Type | Validation |
|-------|------|-----------|
| First Name | Text | Required, 1-100 chars |
| Last Name | Text | Required, 1-100 chars |
| Username | Text | Required, 3-50 chars, Unique |
| Email | Email | Required, Valid email, Unique |
| Password | Password | Required, Min 6 chars |
| Confirm Password | Password | Required, Must match password |

### Optional Fields
| Field | Type | Notes |
|-------|------|-------|
| Phone | Tel | Format: any phone format |
| Address | Textarea | Full address |

---

## 🔐 OTP System

### OTP Generation
- **Format**: 6-digit numeric code (000000 - 999999)
- **Generation**: Random using `random_int(0, 999999)`
- **Expiry**: 15 minutes from generation
- **Resend**: Users can request new OTP anytime

### OTP Validation
- OTP must match exactly
- OTP must not be expired
- After successful verification: OTP is cleared from database
- Wrong OTP: Error message, user can retry

### Security Features
- OTP stored in database (not in session)
- OTP cleared after successful verification
- Expiry timestamp prevents old OTP usage
- 15-minute window is sufficient but secure

---

## 📧 Email Features

### Email Template
```
To: user@email.com
Subject: PhoneHub - Email Verification Code

Body: HTML email with:
- PhoneHub header
- Greeting with first name
- Instructions
- 6-digit OTP in large, bold format
- Expiry warning (15 minutes)
- Security notice
- Footer with copyright
```

### Email Configuration

Located in: `includes/email_config.php`

```php
define('MAIL_FROM', 'noreply@phonehub.local');
define('MAIL_FROM_NAME', 'PhoneHub');
define('DEBUG_MODE', true); // Set to false in production
```

### Debug Mode

**When DEBUG_MODE = true:**
- Emails are still sent (if mail server available)
- OTP codes are logged to `otp_debug.log`
- Debug page accessible at `/otp-debug.php`
- Failed emails don't block registration

**When DEBUG_MODE = false (Production):**
- Email sending is required
- If email fails, registration fails
- OTP codes are not logged
- Debug page is blocked

---

## 🧪 Testing & Debug Mode

### Access OTP Debug Console

```
URL: http://localhost/Ecmerce/otp-debug.php
```

This page shows:
- All recently generated OTP codes
- Email addresses
- User IDs
- Timestamps
- One-click copy button

### Testing Without Email Server

Since local systems often don't have mail configured:

1. **Debug Mode is ENABLED by default**
2. **OTP codes are logged** for testing
3. **Access debug console** to see codes
4. **Copy and paste** codes into verification page

### Production Setup

To send real emails:

1. **Configure mail server** on your server
2. **Update email_config.php** with SMTP settings (optional)
3. **Set DEBUG_MODE = false**
4. **Test with real email** before going live

---

## 🔑 Key Files & Functions

### New/Modified Files

| File | Purpose |
|------|---------|
| `register.php` | Enhanced registration form |
| `verify-email.php` | OTP verification page |
| `otp-debug.php` | Debug console |
| `includes/auth.php` | Enhanced with OTP functions |
| `includes/email_config.php` | Email configuration |
| `login.php` | Updated for verification check |

### New Authentication Functions

```php
// Generate 6-digit OTP
generateOTP()

// Send OTP via email
sendOTPEmail($email, $otp, $firstName)

// Register user with email verification
registerUser($username, $email, $password, 
             $firstName, $lastName, $phone, $address)

// Verify OTP code
verifyOTP($userId, $otp)

// Resend OTP to user
resendOTP($userId)

// Enhanced login (checks email verification)
loginUser($username, $password)
  Returns: ['success' => bool, 'message' => string, 'user_id' => int]
```

---

## 💾 Database Schema

### Users Table Structure

```sql
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  first_name VARCHAR(100),                    -- NEW
  last_name VARCHAR(100),                     -- NEW
  phone VARCHAR(20),
  address TEXT,
  city VARCHAR(50),
  zipcode VARCHAR(10),
  role ENUM('user', 'admin') DEFAULT 'user',
  email_verified INT DEFAULT 0,              -- NEW (0=not verified, 1=verified)
  otp VARCHAR(6),                            -- NEW (6-digit code)
  otp_expiry TIMESTAMP NULL,                 -- NEW (expiration time)
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🎯 Admin Account Status

**Default Admin:**
- Username: `admin`
- Password: `admin123`
- Email Verified: ✅ YES (manually verified)
- Status: Can login immediately

---

## 📋 Verification Checklist

- ✅ Database columns added
- ✅ Registration form updated with new fields
- ✅ Email verification page created
- ✅ OTP generation and validation
- ✅ Email sending configured
- ✅ Debug mode with OTP logging
- ✅ Login verification check
- ✅ Admin account pre-verified
- ✅ Error handling and validation
- ✅ Responsive design

---

## 🚨 Error Handling

### Registration Errors
- ❌ Missing required fields
- ❌ Invalid email format
- ❌ Passwords don't match
- ❌ Password too short (< 6 chars)
- ❌ Username already exists
- ❌ Email already registered

### Verification Errors
- ❌ Invalid user ID
- ❌ User already verified
- ❌ Empty OTP code
- ❌ Invalid OTP format (not 6 digits)
- ❌ Incorrect OTP
- ❌ OTP expired (> 15 minutes)

### Login Errors
- ❌ Invalid credentials
- ❌ Email not verified (with link to verification)
- ❌ User not found

---

## 📞 User Journey

### New User

1. ✅ Visit `/register.php`
2. ✅ Fill form with name, email, password
3. ✅ Click "Create Account"
4. ✅ Success message shows
5. ✅ Redirected to `/verify-email.php`
6. ✅ Copy OTP from email (or debug console)
7. ✅ Paste OTP into verification form
8. ✅ Click "Verify Email"
9. ✅ Auto-logged in and redirected to dashboard
10. ✅ Full access to shopping features

### Existing User (Unverified)

1. ✅ Visit `/login.php`
2. ✅ Enter credentials
3. ✅ See error: "Please verify your email first"
4. ✅ Click link to verification page
5. ✅ Continue with verification process

### Admin User

1. ✅ Visit `/login.php`
2. ✅ Enter: admin / admin123
3. ✅ Auto-logged in (pre-verified)
4. ✅ Redirected to dashboard
5. ✅ Access to `/admin/`

---

## 🔐 Security Best Practices

✅ **Implemented:**
- Password hashing with bcrypt
- OTP is 6 random digits
- OTP expires after 15 minutes
- OTP stored in database (not session)
- Email validation (RFC format)
- SQL injection prevention (real_escape_string)
- Session-based authentication
- Role-based access control

📋 **Recommendations for Production:**
1. Use prepared statements (PDO/MySQLi)
2. Enable HTTPS/SSL
3. Set DEBUG_MODE = false
4. Configure real mail server
5. Rate limit OTP requests
6. Add CSRF tokens
7. Log security events
8. Regular backups

---

## 💡 Testing Guide

### Quick Test (Using Debug Mode)

1. **Visit Register**: http://localhost/Ecmerce/register.php
2. **Fill Form**:
   - First Name: John
   - Last Name: Doe
   - Username: johndoe123
   - Email: john@example.com
   - Phone: 0123456789
   - Address: 123 Main St
   - Password: password123
   - Confirm: password123

3. **Submit Form**
4. **Visit Debug Page**: http://localhost/Ecmerce/otp-debug.php
5. **Copy OTP Code** (e.g., 123456)
6. **Paste into Verification Page**
7. **Click Verify**
8. **Login**: Use same email/username and password
9. **Access Dashboard**: You should be logged in!

### Admin Test

1. **Visit Login**: http://localhost/Ecmerce/login.php
2. **Enter**:
   - Username: admin
   - Password: admin123
3. **Click Login**
4. **Access Admin**: Visit http://localhost/Ecmerce/admin/

---

## 📊 Database Status

### Existing Users

```sql
SELECT id, username, email, first_name, last_name, email_verified 
FROM users;
```

| ID | Username | Email | First Name | Last Name | Verified |
|---|---|---|---|---|---|
| 1 | admin | admin@ecommerce.com | NULL | NULL | ✅ |
| 2 | kfjishan | kfjishan@gmail.com | NULL | NULL | ❌ |
| 3 | Tanzid | tanzid@gmail.com | NULL | NULL | ❌ |

### Update Old Users

```sql
-- Mark email as verified (for manual confirmation)
UPDATE users SET email_verified = 1 WHERE id = 2;

-- OR generate new OTP
UPDATE users SET otp = LPAD(FLOOR(RAND() * 1000000), 6, '0'), 
                otp_expiry = DATE_ADD(NOW(), INTERVAL 15 MINUTE) 
WHERE email_verified = 0;
```

---

## ✨ Features Summary

### Customer Registration
- ✅ Extended form with name, address
- ✅ Email verification required
- ✅ 6-digit OTP system
- ✅ Auto-login after verification
- ✅ Resend OTP option

### Security
- ✅ Bcrypt password hashing
- ✅ OTP expiration
- ✅ Email validation
- ✅ Verified email check at login

### Development
- ✅ Debug mode for testing
- ✅ OTP logging console
- ✅ No email server required locally
- ✅ Easy production setup

---

## 🎉 You're All Set!

Your e-commerce platform now has:
- Professional registration system
- Email verification with OTP
- Enhanced user profiles
- Secure authentication

**Next Steps:**
1. Test the registration flow
2. Create test accounts
3. Verify the OTP system works
4. Test login with verified accounts
5. Configure real email for production

For testing, use: **http://localhost/Ecmerce/otp-debug.php**

Happy selling! 🚀
