<?php require 'includes/auth.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $u=q('SELECT * FROM users WHERE email=?',[trim((string)($_POST['email']??''))])->fetch();
 if($u&&password_verify((string)($_POST['password']??''),$u['password'])){
  session_regenerate_id(true);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role']];
  go($u['role']==='admin'?'admin/dashboard.php':'my-reports.php');
 }
 $error='Wrong email or password.';
}
include 'includes/header.php';?>
<form method="post" class="box narrow"><h2>Login</h2><?=csrf()?>
<?php if(isset($_GET['registered']))echo '<div class="alert alert-success">Account created. Please log in.</div>';if($error)echo "<div class='alert alert-danger'>$error</div>";?>
<input type="email" class="form-control mb-3" name="email" placeholder="Email address" required>
<input type="password" class="form-control mb-3" name="password" placeholder="Password" required>
<button class="btn btn-primary w-100">Log in</button></form><?php include 'includes/footer.php';?>
