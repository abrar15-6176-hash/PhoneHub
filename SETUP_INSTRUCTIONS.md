# 🚀 PhoneHub - Setup Instructions

## ⚠️ Requirements

To run this ecommerce website, you need to install:

1. **XAMPP** (Apache + MySQL + PHP) - Recommended
2. **PHP 7.4+** with MySQL support
3. **MySQL Server**
4. **Modern Web Browser**

---

## 📥 Installation Steps

### Step 1: Install XAMPP (Easiest Method)

1. Download XAMPP from: https://www.apachefriends.org/
2. Install XAMPP with Apache and MySQL
3. Place the `Ecmerce` folder in: `C:\xampp\htdocs\`
4. Open XAMPP Control Panel and start **Apache** and **MySQL**

### Step 2: Access the Website

Open your browser and go to:
```
http://localhost/Ecmerce/
```

### Step 3: First Time Setup

The database will be **automatically created** when you first access the site.

When you see the homepage, the following will happen:
- ✅ Database `ecommerce_phone` will be created
- ✅ All tables will be created
- ✅ Sample products will be inserted (11 phones)
- ✅ Default admin user will be created

### Step 4: Admin Login

Go to the **Admin Panel**:
```
http://localhost/Ecmerce/admin/
```

**Login Credentials:**
- Username: `admin`
- Password: `admin123`

⚠️ **Change these credentials** after first login!

---

## 🆘 Troubleshooting

### Problem: "PHP is not recognized"
**Solution:** Install XAMPP or add PHP to system PATH

### Problem: "Can't connect to MySQL"
**Solution:** 
- Make sure MySQL is running in XAMPP Control Panel
- Check MySQL username and password in `includes/db_config.php`
- Default: username=`root`, password=`` (empty)

### Problem: "Database error"
**Solution:**
- Delete the database: `DROP DATABASE ecommerce_phone;`
- Refresh the homepage to recreate it
- Or manually import the database dump

### Problem: "Images not displaying"
**Solution:**
- Ensure `assets/images/products/` folder exists
- Set folder permissions to 755
- Upload product images through admin panel

---

## 📊 Default Database Credentials

```php
Host: localhost
Username: root
Password: (empty)
Database: ecommerce_phone
```

Edit in: `/includes/db_config.php`

---

## 🎯 Quick Start Checklist

- [ ] XAMPP installed
- [ ] Apache started
- [ ] MySQL started
- [ ] Ecmerce folder in `C:\xampp\htdocs\`
- [ ] Access http://localhost/Ecmerce/
- [ ] Database auto-created
- [ ] Admin login works (admin/admin123)
- [ ] Can add products in admin panel
- [ ] Can browse products as customer
- [ ] Can add to cart and checkout

---

## 📁 Project Files

All files are in: `C:\Users\hp\Desktop\Ecmerce\`

```
Ecmerce/
├── Frontend Files (HTML/PHP)
├── Admin Panel (admin/)
├── Includes (includes/)
├── Assets (CSS, JS, Images)
└── Database Config (includes/db_config.php)
```

---

## 🆕 Sample Test Data

**Pre-loaded Products:**
- Samsung Galaxy S23, A13
- Apple iPhone 14 Pro, 13
- Xiaomi 12
- Redmi Note 12, A1
- OnePlus 11
- Oppo A16
- Vivo Y15
- Motorola G32

**Test User:**
- Create new account via Register page
- Use any email and password

---

## ✅ Everything is Ready!

Once XAMPP is running, just open:
### 🌐 http://localhost/Ecmerce/

Enjoy! 🎉
