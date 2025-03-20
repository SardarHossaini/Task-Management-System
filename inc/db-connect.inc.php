<?php

try{
  $pdo=new PDO("mysql:host=local,db-name=test",'root','',[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION
  ]);
}catch(PDOException $e){
  echo "Problem to connect with database";
}