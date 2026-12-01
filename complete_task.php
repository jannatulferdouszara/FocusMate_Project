
<?php

require 'config.php';
require_login();

$id = $_GET['id'] ?? '';

$tasks = read_json(TASKS_FILE);

foreach ($tasks as &$t) {

    if ($t['id'] == $id && $t['user_id'] == $_SESSION['user_id']) {

        $t['status'] = ($t['status'] ?? 'Not Started') === 'Completed' ? 'In Progress' : 'Completed';
        $t['completed_at'] = $t['status'] === 'Completed' ? date('Y-m-d H:i:s') : null;
        log_task_event($t['id'], $_SESSION['user_id'], 'status_changed', $t['status']);

        break;
    }
}

unset($t);

write_json(TASKS_FILE, $tasks);

header('Location: tasks.php');
exit;
