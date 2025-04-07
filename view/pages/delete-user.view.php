<?php
$id=$_GET['id'];
require __DIR__."/../../inc/db-connect.inc.php";
$stsm=$pdo->prepare("SELECT * FROM `users` WHERE `id`=:id");
$stsm->bindValue(":id",$id);
$stsm->execute();
$result=$stsm->fetch(PDO::FETCH_ASSOC);

?>


<div class="center">
  <div class="inner">
    <h1 class="text-warning">Warning</h1>
  <p>Are you sure?</p>
  <p>to delete <?php echo $result['full_name'] ?></p>
  <div class="actionbtn">
    <a href="./../../Model/deleteuser.app.php?<?= http_build_query(['id'=>$result['id']]) ?>" class="btn submit-btn">Sure</a>
  <a href="/users.php" class="btn cancel-btn">Cancel</a>
  </div>
  </div>
</div>