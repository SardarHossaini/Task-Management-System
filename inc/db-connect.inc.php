<?php

try{
  $pdo=new PDO("mysql:host=localhost;dbname=TMS",'root','',[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION
  ]);
}catch(PDOException $e){
  echo "Problem to connect with database".$e->getMessage();
}