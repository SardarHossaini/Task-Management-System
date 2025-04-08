<?php

function get_all_users($pdo){
  $stsm=$pdo->prepare("SELECT * FROM `users` WHERE `role` = 'employee' ORDER BY `id` DESC");
  $stsm->execute();
  if($stsm->rowCount()>0){
    $results=$stsm->fetchAll(PDO::FETCH_ASSOC);
  }else{
    $results=0;
  }
  return $results;
}
function get_user_into($id){
  global $pdo;
  $stsm=$pdo->prepare("SELECT * FROM `users` WHERE `id`=:id");
  $stsm->bindValue(':id',$id);
  $stsm->execute();
  $result=$stsm->fetch();
  return $result;
}

function get_all_tasks($pdo){
  $stsm=$pdo->prepare("SELECT * FROM `tasks` ORDER BY `id` DESC");
  $stsm->execute();
  if($stsm->rowCount()>0){
    $results=$stsm->fetchAll(PDO::FETCH_ASSOC);
  }else{
    $results=0;
  }
  return $results;
}

function get_all_tasks_due_today($pdo){
  $stsm=$pdo->prepare("SELECT * FROM `tasks` WHERE `due_date` = CURRENT_DATE AND `status` != 'completed' ORDER BY `id` DESC");
  $stsm->execute();
  if($stsm->rowCount()>0){
    $results=$stsm->fetchAll(PDO::FETCH_ASSOC);
  }else{
    $results=0;
  }
  return $results;
}

function get_all_tasks_overdue($pdo){
  $stsm=$pdo->prepare("SELECT * FROM `tasks` WHERE `due_date` < CURRENT_DATE and `due_date`<>'0000-00-00' AND `status` != 'completed' ORDER BY `id` DESC");
  $stsm->execute();
  if($stsm->rowCount()>0){
    $results=$stsm->fetchAll(PDO::FETCH_ASSOC);
  }else{
    $results=0;
  }
  return $results;
}

function get_all_tasks_no_deadline($pdo){
  $stsm=$pdo->prepare("SELECT * FROM `tasks` WHERE `due_date` IS NULL OR `due_date`='0000-00-00' AND `status` != 'completed' ORDER BY `id` DESC");
  $stsm->execute();
  if($stsm->rowCount()>0){
    $results=$stsm->fetchAll(PDO::FETCH_ASSOC);
  }else{
    $results=0;
  }
  return $results;
}

function get_task($id){
  global $pdo;
  $stsm=$pdo->prepare("SELECT * FROM `tasks` WHERE `id`=:id");
  $stsm->bindValue(':id',$id);
  $stsm->execute();
  if($stsm->rowCount()>0){
    $result=$stsm->fetch();
  }else{
    $result=0;
  }
  return $result; 
}
function get_all_tasks_by_Id($id){
  global $pdo;
  $stsm=$pdo->prepare("SELECT * FROM `tasks` WHERE assigned_to=:id  ORDER BY `id` DESC");
  $stsm->bindValue(':id',$id);
  $stsm->execute();
  if($stsm->rowCount()>0){
    $results=$stsm->fetchAll(PDO::FETCH_ASSOC);
  }else{
    $results=0;
  }
  return $results;
}

function get_tasks_status($status){
  global $pdo;
  $stsm=$pdo->prepare("SELECT COUNT(*) AS 'count' FROM `tasks` WHERE `status`=:status");
  $stsm->bindValue(':status',$status);
  $stsm->execute();
  if($stsm->rowCount()>0){
    $result=$stsm->fetch();
  }else{
    $result=0;
  }
  return $result;
}
function get_tasks_status_by_id($status,$id){
  global $pdo;
  $stsm=$pdo->prepare("SELECT COUNT(*) AS 'count' FROM `tasks` WHERE `status`=:status AND assigned_to=:id");
  $stsm->bindValue(':status',$status);
  $stsm->bindValue(':id',$id);
  $stsm->execute();
  if($stsm->rowCount()>0){
    $result=$stsm->fetch();
  }else{
    $result=0;
  }
  return $result;
}

function get_my_tasks_due_today($id){
  global $pdo;
  $stsm=$pdo->prepare("SELECT * FROM `tasks` WHERE `due_date` = CURRENT_DATE AND `status` != 'completed' AND assigned_to=:id");
  $stsm->bindValue(':id',$id);
  $stsm->execute();
  return $stsm->rowCount();
}

function get_my_tasks_overdue($id){
  global $pdo;
  $stsm=$pdo->prepare("SELECT * FROM `tasks` WHERE `due_date` < CURRENT_DATE and `due_date`<>'0000-00-00' AND `status` != 'completed' AND assigned_to=:id");
  $stsm->bindValue(':id',$id);
  $stsm->execute();
  return $stsm->rowCount();
}

function get_my_tasks_no_deadline($id){
  global $pdo;
  $stsm=$pdo->prepare("SELECT * FROM `tasks` WHERE `due_date` IS NULL OR `due_date`='0000-00-00' AND `status` != 'completed' AND assigned_to=:id");
  $stsm->bindValue(':id',$id);
  $stsm->execute();
  return $stsm->rowCount();
}