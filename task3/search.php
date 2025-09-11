<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/config.php';
require_once 'classes/Post.php';

requireLogin();

$post = new Post();
$currentUser = getCurrentUser();

// Search and Pagination
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 8; // Posts per page for search results
$offset = ($page - 1) * $limit;

// Redirect to home if no search query
if (empty($search)) {
    header('Location: index.php');
    exit();
}

// Get search results
$posts = $post->searchPosts($search, $limit, $offset);
$totalPosts = $post->getTotalPosts($search);
$totalPages = ceil($totalPosts / $limit);

$page_title = "Search Results for \"" . htmlspecialchars($search) . "\"";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-blog me-2"></i><?php echo APP_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="interactive_demo.php">
                            <i class="fas fa-magic me-1"></i>Interactive Demo
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <i class="fas fa-search me-1"></i>Search Results
                        </a>
                    </li>
                </ul>
                
                <div class="navbar-nav">
                    <span class="navbar-text me-3">
                        <i class="fas fa-user me-1"></i>Welcome, <?php echo htmlspecialchars($currentUser['username']); ?>!
                    </span>
                    <a class="nav-link" href="create_post.php">
                        <i class="fas fa-plus me-1"></i>New Post
                    </a>
                    <a class="nav-link" href="my_posts.php">
                        <i class="fas fa-user-edit me-1"></i>My Posts
                    </a>
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <!-- Search Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fas fa-search text-primary me-2"></i>
                                    Search Results
                                </h2>
                                <p class="text-muted mb-3">
                                    Found <strong><?php echo $totalPosts; ?></strong> result(s) for 
                                    "<strong><?php echo htmlspecialchars($search); ?></strong>"
                                </p>
                                
                                <!-- New Search Form -->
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
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Back to All Posts
                                </a>
                                <a href="create_post.php" class="btn btn-success">
                                    <i class="fas fa-plus me-1"></i>Create Post
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Results -->
        <div class="row">
            <div class="col-12">
                <?php displayMessage(); ?>

                <?php if (empty($posts)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h4>No posts found!</h4>
                        <p>No posts match your search criteria for "<?php echo htmlspecialchars($search); ?>".</p>
                        <div class="mt-3">
                            <a href="index.php" class="btn btn-primary me-2">
                                <i class="fas fa-arrow-left me-1"></i>View All Posts
                            </a>
                            <a href="create_post.php" class="btn btn-success">
                                <i class="fas fa-plus me-1"></i>Create New Post
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($posts as $postItem): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 search-result-card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-1">
                                            <a href="view_post.php?id=<?php echo $postItem['id']; ?>" class="text-decoration-none">
                                                <?php 
                                                // Highlight search terms in title
                                                $highlightedTitle = str_ireplace($search, '<mark>' . $search . '</mark>', htmlspecialchars($postItem['title']));
                                                echo $highlightedTitle;
                                                ?>
                                            </a>
                                        </h6>
                                        <div class="post-meta">
                                            <small class="text-muted">
                                                <i class="fas fa-user me-1"></i>
                                                <?php echo htmlspecialchars($postItem['username']); ?>
                                            </small>
                                            <small class="text-muted ms-2">
                                                <i class="fas fa-calendar me-1"></i>
                                                <?php echo date('M j, Y', strtotime($postItem['created_at'])); ?>
                                            </small>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text">
                                            <?php 
                                            $content = strip_tags($postItem['content']);
                                            $excerpt = substr($content, 0, 120);
                                            // Highlight search terms in content
                                            $highlightedContent = str_ireplace($search, '<mark>' . $search . '</mark>', htmlspecialchars($excerpt));
                                            echo $highlightedContent;
                                            echo strlen($content) > 120 ? '...' : ''; 
                                            ?>
                                        </p>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <a href="view_post.php?id=<?php echo $postItem['id']; ?>" class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye me-1"></i>Read More
                                            </a>
                                            <?php if ($postItem['user_id'] == $currentUser['id']): ?>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="edit_post.php?id=<?php echo $postItem['id']; ?>">
                                                                <i class="fas fa-edit me-2"></i>Edit
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item text-danger" href="delete_post.php?id=<?php echo $postItem['id']; ?>" onclick="return confirm('Are you sure?')">
                                                                <i class="fas fa-trash me-2"></i>Delete
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination for Search Results -->
                    <?php if ($totalPages > 1): ?>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="pagination-info">
                                <small class="text-muted">
                                    Showing <?php echo ($page - 1) * $limit + 1; ?> to 
                                    <?php echo min($page * $limit, $totalPosts); ?> of 
                                    <?php echo $totalPosts; ?> results
                                </small>
                            </div>
                            
                            <nav aria-label="Search results pagination">
                                <ul class="pagination mb-0">
                                    <?php if ($page > 1): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page - 1; ?>">
                                                <i class="fas fa-angle-left"></i> Previous
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php
                                    $startPage = max(1, $page - 2);
                                    $endPage = min($totalPages, $page + 2);
                                    
                                    for ($i = $startPage; $i <= $endPage; $i++): ?>
                                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                            <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>

                                    <?php if ($page < $totalPages): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page + 1; ?>">
                                                Next <i class="fas fa-angle-right"></i>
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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
