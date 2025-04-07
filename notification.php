<?php
session_start();
if(isset($_SESSION['role']) && isset($_SESSION['id'])){
  require __DIR__."/inc/all.inc.php";
  $rouls=[
    'title'=>"Notification",
    'active'=>'notification',
    'style'=>'style',
    'user'=>$_SESSION['role'],
    "username"=>$_SESSION['username']
  ];
  render("notification",$rouls);
}else{
  $em="First Login";
  header("Location: ../login.php?error=$em");
  exit();

}