
<?php
require_once 'config.php';
require_login();

$user = current_user();

if (($user['role'] ?? '') !== 'student') {
    exit('Only students can connect with teachers.');
}

$message = '';
$messageType = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $code = strtoupper(trim($_POST['teacher_id'] ?? ''));

    if ($code === '') {
        $message = 'Please enter a Teacher ID.';
    } else {
        $users = read_json(USERS_FILE);
        $teacher = null;
        $studentIndex = null;

        foreach ($users as $index => $u) {
            if (
                ($u['id'] ?? '') == $user['id'] &&
                ($u['role'] ?? '') === 'student'
            ) {
                $studentIndex = $index;
            }

            if (
                ($u['role'] ?? '') === 'teacher' &&
                strtoupper($u['teacher_id'] ?? '') === $code &&
                ($u['approved'] ?? false) === true &&
                ($u['active'] ?? true) === true
            ) {
                $teacher = $u;
            }
        }

        if ($studentIndex === null) {
            $message = 'Student account not found.';
        } elseif (!$teacher) {
            $message = 'Invalid Teacher ID or teacher is not approved.';
        } elseif (
            ($users[$studentIndex]['teacher_id'] ?? null) == $teacher['id']
        ) {
            $message = 'You are already connected with this teacher.';
        } else {
            $users[$studentIndex]['teacher_id'] = $teacher['id'];

            if (write_json(USERS_FILE, $users)) {
                $message = 'Successfully connected with ' .
                    ($teacher['name'] ?? 'your teacher') . '!';
                $messageType = 'success';
            } else {
                $message = 'Could not save the connection. Try again.';
            }
        }
    }
}

$users = read_json(USERS_FILE);
$user = current_user();
$assignedTeacher = null;

foreach ($users as $u) {
    if (
        ($u['role'] ?? '') === 'teacher' &&
        ($u['id'] ?? null) == ($user['teacher_id'] ?? null)
    ) {
        $assignedTeacher = $u;
        break;
    }
}

page_start('Connect with Teacher');
?>

<div class="container py-4">
    <div class="custom-card">
        <h3>Connect with Teacher</h3>
        <p class="text-muted">
            Enter the Teacher ID shared by your teacher.
        </p>

        <?php if ($message): ?>
            <div class="alert alert-<?= e($messageType) ?>">
                <?= e($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($assignedTeacher): ?>
            <div class="alert alert-success">
                <strong>Connected Teacher</strong><br>
                Name: <?= e($assignedTeacher['name'] ?? '') ?><br>
                Teacher ID: <?= e($assignedTeacher['teacher_id'] ?? '') ?>
            </div>
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="csrf_token"
                       value="<?= e(csrf_token()) ?>">

                <label class="form-label">Teacher ID</label>
                <input type="text" name="teacher_id"
                       class="form-control mb-3"
                       placeholder="Example: TCH-1001"
                       required>

                <button type="submit" class="btn btn-success">
                    Connect with Teacher
                </button>
            </form>
        <?php endif; ?>

        <?php if ($assignedTeacher): ?>
            <p class="text-muted small mt-3 mb-0">
                You are already connected to a teacher.
            </p>
        <?php endif; ?>
    </div>
</div>

<?php page_end(); ?>
