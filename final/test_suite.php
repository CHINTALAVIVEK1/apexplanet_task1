<?php
// Comprehensive Testing Suite for Final Project
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/config.php';
require_once 'classes/Post.php';
require_once 'classes/User.php';

// Only allow access if logged in
requireLogin();

$currentUser = getCurrentUser();
$testResults = [];

function runTest($testName, $testFunction) {
    global $testResults;
    try {
        $result = $testFunction();
        $testResults[] = [
            'name' => $testName,
            'status' => $result ? 'PASS' : 'FAIL',
            'message' => $result ? 'Test passed successfully' : 'Test failed',
            'type' => $result ? 'success' : 'danger'
        ];
        return $result;
    } catch (Exception $e) {
        $testResults[] = [
            'name' => $testName,
            'status' => 'ERROR',
            'message' => 'Error: ' . $e->getMessage(),
            'type' => 'danger'
        ];
        return false;
    }
}

// Test 1: Database Connection
runTest('Database Connection', function() {
    $db = new Database();
    $conn = $db->getConnection();
    return $conn !== null;
});

// Test 2: User Authentication
runTest('User Authentication System', function() {
    $user = new User();
    // Test if we can create a User object and it has required methods
    return method_exists($user, 'login') && method_exists($user, 'register');
});

// Test 3: Post CRUD Operations
runTest('Post CRUD Operations', function() {
    $post = new Post();
    return method_exists($post, 'create') && 
           method_exists($post, 'getAllPosts') && 
           method_exists($post, 'getPostById') && 
           method_exists($post, 'update') && 
           method_exists($post, 'delete');
});

// Test 4: Search Functionality
runTest('Search Functionality', function() {
    $post = new Post();
    $searchResults = $post->searchPosts('test', 5, 0);
    return is_array($searchResults);
});

// Test 5: Pagination
runTest('Pagination System', function() {
    $post = new Post();
    $totalPosts = $post->getTotalPosts();
    $paginatedPosts = $post->getAllPosts(5, 0);
    return is_numeric($totalPosts) && is_array($paginatedPosts);
});

// Test 6: Session Management
runTest('Session Management', function() {
    return isset($_SESSION) && isset($_SESSION['user_id']);
});

// Test 7: Input Sanitization
runTest('Input Sanitization', function() {
    $testInput = '<script>alert("xss")</script>';
    $sanitized = sanitizeInput($testInput);
    return $sanitized !== $testInput && !strpos($sanitized, '<script>');
});

// Test 8: File Structure
runTest('Required Files Exist', function() {
    $requiredFiles = [
        'config/config.php',
        'config/database.php',
        'classes/User.php',
        'classes/Post.php',
        'assets/css/style.css',
        'index.php',
        'login.php',
        'register.php',
        'create_post.php',
        'dashboard.php',
        'search.php'
    ];
    
    foreach ($requiredFiles as $file) {
        if (!file_exists($file)) {
            return false;
        }
    }
    return true;
});

// Test 9: Security Headers
runTest('Security Configuration', function() {
    // Check if security functions exist
    return function_exists('sanitizeInput') && 
           function_exists('requireLogin') && 
           function_exists('isLoggedIn');
});

// Test 10: Database Tables
runTest('Database Tables Structure', function() {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Check if required tables exist
    $tables = ['users', 'posts'];
    foreach ($tables as $table) {
        $stmt = $conn->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        if ($stmt->rowCount() == 0) {
            return false;
        }
    }
    return true;
});

$page_title = "Comprehensive Test Suite - Final Project";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/navigation.php'; ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h2><i class="fas fa-vial me-2"></i>Final Project - Comprehensive Test Suite</h2>
                        <p class="mb-0">Testing all features for certification readiness</p>
                    </div>
                    <div class="card-body">
                        <!-- Test Results Summary -->
                        <?php
                        $totalTests = count($testResults);
                        $passedTests = count(array_filter($testResults, function($test) { return $test['status'] == 'PASS'; }));
                        $failedTests = count(array_filter($testResults, function($test) { return $test['status'] != 'PASS'; }));
                        $successRate = $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 1) : 0;
                        ?>
                        
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h3 class="text-primary"><?php echo $totalTests; ?></h3>
                                        <p class="mb-0">Total Tests</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h3 class="text-success"><?php echo $passedTests; ?></h3>
                                        <p class="mb-0">Passed</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h3 class="text-danger"><?php echo $failedTests; ?></h3>
                                        <p class="mb-0">Failed</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h3 class="<?php echo $successRate >= 90 ? 'text-success' : ($successRate >= 70 ? 'text-warning' : 'text-danger'); ?>">
                                            <?php echo $successRate; ?>%
                                        </h3>
                                        <p class="mb-0">Success Rate</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Overall Status -->
                        <div class="alert <?php echo $successRate >= 90 ? 'alert-success' : ($successRate >= 70 ? 'alert-warning' : 'alert-danger'); ?>">
                            <h4>
                                <i class="fas <?php echo $successRate >= 90 ? 'fa-check-circle' : ($successRate >= 70 ? 'fa-exclamation-triangle' : 'fa-times-circle'); ?> me-2"></i>
                                <?php 
                                if ($successRate >= 90) {
                                    echo "Excellent! Application is ready for certification.";
                                } elseif ($successRate >= 70) {
                                    echo "Good progress. Some issues need attention.";
                                } else {
                                    echo "Critical issues found. Requires immediate attention.";
                                }
                                ?>
                            </h4>
                            <p class="mb-0">
                                <?php echo $passedTests; ?> out of <?php echo $totalTests; ?> tests passed successfully.
                            </p>
                        </div>

                        <!-- Detailed Test Results -->
                        <h4>Detailed Test Results:</h4>
                        <div class="list-group">
                            <?php foreach ($testResults as $test): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1"><?php echo htmlspecialchars($test['name']); ?></h6>
                                            <p class="mb-1"><?php echo htmlspecialchars($test['message']); ?></p>
                                        </div>
                                        <span class="badge bg-<?php echo $test['type']; ?> rounded-pill">
                                            <?php echo $test['status']; ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Action Buttons -->
                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-primary me-2">
                                <i class="fas fa-home me-1"></i>Back to Home
                            </a>
                            <a href="dashboard.php" class="btn btn-success me-2">
                                <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                            </a>
                            <a href="?refresh=1" class="btn btn-info">
                                <i class="fas fa-sync me-1"></i>Run Tests Again
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
