
<?php
require 'config.php';
require_login();

$id = $_GET['id'] ?? '';
$tasks = read_json(TASKS_FILE);
$index = -1;

foreach ($tasks as $i => $t)
    if ($t['id'] == $id && $t['user_id'] == $_SESSION['user_id']) {
        $index = $i;
        break;
    }

if ($index < 0) {
    header('Location: tasks.php');
    exit;
}

$task = $tasks[$index];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task['title'] = trim($_POST['title'] ?? '');
    $task['subject'] = trim($_POST['subject'] ?? '');
    $task['description'] = trim($_POST['description'] ?? '');
    $task['deadline'] = $_POST['deadline'] ?? '';
    $task['priority'] = $_POST['priority'] ?? 'Medium';

    if (!$task['title'] || !$task['subject'])
        $errors[] = 'Title and subject are required.';

    if (!$errors) {
        $tasks[$index] = $task;
        write_json(TASKS_FILE, $tasks);
        header('Location: tasks.php');
        exit;
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Task | FocusMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body class="auth-body">

    <div class="container py-4">

        <a href="dashboard.php" class="brand">
            <span class="brand-icon">F</span> FocusMate
        </a>

        <div class="auth-card mx-auto mt-4">

            <h2>Edit Study Task</h2>

            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger">
                    <?=e($err)?>
                </div>
            <?php endforeach; ?>

            <form method="post">

                <div class="mb-3">
                    <label class="form-label">Task Title</label>
                    <input class="form-control" name="title" required value="<?=e($task['title'])?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input class="form-control" name="subject" required value="<?=e($task['subject'])?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3"><?=e($task['description'])?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deadline</label>
                    <input class="form-control" name="deadline" type="date" value="<?=e($task['deadline'])?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Priority</label>
                    <select class="form-select" name="priority">
                        <?php foreach(['Low','Medium','High'] as $p): ?>
                            <option <?=$task['priority']===$p?'selected':''?>><?=$p?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button class="btn btn-theme w-100">Update Task</button>

            </form>

        </div>

    </div>
<script src="js/theme.js"></script>
</body>
</html>