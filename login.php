
<?php

require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $users = read_json(USERS_FILE);
    $found = null;

    foreach ($users as $u) {

        if (strtolower($u['email']) === strtolower($email)) {
            $found = $u;
            break;
        }

    }

    if (!$found || !password_verify($password, $found['password'])) {

        $errors[] = 'Email or password is incorrect.';

    } elseif (($found['active'] ?? true) === false) {
        $errors[] = 'Your account is inactive. Contact the administrator.';
    } elseif (($found['role'] ?? 'student') === 'teacher' && !($found['approved'] ?? false)) {
        $errors[] = 'Your teacher account is waiting for Admin approval.';
    } elseif (isset($found['verified']) && !$found['verified']) {

        $errors[] = 'Please verify your email before logging in.';

    } else {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $found['id'];

        header('Location: ' . (($found['role'] ?? 'student') === 'admin' ? 'admin/users.php' : (($found['role'] ?? 'student') === 'teacher' ? 'teacher/dashboard.php' : 'dashboard.php')));
        exit;

    }
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | FocusMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
                    <i class="bi bi-person-check"></i>
                </div>

                <h2>Welcome back</h2>

                <p class="text-muted">
                    Continue your focused study journey.
                </p>

            </div>

            <?php foreach ($errors as $err): ?>

                <div class="alert alert-danger">
                    <?=e($err)?>
                </div>

            <?php endforeach; ?>

            <form method="post">

                <div class="mb-3">

                    <label class="form-label">Email address</label>

                    <input
                        class="form-control"
                        type="email"
                        name="email"
                        required
                        placeholder="you@example.com"
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">Password</label>

                    <input
                        class="form-control"
                        type="password"
                        name="password"
                        required
                        placeholder="Your password"
                    >

                </div>

                <button class="btn btn-theme w-100">
                    Login
                </button>

            </form>

            <p class="text-center mt-3 mb-0">
                New here? <a href="register.php">Create account</a>
            </p>

        </div>

    </div>

</body>

</html>