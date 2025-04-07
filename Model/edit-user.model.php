<?php
require __DIR__."/../inc/db-connect.inc.php";
$id=(int) ($_GET['id']);
$full_name=$_POST['full_name'];
$username=$_POST['username'];
$password=$_POST['password'];



if(!empty($full_name) && !empty($username)){
  $stsm2=$pdo->prepare("SELECT `password` FROM `users` WHERE `id`=:id");
  $stsm2->bindValue(":id",$id);
  $stsm2->execute();
  $result=$stsm2->fetch();
  $password=!empty($password) ? password_hash($password,PASSWORD_DEFAULT) : $result['password'];
  
  $stsm=$pdo->prepare("UPDATE `users` SET `full_name`=:full_name, `username`=:username, `password`=:password WHERE `id`=:id");
  $stsm->bindValue(":full_name",$full_name);
  $stsm->bindValue(":username",$username);
  $stsm->bindValue(":password",$password);
  $stsm->bindValue(':id',$id);
  $stsm->execute();
  
  $em="user edited successfully";
  header("Location:../users.php?message=$em&id=$id");
}

