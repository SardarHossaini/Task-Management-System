<?php
session_start();
if(isset($_SESSION['role']) && isset($_SESSION['id'])){
  require __DIR__."/inc/all.inc.php";
  $rouls=[
    'user'=>$_SESSION['role'],
    "username"=>$_SESSION['username']
  ];
  render("index",$rouls);
}else{
  $em="First Login";
  header("Location: ../login.php?error=$em");
  exit();
}



