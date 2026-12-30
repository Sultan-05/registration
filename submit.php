<?php
date_default_timezone_set('Asia/Kolkata');

function clean($value) {
    return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$errors = [];

if ($isPost) {
    $fullName    = clean($_POST['fullName'] ?? '');
    $usn         = strtoupper(clean($_POST['usn'] ?? ''));
    $email       = clean($_POST['email'] ?? '');
    $phone       = clean($_POST['phone'] ?? '');
    $dob         = clean($_POST['dob'] ?? '');
    $gender      = clean($_POST['gender'] ?? '');
    $college     = clean($_POST['college'] ?? '');
    $branch      = clean($_POST['branch'] ?? '');
    $semester    = clean($_POST['semester'] ?? '');
    $track       = clean($_POST['track'] ?? '');
    $mode        = clean($_POST['mode'] ?? '');
    $address     = clean($_POST['address'] ?? '');
    $comments    = clean($_POST['comments'] ?? '');
    $declaration = clean($_POST['declaration'] ?? '');

    $rawSkills = $_POST['skills'] ?? [];
    $skills = [];
    if (is_array($rawSkills)) {
        foreach ($rawSkills as $skill) {
            $cleanedSkill = clean($skill);
            if ($cleanedSkill !== '') {
                $skills[] = $cleanedSkill;
            }
        }
    }

    if ($fullName === '' || strlen($fullName) < 3) $errors[] = 'Full Name is required.';
    if (!preg_match('/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/', $usn)) $errors[] = 'A valid VTU USN (e.g., 4PM25CS415) is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid Email Address is required.';
    if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) $errors[] = 'A valid 10-digit Mobile Number is required.';
    if ($dob === '') $errors[] = 'Date of Birth is required.';
    if ($gender === '') $errors[] = 'Gender selection is required.';
    if ($college === '') $errors[] = 'College Name is required.';
    if ($branch === '') $errors[] = 'Branch selection is required.';
    if ($semester === '') $errors[] = 'Semester selection is required.';
    if ($track === '') $errors[] = 'Workshop Track selection is required.';
    if ($mode === '') $errors[] = 'Attendance Mode selection is required.';
    if (count($skills) === 0) $errors[] = 'Select at least one skill.';
    if ($address === '') $errors[] = 'Address / City is required.';
    if ($declaration !== 'Agreed') $errors[] = 'You must confirm the declaration.';

    $formattedDob = $dob !== '' ? date('d M Y', strtotime($dob)) : '';
    $refId = 'APP-' . date('Y') . '-' . strtoupper(substr(md5($usn . microtime(true)), 0, 6));
    $submittedAt = date('d M Y, h:i A') . ' IST';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registration Receipt | BCSL504 Assignment 2</title>
  <link rel="stylesheet" href="style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
</head>
<body>
  <div class="bg-grid" aria-hidden="true"></div>
  <div class="bg-glow bg-glow-1" aria-hidden="true"></div>
  <div class="bg-glow bg-glow-2" aria-hidden="true"></div>

  <header class="site-header">
    <div class="container header-inner">
      <div>
        <p class="eyebrow">BCSL504 Web Technology Lab &bull; Assignment 2</p>
        <h1 class="site-title">Application <span>Receipt</span></h1>
      </div>
      <a href="index.html" class="header-badge no-print">&#8592; Back to Form</a>
    </div>
  </header>

  <main class="section">
    <div class="container form-shell">
      <div class="form-card reveal visible">
        <?php if (!$isPost): ?>
          <div class="error-banner" style="display: block;">
            No form submission detected. Please complete the registration form first.
          </div>
          <a href="index.html" class="btn btn-primary">Open Registration Form</a>

        <?php elseif (!empty($errors)): ?>
          <div class="error-banner" style="display: block;">
            <strong>Please fix these errors:</strong>
            <ul style="margin: 0.45rem 0 0; padding-left: 1.25rem;">
              <?php foreach ($errors as $err): ?>
                <li><?php echo $err; ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <a href="index.html" class="btn btn-primary">Return to Form</a>

        <?php else: ?>
          <div class="status-banner">
            <div class="status-icon" aria-hidden="true">&#10003;</div>
            <div>
              <h2>Registration Submitted Successfully!</h2>
              <p>Thank you, <strong><?php echo $fullName; ?></strong>. Your formatted details are displayed below.</p>
            </div>
          </div>

          <div class="receipt-meta">
            <span><strong>Reference ID:</strong> <?php echo $refId; ?></span>
            <span><strong>Submitted On:</strong> <?php echo $submittedAt; ?></span>
          </div>

          <h3 class="receipt-heading">Personal Details</h3>
          <table class="summary-table">
            <tbody>
              <tr><th scope="row">Full Name</th><td><?php echo $fullName; ?></td></tr>
              <tr><th scope="row">USN</th><td><?php echo $usn; ?></td></tr>
              <tr><th scope="row">Email Address</th><td><?php echo $email; ?></td></tr>
              <tr><th scope="row">Mobile Number</th><td>+91 <?php echo $phone; ?></td></tr>
              <tr><th scope="row">Date of Birth</th><td><?php echo $formattedDob; ?></td></tr>
              <tr><th scope="row">Gender</th><td><?php echo $gender; ?></td></tr>
              <tr><th scope="row">Address / City</th><td><?php echo $address; ?></td></tr>
            </tbody>
          </table>

          <h3 class="receipt-heading">Academic Details</h3>
          <table class="summary-table">
            <tbody>
              <tr><th scope="row">College / Institution</th><td><?php echo $college; ?></td></tr>
              <tr><th scope="row">Branch / Department</th><td><?php echo $branch; ?></td></tr>
              <tr><th scope="row">Semester</th><td><?php echo $semester; ?></td></tr>
            </tbody>
          </table>

          <h3 class="receipt-heading">Workshop &amp; Technical Details</h3>
          <table class="summary-table">
            <tbody>
              <tr><th scope="row">Workshop Track</th><td><strong><?php echo $track; ?></strong></td></tr>
              <tr><th scope="row">Attendance Mode</th><td><?php echo $mode; ?></td></tr>
              <tr>
                <th scope="row">Selected Skills</th>
                <td>
                  <div class="skill-tags">
                    <?php foreach ($skills as $skill): ?>
                      <span class="skill-tag"><?php echo $skill; ?></span>
                    <?php endforeach; ?>
                  </div>
                </td>
              </tr>
              <tr>
                <th scope="row">Comments</th>
                <td><?php echo $comments !== '' ? nl2br($comments) : '<em>None provided</em>'; ?></td>
              </tr>
              <tr><th scope="row">Declaration</th><td>Confirmed &amp; Agreed</td></tr>
            </tbody>
          </table>

          <div class="form-actions no-print" style="margin-top: 1.6rem;">
            <button type="button" class="btn btn-primary" onclick="window.print();">Print / Save Receipt</button>
            <a href="index.html" class="btn btn-secondary">Submit Another</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <p>&copy; 2026 PESITM &bull; BCSL504 Web Technology Lab (Assignment 2)</p>
      <p>Rendered via PHP Server-Side Script</p>
    </div>
  </footer>
</body>
</html>
