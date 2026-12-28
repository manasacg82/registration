<?php
declare(strict_types=1);
date_default_timezone_set("Asia/Kolkata");

function clean(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$allowedGenders = ["Female", "Male", "Other"];
$allowedCourses = ["B.E. CSE", "B.E. ISE", "B.E. ECE"];

$rawName = trim((string)($_POST["name"] ?? ""));
$rawEmail = trim((string)($_POST["email"] ?? ""));
$rawPhone = trim((string)($_POST["phone"] ?? ""));
$rawGender = (string)($_POST["gender"] ?? "");
$rawCourse = (string)($_POST["course"] ?? "");
$rawAddress = trim((string)($_POST["address"] ?? ""));

$name = clean($rawName);
$email = clean($rawEmail);
$phone = clean($rawPhone);
$gender = in_array($rawGender, $allowedGenders, true) ? clean($rawGender) : "";
$course = in_array($rawCourse, $allowedCourses, true) ? clean($rawCourse) : "";
$address = clean($rawAddress);

$valid = (
    $rawName !== "" &&
    filter_var($rawEmail, FILTER_VALIDATE_EMAIL) !== false &&
    preg_match('/^[0-9]{10}$/', $rawPhone) === 1 &&
    $gender !== "" &&
    $course !== ""
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduPortal | Registration Confirmation</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="wrapper">
    <aside class="sidebar">
      <div class="brand"><span class="brand-icon">🎓</span> EduPortal</div>
      <div class="welcome">
        <span class="eyebrow">EDUPORTAL ADMISSIONS</span>
        <h1><?= $valid ? "You're all set!" : "Almost there." ?></h1>
        <p><?= $valid ? "Your registration has been received. Keep this receipt for your records." : "Some details are missing or invalid. Please return to the form and try again." ?></p>
      </div>
      <p class="sidebar-footer">© 2026 EduPortal Admissions</p>
    </aside>

    <section class="main">
      <?php if ($valid): ?>
        <div class="success-header">
          <div class="success-circle">✓</div>
          <h2>Registration Successful!</h2>
          <p>Welcome aboard, <?= $name ?>!</p>
        </div>

        <table class="summary-table">
          <tr><th>Full Name</th><td><?= $name ?></td></tr>
          <tr><th>Email</th><td><?= $email ?></td></tr>
          <tr><th>Phone</th><td><?= $phone ?></td></tr>
          <tr><th>Gender</th><td><?= $gender ?></td></tr>
          <tr><th>Course</th><td><?= $course ?></td></tr>
          <tr><th>Address</th><td><?= $address !== "" ? nl2br($address) : "Not provided" ?></td></tr>
          <tr><th>Registered On</th><td><?= date("d-m-Y h:i A") ?></td></tr>
        </table>

        <div class="btn-row">
          <a href="index.html" class="btn btn-outline">← Register Another</a>
          <button type="button" class="btn" onclick="window.print()">Print Receipt</button>
        </div>
      <?php else: ?>
        <div class="success-header">
          <div class="success-circle fail">!</div>
          <h2>Invalid Input</h2>
          <p class="fail">Please check all required fields and try again.</p>
        </div>
        <a href="index.html" class="btn btn-outline">← Back to Form</a>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
