<?php
/**
 * Student Registration Portal - process.php
 * Handles form submission, server-side validation and displays result.
 * PHP 8 compatible. No database required.
 */

// Redirect if not POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

/**
 * Sanitize user input for safe display
 */
function clean(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

// Collect and clean all fields
$fields = [
    'fullName'    => 'Full Name',
    'dob'         => 'Date of Birth',
    'gender'      => 'Gender',
    'email'       => 'Email Address',
    'mobile'      => 'Mobile Number',
    'usn'         => 'USN / Student ID',
    'college'     => 'College Name',
    'department'  => 'Department',
    'semester'    => 'Current Semester',
    'course'      => 'Course Interested In',
    'address'     => 'Address',
    'city'        => 'City',
    'state'       => 'State',
    'pincode'     => 'PIN Code',
    'reason'      => 'Reason for Applying',
];

$data   = [];
$errors = [];

foreach ($fields as $key => $label) {
    $raw = $_POST[$key] ?? '';
    $data[$key] = clean($raw);

    if ($data[$key] === '') {
        $errors[] = "$label is required.";
    }
}

// Declaration checkbox
$declaration = isset($_POST['declaration']) && $_POST['declaration'] === 'yes';
if (!$declaration) {
    $errors[] = 'You must accept the declaration.';
}

// ----- Extra validations -----

// Email
if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

// Mobile – exactly 10 digits
if ($data['mobile'] !== '' && !preg_match('/^[0-9]{10}$/', $data['mobile'])) {
    $errors[] = 'Mobile number must be exactly 10 digits.';
}

// PIN Code – exactly 6 digits
if ($data['pincode'] !== '' && !preg_match('/^[0-9]{6}$/', $data['pincode'])) {
    $errors[] = 'PIN Code must be exactly 6 digits.';
}

// Date of Birth
if ($data['dob'] !== '') {
    $dobDate = DateTime::createFromFormat('Y-m-d', $data['dob']);
    $today   = new DateTime('today');

    if (!$dobDate || $dobDate->format('Y-m-d') !== $data['dob']) {
        $errors[] = 'Invalid Date of Birth.';
    } elseif ($dobDate > $today) {
        $errors[] = 'Date of Birth cannot be in the future.';
    } else {
        $age = $today->diff($dobDate)->y;
        if ($age < 15) {
            $errors[] = 'Student must be at least 15 years old.';
        }
    }
}

// Gender
$validGenders = ['Male', 'Female', 'Other'];
if ($data['gender'] !== '' && !in_array($data['gender'], $validGenders, true)) {
    $errors[] = 'Invalid gender selected.';
}

// Department
$validDepts = ['CSE', 'ISE', 'ECE', 'EEE', 'ME', 'Civil', 'Other'];
if ($data['department'] !== '' && !in_array($data['department'], $validDepts, true)) {
    $errors[] = 'Invalid department selected.';
}

// Semester
$validSemesters = ['1', '2', '3', '4', '5', '6', '7', '8'];
if ($data['semester'] !== '' && !in_array($data['semester'], $validSemesters, true)) {
    $errors[] = 'Invalid semester selected.';
}

// Format DOB for display
$displayDob = $data['dob'];
if ($data['dob'] !== '') {
    $dt = DateTime::createFromFormat('Y-m-d', $data['dob']);
    if ($dt) {
        $displayDob = $dt->format('d M Y');
    }
}

// Semester label
$semesterLabel = $data['semester'] !== '' ? $data['semester'] . (
    $data['semester'] == '1' ? 'st' :
    ($data['semester'] == '2' ? 'nd' :
    ($data['semester'] == '3' ? 'rd' : 'th'))
) . ' Semester' : '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo empty($errors) ? 'Registration Successful' : 'Registration Error'; ?> - Student Registration Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation (hidden on print) -->
    <nav class="navbar no-print">
        <div class="nav-container">
            <a href="index.php" class="nav-brand">
                <span class="brand-icon">🎓</span>
                <span class="brand-text">Student Registration Portal</span>
            </a>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="register.php" class="nav-link">Register</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">

<?php if (!empty($errors)): ?>
            <!-- ========== ERROR PAGE ========== -->
            <div class="result-card error-card">
                <div class="result-header error-header">
                    <div class="result-icon">❌</div>
                    <h1>Registration Failed</h1>
                    <p>Please correct the following errors and try again.</p>
                </div>
                <div class="error-list">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo $err; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="result-actions no-print">
                    <a href="register.php" class="btn btn-primary">← Back to Registration Form</a>
                </div>
            </div>

<?php else: ?>
            <!-- ========== SUCCESS PAGE ========== -->
            <div class="result-card success-card">
                <div class="result-header success-header">
                    <div class="result-icon">✅</div>
                    <h1>Registration Successful!</h1>
                    <p>Your details have been submitted successfully. Please keep a copy for your records.</p>
                </div>

                <div class="summary-banner">
                    <h2>Registration Summary</h2>
                    <p>Generated on <?php echo date('d M Y, h:i A'); ?></p>
                </div>

                <!-- Personal Info -->
                <div class="details-block">
                    <h3 class="details-title">Personal Information</h3>
                    <table class="details-table">
                        <tr><th>Full Name</th><td><?php echo $data['fullName']; ?></td></tr>
                        <tr><th>Date of Birth</th><td><?php echo $displayDob; ?></td></tr>
                        <tr><th>Gender</th><td><?php echo $data['gender']; ?></td></tr>
                        <tr><th>Email Address</th><td><?php echo $data['email']; ?></td></tr>
                        <tr><th>Mobile Number</th><td><?php echo $data['mobile']; ?></td></tr>
                    </table>
                </div>

                <!-- Academic Info -->
                <div class="details-block">
                    <h3 class="details-title">Academic Information</h3>
                    <table class="details-table">
                        <tr><th>USN / Student ID</th><td><?php echo $data['usn']; ?></td></tr>
                        <tr><th>College Name</th><td><?php echo $data['college']; ?></td></tr>
                        <tr><th>Department</th><td><?php echo $data['department']; ?></td></tr>
                        <tr><th>Current Semester</th><td><?php echo $semesterLabel; ?></td></tr>
                        <tr><th>Course Interested In</th><td><?php echo $data['course']; ?></td></tr>
                    </table>
                </div>

                <!-- Address Info -->
                <div class="details-block">
                    <h3 class="details-title">Address Information</h3>
                    <table class="details-table">
                        <tr><th>Address</th><td><?php echo nl2br($data['address']); ?></td></tr>
                        <tr><th>City</th><td><?php echo $data['city']; ?></td></tr>
                        <tr><th>State</th><td><?php echo $data['state']; ?></td></tr>
                        <tr><th>PIN Code</th><td><?php echo $data['pincode']; ?></td></tr>
                    </table>
                </div>

                <!-- Additional Info -->
                <div class="details-block">
                    <h3 class="details-title">Additional Information</h3>
                    <table class="details-table">
                        <tr><th>Reason for Applying</th><td><?php echo nl2br($data['reason']); ?></td></tr>
                        <tr><th>Declaration</th><td>Accepted</td></tr>
                    </table>
                </div>

                <!-- Actions -->
                <div class="result-actions no-print">
                    <button type="button" class="btn btn-primary" onclick="window.print()">🖨️ Print Registration Details</button>
                    <a href="index.php" class="btn btn-secondary">← Back to Home</a>
                    <a href="register.php" class="btn btn-outline">Register Another Student</a>
                </div>

                <div class="print-note">
                    <p>This is a system-generated registration confirmation. No signature is required.</p>
                </div>
            </div>
<?php endif; ?>

        </div>
    </main>

    <footer class="footer no-print">
        <div class="container">
            <p>&copy; 2025 Student Registration Portal | Web Programming Lab Assignment</p>
        </div>
    </footer>
</body>
</html>
