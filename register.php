<?php
// Accept only POST. Opening this page directly goes back to the form.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

date_default_timezone_set('Asia/Kolkata');

// Allowed choices. These must match the options in index.html.
$genders  = ['Male', 'Female', 'Other'];
$branches = [
    'Computer Science and Engineering',
    'Information Science and Engineering',
    'Electronics and Communication Engineering',
    'Electrical and Electronics Engineering',
    'Mechanical Engineering',
    'Civil Engineering',
];
$semesters = ['1', '2', '3', '4', '5', '6', '7', '8'];

// Read one text field from $_POST. A missing or tampered (array) value becomes "".
function field($name)
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Make text safe to print inside HTML (prevents XSS).
function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// ---------- 1. Read the form ----------
$full_name = field('full_name');
$email     = field('email');
$phone     = field('phone');
$dob       = field('dob');
$gender    = field('gender');
$branch    = field('branch');
$semester  = field('semester');
// Browsers send a new line as two characters (\r\n); count it as one, like the form's counter does
$address   = str_replace("\r\n", "\n", field('address'));

// ---------- 2. Validate again on the server ----------
$errors = [];

if ($full_name === '') {
    $errors[] = 'Enter your full name.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    $errors[] = 'Enter a 10-digit phone number.';
}

$today      = new DateTime('today');
$birth_date = DateTime::createFromFormat('!Y-m-d', $dob);
$age        = 0;
// The format() check rejects impossible dates such as 2005-02-31
if (!$birth_date || $birth_date->format('Y-m-d') !== $dob || $birth_date > $today) {
    $errors[] = 'Enter a valid date of birth.';
} else {
    $age = $birth_date->diff($today)->y;
    if ($age < 17) {
        $errors[] = 'You must be at least 17 years old.';
    } elseif ($age > 100) {
        $errors[] = 'Check the year of birth.';
    }
}

if (!in_array($gender, $genders, true)) {
    $errors[] = 'Select your gender.';
}
if (!in_array($branch, $branches, true)) {
    $errors[] = 'Select your branch.';
}
if (!in_array($semester, $semesters, true)) {
    $errors[] = 'Select your semester.';
}
if (!preg_match('/^.{1,200}$/su', $address)) {
    $errors[] = 'Enter your address in 200 characters or fewer.';
}

// ---------- 3. Prepare the confirmation ----------
if (!$errors) {
    // shortcut: random 4 digits can repeat, use a database counter if registrations are ever stored
    $registration_id = 'REG' . date('Y') . random_int(1000, 9999);

    $details = [
        'Submitted on'  => date('d M Y, h:i A') . ' IST',
        'Full name'     => $full_name,
        'Email'         => $email,
        'Phone'         => $phone,
        'Date of birth' => $birth_date->format('d M Y'),
        'Age'           => $age . ' years',
        'Gender'        => $gender,
        'Branch'        => $branch,
        'Semester'      => $semester,
        'Address'       => $address,
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $errors ? 'Registration not completed' : 'Registration successful' ?> | PES Institute of Technology and Management</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=Hanken+Grotesk:wght@400;600;700&display=swap">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <h1>PES Institute of Technology and Management – Student Registration</h1>
  </header>

  <main>
<?php if ($errors): ?>
    <section id="result" class="card error-box">
      <h2>Registration not completed</h2>
      <p>Go back and fix the following:</p>
      <ul>
<?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
<?php endforeach; ?>
      </ul>
      <div class="actions">
        <button class="button" type="button" onclick="history.back()">Go Back</button>
      </div>
    </section>
<?php else: ?>
    <section id="result" class="card id-card">
      <div class="success">
        <h2>Registration successful</h2>
        <p>Your registration ID is</p>
        <p class="registration-id"><?= e($registration_id) ?></p>
      </div>
      <table>
<?php foreach ($details as $label => $value): ?>
        <tr>
          <th scope="row"><?= e($label) ?></th>
          <td><?= nl2br(e($value)) ?></td>
        </tr>
<?php endforeach; ?>
      </table>
      <div class="actions">
        <button class="button" type="button" onclick="window.print()">Print</button>
        <a class="button outline" href="index.html">Register Another</a>
      </div>
    </section>
<?php endif; ?>
  </main>

  <footer class="site-footer">
    <p>Developed by Prasanna, 4PM24CS102</p>
  </footer>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script src="js/script.js"></script>
</body>
</html>
