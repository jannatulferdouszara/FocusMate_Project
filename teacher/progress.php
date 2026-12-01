<?php
require '../config.php';
require_role('teacher');

$users=read_json(USERS_FILE);

$students=array_values(array_filter($users,fn($u)=>
    ($u['role']??'')==='student'&&
    ($u['teacher_id']??null)===$_SESSION['user_id']
));

$tasks=read_json(TASKS_FILE);
?>

<?php page_header('Student Progress');?>

<div class="custom-card">

    <table class="table">

        <thead>
            <tr>
                <th>Student</th>
                <th>Total Tasks</th>
                <th>Completed</th>
                <th>Study Time</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($students as $s):
                $mine=array_values(array_filter($tasks,fn($t)=>
                    ($t['user_id']??null)===$s['id']
                ));

                $done=count(array_filter($mine,fn($t)=>
                    ($t['status']??'')==='Completed'
                ));

                $time=array_sum(array_map(fn($t)=>
                    (int)($t['time_spent']??0),$mine
                ));
            ?>

            <tr>
                <td><?=e($s['name'])?></td>
                <td><?=count($mine)?></td>
                <td><?=$done?></td>
                <td><?=floor($time/3600)?>h <?=floor(($time%3600)/60)?>m</td>
            </tr>

            <?php endforeach;?>
        </tbody>

    </table>

    <?php if(!$students):?>
        <p class="text-muted">
            No students assigned yet. Ask Admin to assign students.
        </p>
    <?php endif;?>

</div>

<?php page_footer();?>