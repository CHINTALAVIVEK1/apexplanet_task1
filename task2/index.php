<?php
require_once 'config/config.php';
require_once 'classes/Post.php';

// Require login
requireLogin();

$post = new Post();
$currentUser = getCurrentUser();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Get posts
$posts = $post->getAllPosts($limit, $offset);
$totalPosts = $post->getTotalPosts();
$totalPages = ceil($totalPosts / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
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
                <a class="nav-link" href="create_post.php">New Post</a>
                <a class="nav-link" href="my_posts.php">My Posts</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Latest Blog Posts</h2>
                    <a href="create_post.php" class="btn btn-primary">Create New Post</a>
                </div>

                <?php displayMessage(); ?>

                <?php if (empty($posts)): ?>
                    <div class="alert alert-info">
                        <h4>No posts yet!</h4>
                        <p>Be the first to create a blog post. <a href="create_post.php">Create one now</a>.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($posts as $postItem): ?>
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><?php echo htmlspecialchars($postItem['title']); ?></h5>
                                <small class="text-muted">
                                    by <?php echo htmlspecialchars($postItem['username']); ?> 
                                    on <?php echo date('M j, Y g:i A', strtotime($postItem['created_at'])); ?>
                                </small>
                            </div>
                            <div class="card-body">
                                <p class="card-text">
                                    <?php 
                                    $content = htmlspecialchars($postItem['content']);
                                    echo strlen($content) > 200 ? substr($content, 0, 200) . '...' : $content;
                                    ?>
                                </p>
                                <div class="d-flex justify-content-between">
                                    <a href="view_post.php?id=<?php echo $postItem['id']; ?>" class="btn btn-outline-primary btn-sm">Read More</a>
                                    
                                    <?php if ($postItem['user_id'] == $currentUser['id']): ?>
                                        <div>
                                            <a href="edit_post.php?id=<?php echo $postItem['id']; ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
                                            <a href="delete_post.php?id=<?php echo $postItem['id']; ?>" 
                                               class="btn btn-outline-danger btn-sm"
                                               onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <nav aria-label="Posts pagination">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($page < $totalPages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
