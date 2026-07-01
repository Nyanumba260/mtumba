# MTUMBA SHOP - Children's Second-Hand Clothes E-Commerce Platform

A complete, production-ready e-commerce website for selling children's mtumba (second-hand) clothes for ages 0–14 years.

## 🎯 Features

### User Features
- ✅ User registration and login
- ✅ Google OAuth integration
- ✅ Browse products by category, gender, age group
- ✅ Search and filter products
- ✅ Add products to cart
- ✅ Shopping cart management
- ✅ Checkout with multiple payment options
- ✅ Order tracking
- ✅ Product reviews and ratings
- ✅ Wishlist functionality
- ✅ User profile management
- ✅ Order history
- ✅ Dark mode toggle

### Admin Features
- ✅ Admin dashboard
- ✅ Add/edit/delete products
- ✅ Manage orders
- ✅ Manage users
- ✅ Inventory management
- ✅ Sales reports
- ✅ Low stock alerts

### Payment Integration
- ✅ M-Pesa STK Push integration
- ✅ Cash on Delivery option
- ✅ Payment status tracking

### Product Categories
- Boys
- Girls
- Newborn (0-1 year)
- Toddlers (1-3 years)
- School Wear
- Jackets
- Sweaters
- Shoes

## 📋 Project Structure

```
mtumba_shop/
├── index.php                    # Homepage
├── login.php                    # Login page
├── register.php                 # Registration page
├── dashboard.php                # User dashboard
├── products.php                 # Products listing
├── product-details.php          # Product details
├── cart.php                     # Shopping cart
├── checkout.php                 # Checkout page
├── orders.php                   # Order history
├── profile.php                  # User profile
├── contact.php                  # Contact page
├── faq.php                      # FAQ page
├── logout.php                   # Logout handler
├── add-to-cart.php             # Add to cart handler
├── add-to-wishlist.php         # Wishlist handler
├── update-cart.php             # Update cart handler
├── remove-from-cart.php        # Remove from cart handler
├── submit-review.php           # Review submission
├── get-cart-count.php          # Get cart count
├── forgot-password.php         # Password reset
├── admin/
│   ├── dashboard.php           # Admin dashboard
│   ├── add-product.php         # Add product
│   ├── edit-product.php        # Edit product
│   ├── manage-products.php     # Manage products
│   ├── manage-orders.php       # Manage orders
│   └── manage-users.php        # Manage users
├── includes/
│   ├── db.php                  # Database connection
│   ├── auth.php                # Authentication functions
│   └── database.sql            # Database schema
├── assets/
│   ├── css/
│   │   └── style.css           # Main stylesheet
│   ├── js/
│   │   └── script.js           # JavaScript functionality
│   └── images/                 # Product images
└── README.md                   # This file
```

## 🚀 Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache, Nginx, etc.)
- Composer (optional)

### Step 1: Database Setup

**Option A: Using phpMyAdmin**
1. Open phpMyAdmin in your browser
2. Create a new database named `mtumba_shop`
3. Go to Import tab
4. Select `includes/database.sql`
5. Click Import

**Option B: Using Command Line**
```bash
mysql -u root -p < includes/database.sql
```

### Step 2: Configure Database Connection

Edit `includes/db.php`:
```php
define('DB_HOST', 'localhost');    // Your database host
define('DB_USER', 'root');         // Your database user
define('DB_PASS', '');             // Your database password
define('DB_NAME', 'mtumba_shop');  // Database name
```

### Step 3: Configure Google OAuth

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project
3. Enable Google+ API
4. Create OAuth 2.0 credentials
5. Add authorized redirect URIs
6. Copy Client ID and Client Secret
7. Update `includes/db.php`:
```php
define('GOOGLE_CLIENT_ID', 'YOUR_CLIENT_ID');
define('GOOGLE_CLIENT_SECRET', 'YOUR_CLIENT_SECRET');
```

### Step 4: Configure M-Pesa Integration

1. Register for M-Pesa Daraja API
2. Get Consumer Key and Consumer Secret
3. Update `includes/db.php`:
```php
define('MPESA_CONSUMER_KEY', 'YOUR_KEY');
define('MPESA_CONSUMER_SECRET', 'YOUR_SECRET');
define('MPESA_SHORTCODE', 'YOUR_SHORTCODE');
define('MPESA_PASSKEY', 'YOUR_PASSKEY');
```

### Step 5: Add Product Images

Create `assets/images/` folder and add:
- Product images (200x200px recommended)
- Category images (300x300px recommended)

### Step 6: Run the Application

**Using PHP Built-in Server:**
```bash
cd mtumba_shop
php -S localhost:8000
```

Then open in browser: `http://localhost:8000`

**Using XAMPP:**
1. Copy `mtumba_shop` folder to `htdocs`
2. Start Apache and MySQL
3. Open `http://localhost/mtumba_shop`

## 👥 Default Admin Account

**Email:** admin@mtumbashop.com  
**Password:** admin123

⚠️ **Important:** Change this password immediately after first login!

## 🔐 Security Features

✅ Password hashing with bcrypt  
✅ SQL injection prevention (prepared statements)  
✅ CSRF token protection  
✅ Input validation and sanitization  
✅ Session-based authentication  
✅ Role-based access control  
✅ Secure cookie handling  
✅ XSS protection  

## 🎨 Design Features

- **Modern UI:** Clean, professional design
- **Child-Friendly Colors:** Sky Blue, Soft Yellow, Mint Green, Coral Orange
- **Responsive Design:** Mobile, tablet, and desktop optimized
- **Dark Mode:** Toggle between light and dark themes
- **Smooth Animations:** Professional transitions and effects
- **Accessibility:** WCAG compliant

## 📱 Responsive Breakpoints

- Mobile: 480px and below
- Tablet: 768px
- Desktop: 1200px and above

## 💳 Payment Methods

### M-Pesa
- STK Push integration
- Automatic payment verification
- Transaction ID tracking

### Cash on Delivery
- Manual order confirmation
- Payment collection on delivery

## 📊 Database Schema

### Tables
- **users** - User accounts (buyer/admin)
- **products** - Product listings
- **product_images** - Product image gallery
- **categories** - Product categories
- **cart** - Shopping cart items
- **orders** - Order management
- **order_items** - Order line items
- **payments** - Payment tracking
- **reviews** - Product reviews and ratings
- **wishlist** - User wishlist
- **recently_viewed** - Recently viewed products
- **inventory** - Stock management

## 🔧 Configuration

### Email Configuration
To enable email notifications, configure SMTP in `includes/db.php`:
```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-password');
```

### Site Configuration
```php
define('SITE_URL', 'http://localhost/mtumba_shop');
define('SITE_NAME', 'MTUMBA SHOP');
define('SITE_DESCRIPTION', 'Children\'s Second-Hand Clothes E-Commerce');
```

## 🚀 Deployment

### Hosting Requirements
- PHP 7.4+
- MySQL 5.7+
- 500MB storage minimum
- SSL certificate (HTTPS)

### Deployment Steps
1. Upload files to hosting server
2. Create MySQL database
3. Import `database.sql`
4. Update `includes/db.php` with production credentials
5. Set proper file permissions
6. Enable HTTPS
7. Configure domain

## 📞 Support & Contact

**Email:** support@mtumbashop.com  
**Phone:** +254 722 000 000  
**Hours:** Monday - Friday, 9AM - 5PM EAT  

## 📄 License

This project is provided for educational and commercial use.

## 🤝 Contributing

Contributions are welcome! Please follow the coding standards and submit pull requests.

## 🐛 Bug Reports

Report bugs by creating an issue with:
- Description of the bug
- Steps to reproduce
- Expected vs actual behavior
- Screenshots (if applicable)

## 📝 Changelog

### Version 1.0.0 (2024)
- Initial release
- Complete e-commerce functionality
- Google OAuth integration
- M-Pesa payment integration
- Admin dashboard
- Product reviews and ratings
- Wishlist functionality
- Dark mode toggle

---

**Ready to launch your mtumba shop!** 🚀

For detailed setup instructions and troubleshooting, refer to the documentation files included in the project.
