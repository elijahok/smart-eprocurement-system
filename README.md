# Smart e-Procurement & Vendor Scoring System

A comprehensive web-based e-procurement system with intelligent vendor scoring, built with PHP and MongoDB. Features role-based access control, transparent bidding processes, and objective scoring mechanisms.

## 🎯 Features

### Core Functionality
- **Role-Based System**: Admin and Vendor roles with appropriate access controls
- **Tender Management**: Create, manage, and track procurement tenders (Admin)
- **Vendor Registration**: Self-service vendor registration and profile management
- **Bid Submission**: Vendors can browse open tenders and submit bids
- **Objective Scoring**: Multi-criteria scoring system (Price, Compliance, Quality, Delivery)
- **Audit Logging**: Complete audit trail of all system actions
- **CSRF Protection**: Security tokens for form submissions
- **Password Security**: Bcrypt password hashing

### User Experience
- **Responsive Design**: Works on desktop, tablet, and mobile devices
- **Accessible**: WCAG compliant with semantic HTML, keyboard navigation, and screen reader support
- **Print-Friendly**: Optimized print stylesheets for reports and documents
- **Browser Independent**: Works without JavaScript (graceful degradation)
- **No Orphan Pages**: All pages are linked and accessible

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MongoDB (using MongoDB PHP Library or extension)
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Security**: CSRF tokens, password hashing, input sanitization

## 📋 Prerequisites

- PHP 7.4 or higher
- MongoDB 4.0 or higher
- MongoDB PHP Driver or MongoDB PHP Library
- Web server (Apache/Nginx)
- Composer (optional, for MongoDB PHP Library)

## 🚀 Installation

### 1. Clone or Download

```bash
git clone https://github.com/yourusername/smart-eprocurement-system.git
cd smart-eprocurement-system
```

### 2. Install MongoDB PHP Driver

**Option A: Using PECL (Recommended)**
```bash
pecl install mongodb
```

**Option B: Using Composer**
```bash
composer require mongodb/mongodb
```

**Option C: Enable MongoDB Extension**
- Download MongoDB extension for your PHP version
- Enable in `php.ini`: `extension=mongodb.so` (Linux) or `extension=mongodb.dll` (Windows)

### 3. Configure Database

Edit `config/database.php` and update MongoDB connection settings:

```php
define('MONGODB_HOST', 'localhost');
define('MONGODB_PORT', 27017);
define('MONGODB_DB', 'eprocure');
define('MONGODB_USER', ''); // Optional
define('MONGODB_PASS', ''); // Optional
```

Or set environment variables:
```bash
export MONGODB_HOST=localhost
export MONGODB_PORT=27017
export MONGODB_DB=eprocure
```

### 4. Configure Application

Edit `config/config.php` and update `BASE_URL`:

```php
define('BASE_URL', 'http://localhost/eprocurement_system/public');
```

### 5. Initialize Database

Visit the initialization script in your browser:
```
http://your-domain/config/init_db.php?key=init_2024_secure
```

Or run from command line:
```bash
php config/init_db.php
```

This will:
- Create MongoDB collections
- Create indexes
- Create default admin user:
  - **Email**: admin@example.com
  - **Password**: Admin@123

**⚠️ IMPORTANT**: Change the default admin password after first login!

### 6. Set File Permissions

```bash
chmod 755 uploads/
chmod 644 config/config.php
```

### 7. Web Server Configuration

**Apache**: Point DocumentRoot to the `/public` directory

**Nginx**: Configure root to `/public` directory

## 📁 Project Structure

```
smart-eprocurement-system/
├── config/
│   ├── config.php          # Application configuration
│   ├── database.php        # MongoDB connection
│   └── init_db.php         # Database initialization
├── includes/
│   ├── functions.php       # Utility functions
│   ├── header.php          # Common header
│   └── footer.php          # Common footer
├── public/                 # Web root
│   ├── index.php           # Home page
│   ├── login.php           # Login page
│   ├── logout.php          # Logout handler
│   ├── admin/              # Admin pages
│   │   ├── dashboard.php
│   │   ├── tenders.php
│   │   ├── tender-add.php
│   │   └── bids.php
│   └── vendor/             # Vendor pages
│       ├── register.php
│       ├── dashboard.php
│       ├── tenders.php
│       ├── bid-submit.php
│       └── bids.php
├── assets/
│   └── css/
│       └── style.css       # Custom styles
├── uploads/                # File uploads directory
└── README.md
```

## 🗄️ Database Schema (MongoDB Collections)

### Collections

1. **users**: User accounts (admin, vendor)
   - `_id`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`

2. **vendor_profiles**: Vendor company information
   - `_id`, `user_id`, `company_name`, `company_address`, `tax_id`, `contact_person`

3. **tenders**: Procurement tenders
   - `_id`, `title`, `description`, `deadline`, `status`, `created_by`, `created_at`

4. **bids**: Vendor bids on tenders
   - `_id`, `tender_id`, `vendor_id`, `amount`, `notes`, `status`, `created_at`

5. **scores**: Bid scoring results
   - `_id`, `bid_id`, `price_score`, `compliance_score`, `quality_score`, `delivery_score`, `total_score`

6. **audit_log**: System audit trail
   - `_id`, `user_id`, `action`, `details`, `ip_address`, `created_at`

## 👥 User Roles

### Administrator
- Create and manage tenders
- Review and score vendor bids
- View system statistics
- Manage vendor accounts

### Vendor
- Register and manage profile
- Browse open tenders
- Submit bids
- View bid status and scores

## 📊 Scoring System

Bids are scored on four criteria with weighted totals:

- **Price** (40%): Cost competitiveness
- **Compliance** (20%): Adherence to requirements
- **Quality** (20%): Quality of proposal
- **Delivery** (20%): Delivery timeline and reliability

Total Score = (Price × 0.4) + (Compliance × 0.2) + (Quality × 0.2) + (Delivery × 0.2)

Weights can be adjusted in `config/config.php`.

## 🔒 Security Features

- **CSRF Protection**: All forms use CSRF tokens
- **Password Hashing**: Bcrypt with secure defaults
- **Input Sanitization**: All user inputs are sanitized
- **SQL Injection Prevention**: MongoDB parameterized queries
- **XSS Protection**: Output escaping
- **Session Security**: HttpOnly cookies, secure session handling
- **Audit Logging**: Complete action tracking

## ✅ Quality Assurance Checklist

### HTML/CSS Validation
- Validate HTML: https://validator.w3.org/
- Validate CSS: https://jigsaw.w3.org/css-validator/

### Responsive Design
- Test on mobile (320px+)
- Test on tablet (768px+)
- Test on desktop (1024px+)
- Test font scaling up to 200% (WCAG requirement)

### Accessibility
- ✅ Semantic HTML structure
- ✅ Proper heading hierarchy
- ✅ Form labels and ARIA attributes
- ✅ Keyboard navigation
- ✅ Skip links
- ✅ Focus indicators
- ✅ Screen reader compatibility

### Browser Compatibility
- ✅ Chrome/Edge
- ✅ Firefox
- ✅ Safari
- ✅ Opera
- ✅ Works without JavaScript

### Print Functionality
- ✅ Print stylesheet included
- ✅ Navigation hidden on print
- ✅ Content prints cleanly
- ✅ Page breaks handled

## 🧪 Testing

### Functional Testing
1. User registration and login
2. Tender creation and management
3. Bid submission
4. Scoring functionality
5. Status updates

### Security Testing
1. CSRF token validation
2. Input sanitization
3. Authentication checks
4. Role-based access control

## 📝 Usage

### Admin Workflow
1. Login as admin
2. Create tenders
3. Review submitted bids
4. Score bids on criteria
5. Award contracts

### Vendor Workflow
1. Register as vendor
2. Complete profile
3. Browse open tenders
4. Submit bids
5. Track bid status and scores

## 🔮 Future Enhancements

- Email notifications
- Document upload/download
- Advanced reporting and analytics
- Multi-language support
- API endpoints
- Mobile application
- Integration with payment gateways
- Advanced search and filtering

## 📄 License

This project is open source and available under the MIT License.

## 👤 Author

**Your Name**

## 🙏 Acknowledgments

- Bootstrap team for the responsive framework
- MongoDB for the database solution
- PHP community for excellent documentation

## 📞 Support

For issues or questions, please create an issue on GitHub or contact the development team.

---

**Note**: This system is designed to streamline procurement processes while ensuring transparency, fairness, and objective evaluation of vendor proposals.
