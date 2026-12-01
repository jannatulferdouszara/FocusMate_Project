<?php
require '../config.php';
require_role('teacher');

$file=DATA_DIR.'/flashcards.json';
$cards=read_json($file);
$msg='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();

    $cards[]=[
        'id'=>next_id($cards),
        'user_id'=>null,
        'teacher_id'=>$_SESSION['user_id'],
        'front'=>trim($_POST['front']??''),
        'back'=>trim($_POST['back']??''),
        'subject'=>trim($_POST['subject']??''),
        'review_status'=>'new',
        'created_at'=>date('Y-m-d H:i:s')
    ];

    write_json($file,$cards);
    $msg='Teacher flashcard published.';
}
?>

<?php page_header('Create Class Flashcard');?>

<div class="custom-card">
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">

        <div class="mb-2">
            <input class="form-control" name="subject" placeholder="Subject" required>
        </div>

        <div class="mb-2">
            <textarea class="form-control" name="front" placeholder="Question / Term" required></textarea>
        </div>

        <div class="mb-2">
            <textarea class="form-control" name="back" placeholder="Answer / Definition" required></textarea>
        </div>

        <button class="btn btn-theme">Publish Flashcard</button>
    </form>

    <?php if($msg):?>
        <div class="alert alert-success mt-3"><?=e($msg)?></div>
    <?php endif;?>
</div>

<?php page_footer();?>