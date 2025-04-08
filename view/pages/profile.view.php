<?php
ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();
require __DIR__."/../../Model/user.model.php";

$id=$_SESSION['id'];

$user=get_user_into($id);
// var_dump($user);
?>

  <?= $navContant ?>
  <!-- Section 1 -->
  <section class="section-1">
    <div class="back2">
      <div class="row d-flex justify-content-center">
      <div class="col-sm-12 col-md-8">
      <div class="titleUserManage">
        <h3>Profile</h3>
        <a href="edit-profile.php" title="add" class="btn add-btn mt-1">Edit Profile</i></a>
      </div>
        <?php if(isset($_REQUEST['message'])): ?>
          <div class="alert alert-success alert-dismissible mt-2">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <strong>Success!</strong> <?= e($_GET['message']); ?>
          </div>
        <?php endif; ?>
          <table class="table border text-white mt-3">
            <tr>
              <td>Full Name</td>
              <td><?= $user['full_name'] ?></th>
            </tr>
            <tr>
              <td>User Name</td>
              <td><?= $user['username'] ?></th>
            </tr>
            <tr>
              <td>Joined At</td>
              <td><?= $user['create_at'] ?></th>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>