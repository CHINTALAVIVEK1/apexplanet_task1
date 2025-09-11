<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'config/config.php';

$page_title = "Interactive Demo - Advanced Features";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-blog me-2"></i>BlogApp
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
                        <a class="nav-link active" href="interactive_demo.php">
                            <i class="fas fa-magic me-1"></i>Interactive Demo
                        </a>
                    </li>
                </ul>
                
                <div class="navbar-nav">
                    <?php if (isLoggedIn()): ?>
                        <span class="navbar-text me-3">
                            <i class="fas fa-user me-1"></i>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!
                        </span>
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    <?php else: ?>
                        <a class="nav-link" href="login.php">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                        <a class="nav-link" href="register.php">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <!-- Header -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        <h1 class="display-4 mb-3">
                            <i class="fas fa-magic text-primary me-3"></i>
                            Interactive Demo
                        </h1>
                        <p class="lead">
                            Experience advanced CSS styling, JavaScript interactions, and API integrations
                        </p>
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="feature-highlight">
                                    <i class="fas fa-mobile-alt fa-2x text-primary mb-2"></i>
                                    <h5>Responsive Design</h5>
                                    <p>Optimized for all devices</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="feature-highlight">
                                    <i class="fas fa-cogs fa-2x text-success mb-2"></i>
                                    <h5>Interactive Features</h5>
                                    <p>Quiz, carousel, and animations</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="feature-highlight">
                                    <i class="fas fa-cloud fa-2x text-info mb-2"></i>
                                    <h5>API Integration</h5>
                                    <p>Real-time data fetching</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Interactive Quiz Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-question-circle me-2"></i>Interactive Quiz</h3>
                        <p class="mb-0">Test your web development knowledge with this interactive quiz</p>
                    </div>
                    <div class="card-body">
                        <div id="quiz-container"></div>
                        <div class="text-center mt-3">
                            <button class="btn btn-primary" onclick="startQuiz()">
                                <i class="fas fa-play me-2"></i>Start Quiz
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Image Carousel Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-images me-2"></i>Interactive Image Carousel</h3>
                        <p class="mb-0">Swipe, click, or use keyboard arrows to navigate</p>
                    </div>
                    <div class="card-body">
                        <div id="carousel-container"></div>
                        <div class="text-center mt-3">
                            <button class="btn btn-success" onclick="initCarousel()">
                                <i class="fas fa-play me-2"></i>Initialize Carousel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- API Integration Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-cloud-download-alt me-2"></i>API Integration Demo</h3>
                        <p class="mb-0">Fetch real-time data from external APIs</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h5><i class="fas fa-quote-left me-2"></i>Random Quote</h5>
                                <div id="quote-container" class="p-3 bg-light rounded">
                                    <p class="text-muted">Click the button to fetch a random quote</p>
                                </div>
                                <button class="btn btn-info mt-2" onclick="fetchRandomQuote()">
                                    <i class="fas fa-sync-alt me-2"></i>Get Random Quote
                                </button>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h5><i class="fas fa-cloud-sun me-2"></i>Weather Info</h5>
                                <div id="weather-container" class="p-3 bg-light rounded">
                                    <p class="text-muted">Click the button to get weather information</p>
                                </div>
                                <button class="btn btn-warning mt-2" onclick="fetchWeatherInfo()">
                                    <i class="fas fa-thermometer-half me-2"></i>Get Weather
                                </button>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5><i class="fas fa-users me-2"></i>Random Users</h5>
                                <div id="users-container" class="row">
                                    <div class="col-12">
                                        <p class="text-muted">Click the button to fetch random user profiles</p>
                                    </div>
                                </div>
                                <button class="btn btn-primary mt-2" onclick="fetchRandomUsers()">
                                    <i class="fas fa-user-friends me-2"></i>Get Random Users
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Interactive Features Demo -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-mouse-pointer me-2"></i>Interactive Features</h3>
                        <p class="mb-0">Hover, click, and interact with these elements</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="interactive-card p-4 text-center border rounded">
                                    <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                                    <h5>Hover Effect</h5>
                                    <p>Hover over this card to see the animation</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="interactive-card p-4 text-center border rounded">
                                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                                    <h5>Click Animation</h5>
                                    <p>Click this card for a surprise effect</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="interactive-card p-4 text-center border rounded">
                                    <i class="fas fa-magic fa-3x text-primary mb-3"></i>
                                    <h5>Transform Effect</h5>
                                    <p>Watch this card transform on interaction</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <button class="btn btn-success me-2" onclick="showCustomAlert('Success!', 'This is a custom success message with smooth animations.')">
                                <i class="fas fa-check me-2"></i>Show Success Alert
                            </button>
                            <button class="btn btn-danger me-2" onclick="showCustomConfirm('Confirm Action', 'Are you sure you want to proceed?', () => alert('Confirmed!'))">
                                <i class="fas fa-exclamation-triangle me-2"></i>Show Confirm Dialog
                            </button>
                            <button class="btn btn-info" onclick="toggleTheme()">
                                <i class="fas fa-palette me-2"></i>Toggle Theme
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container text-center">
            <p>&copy; 2024 BlogApp - Interactive Demo. Built with advanced CSS, JavaScript, and API integration.</p>
            <p>
                <i class="fas fa-code me-2"></i>
                Responsive Design | Interactive Features | Real-time APIs
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/quiz.js"></script>
    <script src="assets/js/carousel.js"></script>
    <script src="assets/js/api-integration.js"></script>

    <script>
        // Initialize demo features
        document.addEventListener('DOMContentLoaded', function() {
            initializeDemoFeatures();
        });

        function initializeDemoFeatures() {
            // Add interactive card effects
            const interactiveCards = document.querySelectorAll('.interactive-card');
            interactiveCards.forEach((card, index) => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px) rotate(2deg)';
                    this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.2)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) rotate(0deg)';
                    this.style.boxShadow = '';
                });
                
                card.addEventListener('click', function() {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1.05)';
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 200);
                    }, 100);
                });
            });
        }

        function startQuiz() {
            const quiz = new InteractiveQuiz('quiz-container', sampleQuizData);
        }

        function initCarousel() {
            const carousel = new ImageCarousel('carousel-container', sampleCarouselData, {
                autoPlay: true,
                showThumbnails: true,
                transition: 'slide'
            });
        }

        function showCustomAlert(title, message) {
            const alert = document.createElement('div');
            alert.className = 'alert alert-success alert-dismissible fade show position-fixed';
            alert.style.top = '20px';
            alert.style.right = '20px';
            alert.style.zIndex = '9999';
            alert.style.minWidth = '300px';
            alert.innerHTML = `
                <strong>${title}</strong> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alert);
            
            setTimeout(() => {
                alert.remove();
            }, 5000);
        }

        function showCustomConfirm(title, message, callback) {
            if (window.BlogApp && window.BlogApp.showCustomConfirm) {
                window.BlogApp.showCustomConfirm(title, message, callback);
            } else {
                if (confirm(message)) {
                    callback();
                }
            }
        }

        function toggleTheme() {
            document.body.classList.toggle('dark-theme');
            const isDark = document.body.classList.contains('dark-theme');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            
            showCustomAlert('Theme Changed!', `Switched to ${isDark ? 'dark' : 'light'} theme.`);
        }
    </script>
</body>
</html>
