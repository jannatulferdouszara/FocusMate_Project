
<?php
require_once '../config.php';

require_role('admin');

$users = read_json(USERS_FILE);

$totalUsers = count($users);
$totalStudents = 0;
$totalTeachers = 0;
$pendingTeachers = 0;
$approvedTeachers = 0;

foreach ($users as $user) {

    $role = $user['role'] ?? 'student';

    if ($role === 'student') {
        $totalStudents++;

    } elseif ($role === 'teacher') {

        $totalTeachers++;

        if (($user['approved'] ?? false) === true) {
            $approvedTeachers++;
        } else {
            $pendingTeachers++;
        }
    }
}

page_start('Admin Dashboard');
?>

<div class="container py-4">

    <h2>Admin Dashboard</h2>

    <p class="text-muted">
        Welcome to FocusMate Admin Panel.
    </p>

    <!-- Dashboard Statistics -->
    <div class="row g-3 mt-3">

        <div class="col-md-3">
            <div class="custom-card">
                <h6>Total Users</h6>
                <h2><?= e($totalUsers) ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="custom-card">
                <h6>Total Students</h6>
                <h2><?= e($totalStudents) ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="custom-card">
                <h6>Total Teachers</h6>
                <h2><?= e($totalTeachers) ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="custom-card">
                <h6>Pending Approvals</h6>
                <h2 class="text-warning">
                    <?= e($pendingTeachers) ?>
                </h2>
            </div>
        </div>

    </div>

    <!-- Teacher Approval -->
    <div class="custom-card mt-4">

        <h4>Teacher Management</h4>

        <p>
            Review registered teachers and approve or reject their accounts.
        </p>

        <p>
            <strong>Pending Teachers:</strong>
            <?= e($pendingTeachers) ?>
        </p>

        <p>
            <strong>Approved Teachers:</strong>
            <?= e($approvedTeachers) ?>
        </p>

        <a href="teacher_approvals.php" class="btn btn-success">
            <i class="bi bi-person-check"></i>
            Manage Teacher Approvals
        </a>

    </div>

    <!-- User Management -->
    <div class="custom-card mt-4">

        <h4>User Management</h4>

        <p>
            View all registered users and print the user list.
        </p>

        <a href="users.php" class="btn btn-theme">
            <i class="bi bi-people"></i>
            View & Print Users
        </a>

    </div>

</div>

<?php page_end(); ?>
