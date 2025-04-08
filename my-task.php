<?php
session_start();
if(isset($_SESSION['role']) && isset($_SESSION['id'])){
  require __DIR__."/inc/all.inc.php";
  $rouls=[
    'title'=>"my-tasks",
    'active'=>'my-tasks',
    'style'=>'style',
    'user'=>$_SESSION['role'],
    "username"=>$_SESSION['username']
  ];
  render("my-tasks",$rouls);
}else{
  $em="First Login";
  header("Location: ../login.php?error=$em");
  exit();
}