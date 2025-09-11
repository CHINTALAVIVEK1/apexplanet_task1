<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/config.php';
require_once 'classes/User.php';
require_once 'classes/Post.php';

requireLogin();

$currentUser = getCurrentUser();
$user = new User();
$post = new Post();

$error = '';
$success = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $error = 'Please fill in all password fields';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'New passwords do not match';
    } elseif (strlen($newPassword) < 6) {
        $error = 'New password must be at least 6 characters long';
    } else {
        $result = $user->changePassword($currentUser['id'], $currentPassword, $newPassword);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

// Get user statistics
$userPosts = $post->getPostsByUserId($currentUser['id'], 100, 0);
$userPostCount = count($userPosts);
$totalViews = 0; // In a real app, you'd track views
$recentPosts = array_slice($userPosts, 0, 5);

// Calculate user stats
$avgPostLength = 0;
if (!empty($userPosts)) {
    $totalLength = array_sum(array_map(function($p) { return strlen($p['content']); }, $userPosts));
    $avgPostLength = round($totalLength / count($userPosts));
}

$page_title = "Profile Settings - " . APP_NAME;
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
            <div class="col-md-4">
                <!-- Profile Card -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-user me-2"></i>Profile Information</h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-user-circle fa-5x text-primary"></i>
                        </div>
                        <h4><?php echo htmlspecialchars($currentUser['username']); ?></h4>
                        <p class="text-muted">Blog Author</p>
                        <div class="row text-center">
                            <div class="col-4">
                                <strong><?php echo $userPostCount; ?></strong>
                                <br><small class="text-muted">Posts</small>
                            </div>
                            <div class="col-4">
                                <strong><?php echo $avgPostLength; ?></strong>
                                <br><small class="text-muted">Avg Length</small>
                            </div>
                            <div class="col-4">
                                <strong><?php echo date('M Y', strtotime($currentUser['created_at'])); ?></strong>
                                <br><small class="text-muted">Joined</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar me-2"></i>Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>Posts Published</span>
                                <strong><?php echo $userPostCount; ?></strong>
                            </div>
                            <div class="progress mt-1">
                                <div class="progress-bar" style="width: <?php echo min(100, $userPostCount * 10); ?>%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>Account Age</span>
                                <strong><?php echo date_diff(date_create($currentUser['created_at']), date_create('now'))->days; ?> days</strong>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <a href="my_posts.php" class="btn btn-sm btn-primary">
                                <i class="fas fa-list me-1"></i>View All Posts
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <!-- Messages -->
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <!-- Change Password -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-lock me-2"></i>Change Password</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="current_password" class="form-label">Current Password</label>
                                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="new_password" class="form-label">New Password</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                </div>
                                <div class="col-md-6 mb-3 d-flex align-items-end">
                                    <button type="submit" name="change_password" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i>Change Password
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Recent Posts -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-clock me-2"></i>Recent Posts</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentPosts)): ?>
                            <div class="text-center text-muted">
                                <i class="fas fa-file-alt fa-3x mb-3"></i>
                                <p>You haven't created any posts yet.</p>
                                <a href="create_post.php" class="btn btn-primary">Create Your First Post</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recentPosts as $recentPost): ?>
                                <div class="d-flex align-items-center mb-3 p-3 border rounded hover-lift">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <a href="view_post.php?id=<?php echo $recentPost['id']; ?>" class="text-decoration-none">
                                                <?php echo htmlspecialchars($recentPost['title']); ?>
                                            </a>
                                        </h6>
                                        <small class="text-muted">
                                            Created <?php echo date('M j, Y g:i A', strtotime($recentPost['created_at'])); ?>
                                        </small>
                                    </div>
                                    <div>
                                        <a href="view_post.php?id=<?php echo $recentPost['id']; ?>" class="btn btn-sm btn-outline-primary me-1">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit_post.php?id=<?php echo $recentPost['id']; ?>" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <div class="text-center">
                                <a href="my_posts.php" class="btn btn-outline-primary">
                                    <i class="fas fa-list me-2"></i>View All Posts
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
