<?php
require '../config.php';
require_role('admin');
$users=read_json(USERS_FILE);
?>

<!doctype html>
<html>
<head>
    <title>FocusMate User List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h2>FocusMate – User List</h2>

<p>Printed: <?=date('Y-m-d H:i')?></p>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($users as $u):?>
        <tr>
            <td><?=e($u['id'])?></td>
            <td><?=e($u['name'])?></td>
            <td><?=e($u['email'])?></td>
            <td><?=e($u['role']??'student')?></td>
            <td><?=($u['active']??true)?'Active':'Inactive'?></td>
        </tr>
        <?php endforeach;?>
    </tbody>
</table>

<button class="btn btn-primary" onclick="window.print()">Print</button>

</body>
</html>