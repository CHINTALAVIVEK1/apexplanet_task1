<?php
require_once 'config/config.php';
require_once 'classes/Post.php';

// Require login
requireLogin();

$post = new Post();
$currentUser = getCurrentUser();

// Search and Pagination
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6; // Posts per page
$offset = ($page - 1) * $limit;

// Get posts with search
if (!empty($search)) {
    $posts = $post->searchPosts($search, $limit, $offset);
    $totalPosts = $post->getTotalPosts($search);
} else {
    $posts = $post->getAllPosts($limit, $offset);
    $totalPosts = $post->getTotalPosts();
}

$totalPages = ceil($totalPosts / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php echo APP_NAME; ?></a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                </a>
                <a class="nav-link" href="interactive_demo.php">
                    <i class="fas fa-magic me-1"></i>Interactive Demo
                </a>
                <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($currentUser['username']); ?>!</span>
                <a class="nav-link" href="create_post.php">New Post</a>
                <a class="nav-link" href="my_posts.php">My Posts</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Search Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <form method="GET" action="search.php" class="d-flex">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-search"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control"
                                               name="search"
                                               placeholder="Search posts by title or content..."
                                               value="<?php echo htmlspecialchars($search); ?>">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search me-1"></i>Search
                                        </button>
                                        <?php if (!empty($search)): ?>
                                            <a href="index.php" class="btn btn-outline-secondary">
                                                <i class="fas fa-times me-1"></i>Clear
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="create_post.php" class="btn btn-success">
                                    <i class="fas fa-plus me-1"></i>Create New Post
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <!-- Search Results Info -->
                <?php if (!empty($search)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Search Results:</strong> Found <?php echo $totalPosts; ?> post(s) for "<?php echo htmlspecialchars($search); ?>"
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>
                        <?php if (!empty($search)): ?>
                            Search Results
                        <?php else: ?>
                            Latest Blog Posts
                        <?php endif; ?>
                        <small class="text-muted">(<?php echo $totalPosts; ?> total)</small>
                    </h2>
                    <div class="d-flex align-items-center">
                        <span class="me-3 text-muted">
                            Page <?php echo $page; ?> of <?php echo $totalPages; ?>
                        </span>
                    </div>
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

                    <!-- Advanced Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="pagination-info">
                                <small class="text-muted">
                                    Showing <?php echo (($page - 1) * $limit) + 1; ?> to
                                    <?php echo min($page * $limit, $totalPosts); ?> of
                                    <?php echo $totalPosts; ?> posts
                                </small>
                            </div>

                            <nav aria-label="Posts pagination">
                                <ul class="pagination mb-0">
                                    <?php
                                    // Build query string for pagination links
                                    $queryParams = [];
                                    if (!empty($search)) {
                                        $queryParams['search'] = $search;
                                    }

                                    function buildPaginationUrl($pageNum, $queryParams) {
                                        $queryParams['page'] = $pageNum;
                                        return '?' . http_build_query($queryParams);
                                    }
                                    ?>

                                    <!-- First Page -->
                                    <?php if ($page > 2): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="<?php echo buildPaginationUrl(1, $queryParams); ?>">
                                                <i class="fas fa-angle-double-left"></i>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <!-- Previous Page -->
                                    <?php if ($page > 1): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="<?php echo buildPaginationUrl($page - 1, $queryParams); ?>">
                                                <i class="fas fa-angle-left"></i> Previous
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <!-- Page Numbers -->
                                    <?php
                                    $startPage = max(1, $page - 2);
                                    $endPage = min($totalPages, $page + 2);

                                    for ($i = $startPage; $i <= $endPage; $i++): ?>
                                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                            <a class="page-link" href="<?php echo buildPaginationUrl($i, $queryParams); ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>

                                    <!-- Next Page -->
                                    <?php if ($page < $totalPages): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="<?php echo buildPaginationUrl($page + 1, $queryParams); ?>">
                                                Next <i class="fas fa-angle-right"></i>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <!-- Last Page -->
                                    <?php if ($page < $totalPages - 1): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="<?php echo buildPaginationUrl($totalPages, $queryParams); ?>">
                                                <i class="fas fa-angle-double-right"></i>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
