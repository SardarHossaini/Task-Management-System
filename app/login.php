<?php

if(isset($_POST['username']) && isset($_POST['password']))
{
  function validate_input($data){
    $data= trim($data);
    $data=stripslashes($data);
    $data=htmlspecialchars($data);
    return $data;
  }
  $username=validate_input($_POST['username']);
  $password=validate_input($_POST['password']);

  if(empty($username)){
    $em="user name is required";
    header("Location: ../login.php?error=$em");
    exit();
  }else if(empty($password)){
    $em="password is required";
    header("Location: ../login.php?error=$em");
    exit();
  }


}else{
  $em="Unknown error occurred";
  header("Location: ../login.php?error=$em");
  exit();
}