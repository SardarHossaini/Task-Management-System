<?php

function e($value){
  return htmlspecialchars($value);
}


function render($view,$params=[]){
  extract($params);
  ob_start();
  require __DIR__."/../view/pages/".$view.".view.php";
  $content=ob_get_clean();

  require __DIR__."/../view/layouts/main.view.php";
}
