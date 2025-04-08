<?php
require __DIR__."/../../inc/db-connect.inc.php";
require __DIR__."/../../Model/user.model.php";
ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();

$results=get_all_users($pdo);

foreach($results as $result){
}
?>

<?= $navContant ?>
<!-- Section 1 -->
<section class="section-1">
  <div class="back2">
    <div class="container" id="manageUser">
    <div class="titleUserManage">
      <h3>Manage Users</h3>
      <a href="./../../add-user.php" title="add" class="btn add-btn mt-1">Add</i></a>
    </div>
    <?php if(isset($_REQUEST['message'])): ?>
      <div class="alert alert-success alert-dismissible mt-2">
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          <strong>Success!</strong> <?= e($_GET['message']); ?>
      </div>
    <?php endif; ?>
    <?php if($result != 0): ?>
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
          <?php $i=0; foreach($results as $result): ?>
            <tr>
              <td scope="row"><?= ++$i ?></td>
              <td><?= $result['full_name'] ?></td>
              <td><?= $result['username'] ?></td>
              <td><?= $result['role'] ?></td>
              <td>
                <a href="edit-user.php?<?php echo http_build_query(['id'=> $result['id']]) ?>" title="edit" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                <a href="delete-user.php?<?php echo http_build_query(['id'=> $result['id']]) ?>" title="delete" class="btn btn-danger"><i class="fa fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
  </div>
  
</section>
</div>