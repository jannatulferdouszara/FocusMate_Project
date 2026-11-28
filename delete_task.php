
<?php

require 'config.php';
require_login();

$id = $_GET['id'] ?? '';

$tasks = read_json(TASKS_FILE);

$tasks = array_values(array_filter(
    $tasks,
    fn($t) => !(
        $t['id'] == $id &&
        $t['user_id'] == $_SESSION['user_id']
    )
));

write_json(TASKS_FILE, $tasks);

header('Location: tasks.php');
exit;
