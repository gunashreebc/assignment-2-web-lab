<?php
date_default_timezone_set('Asia/Kolkata');

function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$errors = [];

$fullname = '';
$email    = '';
$dob      = '';
$course   = '';
$gender   = '';
$address  = '';

if ($isPost) {
    $fullname = isset($_POST['fullname']) ? clean($_POST['fullname']) : '';
    $email    = isset($_POST['email'])    ? clean($_POST['email'])    : '';
    $dob      = isset($_POST['dob'])      ? clean($_POST['dob'])      : '';
    $course   = isset($_POST['course'])   ? clean($_POST['course'])   : '';
    $gender   = isset($_POST['gender'])   ? clean($_POST['gender'])   : '';
    $address  = isset($_POST['address'])  ? clean($_POST['address'])  : '';

    if (strlen($fullname) < 2) {
        $errors[] = 'Full name is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }
    if ($dob === '') {
        $errors[] = 'Date of birth is required.';
    }
    if ($course === '') {
        $errors[] = 'Course / branch is required.';
    }
    if ($gender === '') {
        $errors[] = 'Gender is required.';
    }
    if (strlen($address) < 5) {
        $errors[] = 'Residential address is required.';
    }

    $formattedDob = $dob ? date('d-m-Y', strtotime($dob)) : '';
    $appId = 'APP-' . date('Y') . '-' . strtoupper(substr(md5(uniqid('', true)), 0, 5));
    $submittedAt = date('d M Y, h:i A');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Summary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <div class="container">
            <div class="nav-brand">Online Application Portal</div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <?php if (!$isPost): ?>
                    <h1 class="card-title">No Application Submitted</h1>
                    <p class="card-subtitle">Please fill out and submit the registration form first.</p>
                    <div class="button-row no-print">
                        <a href="index.html" class="btn">Go to Registration Form</a>
                    </div>

                <?php elseif (!empty($errors)): ?>
                    <h1 class="card-title">Submission Incomplete</h1>
                    <p class="card-subtitle">Please correct the following errors and try again.</p>
                    <div class="alert alert-error">
                        <ul style="padding-left: 18px;">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="button-row no-print">
                        <a href="index.html" class="btn">Back to Form</a>
                    </div>

                <?php else: ?>
                    <h1 class="card-title">Application Submitted Successfully</h1>
                    <p class="card-subtitle">Below is your formatted registration summary.</p>

                    <div class="alert alert-success">
                        <span>Your online registration has been received.</span>
                        <span class="app-id">Ref ID: <?php echo $appId; ?></span>
                    </div>

                    <p class="meta-note">Submitted on: <?php echo $submittedAt; ?></p>

                    <table class="summary-table">
                        <tr>
                            <th>Full Name</th>
                            <td><?php echo $fullname; ?></td>
                        </tr>
                        <tr>
                            <th>Email Address</th>
                            <td><?php echo $email; ?></td>
                        </tr>
                        <tr>
                            <th>Date of Birth</th>
                            <td><?php echo $formattedDob; ?></td>
                        </tr>
                        <tr>
                            <th>Course / Branch</th>
                            <td><?php echo $course; ?></td>
                        </tr>
                        <tr>
                            <th>Gender</th>
                            <td><?php echo $gender; ?></td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td><?php echo nl2br($address); ?></td>
                        </tr>
                    </table>

                    <div class="button-row no-print">
                        <button type="button" class="btn" onclick="window.print()">Print Application</button>
                        <a href="index.html" class="btn btn-outline">Submit Another Response</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <h3 class="student-info">
            Gunashree B.C<br>
            4YG24CS049
        </h3>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Gunashree B.C. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
