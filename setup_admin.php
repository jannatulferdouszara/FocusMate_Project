<?php
require 'config.php';
$users=read_json(USERS_FILE);
$hasAdmin=(bool)array_filter($users,fn($u)=>($u['role']??'')==='admin');
$message='';
if($_SERVER['REQUEST_METHOD']==='POST' && !$hasAdmin){
 verify_csrf(); $name=trim($_POST['name']??'Administrator'); $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8) $message='Enter a valid email and password (at least 8 characters).';
 else { foreach($users as $u) if(strtolower($u['email'])===$email) $message='This email already exists.';
 if(!$message){$users[]=['id'=>next_id($users),'name'=>$name,'email'=>$email,'password'=>password_hash($pass,PASSWORD_DEFAULT),'role'=>'admin','approved'=>true,'active'=>true,'verified'=>true,'created_at'=>date('Y-m-d H:i:s')];write_json(USERS_FILE,$users);$message='Admin created. Delete setup_admin.php now, then log in.';$hasAdmin=true;}}
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Initial Admin Setup</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light"><div class="container py-5" style="max-width:560px"><div class="card p-4"><h2>FocusMate – Admin Setup</h2><?php if($message):?><div class="alert alert-info"><?=e($message)?></div><?php endif;?><?php if(!$hasAdmin):?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="mb-3"><label class="form-label">Admin name</label><input class="form-control" name="name" required></div><div class="mb-3"><label class="form-label">Admin email</label><input class="form-control" type="email" name="email" required></div><div class="mb-3"><label class="form-label">Password (8+ characters)</label><input class="form-control" type="password" name="password" minlength="8" required></div><button class="btn btn-primary">Create Admin</button></form><?php else:?><p>Admin account already exists. Delete this setup file.</p><?php endif;?></div></div></body></html>
