
<?php
require 'config.php';
require_login();

$user = current_user();

if (!$user) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

$registrationNotice = $_SESSION['registration_notice'] ?? '';
unset($_SESSION['registration_notice']);

$tasks = read_json(TASKS_FILE);

$mine = array_values(array_filter($tasks, fn($t) => $t['user_id'] == $_SESSION['user_id']));

$total = count($mine);
$completed = count(array_filter($mine, fn($t) => $t['status'] === 'Completed'));
$pending = $total - $completed;
$today = date('Y-m-d');

$todayTasks = array_values(array_filter($mine, fn($t) => $t['deadline'] === $today));

$progress = $total ? round($completed / $total * 100) : 0;
$weekLabels = []; $weekCounts = [];
for ($i=6; $i>=0; $i--) { $day=date('Y-m-d', strtotime('-'.$i.' days')); $weekLabels[]=date('D',strtotime($day)); $weekCounts[]=count(array_filter($mine, fn($t)=>!empty($t['completed_at']) && substr($t['completed_at'],0,10)===$day)); }
$studySeconds=array_sum(array_map(fn($t)=>(int)($t['time_spent']??0),$mine));
$totalSteps=array_sum(array_map(fn($t)=>count($t['checklist']??[]),$mine));
$doneSteps=array_sum(array_map(fn($t)=>count(array_filter($t['checklist']??[],fn($st)=>!empty($st['done']))),$mine));
$dueSoon=array_values(array_filter($mine,fn($t)=>!empty($t['deadline']) && $t['deadline']>=date('Y-m-d') && $t['deadline']<=date('Y-m-d',strtotime('+1 day')) && ($t['status']??'')!=='Completed'));
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard | FocusMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link href="css/style.css" rel="stylesheet">
</head>

<body class="app-body">

    <div class="app-shell">

        <aside class="sidebar">

            <a href="dashboard.php" class="side-logo">F</a>

            <a class="side-active" title="Overview" href="dashboard.php">
                <i class="bi bi-grid"></i>
            </a>

            <a title="Tasks" href="tasks.php">
                <i class="bi bi-list-check"></i>
            </a>

            <a title="Add task" href="add_task.php">
                <i class="bi bi-plus-square"></i>
            </a>

            <a title="Timer" href="#pomodoro">
                <i class="bi bi-clock"></i>
            </a>
            <a href="settings.php">
    <i class="bi bi-gear"></i>
</a>

            <a class="mt-auto" title="Logout" href="logout.php">
                <i class="bi bi-box-arrow-right"></i>
            </a>

        </aside>

        <main class="app-main">

            <header class="topbar">

                <strong>Overview</strong>

                <div class="d-flex align-items-center gap-2">

                    

                    <span class="avatar">
                        <?=e(strtoupper(substr($user['name'], 0, 1)))?>
                    </span>

                    <div>
                        <strong><?=e($user['name'])?></strong>
                        <small class="d-block text-muted"><?=e($user['email'])?></small>
                    </div>

                </div>

            </header>

            <?php if($registrationNotice): ?>

                <div class="alert alert-success alert-dismissible fade show" role="alert">

                    <?=e($registrationNotice)?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                        
                    </button>

                </div>

            <?php endif; ?>

            <div class="mb-3 d-flex flex-wrap gap-2">
                <a class="btn btn-soft btn-sm" href="notes.php">My Notes</a>
                <a class="btn btn-soft btn-sm" href="flashcards.php">Flashcards</a>
                <a class="btn btn-soft btn-sm" href="planner.php">Study Planner</a>
                <a class="btn btn-soft btn-sm" href="task_history.php">Task History</a>
                <a class="btn btn-soft btn-sm" href="assignments.php">Assignments</a>
                <a class="btn btn-soft btn-sm" href="quizzes.php">Quizzes</a>
                <a class="btn btn-soft btn-sm" href="materials.php">Materials</a>
                <a class="btn btn-soft btn-sm" href="exam_planner.php">Exam Planner</a>
                <a class="btn btn-soft btn-sm" href="goals.php">Daily Goals</a>

                <a class="btn btn-soft btn-sm" href="assign_teacher.php">
    <i class="bi bi-person-plus"></i> Connect with Teacher
</a>
            </div>
            <?php if($dueSoon): ?><div class="alert alert-warning"><strong>Deadline reminder:</strong> <?php foreach($dueSoon as $d): ?><?=e($d['title'])?> (<?=e($d['deadline'])?>) · <?php endforeach; ?></div><?php endif; ?>
            <div class="dashboard-grid">

                <section class="welcome-card">

                    <div>

                        <small><?=strtoupper(date('l, F j'))?></small>

                        <h2>
                            Good day, <?=e(explode(' ', $user['name'])[0])?> >ᴗ<
                        </h2>

                        <div class="date-strip">

                            <?php foreach(['M', 'T', 'W', 'T', 'F', 'S', 'S'] as $d): ?>

                                <span><?=e($d)?></span>

                            <?php endforeach; ?>

                            <b><?=date('d')?></b>

                        </div>

                    </div>

                    <i class="bi bi-flower3 welcome-art"></i>

                </section>

                <section class="today-card">

                    <div class="d-flex justify-content-between align-items-center mb-2">

                        <h5>Today's Tasks</h5>

                        <a href="tasks.php" class="small">View all</a>

                    </div>

                    <?php if(!$todayTasks): ?>

                        <p class="text-muted small mb-0">
                            Nothing due today. Add a task to plan your day.
                        </p>

                    <?php else: ?>

                        <?php foreach($todayTasks as $t): ?>

                            <div class="today-item">

                                <i class="bi bi-<?= $t['status'] === 'Completed' ? 'check-circle-fill' : 'circle' ?>"></i>

                                <span>
                                    <?=e($t['title'])?>
                                    <small><?=e($t['subject'])?></small>
                                </span>

                                <small><?=e($t['priority'])?></small>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    <a href="add_task.php" class="btn btn-soft btn-sm mt-3 w-100">
                        + Add New Task
                    </a>

                </section>

                <section class="stat-card">

                    <h6>Task Progress</h6>

                    <div class="progress-circle" style="--progress:<?=$progress?>">
                        <span><?=$progress?>%</span>
                    </div>

                    <small class="text-muted">
                        <?=$completed?> of <?=$total?> tasks completed
                    </small>

                </section>

                <section class="stat-card">

                    <h6>Task Summary</h6>

                    <div class="summary-row">
                        <span>All tasks</span>
                        <strong><?=$total?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Completed</span>
                        <strong class="text-success"><?=$completed?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Pending</span>
                        <strong class="text-warning"><?=$pending?></strong>
                    </div>

                    <a class="btn btn-theme btn-sm mt-2 w-100" href="add_task.php">
                        Add a Task
                    </a>

                </section>

                <section class="stat-card"><h6>Study Analytics</h6><div class="summary-row"><span>Study time saved</span><strong><?=floor($studySeconds/3600)?>h <?=floor(($studySeconds%3600)/60)?>m</strong></div><div class="summary-row"><span>Checklist steps</span><strong><?=$doneSteps?> / <?=$totalSteps?></strong></div><a class="small" href="task_history.php">View task history</a></section>
                <section class="weekly-card">

                    <h6>Weekly Productivity</h6>

                    <div class="bars">

                        <?php foreach($weekCounts as $i=>$count): $height=$count?min(100,20+$count*18):8; ?>
                            <i title="<?=e($weekLabels[$i])?>: <?=e($count)?> completed" style="height:<?=$height?>%"></i>
                        <?php endforeach; ?>

                    </div>

                    <div class="bar-labels">
                        M&nbsp;&nbsp; T&nbsp;&nbsp; W&nbsp;&nbsp; T&nbsp;&nbsp; F&nbsp;&nbsp; S&nbsp;&nbsp; S
                    </div>

                </section>

               <section class="pomodoro-card" id="pomodoro">

    <div class="d-flex justify-content-center gap-2 mb-3">
        <div>
            <label class="form-label small">Hours</label>
            <input type="number" id="focusHours"
                   class="form-control text-center"
                   min="0" max="12" step="1" value="0">
        </div>

        <div>
            <label class="form-label small">Minutes</label>
            <input type="number" id="focusMinutes"
                   class="form-control text-center"
                   min="0" max="59" step="1" value="25">
        </div>
    </div>

    <button type="button" class="btn btn-sm btn-outline-primary mb-3"
            id="setTimer">
        Set Timer
    </button>

    <div class="timer-display" id="timer">00:25:00</div>

    <div class="d-flex justify-content-center gap-2 mt-3">
        <button type="button" class="btn btn-primary" id="timerStart">
            Start
        </button>

        <button type="button" class="btn btn-outline-secondary" id="timerReset">
            Reset
        </button>
    </div>

</section>
            </div>

            <footer class="small text-muted mt-3">
                Small steps, big progress ✨
            </footer>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/script.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    let selectedTime = 25 * 60;
    let secondsLeft = selectedTime;
    let timerInterval = null;

    const timerText = document.getElementById('timer');
    const hoursInput = document.getElementById('focusHours');
    const minutesInput = document.getElementById('focusMinutes');
    const setButton = document.getElementById('setTimer');
    const startButton = document.getElementById('timerStart');
    const resetButton = document.getElementById('timerReset');

    function showTime() {
        const h = Math.floor(secondsLeft / 3600);
        const m = Math.floor((secondsLeft % 3600) / 60);
        const s = secondsLeft % 60;

        timerText.textContent =
            String(h).padStart(2, '0') + ':' +
            String(m).padStart(2, '0') + ':' +
            String(s).padStart(2, '0');
    }

    setButton.addEventListener('click', function () {

        const h = Number(hoursInput.value);
        const m = Number(minutesInput.value);

        if (
            hoursInput.value === '' ||
            minutesInput.value === '' ||
            !Number.isInteger(h) ||
            !Number.isInteger(m) ||
            h < 0 || h > 12 ||
            m < 0 || m > 59
        ) {
            alert('Please enter valid Hours (0-12) and Minutes (0-59).');
            return;
        }

        const total = h * 3600 + m * 60;

        if (total === 0) {
            alert('Please set at least 1 minute.');
            return;
        }

        clearInterval(timerInterval);
        timerInterval = null;

        selectedTime = total;
        secondsLeft = total;

        showTime();
    });

    startButton.addEventListener('click', function () {

        if (timerInterval !== null || secondsLeft <= 0) return;

        timerInterval = setInterval(function () {

            secondsLeft--;
            showTime();

            if (secondsLeft <= 0) {
                clearInterval(timerInterval);
                timerInterval = null;
                alert('Focus session complete! Take a short break.');
            }

        }, 1000);
    });

    resetButton.addEventListener('click', function () {

        clearInterval(timerInterval);
        timerInterval = null;

        secondsLeft = selectedTime;
        showTime();
    });

    showTime();

});
</script>
<script src="js/theme.js"></script>
</body>

</html>