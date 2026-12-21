<?php
declare(strict_types=1);

/**
 * Safely escape user input for HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$isSubmitted = false;
$applicationId = '';
$submittedAt = '';

$formData = [
    'full_name'     => '',
    'dob'           => '',
    'gender'        => '',
    'email'         => '',
    'mobile'        => '',
    'address'       => '',
    'course'        => '',
    'qualification' => '',
];

$courses = [
    'Computer Science and Engineering',
    'Information Science and Engineering',
    'Electronics and Communication Engineering',
    'Mechanical Engineering',
    'Civil Engineering',
    'Master of Computer Applications (MCA)',
];

$qualifications = [
    'Class X / SSLC',
    'Class XII / PUC',
    'Diploma',
    "Bachelor's Degree (B.E. / B.Tech / B.Sc)",
    "Master's Degree (M.Tech / M.Sc / MCA)",
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['full_name']     = trim((string) ($_POST['full_name'] ?? ''));
    $formData['dob']           = trim((string) ($_POST['dob'] ?? ''));
    $formData['gender']        = trim((string) ($_POST['gender'] ?? ''));
    $formData['email']         = trim((string) ($_POST['email'] ?? ''));
    $formData['mobile']        = trim((string) ($_POST['mobile'] ?? ''));
    $formData['address']       = trim((string) ($_POST['address'] ?? ''));
    $formData['course']        = trim((string) ($_POST['course'] ?? ''));
    $formData['qualification'] = trim((string) ($_POST['qualification'] ?? ''));

    $password        = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    // Server-side validation
    if ($formData['full_name'] === '' || mb_strlen($formData['full_name']) < 2) {
        $errors['full_name'] = 'Please enter your full name (at least 2 characters).';
    }

    if ($formData['dob'] === '') {
        $errors['dob'] = 'Please select your date of birth.';
    } else {
        $dobTs = strtotime($formData['dob']);
        if ($dobTs === false || $dobTs >= strtotime('today')) {
            $errors['dob'] = 'Please enter a valid date of birth in the past.';
        }
    }

    if (!in_array($formData['gender'], ['Male', 'Female', 'Other'], true)) {
        $errors['gender'] = 'Please select your gender.';
    }

    if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!preg_match('/^[0-9]{10}$/', $formData['mobile'])) {
        $errors['mobile'] = 'Please enter a valid 10-digit mobile number.';
    }

    if ($formData['address'] === '' || mb_strlen($formData['address']) < 5) {
        $errors['address'] = 'Please enter your residential address (at least 5 characters).';
    }

    if (!in_array($formData['course'], $courses, true)) {
        $errors['course'] = 'Please select a course / department.';
    }

    if (!in_array($formData['qualification'], $qualifications, true)) {
        $errors['qualification'] = 'Please select your educational qualification.';
    }

    if (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters long.';
    }

    if ($confirmPassword === '' || $password !== $confirmPassword) {
        $errors['confirm_password'] = 'Password and Confirm Password do not match.';
    }

    if (empty($errors)) {
        $isSubmitted = true;
        $applicationId = 'REG-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $submittedAt = date('d M Y, h:i A');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Online Application and Registration System built with HTML5, CSS3, JavaScript, jQuery, and PHP.">
  <title>Online Application and Registration System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="page-wrapper">
    <header class="site-header">
      <div class="container header-inner">
        <div class="brand">
          <span class="brand-badge">OA</span>
          <div>
            <h1>Online Application and Registration System</h1>
            <p>Web Development Laboratory Assignment</p>
          </div>
        </div>
        <span class="header-tag">Student Portal</span>
      </div>
    </header>

    <main class="container main-content">
      <?php if ($isSubmitted): ?>
        <!-- Confirmation Page -->
        <section class="card confirmation-card" aria-labelledby="confirmTitle">
          <div class="alert alert-success" role="status">
            <span class="alert-icon">&#10003;</span>
            <div>
              <strong>Registration Submitted Successfully!</strong>
              <p>Your application details have been received and verified. Passwords are not displayed for your security.</p>
            </div>
          </div>

          <div class="confirm-header">
            <div>
              <h2 id="confirmTitle">Application Summary</h2>
              <p class="subtitle">Please keep a copy of your reference ID for future correspondence.</p>
            </div>
            <div class="ref-card">
              <span class="ref-label">Application ID</span>
              <strong class="ref-id"><?php echo e($applicationId); ?></strong>
              <span class="ref-time"><?php echo e($submittedAt); ?></span>
            </div>
          </div>

          <div class="table-wrap">
            <table class="summary-table">
              <tbody>
                <tr>
                  <th scope="row">Full Name</th>
                  <td><?php echo e($formData['full_name']); ?></td>
                </tr>
                <tr>
                  <th scope="row">Date of Birth</th>
                  <td><?php echo e(date('d M Y', strtotime($formData['dob']))); ?></td>
                </tr>
                <tr>
                  <th scope="row">Gender</th>
                  <td><?php echo e($formData['gender']); ?></td>
                </tr>
                <tr>
                  <th scope="row">Email Address</th>
                  <td><?php echo e($formData['email']); ?></td>
                </tr>
                <tr>
                  <th scope="row">Mobile Number</th>
                  <td><?php echo e($formData['mobile']); ?></td>
                </tr>
                <tr>
                  <th scope="row">Residential Address</th>
                  <td><?php echo nl2br(e($formData['address'])); ?></td>
                </tr>
                <tr>
                  <th scope="row">Course / Department</th>
                  <td><?php echo e($formData['course']); ?></td>
                </tr>
                <tr>
                  <th scope="row">Educational Qualification</th>
                  <td><?php echo e($formData['qualification']); ?></td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="action-bar no-print">
            <button type="button" id="printBtn" class="btn btn-secondary">Print Confirmation</button>
            <a href="index.php" class="btn btn-primary">Return to Registration Form</a>
          </div>
        </section>
      <?php else: ?>
        <!-- Registration Form -->
        <section class="card form-card" aria-labelledby="formTitle">
          <div class="card-header">
            <h2 id="formTitle">Applicant Registration Form</h2>
            <p>All fields marked with <span class="req">*</span> are mandatory.</p>
          </div>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-error" role="alert">
              <span class="alert-icon">!</span>
              <div>
                <strong>Server Validation Failed</strong>
                <p>Please fix the highlighted errors below and submit the form again.</p>
              </div>
            </div>
          <?php endif; ?>

          <div id="clientAlert" class="alert alert-error hidden" role="alert">
            <span class="alert-icon">!</span>
            <div>
              <strong>Validation Error</strong>
              <p id="clientAlertMsg">Please correct the highlighted fields before submitting.</p>
            </div>
          </div>

          <form id="registrationForm" action="index.php" method="POST" novalidate>
            <div class="form-grid">
              <!-- Full Name -->
              <div class="form-group">
                <label for="full_name">Full Name <span class="req">*</span></label>
                <input
                  type="text"
                  id="full_name"
                  name="full_name"
                  placeholder="Enter your full name"
                  value="<?php echo e($formData['full_name']); ?>"
                  class="<?php echo isset($errors['full_name']) ? 'is-invalid' : ''; ?>"
                  required
                >
                <span class="error-msg" id="err_full_name"><?php echo e($errors['full_name'] ?? ''); ?></span>
              </div>

              <!-- Date of Birth -->
              <div class="form-group">
                <label for="dob">Date of Birth <span class="req">*</span></label>
                <input
                  type="date"
                  id="dob"
                  name="dob"
                  value="<?php echo e($formData['dob']); ?>"
                  class="<?php echo isset($errors['dob']) ? 'is-invalid' : ''; ?>"
                  required
                >
                <span class="error-msg" id="err_dob"><?php echo e($errors['dob'] ?? ''); ?></span>
              </div>

              <!-- Gender -->
              <div class="form-group">
                <label>Gender <span class="req">*</span></label>
                <div class="radio-group" role="radiogroup" aria-label="Gender">
                  <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                    <label class="radio-label">
                      <input
                        type="radio"
                        name="gender"
                        value="<?php echo e($g); ?>"
                        <?php echo $formData['gender'] === $g ? 'checked' : ''; ?>
                      >
                      <span><?php echo e($g); ?></span>
                    </label>
                  <?php endforeach; ?>
                </div>
                <span class="error-msg" id="err_gender"><?php echo e($errors['gender'] ?? ''); ?></span>
              </div>

              <!-- Email Address -->
              <div class="form-group">
                <label for="email">Email Address <span class="req">*</span></label>
                <input
                  type="email"
                  id="email"
                  name="email"
                  placeholder="e.g., applicant@example.com"
                  value="<?php echo e($formData['email']); ?>"
                  class="<?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                  required
                >
                <span class="error-msg" id="err_email"><?php echo e($errors['email'] ?? ''); ?></span>
              </div>

              <!-- Mobile Number -->
              <div class="form-group">
                <label for="mobile">Mobile Number <span class="req">*</span></label>
                <input
                  type="tel"
                  id="mobile"
                  name="mobile"
                  maxlength="10"
                  placeholder="10-digit mobile number"
                  value="<?php echo e($formData['mobile']); ?>"
                  class="<?php echo isset($errors['mobile']) ? 'is-invalid' : ''; ?>"
                  required
                >
                <span class="error-msg" id="err_mobile"><?php echo e($errors['mobile'] ?? ''); ?></span>
              </div>

              <!-- Course / Department -->
              <div class="form-group">
                <label for="course">Course / Department <span class="req">*</span></label>
                <select
                  id="course"
                  name="course"
                  class="<?php echo isset($errors['course']) ? 'is-invalid' : ''; ?>"
                  required
                >
                  <option value="">-- Select Course / Department --</option>
                  <?php foreach ($courses as $c): ?>
                    <option value="<?php echo e($c); ?>" <?php echo $formData['course'] === $c ? 'selected' : ''; ?>>
                      <?php echo e($c); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <span class="error-msg" id="err_course"><?php echo e($errors['course'] ?? ''); ?></span>
              </div>

              <!-- Educational Qualification -->
              <div class="form-group full-width">
                <label for="qualification">Educational Qualification <span class="req">*</span></label>
                <select
                  id="qualification"
                  name="qualification"
                  class="<?php echo isset($errors['qualification']) ? 'is-invalid' : ''; ?>"
                  required
                >
                  <option value="">-- Select Educational Qualification --</option>
                  <?php foreach ($qualifications as $q): ?>
                    <option value="<?php echo e($q); ?>" <?php echo $formData['qualification'] === $q ? 'selected' : ''; ?>>
                      <?php echo e($q); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <span class="error-msg" id="err_qualification"><?php echo e($errors['qualification'] ?? ''); ?></span>
              </div>

              <!-- Residential Address -->
              <div class="form-group full-width">
                <label for="address">Residential Address <span class="req">*</span></label>
                <textarea
                  id="address"
                  name="address"
                  rows="3"
                  placeholder="Enter your complete residential address"
                  class="<?php echo isset($errors['address']) ? 'is-invalid' : ''; ?>"
                  required
                ><?php echo e($formData['address']); ?></textarea>
                <span class="error-msg" id="err_address"><?php echo e($errors['address'] ?? ''); ?></span>
              </div>

              <!-- Password -->
              <div class="form-group">
                <label for="password">Password <span class="req">*</span></label>
                <div class="pw-wrap">
                  <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimum 6 characters"
                    class="<?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>"
                    required
                  >
                  <button type="button" class="toggle-pw" data-target="#password">Show</button>
                </div>
                <span class="error-msg" id="err_password"><?php echo e($errors['password'] ?? ''); ?></span>
              </div>

              <!-- Confirm Password -->
              <div class="form-group">
                <label for="confirm_password">Confirm Password <span class="req">*</span></label>
                <div class="pw-wrap">
                  <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Re-enter your password"
                    class="<?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>"
                    required
                  >
                  <button type="button" class="toggle-pw" data-target="#confirm_password">Show</button>
                </div>
                <span class="error-msg" id="err_confirm_password"><?php echo e($errors['confirm_password'] ?? ''); ?></span>
              </div>
            </div>

            <div class="action-bar">
              <button type="reset" id="resetBtn" class="btn btn-secondary">Reset</button>
              <button type="submit" id="submitBtn" class="btn btn-primary">Submit</button>
            </div>
          </form>
        </section>
      <?php endif; ?>
    </main>

    <footer class="site-footer no-print">
      <div class="container">
        <p>&copy; <?php echo date('Y'); ?> Online Application and Registration System &bull; HTML5, CSS3, JavaScript, jQuery &amp; PHP</p>
      </div>
    </footer>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
