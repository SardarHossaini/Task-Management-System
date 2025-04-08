<?php

require __DIR__."/../inc/db-connect.inc.php";
$id=(int) ($_GET['id']);

if(!empty($id)){
  $stsm=$pdo->prepare("DELETE FROM `tasks` WHERE `id`=:id");
  $stsm->bindValue(":id",$id);
  $stsm->execute();

  $em="user added successfully";
  header("Location:../all-tasks.php?message=$em");
}

