<?php
// Change these four values when you deploy
$host='localhost'; $name='campus_lost_found'; $user='root'; $pass='';
try{$pdo=new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}
catch(PDOException $x){exit('Database connection failed. Check config/db.php');}
