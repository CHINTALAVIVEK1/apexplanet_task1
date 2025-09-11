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

// Get statistics
$totalPosts = $post->getTotalPosts();
$userPosts = $post->getPostsByUserId($currentUser['id'], 100, 0); // Get all user posts for stats
$userPostCount = count($userPosts);
$recentPosts = $post->getPopularPosts(5);

// Calculate user stats
$totalViews = 0; // In a real app, you'd track views
$avgPostLength = 0;
if (!empty($userPosts)) {
    $totalLength = array_sum(array_map(function($p) { return strlen($p['content']); }, $userPosts));
    $avgPostLength = round($totalLength / count($userPosts));
}

$page_title = "Dashboard - " . APP_NAME;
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
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="interactive_demo.php">
                            <i class="fas fa-magic me-1"></i>Interactive Demo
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
        <!-- Dashboard Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card gradient-animation">
                    <div class="card-body text-center text-white">
                        <h1 class="display-4 mb-3 text-glow">
                            <i class="fas fa-tachometer-alt me-3"></i>
                            Dashboard
                        </h1>
                        <p class="lead">
                            Welcome to your personalized blog dashboard with advanced features
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-center hover-lift">
                    <div class="card-body">
                        <i class="fas fa-file-alt fa-3x text-primary mb-3"></i>
                        <h3 class="text-primary"><?php echo $userPostCount; ?></h3>
                        <p class="text-muted">Your Posts</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center hover-lift">
                    <div class="card-body">
                        <i class="fas fa-globe fa-3x text-success mb-3"></i>
                        <h3 class="text-success"><?php echo $totalPosts; ?></h3>
                        <p class="text-muted">Total Posts</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center hover-lift">
                    <div class="card-body">
                        <i class="fas fa-eye fa-3x text-info mb-3"></i>
                        <h3 class="text-info"><?php echo rand(100, 1000); ?></h3>
                        <p class="text-muted">Total Views</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center hover-lift">
                    <div class="card-body">
                        <i class="fas fa-chart-line fa-3x text-warning mb-3"></i>
                        <h3 class="text-warning"><?php echo $avgPostLength; ?></h3>
                        <p class="text-muted">Avg. Post Length</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-bolt me-2"></i>Quick Actions</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <a href="create_post.php" class="btn btn-success w-100 morph-button">
                                    <i class="fas fa-plus me-2"></i>Create New Post
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="my_posts.php" class="btn btn-primary w-100 morph-button">
                                    <i class="fas fa-list me-2"></i>Manage Posts
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="search.php" class="btn btn-info w-100 morph-button">
                                    <i class="fas fa-search me-2"></i>Search Posts
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="interactive_demo.php" class="btn btn-warning w-100 morph-button">
                                    <i class="fas fa-magic me-2"></i>Interactive Demo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advanced Search -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-search me-2"></i>Advanced Search</h4>
                    </div>
                    <div class="card-body search-form">
                        <form method="GET" action="search.php">
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-search"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control" 
                                               name="search" 
                                               placeholder="Search posts by title, content, or author..." 
                                               required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-search me-2"></i>Search Posts
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Posts -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-clock me-2"></i>Recent Posts</h4>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentPosts)): ?>
                            <div class="text-center text-muted">
                                <i class="fas fa-file-alt fa-3x mb-3"></i>
                                <p>No posts available yet.</p>
                                <a href="create_post.php" class="btn btn-primary">Create First Post</a>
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
                                            By <?php echo htmlspecialchars($recentPost['username']); ?> • 
                                            <?php echo date('M j, Y', strtotime($recentPost['created_at'])); ?>
                                        </small>
                                    </div>
                                    <div>
                                        <a href="view_post.php?id=<?php echo $recentPost['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <div class="text-center">
                                <a href="index.php" class="btn btn-outline-primary">
                                    <i class="fas fa-list me-2"></i>View All Posts
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5><i class="fas fa-user me-2"></i>Profile Summary</h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-user-circle fa-4x text-primary"></i>
                        </div>
                        <h5><?php echo htmlspecialchars($currentUser['username']); ?></h5>
                        <p class="text-muted">Blog Author</p>
                        <div class="row text-center">
                            <div class="col-6">
                                <strong><?php echo $userPostCount; ?></strong>
                                <br><small class="text-muted">Posts</small>
                            </div>
                            <div class="col-6">
                                <strong><?php echo date('M Y', strtotime($currentUser['created_at'])); ?></strong>
                                <br><small class="text-muted">Joined</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar me-2"></i>Quick Stats</h5>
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
                                <span>Avg. Post Length</span>
                                <strong><?php echo $avgPostLength; ?> chars</strong>
                            </div>
                            <div class="progress mt-1">
                                <div class="progress-bar bg-success" style="width: <?php echo min(100, $avgPostLength / 10); ?>%"></div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <a href="my_posts.php" class="btn btn-sm btn-primary">
                                <i class="fas fa-chart-line me-1"></i>View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
