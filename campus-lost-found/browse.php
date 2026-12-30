<?php require 'includes/auth.php';
$s=trim((string)($_GET['search']??''));$cat=(int)($_GET['category']??0);$type=$_GET['type']??'';
$w="i.status='Active'";$p=[];
if($s!==''){$w.=' AND i.title LIKE ?';$p[]="%$s%";}
if($cat){$w.=' AND i.category_id=?';$p[]=$cat;}
if($type==='Lost'||$type==='Found'){$w.=' AND i.type=?';$p[]=$type;}
include 'includes/header.php';?>
<h2>Browse Items</h2><form class="box row g-2 mb-4 mx-0">
<div class="col-md-5"><input class="form-control" name="search" placeholder="Search by item name" value="<?=e($s)?>"></div>
<div class="col-md-3"><select class="form-select" name="category"><option value="0">All categories</option><?php foreach(categories() as $c)echo "<option value='{$c['id']}'".($cat==$c['id']?' selected':'').'>'.e($c['category_name']).'</option>';?></select></div>
<div class="col-md-2"><select class="form-select" name="type"><option value="">Lost &amp; Found</option><?php foreach(['Lost','Found'] as $t)echo '<option'.($type===$t?' selected':'').">$t</option>";?></select></div>
<div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div></form>
<?php cards(items($w,$p)); include 'includes/footer.php';?>
