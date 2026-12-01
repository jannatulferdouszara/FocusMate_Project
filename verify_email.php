
<?php

require_once __DIR__ . '/config.php';

$message = '';
$status = 'danger';

$token = $_GET['token'] ?? '';

if ($token === '' || !preg_match('/^[a-f0-9]{64}$/', $token)) {

    $message = 'Invalid verification link.';

} else {

    $users = read_json(USERS_FILE);
    $tokenHash = hash('sha256', $token);
    $found = false;

    foreach ($users as &$user) {

        if (
            !empty($user['verification_token']) &&
            hash_equals($user['verification_token'], $tokenHash)
        ) {

            $found = true;

            if (!empty($user['verified'])) {

                $message = 'Your email is already verified.';
                $status = 'success';

            } elseif (
                empty($user['verification_expires']) ||
                strtotime($user['verification_expires']) < time()
            ) {

                $message = 'This verification link has expired. Please register again.';

            } else {

                $user['verified'] = true;
                unset($user['verification_token']);
                unset($user['verification_expires']);

                if (write_json(USERS_FILE, $users)) {

                    $message = 'Your email has been verified successfully! You can now log in.';
                    $status = 'success';

                } else {

                    $message = 'Verification failed. Please try again.';

                }
            }

            break;
        }
    }

    unset($user);

    if (!$found) {
        $message = 'Invalid or already used verification link.';
    }
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Email Verification | FocusMate</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link href="css/style.css" rel="stylesheet">

</head>

<body class="auth-body">

    <div class="container py-5">

        <div class="auth-card mx-auto text-center">

            <h2>FocusMate</h2>

            <?php if ($status === 'success'): ?>

                <div class="text-success fs-1">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

            <?php else: ?>

                <div class="text-danger fs-1">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </div>

            <?php endif; ?>

            <h3>Email Verification</h3>

            <div class="alert alert-<?= e($status) ?> mt-3">
                <?= e($message) ?>
            </div>

            <a href="login.php" class="btn btn-theme w-100">
                Go to Login
            </a>

        </div>

    </div>

</body>

</html>
