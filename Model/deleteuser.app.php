<?php
require_once __DIR__."/../inc/db-connect.inc.php";
$id=(int) ($_GET['id'] ?? "");

$stms=$pdo->prepare("DELETE FROM `users` WHERE `id`=:id");
$stms->bindValue(':id',$id);
$stms->execute();

$em="user delete successfully";
header("Location:../users.php?message=$em");
