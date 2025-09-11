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

// Test different search terms
$testSearches = ['blog', 'america', 'nepal', 'hi', 'welcome'];

$page_title = "Search Functionality Demo";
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
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-home me-1"></i>Home
                </a>
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h2><i class="fas fa-search me-2"></i>Search Functionality Demo</h2>
                        <p class="mb-0">Testing search functionality with different terms</p>
                    </div>
                    <div class="card-body">
                        <!-- Search Form -->
                        <div class="mb-4">
                            <h4>Try the Search:</h4>
                            <form method="GET" action="search.php" class="d-flex mb-3">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control" 
                                           name="search" 
                                           placeholder="Enter search term..." 
                                           value="<?php echo isset($_GET['test']) ? htmlspecialchars($_GET['test']) : ''; ?>">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search me-1"></i>Search
                                    </button>
                                </div>
                            </form>
                            
                            <!-- Quick Test Links -->
                            <div class="mb-3">
                                <strong>Quick Tests:</strong>
                                <?php foreach ($testSearches as $term): ?>
                                    <a href="search.php?search=<?php echo urlencode($term); ?>" class="btn btn-sm btn-outline-primary me-2 mb-1">
                                        Search "<?php echo htmlspecialchars($term); ?>"
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Test Results -->
                        <div class="row">
                            <div class="col-md-6">
                                <h4>All Posts in Database:</h4>
                                <?php
                                $allPosts = $post->getAllPosts(10, 0);
                                $totalPosts = $post->getTotalPosts();
                                ?>
                                <div class="alert alert-info">
                                    <strong>Total Posts:</strong> <?php echo $totalPosts; ?>
                                </div>
                                
                                <?php if (!empty($allPosts)): ?>
                                    <div class="list-group">
                                        <?php foreach ($allPosts as $p): ?>
                                            <div class="list-group-item">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($p['title']); ?></h6>
                                                <p class="mb-1"><?php echo htmlspecialchars(substr($p['content'], 0, 100)); ?>...</p>
                                                <small>By <?php echo htmlspecialchars($p['username']); ?></small>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <h4>Search Test Results:</h4>
                                <?php foreach ($testSearches as $term): ?>
                                    <?php
                                    $searchResults = $post->searchPosts($term, 5, 0);
                                    $searchCount = $post->getTotalPosts($term);
                                    ?>
                                    <div class="card mb-3">
                                        <div class="card-header">
                                            <strong>Search: "<?php echo htmlspecialchars($term); ?>"</strong>
                                            <span class="badge bg-primary"><?php echo $searchCount; ?> results</span>
                                        </div>
                                        <div class="card-body">
                                            <?php if (!empty($searchResults)): ?>
                                                <?php foreach ($searchResults as $result): ?>
                                                    <div class="mb-2">
                                                        <strong><?php echo htmlspecialchars($result['title']); ?></strong><br>
                                                        <small class="text-muted">By <?php echo htmlspecialchars($result['username']); ?></small>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <small class="text-muted">No results found</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Navigation Links -->
                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-primary me-2">
                                <i class="fas fa-home me-1"></i>Back to Home
                            </a>
                            <a href="search.php" class="btn btn-success me-2">
                                <i class="fas fa-search me-1"></i>Search Page
                            </a>
                            <a href="dashboard.php" class="btn btn-info">
                                <i class="fas fa-tachometer-alt me-1"></i>Dashboard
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
