<?php

try{
  $pdo=new PDO('mysql:host=localhost;dbname=school','root','',[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION
  ]);
}catch(PDOException $e){
  echo "A problem occured with the database connection...";
  die();
}


$username=$_POST['username'];
$password=$_POST['password'];

$sql='
  SELECT * FROM user 
  WHERE username=:username AND password=:password
';
$stsm=$pdo->prepare($sql);
$stsm->bindValue(':username',$username);
$stsm->bindValue(':password',$password);
$stsm->execute();
$result=$stsm->fetch(PDO::FETCH_ASSOC);
if(!empty($result["usertype"]) && $result["usertype"] ==='student'){
  header('location:studenthome.php');
}elseif(!empty($result["usertype"]) && $result['usertype']==='admin'){
  header('location:admindasboard.php');
}else{
  echo "username or password not correct";
}