
<?php

require 'config.php';
require_login();

$id = $_GET['id'] ?? '';

$tasks = read_json(TASKS_FILE);

foreach ($tasks as &$t) {

    if ($t['id'] == $id && $t['user_id'] == $_SESSION['user_id']) {

        $t['status'] = $t['status'] === 'Completed' ? 'Pending' : 'Completed';

        break;
    }
}

unset($t);

write_json(TASKS_FILE, $tasks);

header('Location: tasks.php');
exit;
