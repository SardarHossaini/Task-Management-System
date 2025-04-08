<?php
require __DIR__."/../inc/db-connect.inc.php";
$id=(int) ($_GET['id']);
$full_name=$_POST['full_name'];
$username=$_POST['username'];
$password=$_POST['password'];
$confirm_password=$_POST['confirm-password'];

if(empty($full_name)){
  $em="full-name is required";
  header("Location: ../edit-profile.php?error=$em");
  exit();
}elseif(empty($username)){
  $em="user-name is required";
  header("Location: ../edit-profile.php?error=$em");
  exit();
}elseif(empty($password)){
  $em="password is required";
  header("Location: ../edit-profile.php?error=$em");
  exit();
}elseif(empty($confirm_password)){
  $em="confimr password is required";
  header("Location: ../edit-profile.php?error=$em");
  exit();
}else{
  if($password==$confirm_password){
    $password=password_hash($password,PASSWORD_DEFAULT);
    $stsm=$pdo->prepare("UPDATE `users` SET full_name=:full_name, username=:username, password=:password WHERE id=:id");
    $stsm->bindValue(":full_name",$full_name);
    $stsm->bindValue(":username",$username);
    $stsm->bindValue(":password",$password);
    $stsm->bindValue(':id',$id);
    $stsm->execute();
    $em="data updated successfully";
    header("Location:../profile.php?message=$em");
  }else{
    $em="New password and confirm password do not match";
    header("Location: ../edit-profile.php?error=$em");
    exit();
  }
}
