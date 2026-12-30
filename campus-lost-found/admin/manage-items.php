<?php require '../includes/auth.php'; need_admin(); include '../includes/header.php';
echo '<h2>Manage Reports</h2>';$list=items('1',[],1000);$mine=false;include '../includes/table.php';include '../includes/footer.php';
