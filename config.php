
<?php

session_start();

/* ==============================
   DATA DIRECTORY
============================== */

define('DATA_DIR', __DIR__ . '/data');

foreach ([
    'users',
    'tasks',
    'notes',
    'flashcards',
    'assignments',
    'submissions',
    'quizzes',
    'quiz_results',
    'planner',
    'task_history',
    'materials'
] as $f) {

    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }

    $path = DATA_DIR . '/' . $f . '.json';

    if (!file_exists($path)) {
        file_put_contents($path, '[]');
    }
}

/* ==============================
   FILE CONSTANTS
============================== */

define('USERS_FILE', DATA_DIR . '/users.json');
define('TASKS_FILE', DATA_DIR . '/tasks.json');

/* ==============================
   JSON FUNCTIONS
============================== */

function read_json($file) {

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);
    $data = json_decode($content, true);

    return is_array($data) ? $data : [];
}

function write_json($file, $data) {

    return file_put_contents(
        $file,
        json_encode(
            array_values($data),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        ),
        LOCK_EX
    ) !== false;
}

/* ==============================
   SECURITY / ESCAPE
============================== */

function e($value) {

    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

/* ==============================
   CURRENT USER
============================== */

function current_user() {

    $users = read_json(USERS_FILE);

    foreach ($users as $u) {

        if (($u['id'] ?? '') == ($_SESSION['user_id'] ?? '')) {
            return $u;
        }
    }

    return null;
}

/* ==============================
   PATH DETECTION
============================== */

function is_nested_page() {

    $path = str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '');

    return (
        strpos($path, '/admin/') !== false ||
        strpos($path, '/teacher/') !== false
    );
}

/* ==============================
   LOGIN REQUIRED
============================== */

function require_login() {

    if (empty($_SESSION['user_id']) || !current_user()) {

        $basePath = is_nested_page() ? '../' : '';

        header('Location: ' . $basePath . 'login.php');
        exit;
    }
}

/* ==============================
   ROLE REQUIRED
============================== */

function require_role($roles) {

    require_login();

    $u = current_user();
    $roles = (array)$roles;

    if (!$u || !in_array($u['role'] ?? 'student', $roles, true)) {

        http_response_code(403);

        exit('Access denied. You do not have permission to view this page.');
    }
}

/* ==============================
   CSRF SECURITY
============================== */

function csrf_token() {

    if (empty($_SESSION['csrf_token'])) {

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf() {

    if (!hash_equals(
        csrf_token(),
        $_POST['csrf_token'] ?? ''
    )) {

        http_response_code(403);

        exit('Invalid security token. Please go back and try again.');
    }
}

/* ==============================
   NEXT ID
============================== */

function next_id($items) {

    $max = 0;

    foreach ($items as $i) {

        $max = max($max, (int)($i['id'] ?? 0));
    }

    return $max + 1;
}

/* ==============================
   TASK HISTORY
============================== */

function log_task_event($taskId, $userId, $event, $details = '') {

    $f = DATA_DIR . '/task_history.json';

    $h = read_json($f);

    $h[] = [
        'id' => next_id($h),
        'task_id' => $taskId,
        'user_id' => $userId,
        'event' => $event,
        'details' => $details,
        'created_at' => date('Y-m-d H:i:s')
    ];

    write_json($f, $h);
}

/* ==============================
   PAGE HEADER / NAVBAR
============================== */

function page_header($title) {

    $u = current_user();

    $path = str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '');

    $isAdmin = strpos($path, '/admin/') !== false;
    $isTeacher = strpos($path, '/teacher/') !== false;

    $basePath = ($isAdmin || $isTeacher) ? '../' : '';

    /* Role-based FocusMate home link */

    if (($u['role'] ?? '') === 'admin') {

        $homeLink = $basePath . 'admin/dashboard.php';

    } elseif (($u['role'] ?? '') === 'teacher') {

        $homeLink = $basePath . 'teacher/dashboard.php';

    } else {

        $homeLink = $basePath . 'dashboard.php';
    }

    echo '<!doctype html>
    <html lang="en">

    <head>

        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>' . e($title) . ' | FocusMate</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

        <link href="' . $basePath . 'css/style.css" rel="stylesheet">

    </head>

    <body class="app-body">

    <div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <!-- Role Based FocusMate Logo -->

        <a class="brand" href="' . e($homeLink) . '">

            <span class="brand-icon">F</span> FocusMate

        </a>

        <div class="d-flex gap-2 flex-wrap">';

    /* ==============================
       ADMIN NAVIGATION
    ============================== */

    if (($u['role'] ?? '') === 'admin') {

        echo '

            <a class="btn btn-soft btn-sm"
               href="' . $basePath . 'admin/dashboard.php">

                <i class="bi bi-speedometer2"></i>
                Admin Dashboard

            </a>

            <a class="btn btn-soft btn-sm"
               href="' . $basePath . 'admin/users.php">

                <i class="bi bi-people"></i>
                Users

            </a>

            <a class="btn btn-soft btn-sm"
               href="' . $basePath . 'admin/teacher_approvals.php">

                <i class="bi bi-person-check"></i>
                Teacher Approval

            </a>';

    }

    /* ==============================
       TEACHER NAVIGATION
    ============================== */

    elseif (($u['role'] ?? '') === 'teacher') {

        echo '

            <a class="btn btn-soft btn-sm"
               href="' . $basePath . 'teacher/dashboard.php">

                <i class="bi bi-speedometer2"></i>
                Teacher Dashboard

            </a>';

    }

    /* ==============================
       STUDENT NAVIGATION
    ============================== */

    else {

        echo '

            <a class="btn btn-soft btn-sm"
               href="' . $basePath . 'dashboard.php">

                <i class="bi bi-house"></i>
                Dashboard

            </a>

            <a class="btn btn-soft btn-sm"
               href="' . $basePath . 'tasks.php">

                <i class="bi bi-list-check"></i>
                Tasks

            </a>

            <a class="btn btn-soft btn-sm"
               href="' . $basePath . 'notes.php">

                <i class="bi bi-journal-text"></i>
                Notes

            </a>

            <a class="btn btn-soft btn-sm"
               href="' . $basePath . 'flashcards.php">

                <i class="bi bi-card-text"></i>
                Flashcards

            </a>

            <a class="btn btn-soft btn-sm"
               href="' . $basePath . 'planner.php">

                <i class="bi bi-calendar"></i>
                Planner

            </a>

            <a class="btn btn-soft btn-sm"
               href="' . $basePath . 'settings.php">

                <i class="bi bi-gear"></i>
                Settings

            </a>';

    }

    /* ==============================
       LOGOUT
    ============================== */

    echo '

            <a class="btn btn-outline-danger btn-sm"
               href="' . $basePath . 'logout.php">

                <i class="bi bi-box-arrow-right"></i>
                Logout

            </a>

        </div>

    </div>

    <h2 class="mb-3">' . e($title) . '</h2>';

}

/* ==============================
   PAGE FOOTER
============================== */

function page_footer() {

    echo '

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    </body>

    </html>';
}

/* ==============================
   FORM FIELD
============================== */

function field($label, $name, $value = '', $type = 'text') {

    echo '

    <div class="mb-3">

        <label class="form-label">' . e($label) . '</label>

        <input
            class="form-control"
            type="' . e($type) . '"
            name="' . e($name) . '"
            value="' . e($value) . '"
            required
        >

    </div>';
}

/* ==============================
   COMPATIBILITY FUNCTIONS
============================== */

if (!function_exists('page_start')) {

    function page_start($title) {

        page_header($title);
    }
}

if (!function_exists('page_end')) {

    function page_end() {

        page_footer();
    }
}

?>
