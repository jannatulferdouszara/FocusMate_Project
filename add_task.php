
<?php
require 'config.php';
require_login();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $deadline = $_POST['deadline'] ?? '';
    $priority = $_POST['priority'] ?? 'Medium';

    if ($title === '')
        $errors[] = 'Task title is required.';

    if ($subject === '')
        $errors[] = 'Subject is required.';

    if (!$errors) {

        $tasks = read_json(TASKS_FILE);

        $tasks[] = [
            'id' => time(),
            'user_id' => $_SESSION['user_id'],
            'title' => $title,
            'subject' => $subject,
            'description' => $desc,
            'deadline' => $deadline,
            'priority' => $priority,
            'status' => 'Not Started',
            'checklist' => [],
            'time_spent' => 0,
            'timer_started_at' => null,
            'created_at' => date('Y-m-d H:i:s'),
            'completed_at' => null
        ];

        write_json(TASKS_FILE, $tasks);
        log_task_event($tasks[count($tasks)-1]['id'], $_SESSION['user_id'], 'task_created', $title);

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

    <title>Add Task | FocusMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="css/style.css" rel="stylesheet">

</head>

<body class="auth-body">

    <div class="container py-4">

        <a href="dashboard.php" class="brand">
            <span class="brand-icon">F</span> FocusMate
        </a>

        <div class="auth-card mx-auto mt-4">

            <h2>Add Study Task</h2>

            <p class="text-muted">Plan one step at a time.</p>

            <?php foreach($errors as $err): ?>

                <div class="alert alert-danger">
                    <?=e($err)?>
                </div>

            <?php endforeach; ?>

            <form method="post">

                <div class="mb-3">

                    <label class="form-label">Task Title</label>

                    <input
                        class="form-control"
                        name="title"
                        required
                        placeholder="e.g. Revise web programming"
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">Subject</label>

                    <input
                        class="form-control"
                        name="subject"
                        required
                        placeholder="e.g. web Programming"
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">Description</label>

                    <textarea
                        class="form-control"
                        name="description"
                        rows="3"
                        placeholder="What do you need to do?"
                    ></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">Deadline</label>

                    <input
                        class="form-control"
                        name="deadline"
                        type="date"
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">Priority</label>

                    <select class="form-select" name="priority">
                        

                        <option>Low</option>
                        <option selected>Medium</option>
                        <option>High</option>

                    </select>

                </div>

                <button class="btn btn-theme w-100">
                    Save Task
                </button>

            </form>

            <a href="dashboard.php" class="btn btn-soft w-100 mt-2">
                Cancel
            </a>

        </div>

    </div>
<script src="js/theme.js"></script>
</body>

</html>