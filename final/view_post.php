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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - <?php echo APP_NAME; ?></title>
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
                <a class="nav-link" href="create_post.php">New Post</a>
                <a class="nav-link" href="my_posts.php">My Posts</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <?php displayMessage(); ?>
                
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-1"><?php echo htmlspecialchars($post['title']); ?></h2>
                            <small class="text-muted">
                                by <?php echo htmlspecialchars($post['username']); ?> 
                                on <?php echo date('M j, Y g:i A', strtotime($post['created_at'])); ?>
                                <?php if ($post['updated_at'] != $post['created_at']): ?>
                                    (Updated: <?php echo date('M j, Y g:i A', strtotime($post['updated_at'])); ?>)
                                <?php endif; ?>
                            </small>
                        </div>
                        
                        <?php if ($post['user_id'] == $currentUser['id']): ?>
                            <div>
                                <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
                                <a href="delete_post.php?id=<?php echo $post['id']; ?>" 
                                   class="btn btn-outline-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <div class="post-content">
                            <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="index.php" class="btn btn-secondary">← Back to Posts</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
