<?php require 'includes/auth.php'; need_login();
if($_SERVER['REQUEST_METHOD']!=='POST')go('index.php');
$do=$_POST['do']??'';$id=(int)($_POST['id']??0);$admin=me()['role']==='admin';
function remove_image($f){if($f)@unlink(__DIR__.'/uploads/'.$f);}
if($do==='delete_user'){need_admin();
 $imgs=q("SELECT i.image FROM items i JOIN users u ON u.id=i.user_id WHERE u.id=? AND u.role='student'",[$id])->fetchAll();
 q("DELETE FROM users WHERE id=? AND role='student'",[$id]);foreach($imgs as $r)remove_image($r['image']);
 go('admin/manage-users.php');}
$item=q('SELECT * FROM items WHERE id=?',[$id])->fetch();
// Students may only touch their own reports
if(!$item||(!$admin&&$item['user_id']!=me()['id'])){http_response_code(403);exit('Not allowed');}
if($do==='delete'){q('DELETE FROM items WHERE id=?',[$id]);remove_image($item['image']);}
if($do==='returned')q("UPDATE items SET status='Returned' WHERE id=?",[$id]);
if($do==='activate')q("UPDATE items SET status='Active' WHERE id=?",[$id]);
go($admin&&($_POST['from']??'')!=='mine'&&$item['user_id']!=me()['id']?'admin/manage-items.php':'my-reports.php');
