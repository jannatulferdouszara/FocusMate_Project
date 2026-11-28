
<?php

require 'config.php';
require_login();

$userId = $_SESSION['user_id'];
$users = read_json(USERS_FILE);

$currentUser = null;
$userIndex = null;

foreach ($users as $index => $user) {
    if ($user['id'] == $userId) {
        $currentUser = $user;
        $userIndex = $index;
        break;
    }
}

if (!$currentUser) {
    die('User not found.');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        die('Invalid request.');
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'profile') {

        $name = trim($_POST['name'] ?? '');

        if ($name === '') {
            $message = 'Name cannot be empty.';
            $messageType = 'danger';
        } else {

            $users[$userIndex]['name'] = $name;

            write_json(USERS_FILE, $users);

            $currentUser['name'] = $name;

            $_SESSION['user_name'] = $name;

            $message = 'Profile updated successfully.';
        }
    }

    elseif ($action === 'password') {

        $oldPassword = $_POST['old_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!password_verify($oldPassword, $currentUser['password'])) {
            $message = 'Current password is incorrect.';
            $messageType = 'danger';
        }

        elseif (strlen($newPassword) < 8) {
            $message = 'New password must be at least 8 characters.';
            $messageType = 'danger';
        }

        elseif ($newPassword !== $confirmPassword) {
            $message = 'New passwords do not match.';
            $messageType = 'danger';
        }

        else {

            $users[$userIndex]['password'] = password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            );

            write_json(USERS_FILE, $users);

            $message = 'Password changed successfully.';
        }
    }
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Settings | FocusMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="css/style.css" rel="stylesheet">

</head>

<body class="app-body">

<div class="app-shell">

    <aside class="sidebar">

        <a href="dashboard.php" class="side-logo">F</a>

        <a href="dashboard.php">
            <i class="bi bi-grid"></i>
        </a>

        <a href="tasks.php">
            <i class="bi bi-list-check"></i>
        </a>

        <a href="add_task.php">
            <i class="bi bi-plus-square"></i>
        </a>

        <a class="side-active" href="settings.php">
            <i class="bi bi-gear"></i>
        </a>

        <a class="mt-auto" href="logout.php">
            <i class="bi bi-box-arrow-right"></i>
        </a>

    </aside>

    <main class="app-main">

        <header class="topbar">

            <strong>Settings</strong>

            <a href="dashboard.php" class="btn btn-soft btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Dashboard
            </a>

        </header>

        <?php if ($message): ?>

            <div class="alert alert-<?=e($messageType)?> mt-3">
                <?=e($message)?>
            </div>

        <?php endif; ?>


        <div class="custom-card mb-4">

            <h5 class="mb-3">
                <i class="bi bi-person-circle me-2"></i>
                Profile Settings
            </h5>

            <form method="POST">

                <input type="hidden" name="csrf_token"
                    value="<?=e($_SESSION['csrf_token'])?>">

                <input type="hidden" name="action" value="profile">

                <div class="mb-3">

                    <label class="form-label">Full Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="<?=e($currentUser['name'])?>"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">Email Address</label>

                    <input
                        type="email"
                        class="form-control"
                        value="<?=e($currentUser['email'])?>"
                        disabled
                    >

                </div>

                <button type="submit" class="btn btn-theme">
                    Save Profile
                </button>

            </form>
            <br>


        <!-- Change Password -->

        <div class="custom-card mb-4">

            <h5 class="mb-3">
                <i class="bi bi-shield-lock me-2"></i>
                Change Password
            </h5>

            <form method="POST">

                <input type="hidden" name="csrf_token"
                    value="<?=e($_SESSION['csrf_token'])?>">

                <input type="hidden" name="action" value="password">

                <div class="mb-3">

                    <label class="form-label">Current Password</label>

                    <input
                        type="password"
                        name="old_password"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">New Password</label>

                    <input
                        type="password"
                        name="new_password"
                        class="form-control"
                        minlength="8"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">Confirm New Password</label>

                    <input
                        type="password"
                        name="confirm_password"
                        class="form-control"
                        minlength="8"
                        required
                    >

                </div>

                <button type="submit" class="btn btn-theme">
                    Update Password
                </button>

            </form>

        </div>

        <a href="dashboard.php" class="btn btn-soft mt-2">
            ← Back to Dashboard
        </a>

    </main>

</div>

<script>

const themeSelect = document.getElementById('themeSelect');

themeSelect.addEventListener('change', function () {

    document.body.classList.toggle(
        'dark-mode',
        this.value === 'dark'
    );

});

</script>
<script src="js/theme.js"></script>
</body>
</html>
