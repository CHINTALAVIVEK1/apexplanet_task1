<?php
require_once 'config/config.php';
require_once 'classes/Post.php';

// Require login
requireLogin();

$currentUser = getCurrentUser();

// Get post ID
$postId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$postId) {
    showMessage('Invalid post ID', 'danger');
    redirect('index.php');
}

$postObj = new Post();
$post = $postObj->getPostById($postId);

if (!$post) {
    showMessage('Post not found', 'danger');
    redirect('index.php');
}

// Check if user owns this post
if ($post['user_id'] != $currentUser['id']) {
    showMessage('You can only delete your own posts', 'danger');
    redirect('index.php');
}

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
    $result = $postObj->delete($postId, $currentUser['id']);
    
    if ($result['success']) {
        showMessage($result['message'], 'success');
        redirect('index.php');
    } else {
        showMessage($result['message'], 'danger');
        redirect('view_post.php?id=' . $postId);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Post - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php echo APP_NAME; ?></a>
            
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($currentUser['username']); ?>!</span>
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="my_posts.php">My Posts</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h4>Delete Post</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <h5>Are you sure you want to delete this post?</h5>
                            <p>This action cannot be undone.</p>
                        </div>
                        
                        <div class="card mb-3">
                            <div class="card-header">
                                <h5><?php echo htmlspecialchars($post['title']); ?></h5>
                                <small class="text-muted">
                                    Created on <?php echo date('M j, Y g:i A', strtotime($post['created_at'])); ?>
                                </small>
                            </div>
                            <div class="card-body">
                                <p><?php echo nl2br(htmlspecialchars(substr($post['content'], 0, 200))); ?>
                                <?php if (strlen($post['content']) > 200): ?>...<?php endif; ?></p>
                            </div>
                        </div>
                        
                        <form method="POST" action="">
                            <div class="d-flex justify-content-between">
                                <a href="view_post.php?id=<?php echo $postId; ?>" class="btn btn-secondary">Cancel</a>
                                <button type="submit" name="confirm_delete" class="btn btn-danger">Yes, Delete Post</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
