
<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/mailer.php';

$errors = [];
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $requestedRole = in_array(
        $_POST['role'] ?? 'student',
        ['student', 'teacher'],
        true
    ) ? $_POST['role'] : 'student';

    // Validate name
    if ($name === '') {
        $errors[] = 'Please enter your name.';
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email.';
    }

    // Validate password
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    // Read users from JSON
    $users = read_json(USERS_FILE);

    // Check duplicate email
    foreach ($users as $u) {

        if (
            strtolower($u['email']) === strtolower($email)
        ) {
            $errors[] = 'This email is already registered.';
            break;
        }
    }

    if (empty($errors)) {

        // Generate verification token
        $verificationToken = bin2hex(random_bytes(32));

        // Generate unique user ID
        $newId = 1;

        foreach ($users as $existingUser) {
            $newId = max(
                $newId,
                ((int)($existingUser['id'] ?? 0)) + 1
            );
        }

        // Create user
        $user = [
            'id' => $newId,
            'name' => $name,
            'email' => $email,
            'password' => password_hash(
                $password,
                PASSWORD_DEFAULT
            ),

            'verified' => false,

            'verification_token' => hash(
                'sha256',
                $verificationToken
            ),

            'verification_expires' => date(
                'Y-m-d H:i:s',
                strtotime('+24 hours')
            ),

            'role' => $requestedRole,
            'approved' => $requestedRole === 'student',
            'active' => true,
            'teacher_id' => null,
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Add user to JSON data
        $users[] = $user;

        if (write_json(USERS_FILE, $users)) {

            // Verification link
            $verificationLink =
                'http://localhost/FocusMate_Project/verify_email.php?token=' .
                urlencode($verificationToken);

            // Email content
            $safeName = htmlspecialchars(
                $name,
                ENT_QUOTES,
                'UTF-8'
            );

            $safeLink = htmlspecialchars(
                $verificationLink,
                ENT_QUOTES,
                'UTF-8'
            );

            $emailBody = "
                <div style='
                    font-family: Arial, sans-serif;
                    max-width: 550px;
                    margin: auto;
                    padding: 25px;
                    background: #fffaf7;
                    border-radius: 12px;
                '>

                    <h2 style='color: #e87979;'>
                        Welcome to FocusMate!
                    </h2>

                    <p>Hello {$safeName},</p>

                    <p>
                        Thank you for registering with FocusMate.
                    </p>

                    <p>
                        Please verify your email address
                        by clicking the button below.
                    </p>

                    <a href='{$safeLink}'
                       style='
                            display: inline-block;
                            background: #e87979;
                            color: white;
                            padding: 12px 24px;
                            text-decoration: none;
                            border-radius: 8px;
                       '>
                        Verify Email
                    </a>

                    <p style='margin-top: 20px;'>
                        This verification link expires in 24 hours.
                    </p>

                    <p>
                        Thank you,<br>
                        FocusMate Team
                    </p>

                </div>
            ";

            // Send verification email
            $emailSent = sendFocusMateEmail(
                $email,
                $name,
                'Verify Your FocusMate Account',
                $emailBody
            );

            if ($emailSent) {

                $notice = 'Registration successful! Please check your email and verify your account before logging in.';

                $_POST = [];

            } else {

                // Remove the unverified account if email fails
                array_pop($users);
                write_json(USERS_FILE, $users);

                $errors[] = 'Verification email could not be sent. Please check your email address and try again.';

            }

        } else {

            $errors[] = 'Registration failed. Please try again.';

        }
    }
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sign Up | FocusMate</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link href="css/style.css" rel="stylesheet">

</head>

<body class="auth-body">

    <div class="container py-4">

        <a class="brand" href="index.php">
            <span class="brand-icon">F</span> FocusMate
        </a>

        <div class="auth-card mx-auto mt-4">

            <div class="text-center mb-3">

                <div class="auth-icon">
                    <i class="bi bi-flower3"></i>
                </div>

                <h2>Create your account</h2>

                <p class="text-muted">
                    Let's make your study days more focused.
                </p>

            </div>

            <?php if (!empty($notice)): ?>

                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    <?= e($notice) ?>
                </div>

            <?php endif; ?>

            <?php foreach ($errors as $err): ?>

                <div class="alert alert-danger">
                    <?= e($err) ?>
                </div>

            <?php endforeach; ?>

            <form method="post" novalidate>

                <div class="mb-3">

                    <label class="form-label">
                        Full name
                    </label>

                    <input
                        class="form-control"
                        name="name"
                        required
                        placeholder="Your name"
                        value="<?= e($_POST['name'] ?? '') ?>"
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Email address
                    </label>

                    <input
                        class="form-control"
                        type="email"
                        name="email"
                        required
                        placeholder="you@example.com"
                        value="<?= e($_POST['email'] ?? '') ?>"
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Account type
                    </label>

                    <select class="form-select" name="role">

                        <option value="student"
                            <?= ($_POST['role'] ?? 'student') === 'student' ? 'selected' : '' ?>>
                            Student
                        </option>

                        <option value="teacher"
                            <?= ($_POST['role'] ?? '') === 'teacher' ? 'selected' : '' ?>>
                            Teacher (requires Admin approval)
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Password
                    </label>

                    <input
                        class="form-control"
                        type="password"
                        name="password"
                        required
                        minlength="6"
                        placeholder="At least 6 characters"
                    >

                </div>

                <button
                    class="btn btn-theme w-100"
                    type="submit"
                >

                    Create Account
                    <i class="bi bi-arrow-right"></i>

                </button>

            </form>

            <p class="text-center mt-3 mb-0">

                Already have an account?
                <a href="login.php">Login</a>

            </p>

        </div>

    </div>

</body>

</html>
