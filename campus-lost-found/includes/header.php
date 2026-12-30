<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Campus Lost &amp; Found</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?=$base?>assets/css/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-dark"><div class="container">
<a class="navbar-brand fw-bold" href="<?=$base?>index.php"><i class="bi bi-search-heart"></i> Campus Lost &amp; Found</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><div class="navbar-nav ms-auto">
<?php $links=['index.php'=>'Home','browse.php'=>'Browse Items','report.php'=>'Report Item'];
if(me()){$links['my-reports.php']='My Reports';if(me()['role']==='admin')$links['admin/dashboard.php']='Admin';$links['logout.php']='Logout';}else{$links['login.php']='Login';$links['register.php']='Register';}
foreach($links as $u=>$t)echo "<a class='nav-link' href='$base$u'>$t</a>";?>
</div></div></div></nav><main class="container py-4">
