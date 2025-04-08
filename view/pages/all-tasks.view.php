<?php
require __DIR__."/../../inc/db-connect.inc.php";
require __DIR__."/../../Model/user.model.php";
ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();



$title="All Tasks";
if(isset($_GET['due_date']) && $_GET['due_date']=="Due Today"){
  $title="Due Today";
  $tasks=get_all_tasks_due_today($pdo);
}elseif(isset($_GET['due_date']) && $_GET['due_date']=="Overdue"){
  $title="Overdue";
  $tasks=get_all_tasks_overdue($pdo);
}elseif(isset($_GET['due_date']) && $_GET['due_date']=="No Deadline"){
  $title="No Deadline";
  $tasks=get_all_tasks_no_deadline($pdo);
}else{
  $tasks=get_all_tasks($pdo);
}

?>

<?= $navContant ?>
<!-- Section 1 -->
<section class="section-1">
  <div class="back2">
    <div class="container" id="manageUser">
    <div class="titleUserManage">
      <h3><?= $title ?> (<?= $tasks==0 ? 0 : count($tasks) ?>)</h3>
      <div class="fillters">
        <a href="../../all-tasks.php?due_date=Due Today" class="<?= $title=='Due Today' ? 'active': '' ?>">Due Today</a>
        <a href="../../all-tasks.php?due_date=Overdue" class="<?= $title=='Overdue' ? 'active': '' ?>">Overdue</a>
        <a href="../../all-tasks.php?due_date=No Deadline" class="<?= $title=='No Deadline' ? 'active': '' ?>">No Deadline</a> 
        <a href="../../all-tasks.php" class="<?= $title=='All Tasks' ? 'active': '' ?>">All Tasks</a> 
      </div>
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
            <td><?= $task['due_date']=='0000-00-00' ? "No Deadline":$task['due_date'] ?></td>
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