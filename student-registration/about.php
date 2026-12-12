<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Student Registration Portal</title>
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
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="register.php" class="nav-link">Register</a></li>
                <li><a href="about.php" class="nav-link active">About</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1>About the Portal</h1>
            <p>Learn more about this Student Registration System</p>
        </div>
    </div>

    <main class="main-content">
        <div class="container">
            <div class="about-card">

                <section class="about-section">
                    <h2>Purpose of the Registration Portal</h2>
                    <p>
                        The Student Registration Portal is designed to provide a simple, reliable and
                        user-friendly way for students to submit their registration details online.
                        It replaces paper-based forms with a digital workflow that validates data
                        on both the client and the server, then immediately displays a clear
                        confirmation summary that can be printed for records.
                    </p>
                </section>

                <section class="about-section">
                    <h2>About the Application</h2>
                    <p>
                        This application is developed as a practical assignment for the
                        <strong>Web Programming Lab</strong>. It demonstrates how modern web
                        technologies work together to create a complete registration system
                        without the need for a database. Students fill out a structured form;
                        the data is validated, sanitized and then presented in an attractive
                        summary page.
                    </p>
                    <p>
                        The system focuses on clean design, proper validation, accessibility
                        and a smooth user experience across desktop and mobile devices.
                    </p>
                </section>

                <section class="about-section">
                    <h2>Technologies Used</h2>
                    <div class="tech-grid">
                        <div class="tech-item">
                            <h3>HTML5</h3>
                            <p>Semantic structure for pages and the registration form.</p>
                        </div>
                        <div class="tech-item">
                            <h3>CSS3</h3>
                            <p>Modern blue, white &amp; light-grey theme with responsive layouts and smooth effects.</p>
                        </div>
                        <div class="tech-item">
                            <h3>JavaScript</h3>
                            <p>Interactive behaviour, print functionality and form helpers.</p>
                        </div>
                        <div class="tech-item">
                            <h3>jQuery</h3>
                            <p>Client-side validation, real-time error messages and form interactions (loaded via CDN).</p>
                        </div>
                        <div class="tech-item">
                            <h3>PHP</h3>
                            <p>Server-side validation, input sanitization and dynamic result page generation.</p>
                        </div>
                    </div>
                </section>

                <section class="about-section">
                    <h2>Key Features</h2>
                    <ul class="feature-list">
                        <li>Multi-section registration form with clear grouping of fields</li>
                        <li>Client-side validation using jQuery (required fields, email, mobile, PIN, checkbox)</li>
                        <li>Server-side validation and XSS protection with <code>htmlspecialchars()</code></li>
                        <li>Attractive success page with structured summary tables</li>
                        <li>Print-friendly design for registration confirmation</li>
                        <li>Fully responsive layout for desktop, tablet and mobile</li>
                        <li>No database required – perfect for lab demonstration</li>
                    </ul>
                </section>

                <div class="about-cta">
                    <a href="register.php" class="btn btn-primary">Start Registration</a>
                    <a href="index.php" class="btn btn-secondary">Back to Home</a>
                </div>
            </div>
        </div>
    </main>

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
