<?php require 'includes/auth.php';
$i=items('i.id=?',[(int)($_GET['id']??0)])[0]??null;
if(!$i){http_response_code(404);}
include 'includes/header.php';
if(!$i){echo '<h3>Item not found.</h3>';include 'includes/footer.php';exit;}?>
<div class="row g-4"><div class="col-md-6"><?=photo($i,'big')?></div><div class="col-md-6"><div class="box">
<?=badge($i['type'])?> <span class="badge bg-secondary"><?=e($i['status'])?></span><h2 class="mt-2"><?=e($i['title'])?></h2><p><?=nl2br(e($i['description']))?></p>
<p><b>Category:</b> <?=e($i['category_name'])?><br><b>Location:</b> <?=e($i['location'])?><br><b>Date:</b> <?=e($i['item_date'])?></p>
<?php if(!me()):?><a class="btn btn-primary" href="login.php">Log in to contact the reporter</a>
<?php else:?><p><b>Reported by:</b> <?=e($i['name'])?></p>
<?php if($i['user_id']!=me()['id']&&$i['status']==='Active'):?><a class="btn btn-primary" href="mailto:<?=e($i['email'])?>?subject=<?=rawurlencode('Campus Lost & Found: '.$i['title'])?>">Email reporter</a><p class="small mt-2">Or write to <?=e($i['email'])?></p><?php endif; endif;?>
</div></div></div><?php include 'includes/footer.php';?>
