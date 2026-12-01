<?php
require 'config.php'; require_login();
$file=DATA_DIR.'/notes.json'; $notes=read_json($file); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $action=$_POST['action']??'save'; $id=(int)($_POST['id']??0);
 if($action==='delete') $notes=array_values(array_filter($notes,fn($n)=>!((int)($n['id']??0)===$id && ($n['user_id']??null)===$_SESSION['user_id'])));
 else {
  $item=['id'=>$id?:next_id($notes),'user_id'=>$_SESSION['user_id'],'title'=>trim($_POST['title']??''),'subject'=>trim($_POST['subject']??''),'content'=>trim($_POST['content']??''),'pinned'=>isset($_POST['pinned']),'updated_at'=>date('Y-m-d H:i:s')];
  $found=false; foreach($notes as &$n) if((int)($n['id']??0)===$id && ($n['user_id']??null)===$_SESSION['user_id']){$n=$item;$found=true;} unset($n); if(!$found)$notes[]=$item;
 }
 write_json($file,$notes); header('Location: notes.php'); exit;
}
$mine=array_values(array_filter($notes,fn($n)=>($n['user_id']??null)===$_SESSION['user_id']));
$q=strtolower(trim($_GET['q']??'')); if($q!=='')$mine=array_values(array_filter($mine,fn($n)=>str_contains(strtolower(($n['title']??'').' '.($n['subject']??'').' '.($n['content']??'')),$q)));
usort($mine,fn($a,$b)=>(int)($b['pinned']??false)<=>(int)($a['pinned']??false));
$edit=null; if(isset($_GET['edit']))foreach($notes as $n)if((int)$n['id']===(int)$_GET['edit']&&$n['user_id']===$_SESSION['user_id'])$edit=$n;
?>
<?php page_header('Notes Organizer'); ?>
<div class="row g-3"><div class="col-lg-5"><div class="custom-card"><h5><?= $edit?'Edit Note':'Create Note' ?></h5><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=e($edit['id']??0)?>"><div class="mb-2"><input class="form-control" name="title" placeholder="Note title" value="<?=e($edit['title']??'')?>" required></div><div class="mb-2"><input class="form-control" name="subject" placeholder="Subject" value="<?=e($edit['subject']??'')?>"></div><div class="mb-2"><textarea class="form-control" rows="7" name="content" placeholder="Write your notes..." required><?=e($edit['content']??'')?></textarea></div><label class="mb-3"><input type="checkbox" name="pinned" <?=!empty($edit['pinned'])?'checked':''?>> Pin this note</label><br><button class="btn btn-theme">Save Note</button><?php if($edit):?> <a class="btn btn-soft" href="notes.php">Cancel</a><?php endif;?></form></div></div>
<div class="col-lg-7"><div class="custom-card"><div class="d-flex justify-content-between"><h5>My Notes</h5><span><?=count($mine)?> notes</span></div><form class="mb-3"><input class="form-control" name="q" value="<?=e($q)?>" placeholder="Search notes by title, subject or content"></form><?php foreach($mine as $n):?><article class="border rounded p-3 mb-2"><div class="d-flex justify-content-between"><strong><?=e($n['title'])?> <?=!empty($n['pinned'])?'📌':''?></strong><small><?=e($n['subject'])?></small></div><p class="mb-2" style="white-space:pre-wrap"><?=e($n['content'])?></p><div class="d-flex gap-2"><a class="btn btn-sm btn-soft" href="notes.php?edit=<?=e($n['id'])?>">Edit</a><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=e($n['id'])?>"><button class="btn btn-sm btn-outline-danger" name="action" value="delete">Delete</button></form></div></article><?php endforeach;?><?php if(!$mine):?><p class="text-muted">No notes found.</p><?php endif;?></div></div></div>
<?php page_footer(); ?>
