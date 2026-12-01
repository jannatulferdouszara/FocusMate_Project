<?php
require 'config.php';
require_login();
header('Content-Type: application/json; charset=utf-8');

function ajax_response($success, $message, $task = null, $status = 200) {
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message, 'task' => $task]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ajax_response(false, 'Invalid request method.', null, 405);
}

$token = $_POST['csrf_token'] ?? '';
if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    ajax_response(false, 'Security token is invalid. Refresh the page and try again.', null, 403);
}

$action = $_POST['action'] ?? '';
$userId = $_SESSION['user_id'];
$tasks = read_json(TASKS_FILE);

if ($action === 'add') {
    $title = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $deadline = trim($_POST['deadline'] ?? '');
    $priority = $_POST['priority'] ?? 'Medium';

    if ($title === '' || $subject === '') {
        ajax_response(false, 'Task title and subject are required.', null, 422);
    }
    if (strlen($title) > 120 || strlen($subject) > 80 || strlen($description) > 500) {
        ajax_response(false, 'Please keep the task details within the allowed length.', null, 422);
    }
    if (!in_array($priority, ['Low', 'Medium', 'High'], true)) {
        ajax_response(false, 'Invalid priority selected.', null, 422);
    }
    if ($deadline !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $deadline)) {
        ajax_response(false, 'Invalid deadline format.', null, 422);
    }

    $task = [
        'id' => random_int(100000, 999999999),
        'user_id' => $userId,
        'title' => $title,
        'subject' => $subject,
        'description' => $description,
        'deadline' => $deadline,
        'priority' => $priority,
        'status' => 'Not Started',
        'checklist' => [],
        'time_spent' => 0,
        'timer_started_at' => null,
        'created_at' => date('Y-m-d H:i:s'),
        'completed_at' => null
    ];
    $tasks[] = $task;
    log_task_event($task['id'],$userId,'task_created',$title);
    if (!write_json(TASKS_FILE, $tasks)) {
        ajax_response(false, 'Could not save task. Please try again.', null, 500);
    }
    ajax_response(true, 'Task added successfully!', $task);
}

if ($action === 'toggle') {
    $id = $_POST['id'] ?? '';
    $found = false;
    $updatedTask = null;
    foreach ($tasks as &$task) {
        if (($task['id'] ?? '') == $id && ($task['user_id'] ?? '') == $userId) {
            $task['status'] = ($task['status'] ?? 'Not Started') === 'Completed' ? 'In Progress' : 'Completed';
            $task['completed_at'] = $task['status'] === 'Completed' ? date('Y-m-d H:i:s') : null;
            log_task_event($task['id'],$userId,'status_changed',$task['status']);
            $updatedTask = $task;
            $found = true;
            break;
        }
    }
    unset($task);
    if (!$found) ajax_response(false, 'Task not found.', null, 404);
    if (!write_json(TASKS_FILE, $tasks)) ajax_response(false, 'Could not update task.', null, 500);
    ajax_response(true, 'Task status updated!', $updatedTask);
}

if ($action === 'delete') {
    $id = $_POST['id'] ?? '';
    $found = false;
    $tasks = array_values(array_filter($tasks, function ($task) use ($id, $userId, &$found) {
        if (($task['id'] ?? '') == $id && ($task['user_id'] ?? '') == $userId) {
            $found = true;
            return false;
        }
        return true;
    }));
    if (!$found) ajax_response(false, 'Task not found.', null, 404);
    if (!write_json(TASKS_FILE, $tasks)) ajax_response(false, 'Could not delete task.', null, 500);
    ajax_response(true, 'Task deleted successfully!');
}

ajax_response(false, 'Unknown action.', null, 400);
?>
