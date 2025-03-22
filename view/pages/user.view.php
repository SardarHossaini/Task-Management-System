<?php
require __DIR__."/../../inc/db-connect.inc.php";
ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();

$stsm=$pdo->prepare("SELECT * FROM `users`");
$stsm->execute();
$results=$stsm->fetchAll(PDO::FETCH_ASSOC);

foreach($results as $result){
}
?>

<?= $navContant ?>
<!-- Section 1 -->
<section class="section-1">
  <div class="back2">
    <div class="container" id="manageUser">
    <div class="titleUserManage">
      <h4>Manage Users</h4>
      <a href="./../../add-user.php" title="add" class="btn btn-success"><i class="fa fa-user-plus"></i></a>
    </div>
    <table class="table">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">Full Name</th>
          <th scope="col">User Name</th>
          <th scope="col">Role</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($results as $result): ?>
          <tr>
            <td scope="row"><?= $result['id'] ?></td>
            <td><?= $result['full_name'] ?></td>
            <td><?= $result['username'] ?></td>
            <td><?= $result['role'] ?></td>
            <td>
              <a href="user-edit.php" title="edit" class="btn btn-primary"><i class="fa fa-edit"></i></a>
              <a href="user-delete.php" title="delete" class="btn btn-danger"><i class="fa fa-trash"></i></a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  </div>
</section>
</div>