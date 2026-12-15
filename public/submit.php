<?php
/**
 * submit.php - server-side processing.
 * Steps: 1) accept POST only  2) read the values  3) validate  4) show success or errors.
 * Every value is escaped with htmlspecialchars() before it is printed.
 */

date_default_timezone_set('Asia/Kolkata');

// 1. Opening this file directly (a GET request) just returns the user to the form.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

/** Reads one POST value as clean text. */
function input($key)
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {   // reject arrays sent by a tampered request
        return '';
    }
    $value = str_replace("\r\n", "\n", $value);                              // one style of line break
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value); // remove control characters
    return trim($value);
}

/** Escapes text so that HTML or script typed by a user is shown as text and never executed. */
function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// 2. Retrieve the submitted values.
$fields = ['full_name', 'email', 'phone', 'age', 'gender', 'college',
           'event', 'preferred_date', 'skills', 'reason', 'terms'];
$data = [];
foreach ($fields as $field) {
    $data[$field] = input($field);
}

// Allowed choices. These must match the lists in index.php.
$events = ['Tree Plantation Drive', 'Food Donation Campaign', 'Beach / Lake Clean-up',
           'Teaching Underprivileged Children', 'Blood Donation Awareness', 'Community Health Awareness'];
$genders = ['Female', 'Male', 'Non-binary', 'Prefer not to say'];

// 3. Server-side validation.
$errors = [];

if ($data['full_name'] === '') {
    $errors['full_name'] = 'Please enter your full name.';
} elseif (!preg_match('/^[\p{L}\p{M} .\'-]{3,60}$/u', $data['full_name'])) {
    $errors['full_name'] = 'Full name must be 3 to 60 letters.';
}

if (strlen($data['email']) > 100
    || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
    || !preg_match('/^[A-Za-z0-9._%+-]+@([A-Za-z0-9-]+\.)+[A-Za-z]{2,}$/D', $data['email'])) {
    $errors['email'] = 'Please enter a valid email address.';
}

if (!preg_match('/^[0-9]{10}$/D', $data['phone'])) {
    $errors['phone'] = 'Phone number must be exactly 10 digits.';
}

if (!preg_match('/^[0-9]+$/D', $data['age']) || (int) $data['age'] < 15 || (int) $data['age'] > 80) {
    $errors['age'] = 'Age must be a whole number from 15 to 80.';
}

if (!in_array($data['gender'], $genders, true)) {
    $errors['gender'] = 'Please select your gender.';
}

if (mb_strlen($data['college']) < 2 || mb_strlen($data['college']) > 100) {
    $errors['college'] = 'College / institution name must be 2 to 100 characters.';
}

if (!in_array($data['event'], $events, true)) {
    $errors['event'] = 'Please choose an event from the list.';
}

// The date must be a real calendar date, not in the past and not more than a year ahead.
$date = DateTime::createFromFormat('!Y-m-d', $data['preferred_date']);
if (!$date || $date->format('Y-m-d') !== $data['preferred_date']) {
    $errors['preferred_date'] = 'Please choose a valid date.';
} elseif ($data['preferred_date'] < date('Y-m-d')) {
    $errors['preferred_date'] = 'The date cannot be in the past.';
} elseif ($data['preferred_date'] > date('Y-m-d', strtotime('+1 year'))) {
    $errors['preferred_date'] = 'Choose a date within the next year.';
}

if ($data['skills'] === '' || mb_strlen($data['skills']) > 200) {
    $errors['skills'] = 'Skills and interests must be 1 to 200 characters.';
}

if (mb_strlen($data['reason']) < 10 || mb_strlen($data['reason']) > 500) {
    $errors['reason'] = 'Your reason must be 10 to 500 characters.';
}

if ($data['terms'] !== 'accepted') {
    $errors['terms'] = 'You must accept the Terms and Conditions.';
}

$success = empty($errors);
if (!$success) {
    http_response_code(422);   // tells the browser the submitted data was not accepted
}

// A reference number to show on the confirmation page.
$registrationId = 'CSE-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

// 4. Display the result.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $success ? 'Registration Successful' : 'Please check your details' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="result">
<?php if ($success): ?>

    <section class="card">
        <div class="status">
            <svg class="tick" viewBox="0 0 64 64" role="img" aria-label="Success">
                <circle cx="32" cy="32" r="30"/>
                <path d="M19 33.5 l9 9 l18 -20"/>
            </svg>
            <h1>Registration Successful!</h1>
            <p>Thank you, <strong><?= e($data['full_name']) ?></strong>. Your time and care will
               make a real difference in the community.</p>
            <p class="ref">Registration ID: <strong><?= $registrationId ?></strong></p>
        </div>

        <table class="details">
            <caption>Your registration details</caption>
            <?php
            $rows = [
                'Volunteer Name'           => $data['full_name'],
                'Email'                    => $data['email'],
                'Phone Number'             => $data['phone'],
                'Age'                      => $data['age'],
                'Gender'                   => $data['gender'],
                'College Name'             => $data['college'],
                'Selected Event'           => $data['event'],
                'Preferred Date'           => $date->format('l, d F Y'),
                'Skills and Interests'     => $data['skills'],
                'Reason for Volunteering'  => $data['reason'],
            ];
            foreach ($rows as $label => $value): ?>
                <tr>
                    <th scope="row"><?= $label ?></th>
                    <td><?= nl2br(e($value)) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div class="actions">
            <a class="btn btn-primary" href="index.php">Register Another Volunteer</a>
            <button type="button" class="btn btn-outline" onclick="window.print()">Print</button>
        </div>

        <p class="server-note">Processed by PHP <?= PHP_VERSION ?> using
           <?= e($_SERVER['REQUEST_METHOD']) ?> on <?= date('d M Y, h:i:s A') ?></p>
    </section>

<?php else: ?>

    <section class="card">
        <div class="status">
            <h1>Please check your details</h1>
            <p>The server could not accept the registration:</p>
        </div>

        <ul class="error-list">
            <?php foreach ($errors as $message): ?>
                <li><?= e($message) ?></li>
            <?php endforeach; ?>
        </ul>

        <!-- Sends the typed values back to the form so the user does not have to retype them. -->
        <form class="actions" action="index.php" method="POST">
            <?php foreach ($data as $key => $value): ?>
                <input type="hidden" name="<?= e($key) ?>" value="<?= e($value) ?>">
            <?php endforeach; ?>
            <button type="submit" class="btn btn-primary">Back to the form</button>
        </form>
    </section>

<?php endif; ?>
</main>
</body>
</html>
