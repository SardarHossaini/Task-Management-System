<?php
require __DIR__."/../../inc/db-connect.inc.php";
require __DIR__."/../../Model/user.model.php";
ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();

require __DIR__."/../../Model/notification.model.php";
$notifications=get_all_my_notifications($_SESSION['id']);

?>

<?= $navContant ?>
<!-- Section 1 -->
<section class="section-1">
  <div class="back2">
    <div class="container" id="manageUser">
    <div class="titleUserManage">
      <h3>Notifications</h3>
    </div>
    <?php if(isset($_REQUEST['message'])): ?>
      <div class="alert alert-success alert-dismissible mt-2">
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          <strong>Success!</strong> <?= e($_GET['message']); ?>
      </div>
    <?php endif; ?>
    <?php if($notifications != 0): ?>
      <table class="table">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">Message</th>
          <th scope="col">Type</th>
          <th scope="col">Date</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=0; foreach($notifications as $notification): ?>
          <tr>
            <td scope="row"><?= ++$i ?></td>
            <td><?= $notification['message'] ?></td>
            <td><?= $notification['type'] ?></td>
            <td><?= $notification['date'] ?></td>
            <!-- <td>
              <a href="edit-task-employee.php?<?= http_build_query(['id'=> $n['id']]) ?>" title="edit" class="btn btn-primary"><i class="fa fa-edit"></i></a>
            </td> -->
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
      <h3>No Tasks!!!</h3>
    <?php endif; ?>
  </div>
  </div>
  
</section>
</div>