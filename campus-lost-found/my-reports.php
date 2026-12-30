<?php require 'includes/auth.php'; need_login(); include 'includes/header.php';
echo '<h2>My Reports</h2>';$list=items('i.user_id=?',[me()['id']]);$mine=true;include 'includes/table.php';include 'includes/footer.php';
