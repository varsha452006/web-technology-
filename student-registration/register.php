<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Registration Portal</title>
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
                <li><a href="register.php" class="nav-link active">Register</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1>Student Registration Form</h1>
            <p>Please fill in all the required fields carefully. Fields marked with <span class="required">*</span> are mandatory.</p>
        </div>
    </div>

    <!-- Registration Form -->
    <main class="main-content">
        <div class="container">
            <div class="form-card">
                <form id="registrationForm" action="process.php" method="POST" novalidate>

                    <!-- Personal Information -->
                    <div class="form-section">
                        <h2 class="section-heading">
                            <span class="section-number">1</span>
                            Personal Information
                        </h2>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="fullName">Full Name <span class="required">*</span></label>
                                <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required>
                                <span class="error-msg" id="fullNameError"></span>
                            </div>
                            <div class="form-group">
                                <label for="dob">Date of Birth <span class="required">*</span></label>
                                <input type="date" id="dob" name="dob" required>
                                <span class="error-msg" id="dobError"></span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Gender <span class="required">*</span></label>
                                <div class="radio-group">
                                    <label class="radio-item">
                                        <input type="radio" name="gender" value="Male" required>
                                        <span>Male</span>
                                    </label>
                                    <label class="radio-item">
                                        <input type="radio" name="gender" value="Female">
                                        <span>Female</span>
                                    </label>
                                    <label class="radio-item">
                                        <input type="radio" name="gender" value="Other">
                                        <span>Other</span>
                                    </label>
                                </div>
                                <span class="error-msg" id="genderError"></span>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address <span class="required">*</span></label>
                                <input type="email" id="email" name="email" placeholder="student@example.com" required>
                                <span class="error-msg" id="emailError"></span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="mobile">Mobile Number <span class="required">*</span></label>
                                <input type="tel" id="mobile" name="mobile" placeholder="10-digit mobile number" maxlength="10" required>
                                <span class="error-msg" id="mobileError"></span>
                            </div>
                            <div class="form-group">
                                <!-- empty for layout -->
                            </div>
                        </div>
                    </div>

                    <!-- Academic Information -->
                    <div class="form-section">
                        <h2 class="section-heading">
                            <span class="section-number">2</span>
                            Academic Information
                        </h2>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="usn">USN / Student ID <span class="required">*</span></label>
                                <input type="text" id="usn" name="usn" placeholder="e.g., 1AB21CS001" required>
                                <span class="error-msg" id="usnError"></span>
                            </div>
                            <div class="form-group">
                                <label for="college">College Name <span class="required">*</span></label>
                                <input type="text" id="college" name="college" placeholder="Enter your college name" required>
                                <span class="error-msg" id="collegeError"></span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="department">Department <span class="required">*</span></label>
                                <select id="department" name="department" required>
                                    <option value="">-- Select Department --</option>
                                    <option value="CSE">CSE (Computer Science)</option>
                                    <option value="ISE">ISE (Information Science)</option>
                                    <option value="ECE">ECE (Electronics & Communication)</option>
                                    <option value="EEE">EEE (Electrical & Electronics)</option>
                                    <option value="ME">ME (Mechanical)</option>
                                    <option value="Civil">Civil</option>
                                    <option value="Other">Other</option>
                                </select>
                                <span class="error-msg" id="departmentError"></span>
                            </div>
                            <div class="form-group">
                                <label for="semester">Current Semester <span class="required">*</span></label>
                                <select id="semester" name="semester" required>
                                    <option value="">-- Select Semester --</option>
                                    <option value="1">1st Semester</option>
                                    <option value="2">2nd Semester</option>
                                    <option value="3">3rd Semester</option>
                                    <option value="4">4th Semester</option>
                                    <option value="5">5th Semester</option>
                                    <option value="6">6th Semester</option>
                                    <option value="7">7th Semester</option>
                                    <option value="8">8th Semester</option>
                                </select>
                                <span class="error-msg" id="semesterError"></span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="course">Course Interested In <span class="required">*</span></label>
                                <input type="text" id="course" name="course" placeholder="e.g., B.E. in Computer Science, MCA, etc." required>
                                <span class="error-msg" id="courseError"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div class="form-section">
                        <h2 class="section-heading">
                            <span class="section-number">3</span>
                            Address Information
                        </h2>

                        <div class="form-group full-width">
                            <label for="address">Address <span class="required">*</span></label>
                            <textarea id="address" name="address" rows="3" placeholder="Enter your complete address" required></textarea>
                            <span class="error-msg" id="addressError"></span>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City <span class="required">*</span></label>
                                <input type="text" id="city" name="city" placeholder="Enter city" required>
                                <span class="error-msg" id="cityError"></span>
                            </div>
                            <div class="form-group">
                                <label for="state">State <span class="required">*</span></label>
                                <input type="text" id="state" name="state" placeholder="Enter state" required>
                                <span class="error-msg" id="stateError"></span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="pincode">PIN Code <span class="required">*</span></label>
                                <input type="text" id="pincode" name="pincode" placeholder="6-digit PIN code" maxlength="6" required>
                                <span class="error-msg" id="pincodeError"></span>
                            </div>
                            <div class="form-group">
                                <!-- empty for layout -->
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="form-section">
                        <h2 class="section-heading">
                            <span class="section-number">4</span>
                            Additional Information
                        </h2>

                        <div class="form-group full-width">
                            <label for="reason">Reason for Applying <span class="required">*</span></label>
                            <textarea id="reason" name="reason" rows="4" placeholder="Briefly explain why you are applying..." required></textarea>
                            <span class="error-msg" id="reasonError"></span>
                        </div>

                        <div class="form-group full-width">
                            <label class="checkbox-label">
                                <input type="checkbox" id="declaration" name="declaration" value="yes" required>
                                <span>I hereby declare that all the information provided above is true and correct to the best of my knowledge. <span class="required">*</span></span>
                            </label>
                            <span class="error-msg" id="declarationError"></span>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" id="submitBtn">Submit Registration</button>
                        <button type="reset" class="btn btn-secondary" id="resetBtn">Reset Form</button>
                    </div>
                </form>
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

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>
</html>
