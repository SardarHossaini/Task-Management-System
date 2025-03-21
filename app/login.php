<?php
session_start();
require __DIR__."/../inc/all.inc.php";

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
  // $password=password_hash($password,PASSWORD_DEFAULT);
  
  if(empty($username)){
    $em="user name is required";
    header("Location: ../login.php?error=$em");
    exit();
  }else if(empty($password)){
    $em="password is required";
    header("Location: ../login.php?error=$em");
    exit();
  }else{
    
    $stsm=$pdo->prepare("SELECT * FROM `users` WHERE username=:username");
    $stsm->bindValue(':username',$username);
    $stsm->execute();
    
    
    if($stsm->rowCount()==1){
      $user=$stsm->fetch();
      $usernameDB=$user['username'];
      $passwordDB=$user['password'];
      $role=$user['role'];
      $id=$user['id'];
      var_dump($username);
      var_dump($usernameDB);
      if($username === $usernameDB){
        echo "yes";
      }else{
        echo "NO";
      }

      if($username === $usernameDB){
        if(password_verify($password, $passwordDB)){
          if($role=="admin"){

            $_SESSION['role']=$role;
            $_SESSION['id']=$id;
            $_SESSION['username']=$usernameDB;
            header("Location: ../index.php");

          }else if($role=="employee"){

            $_SESSION['role']=$role;
            $_SESSION['id']=$id;
            $_SESSION['username']=$usernameDB;
            header("Location: ../index.php");

          }else{
            $em="Unknown error occurred";
            header("Location: ../login.php?error=$em");
            exit();
          }
        }else{
          $em="Incorrect username or password";
          header("Location: ../login.php?error=$em");
          exit();
        }
      }else{
        $em="Incorrect username or password";
        header("Location: ../login.php?error=$em");
        exit();
      }
    }else{
      $em="Incorrect username or password";
      header("Location: ../login.php?error=$em");
      exit();
    }
  }


}else{
  $em="Unknown error occurred";
  header("Location: ../login.php?error=$em");
  exit();
}