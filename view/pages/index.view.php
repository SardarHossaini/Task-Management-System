<?php
ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();

require __DIR__."/../../inc/db-connect.inc.php";
require __DIR__."/../../Model/user.model.php";

if($_SESSION['role']=="admin"){
  $all_users=get_all_users($pdo)==0 ? 0 : count(get_all_users($pdo));
  $due_today_tasks= get_all_tasks_due_today($pdo)==0 ? 0: count(get_all_tasks_due_today($pdo));
  $overdue_tasks=get_all_tasks_overdue($pdo)==0 ? 0 : count(get_all_tasks_overdue($pdo));
  $no_deadline_tasks=get_all_tasks_no_deadline($pdo) == 0 ? 0 : count(get_all_tasks_no_deadline($pdo));
  $all_tasks= get_all_tasks($pdo) == 0 ? 0 : count(get_all_tasks($pdo));

  $pending=get_tasks_status('pending')['count'];
  $inProgress=get_tasks_status('in-progress')['count'];
  $completed=get_tasks_status('completed')['count'];
}else{
  $my_tasks=get_all_tasks_by_Id($_SESSION['id']) == 0 ? 0 : count(get_all_tasks_by_Id($_SESSION['id']));
  $myPendingTasks=get_tasks_status_by_id("pending",$_SESSION['id'])['count'];
  $myInProgressTasks=get_tasks_status_by_id("in-progress",$_SESSION['id'])['count'];
  $myCompletedTasks=get_tasks_status_by_id("completed",$_SESSION['id'])['count'];
  $myDueToday=get_my_tasks_due_today($_SESSION['id']);
  $myOverdue=get_my_tasks_overdue($_SESSION['id']);
  $myNoDeadline=get_my_tasks_no_deadline($_SESSION['id']);
  $count_notification=get_all_my_notifications($_SESSION['id'])==0?0:count(get_all_my_notifications($_SESSION['id']));
}
?>

  <?= $navContant ?>
  <!-- Section 1 -->
  <section class="section-1">
    <div class="back2">
      <div class="dashboard row">
        <?php if($_SESSION['role']=="admin"): ?>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-users"></i>
              <span><?= $all_users ?> Employee(s)</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-calendar-day"></i>
              <span><?= $due_today_tasks ?> Due Today Tasks</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-window-close"></i>
              <span><?= $overdue_tasks ?> Overdue Tasks</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-clock"></i>
              <span><?= $no_deadline_tasks ?> No Deadline</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-bell"></i>
              <span>5 Notifications</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-square"></i>
              <span><?= $pending ?> Pending</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-spinner"></i>
              <span><?= $inProgress ?> In-Progress</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-square-check"></i>
              <span><?= $completed ?> Completed</span>
            </div>
          </div>
        <?php else: ?>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-tasks"></i>
              <span><?= $my_tasks ?> My Tasks</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-calendar-day"></i>
              <span><?= $myDueToday ?> Due Today Tasks</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-window-close"></i>
              <span><?= $myOverdue ?> Overdue Tasks</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-clock"></i>
              <span><?= $myNoDeadline ?> No Deadline</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-bell"></i>
              <span><?= $count_notification ?> Notifications</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-square"></i>
              <span><?= $myPendingTasks ?> Pending</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-spinner"></i>
              <span><?= $myInProgressTasks ?> In-Progress</span>
            </div>
          </div>
          <div class="dashboard-item col-6 col-md-4 col-lg-3">
            <div class="iner">
              <i class="fa fa-square-check"></i>
              <span><?= $myCompletedTasks ?> Completed</span>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
</div>