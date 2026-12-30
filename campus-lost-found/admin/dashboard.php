<?php require '../includes/auth.php'; need_admin(); include '../includes/header.php';
$stats=['Total Students'=>"users WHERE role='student'",'Total Lost'=>"items WHERE type='Lost'",'Total Found'=>"items WHERE type='Found'",'Active Reports'=>"items WHERE status='Active'",'Returned Items'=>"items WHERE status='Returned'"];
echo '<h2>Admin Dashboard</h2><div class="row g-3 mb-4">';
foreach($stats as $t=>$from)echo "<div class='col-6 col-lg'><div class='box stat'><b>".q("SELECT COUNT(*) FROM $from")->fetchColumn()."</b>$t</div></div>";
echo '</div><a class="btn btn-primary" href="manage-items.php">Manage Reports</a> <a class="btn btn-outline-primary" href="manage-users.php">Manage Users</a><h4 class="mt-4">Latest Reports</h4>';
$list=items('1',[],5);$mine=false;include '../includes/table.php';include '../includes/footer.php';
