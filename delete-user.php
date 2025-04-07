<?php
session_start();
if(isset($_SESSION['role']) && isset($_SESSION['id'])){
  require __DIR__."/inc/all.inc.php";
  $rouls=[
    'title'=>"Manage Users",
    'style'=>'style',
    'style2'=>'delete',
    'active'=>'user',
    'user'=>$_SESSION['role'],
    "username"=>$_SESSION['username']
  ];
  render("delete-user",$rouls);
}else{
  $em="First Login";
  header("Location: ../login.php?error=$em");
  exit();

}