<?php
require __DIR__."/../../inc/db-connect.inc.php";

ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();
require __DIR__."/../../Model/user.model.php";


$users=get_all_users($pdo);
$id=(int) $_GET['id'];
$task=get_task($id);


?>
<?= $navContant ?>
 <!-- Section 1 -->
  <section class="section-1">
    <div class="back2">
      <div class="row d-flex justify-content-center">
      <div class="col-sm-12 col-md-6">
      <h3>Edit Task:</h3>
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
        <form action="../../Model/edit-task.model.php?<?= http_build_query(['id'=>$id]) ?>" method="post">
          
            <div class="form-group">
              <label for="title">Title</label>
              <input type="text" name="title" class="form-control mb-3" placeholder="title..." value="<?= $task['title'] ?>">
            </div>
            <div class="form-group">
              <label for="description">Description</label>
              <textarea name="description" id="description" rows="8" class="form-control mb-3" placeholder="description..."><?= $task['description'] ?></textarea>
            </div>
            <div class="form-group">
              <label for="assigned_to">Assigned to</label>
              <select name="assigned_to" id="assigned_to" class="form-control mb-3" >
                <option value="<?= $task['assigned_to'] ?>">assign to</option>
                <?php foreach($users as $user): ?>
                  <option value="<?= $user['id'] ?>"><?= $user['full_name'] ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label for="title">Due Date</label>
              <input type="date" name="due_date" class="form-control mb-3" value="<?= $task['due_date'] ?>">
            </div>
            <div class="actions">
              <input type="submit" value="update" class="btn add-btn">
            </div>
          
        </form>
        </div>
      </div>
    </div>
  </section>
</div>