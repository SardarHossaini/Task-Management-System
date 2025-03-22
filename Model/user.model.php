<?php

function get_all_users($pdo){
  $stsm=$pdo->prepare("SELECT * FROM `users` WHERE `role` = 'employee'");
  $stsm->execute();
  if($stsm->rowCount()>0){
    $results=$stsm->fetchAll(PDO::FETCH_ASSOC);
  }else{
    $results=0;
  }
  return $results;
}