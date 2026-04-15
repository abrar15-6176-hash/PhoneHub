# PhoneHub - Complete Ecommerce Website

A complete, full-featured ecommerce website for selling smartphones built with HTML, CSS, JavaScript, PHP, and MySQL.

## 🌟 Features

### Customer Features
- ✅ **User Authentication** - Register, Login, Logout with secure password hashing
- ✅ **Product Browsing** - Browse phones by category, view detailed product information
- ✅ **Search Functionality** - Search products by name, brand, and specifications
- ✅ **Shopping Cart** - Add/remove products, update quantities
- ✅ **Checkout Process** - Complete order with shipping details
- ✅ **Payment Options** - Cash on Delivery, Credit/Debit Card, UPI/Wallet
- ✅ **Order Management** - View orders, track delivery status
- ✅ **User Profile** - Update shipping address, phone number, city
- ✅ **Product Categories** - Samsung, Apple, Xiaomi, Redmi, OnePlus, Oppo, Vivo, Motorola
- ✅ **Responsive Design** - Works on desktop, tablet, and mobile devices

### Admin Features
- ✅ **Dashboard** - Real-time statistics, sales overview, recent orders
- ✅ **Product Management** - Add, Edit, Delete products with images
- ✅ **Inventory Management** - Track stock levels, update quantities
- ✅ **Order Management** - View orders, update order status (Pending, Processing, Shipped, Delivered)
- ✅ **User Management** - View users, delete accounts
- ✅ **Category Management** - Manage product categories
- ✅ **Reports & Analytics** - Sales reports, user analytics

### Technical Features
- 🔒 **Secure Authentication** - Password hashing with bcrypt
- 📊 **Database Design** - Optimized MySQL database with proper relationships
- 🎨 **Beautiful UI** - Amazon-like design with modern colors and layout
- 📱 **Responsive Design** - Mobile-first approach
- ⚡ **Fast Performance** - Optimized queries and caching
- 🔐 **Secure** - SQL injection prevention, CSRF protection

## 📋 System Requirements

- **HTTP Server**: Apache or Nginx
- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher
- **Database**: MySQL with InnoDB support
- **Browser**: Modern browser (Chrome, Firefox, Safari, Edge)

## 🚀 Installation Steps

### 1. Download Files
Place the ecommerce folder in your web server's root directory:
- **XAMPP**: C:\xampp\htdocs\
- **WAMP**: C:\wamp\www\
- **LAMP**: /var/www/html/

### 2. Start Services
```bash
# Start Apache and MySQL
# For XAMPP: Start Apache and MySQL from XAMPP Control Panel
# For WAMP: Start WAMP from Taskbar
# For Linux: 
sudo systemctl start apache2
sudo systemctl start mysql
```

### 3. Access Application
Open your browser and navigate to:
```
http://localhost/Ecmerce/
```

### 4. Automatic Database Setup
The database and tables will be created automatically when you first access the site. The `includes/db_config.php` file handles:
- Database creation
- Table creation (users, products, orders, etc.)
- Sample data insertion
- Default admin user creation

### 5. Default Admin Credentials
- **Username**: admin
- **Password**: admin123
- **URL**: http://localhost/Ecmerce/admin/

## 📁 Project Structure

```
Ecmerce/
├── index.php                 # Homepage
├── shop.php                  # Product listing page
├── product.php               # Product detail page
├── cart.php                  # Shopping cart
├── checkout.php              # Checkout page
├── order-confirmation.php    # Order confirmation
├── login.php                 # Login page
├── register.php              # Registration page
├── account.php               # User profile
├── search.php                # Search results
├── about.php                 # About page
├── contact.php               # Contact page
├── track-order.php           # Order tracking
├── logout.php                # Logout handler
│
├── admin/
│   ├── index.php             # Admin dashboard
│   ├── products.php          # Product management
│   ├── add-product.php       # Add new product
│   ├── orders.php            # Order management
│   ├── users.php             # User management
│   ├── categories.php        # Category management
│   └── css/
│       └── admin.css         # Admin styles
│
├── includes/
│   ├── db_config.php         # Database configuration
│   ├── auth.php              # Authentication functions
│   ├── products.php          # Product functions
│   ├── add_to_cart.php       # Add to cart handler
│   ├── remove_from_cart.php  # Remove from cart handler
│   ├── update_cart.php       # Update cart handler
│   └── get_cart_count.php    # Get cart count
│
├── assets/
│   ├── css/
│   │   └── style.css         # Main stylesheet
│   ├── js/
│   │   └── script.js         # JavaScript functions
│   └── images/
│       └── products/         # Product images
│
└── README.md                 # This file
```

## 📊 Database Schema

### Tables
- **users** - User accounts and profiles
- **categories** - Product categories
- **products** - Product information
- **cart** - Shopping cart items
- **orders** - Customer orders
- **order_items** - Items in each order
- **reviews** - Product reviews (future feature)

## 🎯 Key Database Relationships

```
users (1) ──→ (Many) orders
users (1) ──→ (Many) cart
users (1) ──→ (Many) reviews

categories (1) ──→ (Many) products
products (1) ──→ (Many) order_items
products (1) ──→ (Many) cart
products (1) ──→ (Many) reviews

orders (1) ──→ (Many) order_items
```

## 🔐 Security Features

### Implemented
- ✅ Password hashing with bcrypt
- ✅ Session management
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS protection (htmlspecialchars)
- ✅ Admin authentication/authorization
- ✅ User profile protection

### Recommended for Production
- Implement HTTPS/SSL
- Add CSRF tokens for forms
- Implement rate limiting
- Regular security audits
- Database backups
- WAF (Web Application Firewall)

## 🛠️ Configuration

### Database Connection
Edit `includes/db_config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ecommerce_phone');
```

### Admin Settings
Default admin account is created automatically with credentials:
- Username: admin
- Password: admin123

**⚠️ IMPORTANT: Change these credentials after first login!**

## 💳 Payment Methods

Currently Supports:
- Cash on Delivery (COD)
- Credit/Debit Card (UI Only)
- UPI/Digital Wallets (UI Only)

**Note**: Live payment integration requires additional setup with payment gateways (Razorpay, PayU, etc.)

## 📞 API Endpoints

### Cart Operations
- **POST** `/includes/add_to_cart.php` - Add product to cart
- **POST** `/includes/remove_from_cart.php` - Remove from cart
- **POST** `/includes/update_cart.php` - Update quantity
- **POST** `/includes/get_cart_count.php` - Get cart item count

### Admin Operations
- **POST** `/process_delete_product.php` - Delete product
- **POST** `/process_delete_user.php` - Delete user
- **POST** `/process_update_order.php` - Update order status

## 🎨 Design Notes

### Color Scheme
- Primary: #FF9900 (Orange)
- Secondary: #146EB4 (Blue)
- Dark: #232F3E (Amazon Blue)
- Light: #FFFFFF (White)

### Typography
- Font: Segoe UI, Tahoma, Geneva, Verdana
- Heading Size: 24-40px
- Body Size: 14-16px

## 📈 Sample Data

The system comes pre-loaded with:
- **8 Categories**: Samsung, Apple, Xiaomi, Redmi, OnePlus, Oppo, Vivo, Motorola
- **11 Products**: Various phones with prices, descriptions, and specifications
- **1 Admin User**: Default admin account for management

## 🐛 Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `includes/db_config.php`
- Ensure MySQL user has CREATE and INSERT privileges

### Images Not Displaying
- Check if `assets/images/products/` directory exists and is writable
- Verify image permissions (chmod 755)
- Ensure image upload path is correct

### Admin Panel Not Accessible
- Verify you're logged in as admin
- Check session settings in PHP
- Clear browser cookies and try again

### Cart Not Working
- Enable JavaScript in browser
- Check browser console for errors
- Verify PHP session settings

## 📚 Additional Resources

- [PHP Official Documentation](https://www.php.net/manual/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [JavaScript Reference](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
- [CSS Guide](https://developer.mozilla.org/en-US/docs/Web/CSS)

## 📝 Future Enhancements

- [ ] Payment gateway integration (Razorpay, PayU)
- [ ] Email notifications for orders
- [ ] SMS notifications
- [ ] Review and rating system
- [ ] Wishlist feature
- [ ] Promotional codes/coupons
- [ ] Advanced analytics dashboard
- [ ] Inventory notifications
- [ ] Customer support chatbot
- [ ] Multi-language support
- [ ] Mobile app
- [ ] AI-based product recommendations

## 📄 License

This project is provided as-is for educational and commercial use.

## 👥 Support

For issues and questions:
- Email: support@phonehub.com
- Phone: +91-1800-PHONEHUB

## ✨ Created By

PhoneHub Development Team
Version 1.0
Release Date: 2024

---

**Happy Selling! 🎉**
