<?php

if(!empty($_POST['username']) && !empty($_POST['password']))
{
  var_dump($_POST);
}else{
  header("Location: ../index.php");
  exit();
}