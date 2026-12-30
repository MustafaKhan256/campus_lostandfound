<?php require_once 'includes/auth.php'; need_login();
$id=(int)($editId??0);
$item=['type'=>($_GET['type']??'')==='Found'?'Found':'Lost','title'=>'','category_id'=>'','description'=>'','location'=>'','item_date'=>'','image'=>null];
if($id){$item=q('SELECT * FROM items WHERE id=? AND user_id=?',[$id,me()['id']])->fetch();if(!$item){http_response_code(403);exit('You cannot edit this report.');}}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 foreach(['type','title','category_id','description','location','item_date'] as $f)$item[$f]=trim((string)($_POST[$f]??''));
 if(in_array('',[$item['title'],$item['description'],$item['location'],$item['item_date']],true))$errors[]='Please fill in all fields.';
 if(!in_array($item['type'],['Lost','Found'],true))$errors[]='Choose Lost or Found.';
 if(strlen($item['title'])>150||strlen($item['location'])>150)$errors[]='Name and location must be under 150 characters.';
 if(!q('SELECT 1 FROM categories WHERE id=?',[$item['category_id']])->fetch())$errors[]='Choose a category.';
 $d=DateTime::createFromFormat('Y-m-d',$item['item_date']);
 if(!$d||$d->format('Y-m-d')!==$item['item_date']||$item['item_date']>date('Y-m-d',strtotime('+1 day')))$errors[]='Enter a valid date that is not in the future.';
 $f=$_FILES['image']??null;$old=$item['image'];
 if(!$errors&&$f&&$f['error']!==UPLOAD_ERR_NO_FILE){
  $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
  $mime=$f['error']===0?mime_content_type($f['tmp_name']):'';
  if(!isset($types[$mime])||$f['size']>2*1024*1024)$errors[]='Image must be JPG, PNG or WEBP and at most 2 MB.';
  else{$new=bin2hex(random_bytes(12)).'.'.$types[$mime];
   if(move_uploaded_file($f['tmp_name'],__DIR__."/uploads/$new"))$item['image']=$new;else $errors[]='Upload failed. Check the uploads folder.';}
 }
 if(!$errors){
  $v=[$item['category_id'],$item['title'],$item['description'],$item['type'],$item['location'],$item['item_date'],$item['image']];
  if($id){q('UPDATE items SET category_id=?,title=?,description=?,type=?,location=?,item_date=?,image=? WHERE id=? AND user_id=?',[...$v,$id,me()['id']]);if($old&&$old!==$item['image'])@unlink(__DIR__."/uploads/$old");}
  else q('INSERT INTO items(category_id,title,description,type,location,item_date,image,user_id) VALUES(?,?,?,?,?,?,?,?)',[...$v,me()['id']]);
  go('my-reports.php');
 }
}
include 'includes/header.php';?>
<form method="post" enctype="multipart/form-data" class="box narrow"><h2><?=$id?'Edit':'New'?> Report</h2><?=csrf()?>
<?php foreach($errors as $x)echo '<div class="alert alert-danger">'.e($x).'</div>';?>
<label class="form-label">Report type</label><select class="form-select mb-3" name="type"><?php foreach(['Lost','Found'] as $t)echo '<option'.($item['type']===$t?' selected':'').">$t</option>";?></select>
<label class="form-label">Item name</label><input class="form-control mb-3" name="title" maxlength="150" required value="<?=e($item['title'])?>">
<label class="form-label">Category</label><select class="form-select mb-3" name="category_id" required><option value="">Choose</option><?php foreach(categories() as $c)echo "<option value='{$c['id']}'".($item['category_id']==$c['id']?' selected':'').'>'.e($c['category_name']).'</option>';?></select>
<label class="form-label">Description</label><textarea class="form-control mb-3" name="description" rows="4" required><?=e($item['description'])?></textarea>
<label class="form-label">Location</label><input class="form-control mb-3" name="location" maxlength="150" required value="<?=e($item['location'])?>">
<label class="form-label">Date lost or found</label><input type="date" class="form-control mb-3" name="item_date" max="<?=date('Y-m-d')?>" required value="<?=e($item['item_date'])?>">
<label class="form-label">Photo (optional, max 2 MB)</label><input type="file" class="form-control mb-3" name="image" accept="image/jpeg,image/png,image/webp">
<button class="btn btn-primary w-100">Save Report</button></form><?php include 'includes/footer.php';?>
