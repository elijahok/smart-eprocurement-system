# Smart Transport Management System for Farmers

A comprehensive web-based transport management platform that connects rural farmers with urban markets, enabling efficient tracking and management of vehicles, drivers, bookings, and produce transportation.

## 🎯 Project Overview

This system facilitates the transportation of agricultural produce from rural farms to urban markets, providing real-time tracking, billing, and stakeholder collaboration features.

## ✨ Key Features

### User Management
- **User Authentication & Access Control**: Secure login for farmers, administrators, drivers, and loaders
- **Registration & Membership**: Registration system for farmers, urban consumers, transport providers, and stakeholders
- **Role-based Access**: Admin-only privileges for sensitive operations

### Transport Management
- **Booking & Transport Requests**: Farmers can request transport for their produce
- **Vehicle & Driver Management**: Admin can add, edit, and remove vehicles and drivers
- **Vehicle Categorization**: Vehicles categorized by type (pickup, refrigerated truck, lorry) based on produce type
- **Driver Allocation**: Automatic driver assignment based on transport requests

### Financial Management
- **Trip Cost Calculation**: Calculate costs based on distance, produce type, and vehicle
- **Billing System**: Generate bills for each customer
- **Payment Tracking**: Customers can view bills and payment status

### Tracking & Monitoring
- **Real-Time Tracking**: Track vehicles in real-time
- **Produce Monitoring**: Farmers can monitor condition of goods during transit
- **Live Notifications**: Delivery status and estimated arrival times
- **Route Planning**: Optimize routes for timely delivery and fuel efficiency

### Collaboration
- **Feedback System**: Users can review transport service experience
- **Stakeholder Interaction**: Enable farmers to unite for collective bargaining
- **Communication**: Facilitate communication between drivers, farmers, and administrators

## 🛠️ Technology Stack

### Frontend
- HTML5, CSS3
- Bootstrap 5 (Responsive Design)
- JavaScript (jQuery)
- Real-time updates with AJAX

### Backend
- PHP 7.4+
- Apache Server
- RESTful API Architecture

### Database
- MySQL 5.7+
- phpMyAdmin for database management

### Development Tools
- Visual Studio Code IDE
- Git for version control

## 📁 Project Structure

```
smart-eprocurement-system/
├── config/
│   ├── database.php          # Database configuration
│   └── config.php            # General configuration
├── includes/
│   ├── header.php            # Common header
│   ├── footer.php            # Common footer
│   └── functions.php         # Utility functions
├── admin/
│   ├── dashboard.php         # Admin dashboard
│   ├── users.php             # User management
│   ├── vehicles.php          # Vehicle management
│   ├── drivers.php           # Driver management
│   └── bookings.php          # Booking management
├── farmer/
│   ├── dashboard.php         # Farmer dashboard
│   ├── booking.php           # Create booking
│   ├── bookings.php          # View bookings
│   └── profile.php           # Farmer profile
├── driver/
│   ├── dashboard.php         # Driver dashboard
│   ├── trips.php             # View assigned trips
│   └── tracking.php          # Update trip status
├── assets/
│   ├── css/
│   │   └── style.css         # Custom styles
│   ├── js/
│   │   └── main.js           # Custom JavaScript
│   └── images/               # Images and icons
├── api/
│   ├── auth.php              # Authentication API
│   ├── booking.php           # Booking API
│   ├── tracking.php          # Tracking API
│   └── billing.php           # Billing API
├── database/
│   └── schema.sql            # Database schema
├── auth/
│   ├── login.php             # Login page
│   ├── register.php          # Registration page
│   └── logout.php            # Logout handler
├── index.php                 # Home page
└── README.md                 # Project documentation
```

## 🗄️ Database Schema

### Tables
- `users` - User accounts (farmers, customers, admins)
- `drivers` - Driver information
- `vehicles` - Vehicle details
- `bookings` - Transport booking requests
- `trips` - Trip/transportation records
- `billing` - Billing and payment records
- `feedback` - User feedback and reviews
- `routes` - Route information and optimization

## 🚀 Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache Server
- phpMyAdmin (optional)

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/elijahok/smart-eprocurement-system.git
   cd smart-eprocurement-system
   ```

2. **Database Setup**
   - Create a MySQL database named `transport_system`
   - Import the database schema from `database/schema.sql`
   - Update database credentials in `config/database.php`

3. **Configuration**
   - Update `config/config.php` with your settings
   - Configure Apache virtual host (if needed)

4. **Access the Application**
   - Open browser and navigate to `http://localhost/smart-eprocurement-system`
   - Default admin credentials: (to be set during installation)

## 👥 User Roles

1. **Administrator**
   - Manage users, drivers, and vehicles
   - Assign drivers to bookings
   - View all bookings and reports
   - System configuration

2. **Farmer**
   - Create transport booking requests
   - View booking status
   - Track produce during transit
   - View bills and payment history

3. **Driver**
   - View assigned trips
   - Update trip status
   - Real-time location updates

4. **Customer/Urban Consumer**
   - View account and transaction history
   - Track deliveries
   - Provide feedback

## 🔒 Security Features

- Secure password hashing (bcrypt)
- SQL injection prevention (prepared statements)
- XSS protection
- CSRF token validation
- Session management
- Role-based access control

## 📊 Testing

### Functional Testing
- User registration and authentication
- Booking creation and management
- Vehicle and driver management
- Billing and payment processing

### System Testing
- Input validation
- Edge case handling
- Error handling
- Performance testing

## 🔮 Future Enhancements

- Integration with ERP/CRM systems
- Mobile application (iOS/Android)
- SMS/Email notifications
- Advanced analytics and reporting
- Payment gateway integration
- GPS integration for real-time tracking
- Machine learning for route optimization

## 📝 Development Methodology

This project follows the **Waterfall Model**:
1. Requirement gathering ✅
2. System design ✅
3. Implementation (In Progress)
4. Testing
5. Deployment
6. Maintenance

## 👨‍💻 Development

### Contributing
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📄 License

This project is open source and available under the MIT License.

## 👤 Author

**Elijah Ok**

## 🙏 Acknowledgments

- Bootstrap team for the responsive framework
- PHP community for excellent documentation
- All contributors and testers

---

**Note**: This system is designed to bridge the gap between rural farmers and urban markets, ensuring efficient and transparent transportation of agricultural produce.
