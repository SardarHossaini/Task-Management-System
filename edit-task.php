<?php
session_start();
if(isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role']=="admin"){
  require __DIR__."/inc/all.inc.php";
  $rouls=[
    'title'=>"edit-tasks",
    'active'=>'tasks',
    'style'=>'style',
    'user'=>$_SESSION['role'],
    "username"=>$_SESSION['username']
  ];
  render("edit-task",$rouls);
}else{
  $em="First Login";
  header("Location: ../login.php?error=$em");
  exit();
}