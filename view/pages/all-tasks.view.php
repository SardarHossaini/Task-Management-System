<?php
require __DIR__."/../../inc/db-connect.inc.php";
require __DIR__."/../../Model/user.model.php";
ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();

$tasks=get_all_tasks($pdo);


?>

<?= $navContant ?>
<!-- Section 1 -->
<section class="section-1">
  <div class="back2">
    <div class="container" id="manageUser">
    <div class="titleUserManage">
      <h3>All Tasks</h3>
      <a href="./../../create-task.php" title="add" class="btn add-btn mt-1">create task</i></a>
    </div>
    <?php if(isset($_REQUEST['message'])): ?>
      <div class="alert alert-success alert-dismissible mt-2">
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          <strong>Success!</strong> <?= e($_GET['message']); ?>
      </div>
    <?php endif; ?>
    <?php if($tasks != 0): ?>
      <table class="table">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">title</th>
          <th scope="col">Description</th>
          <th scope="col">Assigned to</th>
          <th scope="col">status</th>
          <th scope="col">Due Date</th>
          <th scope="col">action</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=0; foreach($tasks as $task): ?>
          <?php $user=get_user_into($task['assigned_to']); ?>
          <tr>
            <td scope="row"><?= ++$i ?></td>
            <td><?= $task['title'] ?></td>
            <td><?= $task['description'] ?></td>
            <td><?= $user['full_name'] ?></td>
            <td><?= $task['status'] ?></td>
            <td><?= $task['due_date'] ?></td>
            <td>
              <a href="edit-task.php?<?= http_build_query(['id'=> $task['id']]) ?>" title="edit" class="btn btn-primary"><i class="fa fa-edit"></i></a>
              <a href="Model/delete-task.model.php?<?=http_build_query(['id'=> $task['id']]) ?>" title="delete" class="btn btn-danger"><i class="fa fa-trash"></i></a>
            </td>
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