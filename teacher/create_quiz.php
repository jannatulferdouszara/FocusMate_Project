<?php
require '../config.php';
require_role('teacher');

$msg='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $qs=[];

    foreach(($_POST['question']??[]) as $i=>$q){
        $q=trim($q);

        if($q!=='')
            $qs[]=[
                'question'=>$q,
                'options'=>array_values(array_map('trim',$_POST['options'][$i]??[])),
                'answer'=>(int)($_POST['answer'][$i]??0)
            ];
    }

    $all=read_json(DATA_DIR.'/quizzes.json');

    $all[]=[
        'id'=>next_id($all),
        'teacher_id'=>$_SESSION['user_id'],
        'title'=>trim($_POST['title']??'Quiz'),
        'questions'=>$qs,
        'created_at'=>date('Y-m-d H:i:s')
    ];

    write_json(DATA_DIR.'/quizzes.json',$all);
    $msg='Quiz published.';
}
?>

<?php page_header('Create MCQ Quiz');?>

<div class="custom-card">
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">

        <?php field('Quiz title','title');?>

        <p class="text-muted">
            Add up to 3 questions. Enter four options and the correct option number (1–4).
        </p>

        <?php for($i=0;$i<3;$i++):?>
            <hr>

            <h6>Question <?=$i+1?></h6>

            <input class="form-control mb-2" name="question[<?=$i?>]" placeholder="Question">

            <div class="row g-2">
                <?php for($j=0;$j<4;$j++):?>
                    <div class="col-md-6">
                        <input class="form-control" name="options[<?=$i?>][]" placeholder="Option <?=$j+1?>">
                    </div>
                <?php endfor;?>
            </div>

            <input class="form-control mt-2" type="number" min="1" max="4" name="answer[<?=$i?>]" placeholder="Correct option number">
        <?php endfor;?>

        <button class="btn btn-theme mt-3">Publish Quiz</button>
    </form>

    <?php if($msg):?>
        <div class="alert alert-success mt-3"><?=e($msg)?></div>
    <?php endif;?>
</div>

<?php page_footer();?>