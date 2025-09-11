# Blog CRUD Application

A complete PHP web application with user authentication and CRUD operations for blog posts.

## Features

### User Authentication
- **User Registration**: Secure user registration with password validation
- **User Login**: Session-based authentication system
- **Password Security**: Passwords are hashed using PHP's `password_hash()` function
- **Session Management**: Automatic session timeout and security measures
- **User Authorization**: Users can only edit/delete their own posts

### CRUD Operations
- **Create**: Add new blog posts with title and content
- **Read**: View all posts with pagination, view individual posts
- **Update**: Edit existing posts (only by the post author)
- **Delete**: Remove posts with confirmation (only by the post author)

### Additional Features
- **Responsive Design**: Bootstrap-based responsive UI
- **Pagination**: Efficient pagination for post listings
- **Input Validation**: Server-side validation and sanitization
- **Error Handling**: Comprehensive error handling and user feedback
- **Security**: Protection against SQL injection, XSS, and CSRF attacks

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Posts Table
```sql
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## Installation Instructions

### Prerequisites
- XAMPP/WAMP/LAMP server with PHP 7.4+ and MySQL
- Web browser

### Setup Steps

1. **Database Setup**
   ```bash
   # Start XAMPP/WAMP services (Apache & MySQL)
   # Open phpMyAdmin or MySQL command line
   # Run the SQL commands from database_setup.sql
   ```

2. **File Deployment**
   ```bash
   # Copy all files to your web server directory
   # For XAMPP: C:\xampp\htdocs\apexplanet\
   # For WAMP: C:\wamp64\www\apexplanet\
   ```

3. **Configuration**
   - Update database credentials in `config/database.php` if needed
   - Default settings work with XAMPP (localhost, root, no password)

4. **Test Installation**
   - Visit: `http://localhost/apexplanet/test_database.php`
   - Verify database connection and table structure

5. **Access Application**
   - Visit: `http://localhost/apexplanet/`
   - Register a new account or use test credentials:
     - Username: `admin`
     - Password: `password123`

## File Structure

```
apexplanet/
├── assets/
│   └── css/
│       └── style.css          # Custom CSS styles
├── classes/
│   ├── Post.php              # Post CRUD operations
│   └── User.php              # User authentication
├── config/
│   ├── config.php            # Main configuration
│   └── database.php          # Database connection
├── create_post.php           # Create new post
├── delete_post.php           # Delete post confirmation
├── edit_post.php             # Edit existing post
├── index.php                 # Main dashboard/post listing
├── login.php                 # User login
├── logout.php                # User logout
├── my_posts.php              # User's own posts
├── register.php              # User registration
├── view_post.php             # View individual post
├── database_setup.sql        # Database schema and sample data
├── test_database.php         # Database connection test
└── README.md                 # This file
```

## Usage Guide

### For Users
1. **Registration**: Create a new account with username and password
2. **Login**: Access the application with your credentials
3. **Create Posts**: Write and publish new blog posts
4. **Manage Posts**: Edit or delete your own posts
5. **Browse**: Read posts from all users

### For Developers
- **User Class**: Handles registration, login, and user management
- **Post Class**: Manages all CRUD operations for blog posts
- **Security**: Input sanitization, prepared statements, session management
- **Responsive**: Bootstrap framework for mobile-friendly design

## Security Features

- **Password Hashing**: Uses PHP's `password_hash()` with default algorithm
- **SQL Injection Protection**: PDO prepared statements
- **XSS Prevention**: Input sanitization with `htmlspecialchars()`
- **Session Security**: Session timeout and regeneration
- **Authorization**: Users can only modify their own content
- **Input Validation**: Server-side validation for all forms

## Test Credentials

For testing purposes, sample users are included:
- **Username**: `admin` | **Password**: `password123`
- **Username**: `testuser` | **Password**: `password123`

## Troubleshooting

### Common Issues
1. **Blank Screen**: Enable error reporting in PHP configuration
2. **Database Connection**: Check MySQL service and credentials
3. **Permission Errors**: Ensure proper file permissions
4. **Session Issues**: Check PHP session configuration

### Error Reporting
The application includes comprehensive error reporting. Check:
- Browser developer console for JavaScript errors
- PHP error logs for server-side issues
- Database connection test page for database issues

## Future Enhancements

Potential improvements for the application:
- Comment system for posts
- User profiles and avatars
- Post categories and tags
- Search functionality
- Rich text editor
- Email notifications
- Admin panel
- API endpoints

## License

This project is created for educational purposes and is free to use and modify.
