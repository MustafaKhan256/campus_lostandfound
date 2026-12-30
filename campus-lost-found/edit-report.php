<?php $editId=(int)($_GET['id']??0); if(!$editId){header('Location: my-reports.php');exit;} require 'report.php';
