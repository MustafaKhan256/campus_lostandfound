<?php require 'includes/auth.php';
$errors=[];$n=trim((string)($_POST['name']??''));$m=strtolower(trim((string)($_POST['email']??'')));
if($_SERVER['REQUEST_METHOD']==='POST'){
 $pw=(string)($_POST['password']??'');
 if($n===''||strlen($n)>100)$errors[]='Enter your full name.';
 if(!filter_var($m,FILTER_VALIDATE_EMAIL)||strlen($m)>150)$errors[]='Enter a valid email.';
 elseif(q('SELECT 1 FROM users WHERE email=?',[$m])->fetch())$errors[]='That email is already registered.';
 if(strlen($pw)<8)$errors[]='Password needs at least 8 characters.';
 if($pw!==($_POST['confirm']??''))$errors[]='Passwords do not match.';
 if(!$errors){q('INSERT INTO users(name,email,password) VALUES(?,?,?)',[$n,$m,password_hash($pw,PASSWORD_DEFAULT)]);go('login.php?registered=1');}
}
include 'includes/header.php';?>
<form method="post" class="box narrow"><h2>Register</h2><?=csrf()?><?php foreach($errors as $x)echo '<div class="alert alert-danger">'.e($x).'</div>';?>
<input class="form-control mb-3" name="name" placeholder="Full name" required value="<?=e($n)?>">
<input type="email" class="form-control mb-3" name="email" placeholder="Email address" required value="<?=e($m)?>">
<input type="password" class="form-control mb-3" name="password" placeholder="Password (8+ characters)" minlength="8" required>
<input type="password" class="form-control mb-3" name="confirm" placeholder="Confirm password" required>
<button class="btn btn-primary w-100">Create account</button></form><?php include 'includes/footer.php';?>
