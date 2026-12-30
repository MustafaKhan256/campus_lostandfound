<?php require '../includes/auth.php'; need_admin(); include '../includes/header.php';?>
<h2>Manage Users</h2><div class="box table-responsive"><table class="table"><tr><th>Name</th><th>Email</th><th>Role</th><th></th></tr>
<?php foreach(q('SELECT * FROM users ORDER BY id DESC') as $u)echo '<tr><td>'.e($u['name']).'</td><td>'.e($u['email']).'</td><td>'.e($u['role']).'</td><td>'.($u['role']==='student'?act('delete_user',$u['id'],'Delete','danger'):'').'</td></tr>';?>
</table></div><?php include '../includes/footer.php';?>
