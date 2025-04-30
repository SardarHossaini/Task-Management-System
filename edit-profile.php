<?php
session_start();
if(isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role']=="employee"){
  require __DIR__."/inc/all.inc.php";
  require __DIR__."/Model/notification.model.php";
  $notifications=get_all_my_notifications($_SESSION['id']);
  $rouls=[
    'title'=>"edit-profile",
    'active'=>'profile',
    'style'=>'style',
    'user'=>$_SESSION['role'],
    "username"=>$_SESSION['username'],
    "notifications"=>$notifications
  ];
  render("edit-profile",$rouls);
}else{
  $em="First Login";
  header("Location: ../login.php?error=$em");
  exit();

}