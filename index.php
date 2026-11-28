
<?php

session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>FocusMate | Study Planner</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link href="css/style.css" rel="stylesheet">

</head>

<body class="landing-body">

    <nav class="navbar navbar-expand-lg container py-3">

        <a class="navbar-brand brand" href="index.php">
            <span class="brand-icon">F</span> FocusMate
        </a>

        <div class="ms-auto d-flex gap-2">

            <a class="btn btn-soft" href="login.php">
                Login
            </a>

            <a class="btn btn-theme" href="register.php">
                Sign Up
            </a>

        </div>

    </nav>

    <main class="container py-4 py-lg-5">

        <section class="hero text-center mb-4">

            <p class="eyebrow">
                STUDY SMART • STAY FOCUSED
            </p>

            <h1>
                Make time for what<br>
                <span>matters most.</span>
            </h1>

            <p class="lead mx-auto">
                A friendly space for students to stay focused, organized, and achieve their academic goals.
            </p>

            <a href="register.php" class="btn btn-theme btn-lg mt-2">
                Start Planning
                <i class="bi bi-arrow-right ms-1"></i>
            </a>

        </section>

        <section class="row g-3 mt-5">

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-calendar-check"></i>

                    <h5>Plan Your Day</h5>

                    <p>
                        Keep assignments and study tasks in one simple list.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-graph-up-arrow"></i>

                    <h5>Track Progress</h5>

                    <p>
                        See what is complete and what is still pending.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-hourglass"></i>

                    <h5>Focus Sessions</h5>

                    <p>
                        Use the Pomodoro timer to study in focused blocks.
                    </p>

                </div>

            </div>

        </section>

        <footer class="text-center py-4 small text-muted">
            FocusMate · Study better, one task at a time.
        </footer>

    </main>

</body>

</html>