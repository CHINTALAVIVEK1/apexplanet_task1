# Blog CRUD Application - Installation Guide

## Quick Setup Instructions

### Step 1: Prerequisites
- XAMPP/WAMP/LAMP server installed
- Web browser (Chrome, Firefox, Safari, etc.)

### Step 2: Database Setup

1. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

2. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Click "New" to create a new database
   - Name it: `blog`
   - Click "Create"

3. **Import Database Schema**
   - Select the `blog` database
   - Click "Import" tab
   - Choose file: `database_setup.sql`
   - Click "Go" to execute

   **OR manually run these SQL commands:**
   ```sql
   CREATE DATABASE IF NOT EXISTS blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE blog;
   
   CREATE TABLE IF NOT EXISTS users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
   );
   
   CREATE TABLE IF NOT EXISTS posts (
       id INT AUTO_INCREMENT PRIMARY KEY,
       title VARCHAR(255) NOT NULL,
       content TEXT NOT NULL,
       user_id INT NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
       FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
   );
   
   -- Sample users (password: password123)
   INSERT INTO users (username, password) VALUES 
   ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
   ('testuser', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
   
   -- Sample posts
   INSERT INTO posts (title, content, user_id) VALUES 
   ('Welcome to Our Blog', 'This is the first post on our blog. Welcome to our CRUD application!', 1),
   ('Getting Started with PHP', 'PHP is a powerful server-side scripting language perfect for web development.', 1),
   ('Database Design Tips', 'Here are some tips for designing efficient database schemas.', 2);
   ```

### Step 3: File Setup
1. Copy all application files to your web server directory:
   - **XAMPP**: `C:\xampp\htdocs\apexplanet\`
   - **WAMP**: `C:\wamp64\www\apexplanet\`
   - **LAMP**: `/var/www/html/apexplanet/`

### Step 4: Configuration
1. Open `config/database.php`
2. Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'blog');
   define('DB_USER', 'root');
   define('DB_PASS', ''); // Default XAMPP password is empty
   ```

### Step 5: Test Installation
1. Open browser and go to: `http://localhost/apexplanet/test_database.php`
2. Verify all tests pass (green checkmarks)
3. If successful, go to: `http://localhost/apexplanet/`

### Step 6: Login
Use these test credentials:
- **Username**: `admin`
- **Password**: `password123`

## Troubleshooting

### Common Issues

1. **"Connection Error" or blank page**
   - Check if MySQL service is running
   - Verify database credentials in `config/database.php`
   - Ensure database `blog` exists

2. **"Access Denied" error**
   - Check MySQL username/password
   - Default XAMPP: username=`root`, password=empty

3. **404 Not Found**
   - Verify files are in correct directory
   - Check Apache service is running
   - Ensure URL is correct: `http://localhost/apexplanet/`

4. **PHP errors displayed**
   - This is normal during development
   - Errors help identify issues
   - Check error messages for specific problems

### File Permissions (Linux/Mac)
```bash
chmod -R 755 /var/www/html/apexplanet/
chown -R www-data:www-data /var/www/html/apexplanet/
```

### Database Connection Test
Run: `http://localhost/apexplanet/test_database.php`

Expected output:
- ✓ Database connection successful!
- ✓ User retrieval successful!
- ✓ Post retrieval successful!
- Table structure information

## Features Available After Installation

### User Authentication
- Register new accounts
- Login/logout functionality
- Session management
- Password security (hashed)

### Blog Post Management
- Create new posts
- View all posts (with pagination)
- Edit your own posts
- Delete your own posts
- View individual posts

### Security Features
- SQL injection protection
- XSS prevention
- Session timeout
- User authorization (users can only edit their own posts)

## Next Steps
1. Create your own user account
2. Start writing blog posts
3. Explore all CRUD functionality
4. Customize the design if desired

## Support
If you encounter issues:
1. Check the troubleshooting section above
2. Verify all installation steps were followed
3. Check browser console for JavaScript errors
4. Review PHP error logs
