<?php require 'includes/auth.php'; include 'includes/header.php';?>
<section class="hero"><h1 class="fw-bold">Lost Something? Let's Help You Find It.</h1><p class="lead">One place for students to report and find lost belongings on campus.</p>
<a class="btn btn-light btn-lg m-1" href="report.php?type=Lost">Report Lost Item</a> <a class="btn btn-success btn-lg m-1" href="report.php?type=Found">Report Found Item</a></section>
<h3 class="mt-5 mb-3">Recently Reported</h3><?php cards(items("i.status='Active'",[],6));?>
<h3 class="mt-5 mb-3">Categories</h3><?php foreach(categories() as $c)echo '<a class="btn btn-outline-primary m-1" href="browse.php?category='.$c['id'].'">'.e($c['category_name']).'</a>';?>
<h3 class="mt-5 mb-3">How It Works</h3><div class="row g-3 text-center">
<?php foreach(['person-plus'=>'1. Register with your email','camera'=>'2. Report a lost or found item','envelope'=>'3. Contact the reporter and reunite'] as $icon=>$t)echo "<div class='col-md-4'><div class='box'><i class='bi bi-$icon fs-1 text-primary'></i><p>$t</p></div></div>";?>
</div><?php include 'includes/footer.php';?>
