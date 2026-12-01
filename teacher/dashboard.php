
<?php
require_once '../config.php';

require_role('teacher');

$me = current_user();

$teacherID = $me['teacher_id'] ?? 'Not generated yet';

$users = read_json(USERS_FILE);

/* Get students assigned to this teacher */
$students = array_values(array_filter($users, function($u) use ($me) {
    return ($u['role'] ?? '') === 'student'
        && ($u['teacher_id'] ?? null) == $me['id'];
}));

/* Get assignments created by this teacher */
$assignments = read_json(DATA_DIR . '/assignments.json');

$mine = array_values(array_filter($assignments, function($a) use ($me) {
    return ($a['teacher_id'] ?? null) == $me['id'];
}));

page_header('Teacher Dashboard');
?>

<style>
.teacher-welcome {
    background: linear-gradient(120deg, #ffe1d5, #fce3ed, #fff0df);
    border-radius: 22px;
    padding: 30px;
    margin-bottom: 25px;
    border: 1px solid #f7d9d5;
}

.teacher-welcome h2 {
    font-weight: 700;
    color: #573b46;
}

.teacher-welcome p {
    color: #806a73;
    margin-bottom: 0;
}

.teacher-stat {
    background: #fff;
    border: 1px solid #f3e5e3;
    border-radius: 18px;
    padding: 22px;
    height: 100%;
    box-shadow: 0 5px 18px rgba(80, 50, 50, 0.04);
}

.teacher-stat .stat-icon {
    width: 45px;
    height: 45px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    margin-bottom: 15px;
}

.teacher-stat h3 {
    font-size: 29px;
    font-weight: 700;
    color: #493b42;
    margin: 5px 0;
}

.teacher-stat small {
    color: #8b7c83;
}

.tool-card {
    display: block;
    text-decoration: none;
    background: #fff;
    border: 1px solid #f1e5e3;
    border-radius: 17px;
    padding: 20px;
    height: 100%;
    color: #51424a;
    transition: 0.2s ease;
}

.tool-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(80, 50, 50, 0.09);
    border-color: #e9b9bd;
    color: #bd6476;
}

.tool-card i {
    font-size: 25px;
    color: #d77c8c;
    margin-bottom: 12px;
    display: block;
}

.tool-card h6 {
    font-weight: 700;
    margin-bottom: 5px;
}

.tool-card p {
    font-size: 13px;
    color: #94858b;
    margin: 0;
}

.student-panel {
    background: #fff;
    border: 1px solid #f1e5e3;
    border-radius: 18px;
    padding: 22px;
}

.student-panel .table {
    margin-bottom: 0;
}

.student-panel thead th {
    color: #806c75;
    font-size: 13px;
    background: #fff7f5;
    padding: 13px;
    border-bottom: 1px solid #f0e4e2;
}

.student-panel tbody td {
    padding: 14px 13px;
    color: #554750;
    vertical-align: middle;
}

.student-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #fce4e9;
    color: #bf6c7e;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    margin-right: 9px;
}

.teacher-id-card {
    background: linear-gradient(120deg, #fff7ed, #fff0f5);
    border: 1px solid #f3dfdf;
    border-radius: 18px;
    padding: 22px;
    margin-bottom: 25px;
}

.teacher-id-card h3 {
    font-size: 30px;
    font-weight: 700;
    color: #198754;
    margin: 8px 0;
}

.teacher-id-card p {
    color: #806a73;
    margin-bottom: 0;
}

@media(max-width:576px) {
    .teacher-welcome {
        padding: 22px;
    }

    .teacher-id-card h3 {
        font-size: 25px;
    }
}
</style>

<!-- Welcome Section -->
<div class="teacher-welcome">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <p class="mb-2">WELCOME BACK, TEACHER!</p>

            <h2>
                Hello, <?= e($me['name'] ?? 'Teacher') ?>!
            </h2>

            <p>Manage your students and learning activities from one place.</p>
        </div>

        <div style="font-size:55px; color:#c77c8b;">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
    </div>
</div>

<!-- Teacher ID Card -->
<div class="teacher-id-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

        <div>
            <small class="text-muted">YOUR TEACHER ID</small>

            <h3>
                <?= e($teacherID) ?>
            </h3>

            <p>
                Share this ID with your students so they can connect with you.
            </p>
        </div>

        <div style="font-size:45px;color:#d77c8c;">
            <i class="bi bi-person-badge-fill"></i>
        </div>

    </div>
</div>

<!-- Statistics -->
<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="teacher-stat">
            <div class="stat-icon" style="background:#fff0e5;color:#d98b55;">
                <i class="bi bi-people-fill"></i>
            </div>

            <small>Assigned Students</small>
            <h3><?= count($students) ?></h3>
            <small>Students connected to your account</small>
        </div>
    </div>

    <div class="col-md-6">
        <div class="teacher-stat">
            <div class="stat-icon" style="background:#fce8ef;color:#d77c96;">
                <i class="bi bi-journal-check"></i>
            </div>

            <small>Assignments Created</small>
            <h3><?= count($mine) ?></h3>
            <small>Total assignments created by you</small>
        </div>
    </div>

</div>

<!-- Teacher Tools -->
<div class="mb-4">
    <h4 class="mb-3">Teacher Tools</h4>

    <div class="row g-3">

        <div class="col-md-4 col-sm-6">
            <a href="create_assignment.php" class="tool-card">
                <i class="bi bi-file-earmark-plus"></i>
                <h6>Create Assignment</h6>
                <p>Give tasks to your students</p>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="create_quiz.php" class="tool-card">
                <i class="bi bi-patch-question"></i>
                <h6>Create Quiz</h6>
                <p>Prepare student assessments</p>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="materials.php" class="tool-card">
                <i class="bi bi-cloud-arrow-up"></i>
                <h6>Upload Materials</h6>
            <p>Share study resources</p>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="create_flashcard.php" class="tool-card">
                <i class="bi bi-card-text"></i>
                <h6>Create Flashcards</h6>
                <p>Make learning easier</p>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="progress.php" class="tool-card">
                <i class="bi bi-graph-up-arrow"></i>
                <h6>Student Progress</h6>
                <p>Monitor learning progress</p>
            </a>
        </div>

    </div>
</div>

<!-- Assigned Students -->
<div class="student-panel mt-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h4 class="mb-1">My Students</h4>
            <small class="text-muted">
                Students assigned to your account
            </small>
        </div>

        <span class="badge rounded-pill text-bg-light">
            <?= count($students) ?> Students
        </span>
    </div>

    <div class="table-responsive">
        <table class="table">

            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Email Address</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($students)): ?>

                    <tr>
                        <td colspan="2" class="text-center py-4 text-muted">
                            <i class="bi bi-people fs-3 d-block mb-2"></i>
                            No students assigned yet.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($students as $student): ?>

                        <tr>
                            <td>
                                <span class="student-avatar">
                                    <?= e(strtoupper(substr($student['name'] ?? 'S', 0, 1))) ?>
                                </span>

                                <?= e($student['name'] ?? 'N/A') ?>
                            </td>

                            <td><?= e($student['email'] ?? 'N/A') ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<?php page_footer(); ?>