<?php
require '../config.php';
require_role('teacher');

$as=read_json(DATA_DIR.'/assignments.json');

$ids=array_column(
    array_filter($as,fn($a)=>
        $a['teacher_id']===$_SESSION['user_id']
    ),
    'id'
);

$subs=array_values(array_filter(
    read_json(DATA_DIR.'/submissions.json'),
    fn($s)=>in_array($s['assignment_id'],$ids)
));

$users=read_json(USERS_FILE);
?>

<?php page_header('Student Submissions');?>

<div class="custom-card">

    <table class="table">

        <thead>
            <tr>
                <th>Student</th>
                <th>Assignment ID</th>
                <th>Submission</th>
                <th>Submitted</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($subs as $s):
                $student=null;

                foreach($users as $u)
                    if($u['id']===$s['student_id'])
                        $student=$u;
            ?>

            <tr>
                <td><?=e($student['name']??'Unknown')?></td>
                <td><?=e($s['assignment_id'])?></td>
                <td><?=e($s['answer'])?></td>
                <td><?=e($s['submitted_at'])?></td>
            </tr>

            <?php endforeach;?>
        </tbody>

    </table>

    <?php if(!$subs):?>
        <p class="text-muted">No submissions yet.</p>
    <?php endif;?>

</div>

<?php page_footer();?>