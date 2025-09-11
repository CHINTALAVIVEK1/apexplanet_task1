-- Blog CRUD Application Database Setup
-- Create database and tables for the blog application

-- Create database
CREATE DATABASE IF NOT EXISTS blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the blog database
USE blog;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create posts table
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample data for testing
-- Note: Password is 'password123' hashed with PHP password_hash()
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('testuser', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample posts
INSERT INTO posts (title, content, user_id) VALUES 
('Welcome to Our Blog', 'This is the first post on our blog. Welcome to our CRUD application!', 1),
('Getting Started with PHP', 'PHP is a powerful server-side scripting language perfect for web development.', 1),
('Database Design Tips', 'Here are some tips for designing efficient database schemas.', 2);

-- Show tables structure
DESCRIBE users;
DESCRIBE posts;

-- Show sample data
SELECT * FROM users;
SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id = u.id;
