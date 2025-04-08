<?php
session_start();
if(isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role']=="employee"){
  require __DIR__."/inc/all.inc.php";
  $rouls=[
    'title'=>"edit-profile",
    'active'=>'profile',
    'style'=>'style',
    'user'=>$_SESSION['role'],
    "username"=>$_SESSION['username']
  ];
  render("edit-profile",$rouls);
}else{
  $em="First Login";
  header("Location: ../login.php?error=$em");
  exit();

}