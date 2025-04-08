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
      <div class="col-sm-12 col-md-6">
      <h3>Edit Profile:</h3>
      <?php if(isset($_REQUEST['error'])): ?>
        <div class="alert alert-danger alert-dismissible mt-2">
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          <strong>Warning!</strong> <?= e($_GET['error']); ?>
        </div>
      <?php elseif(isset($_REQUEST['message'])): ?>
        <div class="alert alert-success alert-dismissible mt-2">
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          <strong>Success!</strong> <?= e($_GET['message']); ?>
        </div>
      <?php endif; ?>
        <form action="../../Model/profile.model.php?<?= http_build_query(['id'=>$id]) ?>" method="post">
          
            <div class="form-group">
              <label for="full-name">Full Name</label>
              <input type="text" name="full_name" class="form-control mb-3" value="<?= $user['full_name'] ?>">
            </div>
            <div class="form-group">
              <label for="username">User Name</label>
              <input type="text" name="username" class="form-control mb-3" value="<?= $user['username'] ?>">
            </div>
            <div class="form-group">
              <label for="passwrod">New Password</label>
              <input type="password" name="password" class="form-control mb-3">
            </div>
            <div class="form-group">
              <label for="confirm-passwrod">Confirm Password</label>
              <input type="password" name="confirm-password" class="form-control mb-3">
            </div>
            <div class="actions">
              <input type="submit" value="Change" class="btn add-btn">
            </div>
        </form>
        </div>
      </div>
    </div>
  </section>
</div>