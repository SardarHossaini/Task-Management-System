<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form action="test.php" method="POST">
    <p>username</p>
    <input type="text" name="username">
    <p>Password</p>
    <input type="password" name="password"><br>
    <input type="submit" value="Submit">
  </form>
</body>
</html>

<?php

$username=$_POST['username'];
$password=$_POST['password'];

setcookie('username',$username,time()+(86400),'localhost:4000/test.php');
setcookie('password',$password,time()+(86400),'localhost:4000/test.php');