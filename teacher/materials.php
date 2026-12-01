<?php
require '../config.php';
require_role('teacher');

$file=DATA_DIR.'/materials.json';
$items=read_json($file);
$msg='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();

    if(isset($_FILES['material'])&&$_FILES['material']['error']===UPLOAD_ERR_OK){

        $allowed=['pdf','doc','docx','ppt','pptx','txt'];

        $ext=strtolower(pathinfo($_FILES['material']['name'],PATHINFO_EXTENSION));

        if(in_array($ext,$allowed,true)&&$_FILES['material']['size']<=8*1024*1024){

            $name=bin2hex(random_bytes(8)).'.'.$ext;

            move_uploaded_file($_FILES['material']['tmp_name'],__DIR__.'/../uploads/'.$name);

            $items[]=[
                'id'=>next_id($items),
                'teacher_id'=>$_SESSION['user_id'],
                'title'=>trim($_POST['title']??$_FILES['material']['name']),
                'file'=>$name,
                'original_name'=>basename($_FILES['material']['name']),
                'created_at'=>date('Y-m-d H:i:s')
            ];

            write_json($file,$items);
            $msg='Material uploaded.';

        }else
            $msg='Allowed: PDF, DOC, DOCX, PPT, PPTX, TXT (max 8 MB).';
    }
}

$mine=array_values(array_filter($items,fn($m)=>
    $m['teacher_id']===$_SESSION['user_id']
));
?>

<?php page_header('Study Materials');?>

<div class="custom-card">

    <form method="post" enctype="multipart/form-data">

        <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">

        <div class="mb-2">
            <input class="form-control" name="title" placeholder="Material title">
        </div>

        <div class="mb-2">
            <input class="form-control" type="file" name="material" accept=".pdf,.doc,.docx,.ppt,.pptx,.txt" required>
        </div>

        <button class="btn btn-theme">Upload</button>

    </form>

    <?php if($msg):?>
        <div class="alert alert-info mt-3"><?=e($msg)?></div>
    <?php endif;?>

</div>

<div class="custom-card mt-3">

    <h5>Uploaded Materials</h5>

    <?php foreach($mine as $m):?>
        <p>
            <a href="../uploads/<?=e($m['file'])?>" target="_blank"><?=e($m['title'])?></a>
        </p>
    <?php endforeach;?>

</div>

<?php page_footer();?>