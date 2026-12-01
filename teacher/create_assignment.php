<?php
require '../config.php';
require_role('teacher');

$msg='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $items=read_json(DATA_DIR.'/assignments.json');

    $items[]=[
        'id'=>next_id($items),
        'teacher_id'=>$_SESSION['user_id'],
        'title'=>trim($_POST['title']??''),
        'description'=>trim($_POST['description']??''),
        'deadline'=>$_POST['deadline']??'',
        'created_at'=>date('Y-m-d H:i:s')
    ];

    write_json(DATA_DIR.'/assignments.json',$items);
    $msg='Assignment created.';
}
?>

<?php page_header('Create Assignment');?>

<div class="custom-card">
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">

        <?php field('Assignment title','title');?>

        <div class="mb-3">
            <label class="form-label">Instructions</label>
            <textarea class="form-control" name="description" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Deadline</label>
            <input class="form-control" type="date" name="deadline" required>
        </div>

        <button class="btn btn-theme">Publish Assignment</button>
    </form>

    <?php if($msg):?>
        <p class="alert alert-success mt-3"><?=e($msg)?></p>
    <?php endif;?>
</div>

<?php page_footer();?>