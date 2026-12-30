<?php
session_start();
require __DIR__.'/../config/db.php';
$base=basename(dirname($_SERVER['SCRIPT_NAME']))==='admin'?'../':'';
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function q($sql,$p=[]){global $pdo;$s=$pdo->prepare($sql);$s->execute($p);return $s;}
function me(){return $_SESSION['user']??null;}
function go($u){header("Location: $u");exit;}
function need_login(){global $base;if(!me())go($base.'login.php');}
function need_admin(){need_login();if(me()['role']!=='admin'){http_response_code(403);exit('Admins only');}}
// CSRF token stops other websites from submitting forms as you
$_SESSION['csrf']??=bin2hex(random_bytes(16));
function csrf(){return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??'')))exit('Form expired or file too large. Go back, refresh and try again.');
function categories(){return q('SELECT * FROM categories ORDER BY id')->fetchAll();}
function items($where,$p=[],$limit=200){return q("SELECT i.*,c.category_name,u.name,u.email FROM items i JOIN categories c ON c.id=i.category_id JOIN users u ON u.id=i.user_id WHERE $where ORDER BY i.created_at DESC,i.id DESC LIMIT ".(int)$limit,$p)->fetchAll();}
function photo($i,$cls='photo'){global $base;return $i['image']?'<img class="'.$cls.'" src="'.$base.'uploads/'.e($i['image']).'" alt="'.e($i['title']).'">':'<div class="'.$cls.' noimg"><i class="bi bi-image"></i></div>';}
function badge($t){return '<span class="badge '.($t==='Lost'?'bg-danger':'bg-success').'">'.e($t).'</span>';}
function cards($list){if(!$list){echo '<p class="text-muted">No items found.</p>';return;}echo '<div class="row g-4">';foreach($list as $i)echo '<div class="col-sm-6 col-lg-4"><div class="card h-100">'.photo($i).'<div class="card-body">'.badge($i['type']).'<h5 class="mt-2">'.e($i['title']).'</h5><p class="small text-muted">'.e($i['category_name']).'<br><i class="bi bi-geo-alt"></i> '.e($i['location']).'<br><i class="bi bi-calendar"></i> '.e($i['item_date']).'</p><a class="btn btn-primary btn-sm" href="item-details.php?id='.$i['id'].'">View Details</a></div></div></div>';echo '</div>';}
// A button that sends a POST request to action.php
function act($do,$id,$label,$cls){global $base;return '<form method="post" action="'.$base.'action.php" class="d-inline">'.csrf().'<input type="hidden" name="do" value="'.$do.'"><input type="hidden" name="id" value="'.(int)$id.'"><button class="btn btn-sm btn-'.$cls.'"'.(strpos($do,"delete")===0?' data-confirm="Delete permanently?"':'').'>'.$label.'</button></form> ';}
