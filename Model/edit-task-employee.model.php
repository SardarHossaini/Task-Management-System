<?php

require __DIR__."/../inc/db-connect.inc.php";
$id=(int) ($_GET['id'] ?? "");
$status=$_POST['status'];
var_dump($status);

if(!empty($id) && !empty($status)){
  $stsm=$pdo->prepare("UPDATE `tasks` SET `status`=:status WHERE `id`=:id");
  $stsm->bindValue(":status",$status);
  $stsm->bindValue(':id',$id);
  $stsm->execute();
  
  $em="task updated successfully";
  header("Location: ../my-tasks.php?message=$em");
}