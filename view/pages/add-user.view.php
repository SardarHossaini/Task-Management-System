<?php
ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();
?>

  <?= $navContant ?>
  <!-- Section 1 -->
  <section class="section-1">
    <div class="back2">
      <div class="row d-flex justify-content-center">
      <div class="col-sm-12 col-md-6">
      <h3>Add New User:</h3>
      <?php if(isset($_REQUEST['error'])): ?>
        <div class="alert alert-danger alert-dismissible mt-2">
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          <strong>Warning!</strong> <?= e($_GET['error']); ?>
        </div>
      <?php endif; ?>
        <form action="../../Model/add-user.model.php" method="post">
          
            <div class="form-group">
              <label for="full-name">Full Name</label>
              <input type="text" name="full_name" class="form-control mb-3">
            </div>
            <div class="form-group">
              <label for="user-name">User Name</label>
              <input type="text" name="username" class="form-control mb-3">
            </div>
            <div class="form-group">
              <label for="passwrod">Password</label>
              <input type="password" name="password" class="form-control mb-3">
            </div>
            <div class="actions">
              <input type="submit" value="Add" class="btn btn-success">
              <a href="./../../users.php" class="btn btn-outline-success">Cancel</a>
            </div>
          
        </form>
        </div>
      </div>
    </div>
  </section>
</div>