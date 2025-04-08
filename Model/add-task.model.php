<?php

require __DIR__."/../inc/db-connect.inc.php";

$title=$_POST['title'];
$description=$_POST['description'];
$assigned_to=(int) $_POST['assigned_to'];
$due_date=date($_POST['due_date']);


if(!empty($title) && !empty($description) && !empty($assigned_to)){

  $stsm=$pdo->prepare("INSERT INTO `tasks` ( `title`, `description`, `assigned_to`,`due_date`) VALUES ( :title, :description, :assigned_to,:due_date)");
  $stsm->bindValue(":title",$title);
  $stsm->bindValue(":description",$description);
  $stsm->bindValue(":assigned_to",$assigned_to);
  $stsm->bindValue(":due_date",$due_date);
  $stsm->execute();
  $em="user added successfully";
  header("Location:../create-task.php?message=$em");
}elseif(empty($title)){
  $em="title is required";
  header("Location: ../create-task.php?error=$em");
  exit();
}elseif(empty($description)){
  $em="description is required";
  header("Location: ../create-task.php?error=$em");
  exit();
}elseif(empty($due_date)){
  $em="Due Date is required";
  header("Location: ../create-task.php?error=$em");
  exit();
}else{
  $em="assigned to one user";
  header("Location: ../create-task.php?error=$em");
  exit();
}