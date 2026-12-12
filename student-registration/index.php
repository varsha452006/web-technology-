<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-brand">
                <span class="brand-icon">🎓</span>
                <span class="brand-text">Student Registration Portal</span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php" class="nav-link active">Home</a></li>
                <li><a href="register.php" class="nav-link">Register</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-content">
            <h1>Welcome to the Student Registration Portal</h1>
            <p class="hero-subtitle">
                A simple, secure and modern platform to register for academic programs.
                Fill in your details online and get instant confirmation of your submission.
            </p>
            <div class="hero-actions">
                <a href="register.php" class="btn btn-primary btn-lg">Register Now</a>
                <a href="about.php" class="btn btn-outline btn-lg">Learn More</a>
            </div>
        </div>
    </header>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Why Use This Portal?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h3>Easy Online Form</h3>
                    <p>Complete registration in minutes with a clean, guided form designed for students.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">✅</div>
                    <h3>Instant Confirmation</h3>
                    <p>See your submitted details immediately after successful validation — no waiting.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3>Fully Responsive</h3>
                    <p>Works smoothly on desktop, tablet and mobile devices so you can register anywhere.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Secure Processing</h3>
                    <p>Client-side and server-side validation protect your data and prevent invalid submissions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Preview -->
    <section class="about-preview">
        <div class="container">
            <div class="about-preview-content">
                <h2>About the Portal</h2>
                <p>
                    This Student Registration Portal is developed as a Web Programming Lab assignment.
                    It demonstrates the practical use of HTML5, CSS3, JavaScript, jQuery and PHP to
                    create a complete end-to-end registration workflow without a database.
                </p>
                <a href="about.php" class="btn btn-secondary">Read Full Details</a>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Register?</h2>
            <p>Start your registration process now. It only takes a few minutes.</p>
            <a href="register.php" class="btn btn-primary btn-lg">Go to Registration Form</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Student Registration Portal | Web Programming Lab Assignment</p>
            <p class="footer-links">
                <a href="index.php">Home</a> ·
                <a href="register.php">Register</a> ·
                <a href="about.php">About</a>
            </p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
