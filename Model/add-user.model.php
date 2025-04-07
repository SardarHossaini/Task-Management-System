<?php
require __DIR__."/../inc/db-connect.inc.php";
$full_name=$_POST['full_name'];
$username=$_POST['username'];
$password=$_POST['password'];
$password=password_hash($password,PASSWORD_DEFAULT);


if(!empty($full_name) && !empty($username) && !empty($password)){
  $stsm2=$pdo->prepare("SELECT * FROM `users`");
  $stsm2->execute();
  $results=$stsm2->fetchAll(PDO::FETCH_ASSOC);


  foreach($results as $result)
  {
    if($result['username']==$username){
      $em="This username is exist";
      header("Location: ../add-user.php?error=$em");
      exit();
    }
  }

  $stsm=$pdo->prepare("INSERT INTO `users` ( `full_name`, `username`, `password`) VALUES ( :full_name, :username, :password)");
  $stsm->bindValue(":full_name",$full_name);
  $stsm->bindValue(":username",$username);
  $stsm->bindValue(":password",$password);
  $stsm->execute();
  $em="user added successfully";
  header("Location:../users.php?message=$em");
}elseif(empty($full_name)){
  $em="full-name is required";
  header("Location: ../add-user.php?error=$em");
  exit();
}elseif(empty($username)){
  $em="user-name is required";
  header("Location: ../add-user.php?error=$em");
  exit();
}else{
  $em="password is required";
  header("Location: ../add-user.php?error=$em");
  exit();
}