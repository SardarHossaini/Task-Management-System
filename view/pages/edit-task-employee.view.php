<?php
require __DIR__."/../../inc/db-connect.inc.php";

ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();
require __DIR__."/../../Model/user.model.php";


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
        <form action="../../Model/edit-task-employee.model.php?<?= http_build_query(['id'=>$id]) ?>" method="post">
            <div class="form-group">
              <h6>Title:</h6>
              <p><?= $task['title'] ?></p>
            </div>
            <div class="form-group">
              <h6>Description:</h6>
              <p><?= $task['description'] ?></p>
            </div>
            <div class="form-group">
              <h6>Due Date:</h6>
              <p><?= $task['due_date'] ?></p>
            </div>
            <div class="form-group">
              <label for="status">Status</label>
              <select name="status" id="status" class="form-control mb-3">
                <option value="pending" <?= $task['status']=='pending'?"selected":"" ?>>pending</option>
                <option value="in-progress" <?= $task['status']=='in-progress'?"selected":"" ?>>in-progress</option>
                <option value="completed" <?= $task['status']=='completed'?"selected":"" ?>>complete</option>
              </select>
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