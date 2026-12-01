
<?php
require_once '../config.php';
require_role('admin');

$users = read_json(USERS_FILE);
$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $id = $_POST['teacher_id'] ?? '';
    $action = $_POST['action'] ?? '';

    foreach ($users as $index => $teacher) {
        if (
            ($teacher['id'] ?? '') == $id &&
            ($teacher['role'] ?? '') === 'teacher'
        ) {
            if ($action === 'approve') {
                if (empty($teacher['verified'])) {
                    $message = 'Teacher email is not verified.';
                    $messageType = 'danger';
                    break;
                }

                if (empty($users[$index]['teacher_id'])) {
                    $max = 1000;

                    foreach ($users as $u) {
                        $oldId = $u['teacher_id'] ?? '';

                        if (preg_match('/^TCH-(\d+)$/', $oldId, $m)) {
                            $max = max($max, (int)$m[1]);
                        }
                    }

                    $users[$index]['teacher_id'] = 'TCH-' . ($max + 1);
                }

                $users[$index]['approved'] = true;
                $users[$index]['active'] = true;

                $message = 'Teacher approved! Teacher ID: ' .
                    $users[$index]['teacher_id'];

            } elseif ($action === 'reject') {
                $users[$index]['approved'] = false;
                $users[$index]['active'] = false;
                $message = 'Teacher rejected successfully.';
            }

            break;
        }
    }

    write_json(USERS_FILE, $users);
}

$pendingTeachers = [];

foreach ($users as $teacher) {
    if (
        ($teacher['role'] ?? '') === 'teacher' &&
        ($teacher['approved'] ?? false) !== true &&
        ($teacher['active'] ?? true) !== false
    ) {
        $pendingTeachers[] = $teacher;
    }
}

page_start('Teacher Approval');
?>

<div class="container py-4">
    <h3>Teacher Approval</h3>
    <p class="text-muted">Review and approve registered teachers.</p>

    <?php if ($message): ?>
        <div class="alert alert-<?= e($messageType) ?>">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <div class="custom-card mt-3">
        <h5>Pending Teachers (<?= count($pendingTeachers) ?>)</h5>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Verification</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$pendingTeachers): ?>
                    <tr>
                        <td colspan="4" class="text-center">
                            No pending teachers.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pendingTeachers as $teacher): ?>
                        <tr>
                            <td><?= e($teacher['name'] ?? '') ?></td>
                            <td><?= e($teacher['email'] ?? '') ?></td>
                            <td>
                                <?= !empty($teacher['verified']) ? 'Verified' : 'Not Verified' ?>
                            </td>
                            <td>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="csrf_token"
                                           value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="teacher_id"
                                           value="<?= e($teacher['id']) ?>">

                                    <button type="submit" name="action"
                                            value="approve"
                                            class="btn btn-success btn-sm"
                                            <?= empty($teacher['verified']) ? 'disabled' : '' ?>>
                                        Approve
                                    </button>

                                    <button type="submit" name="action"
                                            value="reject"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Reject this teacher?')">
                                        Reject
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php page_end(); ?>
