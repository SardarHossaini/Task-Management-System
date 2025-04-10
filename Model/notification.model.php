<?php

function get_all_my_notifications($id){
  global $pdo;
  $stsm=$pdo->prepare("SELECT * FROM `notifications` WHERE recipient=:id");
  $stsm->bindValue(":id",$id);
  $stsm->execute();
  if($stsm->rowCount()>0){
    $notifications=$stsm->fetchAll(PDO::FETCH_ASSOC);
  }else{
    $notifications=0;
  }
  return $notifications;
}