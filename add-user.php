<?php
session_start();
if(isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role']=="admin"){
  require __DIR__."/inc/all.inc.php";
  $rouls=[
    'title'=>"add-user",
    'style'=>'style',
    'active'=>'user',
    'user'=>$_SESSION['role'],
    "username"=>$_SESSION['username']
  ];
  render("add-user",$rouls);
}else{
  $em="First Login";
  header("Location: ../login.php?error=$em");
  exit();

}