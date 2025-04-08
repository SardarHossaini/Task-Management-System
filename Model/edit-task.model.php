<?php

require __DIR__."/../inc/db-connect.inc.php";
$id=(int) ($_GET['id'] ?? "");
$title=$_POST['title'];
$description=$_POST['description'];
$assigned_to=$_POST['assigned_to'] ;

var_dump($title);
var_dump($description);
var_dump($assigned_to);

if(!empty($title) && !empty($description)){
  $stsm=$pdo->prepare("UPDATE `tasks` SET `title`=:title, `description`=:description, `assigned_to`=:assigned_to WHERE `id`=:id");
  $stsm->bindValue(":title",$title);
  $stsm->bindValue(":description",$description);
  $stsm->bindValue(":assigned_to",$assigned_to);
  $stsm->bindValue(':id',$id);
  $stsm->execute();
  
  $em="task edited successfully";
  header("Location:../all-tasks.php?message=$em");
}