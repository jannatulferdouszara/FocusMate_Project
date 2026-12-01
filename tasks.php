
<?php

require 'config.php';
require_login();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$all = read_json(TASKS_FILE);

$mine = array_values(array_filter(
    $all,
    fn($t) => $t['user_id'] == $_SESSION['user_id']
));

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>My Tasks | FocusMate</title>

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

            <a class="side-active" href="tasks.php">
                <i class="bi bi-list-check"></i>
            </a>

            <a href="add_task.php"><i class="bi bi-plus-square"></i></a>

 <a title="Timer" href="dashboard.php#pomodoro">
    <i class="bi bi-clock"></i>
</a>
            <a href="settings.php">
    <i class="bi bi-gear"></i>
</a>

            <a class="mt-auto" href="logout.php">
                <i class="bi bi-box-arrow-right"></i>
            </a>

        </aside>

        <main class="app-main">

            <header class="topbar">

                <strong>My Study Tasks</strong>

                

            </header>

            <div
                id="ajaxMessage"
                class="alert d-none"
                role="status"
                aria-live="polite"
            ></div>
            <input type="hidden" id="taskCsrfToken"
       value="<?=e($_SESSION['csrf_token'])?>">

           

            <div class="task-list" id="taskList">

                <?php if(!$mine): ?>

                    <div class="custom-card text-center py-5" id="emptyMessage">

                        <i class="bi bi-journal-plus fs-1 text-secondary"></i>

                        <h4 class="mt-2">No tasks yet</h4>

                        <p class="text-muted">
                            Create your first study task to get started.
                        </p>

                       

                    </div>

                <?php else: ?>

                    <?php foreach($mine as $t): ?>

                        <div class="task-row custom-card" data-task-id="<?=e($t['id'])?>">

                            <div class="task-info">

                                <span class="priority priority-<?=strtolower(e($t['priority']))?>">
                                    <?=e($t['priority'])?>
                                </span>

                                <h5 class="task-title <?= $t['status']==='Completed'?'task-done':'' ?>">
                                    <?=e($t['title'])?>
                                </h5>

                                <p class="mb-1 text-muted">
                                    <?=e($t['subject'])?> · Due <?=e($t['deadline'])?>
                                </p>

                                <small>
                                    <?=e($t['description'])?>
                                </small>

                                <p class="task-status small mt-2 mb-0">Status: <?=e(($t['status']??'Pending')==='Pending'?'Not Started':$t['status'])?> · Progress: <?=count(array_filter(($t['checklist']??[]),fn($x)=>!empty($x['done'])))?>/<?=count($t['checklist']??[])?> steps</p><a class="small" href="task_progress.php?id=<?=e($t['id'])?>">Checklist & time tracking</a>

                            </div>

                            <div class="task-actions">

                                <button type="button" class="btn btn-soft btn-sm toggle-task">
                                    <?= $t['status']==='Completed'?'Undo':'Complete' ?>
                                </button>

                                <a class="btn btn-soft btn-sm" href="edit_task.php?id=<?=e($t['id'])?>">
                                    Edit
                                </a>

                                <button type="button" class="btn btn-outline-danger btn-sm delete-task">
                                    Delete
                                </button>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

            <a href="dashboard.php" class="btn btn-soft mt-3">
                ← Back to Dashboard
            </a>

        </main>

    </div>

    <script src="js/task_ajax.js"></script>
<script src="js/theme.js"></script>
</body>

</html>