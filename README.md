# Event Management System

A complete web-based event management system built with HTML, CSS, JavaScript, and PHP with MySQL database.

## Features

- **User Registration & Login** with secure password hashing
- **Event Browsing** - View all available events
- **Event Booking** - Users can book events (with capacity limits)
- **Booking Management** - Users can view and cancel their bookings
- **Admin Panel** - Admins can create, edit, and delete events
- **Responsive Design** - Works on desktop and mobile devices

## Setup Instructions

### 1. Prerequisites
- XAMPP (Apache + MySQL + PHP)
- Web browser

### 2. Database Setup
1. Start XAMPP and ensure Apache and MySQL are running
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Import the database structure by running the SQL script in `database_setup.sql`
4. Or manually create the database:
   - Create database: `event_system_db`
   - Run the SQL commands in `database_setup.sql`

### 3. Configuration
1. Update database credentials in `api/db_connect.php` if needed:
   ```php
   $servername = "127.0.0.1";
   $username = "root";
   $password = "Vishwa2003"; // Update this to your MySQL password
   $dbname = "event_system_db";
   ```

### 4. Access the Application
1. Place the project folder in `xampp/htdocs/`
2. Open your browser and go to: `http://localhost/Event Management/`

## Default Admin Account
- **Username:** admin
- **Email:** admin@example.com
- **Password:** admin123

## File Structure
```
Event Management/
├── index.html              # Main application file
├── style.css              # Styling
├── database_setup.sql     # Database structure
├── README.md             # This file
└── api/                  # Backend API files
    ├── db_connect.php    # Database connection
    ├── register.php      # User registration
    ├── login.php         # User login
    ├── logout.php        # User logout
    ├── get_events.php    # Fetch all events
    ├── get_my_bookings.php # Fetch user bookings
    ├── book_event.php    # Book an event
    ├── cancel_booking.php # Cancel booking
    ├── add_event.php     # Add new event (admin)
    ├── edit_event.php    # Edit event (admin)
    └── delete_event.php  # Delete event (admin)
```

## Usage

### For Regular Users:
1. **Register** - Create a new account
2. **Login** - Access your account
3. **Browse Events** - View available events
4. **Book Events** - Reserve your spot
5. **Manage Bookings** - View and cancel your bookings

### For Admins:
1. **Login** with admin credentials
2. **Admin Panel** - Access event management
3. **Add Events** - Create new events
4. **Edit Events** - Modify existing events
5. **Delete Events** - Remove events (cancels all bookings)

## Security Features
- Password hashing using PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session management for user authentication
- CORS headers for API access
- Input validation and sanitization

## Troubleshooting

### Common Issues:
1. **Database Connection Failed**
   - Check if MySQL is running in XAMPP
   - Verify database credentials in `db_connect.php`
   - Ensure database `event_system_db` exists

2. **API Requests Failing**
   - Check if Apache is running
   - Verify file paths in API_BASE_URL
   - Check browser console for errors

3. **Login/Registration Not Working**
   - Ensure database tables are created correctly
   - Check if sessions are working (session.save_path in PHP)

### Browser Console Errors:
- Open Developer Tools (F12) and check Console tab for JavaScript errors
- Check Network tab for failed API requests

## Technologies Used
- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Server:** Apache (via XAMPP)

## License
This project is for educational purposes.