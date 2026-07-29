# 🏠 Real Estate Booking System

A full-featured Real Estate Booking System built with **PHP**, **MySQL**, **Bootstrap 5**, and **JavaScript**. Features a premium dark theme with glassmorphism effects, Google Maps integration, multi-role authentication, and a comprehensive admin panel.

---

## ✨ Features

### 🔐 Authentication & Roles
- Multi-role registration: **User**, **Agent/Broker**, **Builder**
- Session-based login with role-based dashboard redirects
- CSRF protection on all forms
- Profile management with bio & company details
- Demo credentials on login page

### 🏗️ Property Management
- Full CRUD operations (Add, Edit, Delete)
- Multiple image upload (up to 10 images per property)
- Property types: Apartment, Villa, Plot, Commercial, Penthouse, Farmhouse
- Status tracking: Available, Sold, Under Construction
- Featured property toggle
- 15+ amenity checkboxes (parking, lift, gym, pool, etc.)
- Custom features & key highlights

### 🔍 Advanced Search & Filter
- AJAX-powered real-time search results
- Filters: Location, Price range, Property type, Bedrooms, Bathrooms, Area, Amenities
- Sorting: Price (low/high), Newest, Most viewed
- Property comparison (side-by-side, up to 4)

### 🗺️ Google Maps Integration
- Property location display on detail page
- Google Places Autocomplete for address fields
- Latitude/Longitude auto-capture

### 📊 Admin Panel
- Dashboard with stats (properties, users, queries, sold value)
- User management (CRUD, status toggle, role management)
- Property management (CRUD, featured toggle)
- Testimonials moderation (approve/reject)
- Contact queries inbox (read/unread)
- Feedback management
- Site settings (about page, contact info, footer)

### 🏢 Agent/Builder Panel
- Personal dashboard with stats (properties, inquiries, views)
- Own property management (add/edit/delete)
- View inquiries on own properties
- Ownership-restricted operations

### 💰 EMI Calculator
- Built-in EMI calculator using **INR (₹)**
- Monthly payment estimation
- Total payment & interest breakdown

### 🎨 Premium UI
- Dark theme with glassmorphism effects
- Smooth gradients & micro-animations
- Responsive design (mobile-first)
- Bootstrap 5 components
- Custom CSS with CSS variables
- Google Fonts (Inter + Playfair Display)

---

## 🛠️ Tech Stack

| Layer      | Technology                   |
|------------|------------------------------|
| Backend    | PHP 8+                       |
| Database   | MySQL 5.7+                   |
| Frontend   | HTML5, CSS3, JavaScript      |
| Framework  | Bootstrap 5.3                |
| Icons      | Bootstrap Icons              |
| Maps       | Google Maps JavaScript API   |
| jQuery     | 3.7.x                       |

---

## 📁 Project Structure

```
ap anti/
├── admin/                    # Admin panel
│   ├── includes/sidebar.php  # Admin sidebar nav
│   ├── index.php             # Dashboard
│   ├── users.php             # User management
│   ├── user_edit.php         # Edit user
│   ├── properties.php        # Property list
│   ├── property_add.php      # Add property
│   ├── property_edit.php     # Edit property
│   ├── testimonials.php      # Testimonial moderation
│   ├── contacts.php          # Contact queries
│   ├── feedbacks.php         # Feedback management
│   └── settings.php          # Site settings
├── agent/                    # Agent/Builder panel
│   ├── index.php             # Agent dashboard
│   ├── properties.php        # My properties
│   ├── property_add.php      # Add property
│   ├── property_edit.php     # Edit property
│   └── inquiries.php         # View inquiries
├── assets/
│   ├── css/style.css         # All custom CSS (1000+ lines)
│   └── js/main.js            # Core JavaScript
├── auth/
│   ├── login.php             # Login page
│   ├── register.php          # Registration page
│   ├── logout.php            # Logout handler
│   └── profile.php           # Profile management
├── config/
│   ├── config.php            # App configuration
│   └── database.php          # DB connection (PDO)
├── includes/
│   ├── functions.php         # Helper functions
│   ├── header.php            # Site header/navbar
│   └── footer.php            # Site footer
├── properties/
│   ├── listing.php           # Property listing with filters
│   ├── detail.php            # Property detail page
│   ├── compare.php           # Property comparison
│   └── search_ajax.php       # AJAX search endpoint
├── uploads/                  # Uploaded images
├── index.php                 # Home page
├── about.php                 # About page
├── contact.php               # Contact page
├── testimonials.php          # Testimonials page
├── database.sql              # SQL dump with sample data
└── README.md                 # This file
```

---

## 🚀 Installation

### Prerequisites
- PHP 8.0+ with PDO extension
- MySQL 5.7+
- Apache/Nginx with mod_rewrite
- A Google Maps API key (optional for maps)

### Steps

1. **Clone or extract the project** to your web server directory:
   ```bash
   # For XAMPP
   cp -r "ap anti" C:/xampp/htdocs/

   # For WAMP
   cp -r "ap anti" C:/wamp64/www/
   ```

2. **Create the database:**
   ```sql
   CREATE DATABASE real_estate_db;
   ```

3. **Import the SQL dump:**
   ```bash
   mysql -u root -p real_estate_db < database.sql
   ```

4. **Configure database connection** in `config/database.php`:
   ```php
   $host = 'localhost';
   $dbname = 'real_estate_db';
   $username = 'root';
   $password = '';
   ```

5. **Configure site settings** in `config/config.php`:
   ```php
   define('SITE_URL', 'http://localhost/ap anti');
   define('GOOGLE_MAPS_API_KEY', 'YOUR_API_KEY_HERE');
   ```

6. **Create the uploads directory** (if not exists):
   ```bash
   mkdir -p uploads/properties
   chmod 755 uploads/properties
   ```

7. **Access the site** at: `http://localhost/ap anti/`

---

## 🔑 Demo Credentials

| Role    | Email               | Password |
|---------|---------------------|----------|
| Admin   | admin@realestate.com| admin123 |
| Agent   | agent@realestate.com| agent123 |
| Builder | builder@demo.com    | builder123 |
| User    | user@realestate.com | user123  |

---

## 🔒 Security Features

- **CSRF Protection** – Token-based form validation
- **Password Hashing** – bcrypt with `password_hash()`
- **SQL Injection Prevention** – PDO prepared statements
- **XSS Prevention** – `htmlspecialchars()` output sanitization
- **Input Sanitization** – Custom `sanitize()` function
- **Session Security** – Secure session configuration
- **Role-Based Access** – `requireRole()` middleware function
- **File Upload Validation** – Extension & size checks

---

## 📄 License

This project is open-source and available for educational and commercial use.

---

## 🙏 Credits

- [Bootstrap 5](https://getbootstrap.com/)
- [Bootstrap Icons](https://icons.getbootstrap.com/)
- [Google Fonts](https://fonts.google.com/)
- [jQuery](https://jquery.com/)
- [Google Maps API](https://developers.google.com/maps)
