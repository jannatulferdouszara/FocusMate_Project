
<?php
require_once '../config.php';

require_role('admin');

$users = read_json(USERS_FILE);

page_start('Registered Users');
?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h2>Registered Users</h2>
            <p class="text-muted">
                Total Users: <?= count($users) ?>
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-secondary">
                Back
            </a>

            <button onclick="window.print()" class="btn btn-theme">
                <i class="bi bi-printer"></i> Print User List
            </button>
        </div>

    </div>

    <div class="custom-card">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Account Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (empty($users)): ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            No users found.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($users as $index => $user): ?>

                        <?php
                        $role = $user['role'] ?? 'student';
                        $active = $user['active'] ?? true;
                        $verified = $user['verified'] ?? true;

                        if (!$active) {
                            $status = 'Inactive';
                        } elseif (!$verified) {
                            $status = 'Not Verified';
                        } else {
                            $status = 'Active';
                        }
                        ?>

                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= e($user['name'] ?? 'N/A') ?></td>
                            <td><?= e($user['email'] ?? 'N/A') ?></td>
                            <td><?= e(ucfirst($role)) ?></td>
                            <td><?= e($status) ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<style>
@media print {
    body {
        background: white !important;
    }

    .btn,
    a,
    nav,
    .brand {
        display: none !important;
    }

    .container {
        width: 100% !important;
        max-width: 100% !important;
    }

    .custom-card {
        box-shadow: none !important;
        border: none !important;
    }

    table {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    th, td {
        border: 1px solid black !important;
        padding: 8px !important;
    }
}
</style>

<?php page_end(); ?>
