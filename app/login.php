<?php

if(!empty($_POST['username']) && !empty($_POST['password']))
{
  function validate_input($data){
    $data= trim($data);
    $data=stripslashes($data);
    $data=htmlspecialchars($data);
    return $data;
  }
  $username=validate_input($_POST['username']);
  var_dump($_POST);

}else{
  $em="Please fill the blank";
  header("Location: ../login.php?error=$em");
  exit();
}