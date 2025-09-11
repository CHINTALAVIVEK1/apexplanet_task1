<?php
// Database connection test file
require_once 'config/config.php';
require_once 'classes/User.php';
require_once 'classes/Post.php';

echo "<h1>Database Connection Test</h1>";

// Test database connection
$database = getDatabase();
if ($database->testConnection()) {
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
} else {
    echo "<p style='color: red;'>✗ Database connection failed!</p>";
    exit;
}

// Test User class
echo "<h2>Testing User Class</h2>";
$user = new User();

// Test getting user by ID
$testUser = $user->getUserById(1);
if ($testUser) {
    echo "<p style='color: green;'>✓ User retrieval successful!</p>";
    echo "<p>Test user: " . htmlspecialchars($testUser['username']) . "</p>";
} else {
    echo "<p style='color: red;'>✗ User retrieval failed!</p>";
}

// Test Post class
echo "<h2>Testing Post Class</h2>";
$post = new Post();

// Test getting all posts
$posts = $post->getAllPosts(3);
if (!empty($posts)) {
    echo "<p style='color: green;'>✓ Post retrieval successful!</p>";
    echo "<p>Found " . count($posts) . " posts:</p>";
    echo "<ul>";
    foreach ($posts as $postItem) {
        echo "<li>" . htmlspecialchars($postItem['title']) . " by " . htmlspecialchars($postItem['username']) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: orange;'>⚠ No posts found (this is normal for a fresh installation)</p>";
}

// Test total post count
$totalPosts = $post->getTotalPosts();
echo "<p>Total posts in database: " . $totalPosts . "</p>";

echo "<h2>Database Schema Information</h2>";

// Get table information
try {
    $conn = $database->getConnection();
    
    // Users table info
    echo "<h3>Users Table Structure:</h3>";
    $stmt = $conn->query("DESCRIBE users");
    $userColumns = $stmt->fetchAll();
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($userColumns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "<td>" . $column['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Posts table info
    echo "<h3>Posts Table Structure:</h3>";
    $stmt = $conn->query("DESCRIBE posts");
    $postColumns = $stmt->fetchAll();
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($postColumns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "<td>" . $column['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p style='color: green;'>✓ All tests completed successfully!</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error getting table information: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='index.php'>Go to Application</a> | <a href='login.php'>Login Page</a></p>";
?>
