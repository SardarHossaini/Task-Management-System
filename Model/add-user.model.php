<?php
require __DIR__."/../inc/db-connect.inc.php";
$full_name=$_POST['full_name'];
$username=$_POST['username'];
$password=$_POST['password'];

if(!empty($full_name) && !empty($username) && !empty($password)){
  $stsm=$pdo->prepare("INSERT INTO `users` ( `full_name`, `username`, `password`) VALUES ( :full_name, :username, :password)");
  $stsm->bindValue(":full_name",$full_name);
  $stsm->bindValue(":username",$username);
  $stsm->bindValue(":password",$password);
  $stsm->execute();
  $em="user added successfully";
  header("Location:../users.php?message=$em");
}