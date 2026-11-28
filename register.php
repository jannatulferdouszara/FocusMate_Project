
<?php

require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '')
        $errors[] = 'Please enter your name.';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = 'Please enter a valid email.';

    if (strlen($password) < 6)
        $errors[] = 'Password must be at least 6 characters.';

    $users = read_json(USERS_FILE);

    foreach ($users as $u) {

        if (strtolower($u['email']) === strtolower($email))
            $errors[] = 'This email is already registered.';

    }

    if (!$errors) {

        $user = [
            'id' => count($users) + 1,
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'verified' => true,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $users[] = $user;

        if (write_json(USERS_FILE, $users)) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];

            $_SESSION['registration_notice'] = 'Registration successful! Welcome to FocusMate.';

            header('Location: dashboard.php');
            exit;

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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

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

                <div class="alert alert-info verify-notice">
                    <i class="bi bi-info-circle me-2"></i>
                    <?=e($notice)?>
                </div>

            <?php endif; ?>

            <?php foreach ($errors as $err): ?>

                <div class="alert alert-danger">
                    <?=e($err)?>
                </div>

            <?php endforeach; ?>

            <form method="post" novalidate>

                <div class="mb-3">

                    <label class="form-label">Full name</label>

                    <input
                        class="form-control"
                        name="name"
                        required
                        placeholder="Your name"
                        value="<?=e($_POST['name'] ?? '')?>"
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">Email address</label>

                    <input
                        class="form-control"
                        type="email"
                        name="email"
                        required
                        placeholder="you@example.com"
                        value="<?=e($_POST['email'] ?? '')?>"
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">Password</label>

                    <input
                        class="form-control"
                        type="password"
                        name="password"
                        required
                        minlength="6"
                        placeholder="At least 6 characters"
                    >

                </div>

                <button class="btn btn-theme w-100" type="submit">
                    Create Account
                    <i class="bi bi-arrow-right"></i>
                </button>

            </form>

            <p class="text-center mt-3 mb-0">
                Already have an account? <a href="login.php">Login</a>
            </p>

        </div>

    </div>

</body>

</html>