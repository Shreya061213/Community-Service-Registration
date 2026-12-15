<?php
/**
 * index.php - the registration page.
 * PHP prepares the dropdown options and date limits, then sends HTML to the browser.
 */

// Use Indian time so that "today" is correct (XAMPP often defaults to a European time zone).
date_default_timezone_set('Asia/Kolkata');

$today   = date('Y-m-d');                        // earliest date allowed
$maxDate = date('Y-m-d', strtotime('+1 year'));  // latest date allowed

$events = [
    'Tree Plantation Drive',
    'Food Donation Campaign',
    'Beach / Lake Clean-up',
    'Teaching Underprivileged Children',
    'Blood Donation Awareness',
    'Community Health Awareness'
];
$genders = ['Female', 'Male', 'Non-binary', 'Prefer not to say'];

/**
 * Returns a previously typed value, escaped for safe output.
 * The values arrive here only when the user clicks "Back to the form" on the error page.
 */
function old($key)
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Service Event Registration System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="layout">

    <!-- Left panel: introduction -->
    <section class="intro">
        <p class="brand">Community Service Event Registration System</p>
        <h1>Give a Little. <span>Change a Lot.</span></h1>
        <p class="lead">A few hours of your time can plant a tree, share a meal or help a child learn.
           Register below and join the next drive.</p>
        <ul class="event-list">
            <?php foreach ($events as $event): ?>
                <li><?= htmlspecialchars($event) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- Right panel: the form. Data is sent to submit.php using POST. -->
    <section class="card">
        <h2>Volunteer registration</h2>
        <p class="hint">All fields are required.</p>

        <!-- "novalidate" turns off the browser's own pop-ups so our messages are shown instead. -->
        <form id="registrationForm" action="submit.php" method="POST" novalidate>

            <div id="formAlert" class="alert" role="alert" hidden></div>

            <div class="grid">
                <div class="field full">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" maxlength="60" autocomplete="name"
                           placeholder="e.g. Ananya Sharma" value="<?= old('full_name') ?>">
                    <small class="error" id="full_name_error" aria-live="polite"></small>
                </div>

                <div class="field">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" maxlength="100" autocomplete="email"
                           placeholder="name@example.com" value="<?= old('email') ?>">
                    <small class="error" id="email_error" aria-live="polite"></small>
                </div>

                <div class="field">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" inputmode="numeric" autocomplete="tel-national"
                           placeholder="10-digit mobile number" value="<?= old('phone') ?>">
                    <small class="error" id="phone_error" aria-live="polite"></small>
                </div>

                <div class="field">
                    <label for="age">Age</label>
                    <input type="number" id="age" name="age" min="15" max="80"
                           placeholder="15 to 80" value="<?= old('age') ?>">
                    <small class="error" id="age_error" aria-live="polite"></small>
                </div>

                <div class="field">
                    <label for="preferred_date">Preferred Date</label>
                    <input type="date" id="preferred_date" name="preferred_date"
                           min="<?= $today ?>" max="<?= $maxDate ?>" value="<?= old('preferred_date') ?>">
                    <small class="error" id="preferred_date_error" aria-live="polite"></small>
                </div>

                <fieldset class="field full">
                    <legend>Gender</legend>
                    <div class="pills">
                        <?php foreach ($genders as $gender): ?>
                            <label class="pill">
                                <input type="radio" name="gender" value="<?= $gender ?>"
                                    <?= old('gender') === $gender ? 'checked' : '' ?>>
                                <span><?= $gender ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <small class="error" id="gender_error" aria-live="polite"></small>
                </fieldset>

                <div class="field full">
                    <label for="college">College / Institution Name</label>
                    <input type="text" id="college" name="college" maxlength="100"
                           placeholder="Your college or institution" value="<?= old('college') ?>">
                    <small class="error" id="college_error" aria-live="polite"></small>
                </div>

                <div class="field full">
                    <label for="event">Select Community Service Event</label>
                    <select id="event" name="event">
                        <option value="">Choose an event</option>
                        <?php foreach ($events as $event): ?>
                            <?php $safe = htmlspecialchars($event); ?>
                            <option value="<?= $safe ?>" <?= old('event') === $safe ? 'selected' : '' ?>><?= $safe ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="error" id="event_error" aria-live="polite"></small>
                </div>

                <div class="field full">
                    <label for="skills">Skills and Interests</label>
                    <input type="text" id="skills" name="skills" maxlength="200"
                           placeholder="e.g. Teaching, photography, first aid" value="<?= old('skills') ?>">
                    <small class="error" id="skills_error" aria-live="polite"></small>
                </div>

                <div class="field full">
                    <label for="reason">Why do you want to volunteer?</label>
                    <textarea id="reason" name="reason" rows="4" maxlength="500"
                              placeholder="Tell us what motivates you (at least 10 characters)"><?= old('reason') ?></textarea>
                    <div class="under">
                        <small class="error" id="reason_error" aria-live="polite"></small>
                        <small class="counter"><span id="charCount">0</span> / 500</small>
                    </div>
                </div>

                <div class="field full">
                    <label class="check">
                        <input type="checkbox" id="terms" name="terms" value="accepted"
                            <?= old('terms') === 'accepted' ? 'checked' : '' ?>>
                        <span>I accept the Terms and Conditions.</span>
                    </label>
                    <details class="terms-text">
                        <summary>Read the terms</summary>
                        <p>I confirm that my details are correct, I will follow the organisers' safety
                           instructions, and I agree to be contacted about the event I have chosen.</p>
                    </details>
                    <small class="error" id="terms_error" aria-live="polite"></small>
                </div>
            </div>

            <button type="submit" id="submitBtn" class="btn btn-primary btn-wide">Submit Registration</button>
        </form>
    </section>
</main>

<!-- jQuery from the internet; if there is no connection, the local copy is used instead. -->
<script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
<script>window.jQuery || document.write('<script src="jquery.min.js"><\/script>');</script>
<script src="script.js"></script>
</body>
</html>
