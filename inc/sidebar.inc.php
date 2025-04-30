<!-- MARK: Header -->
<header class="header">
  <h2 class="u-name">
    TASK<span>PRO</span>
    <label for="checkbox" id="menubtn">
      <i id="navbtn" class="fa fa-bars" aria-hidden="true"></i>
    </label>
  </h2>
  <span class="notification" id="notificationBtn">
    <i class="fa fa-bell" aria-hidden="true"></i>
    <span class="badge bg-danger"><?= $notifications ==0 ? 0 : count($notifications) ?></span>
  </span>
  <?php if(!empty($notifications)): ?>
   <div class="notification-bar card" id="notificationBar">
        <ul>
    <?php foreach($notifications as $notification): ?>
      
          <li>
            <a href="">
              <mark><?= $notification['type'] ?></mark> <?= $notification['message'] ?> <br>
              <small><?= $notification['date']?></small>
            </a>
          </li>
        
      
    <?php endforeach; ?>
    </ul>
      </div>
  <?php else: ?>
    <div class="notification-bar card" id="notificationBar">
        <p>Not Notification yet</p>
      </div>
  <?php endif; ?>
  
  
  <script>
    var openNotification= false;
    const notification=()=>{
      let notificationBar=document.querySelector("#notificationBar");
      if(openNotification){
        notificationBar.classList.remove("open-notification");
        openNotification=false;
      }else{
        notificationBar.classList.add("open-notification");
        openNotification=true;
      }
    }
    let notificationBtn=document.querySelector("#notificationBtn");
    notificationBtn.addEventListener('click',notification);
  </script>
</header>
<!-- MARK: Body -->
<input type="checkbox" id="checkbox" />
<div class="body">
<!-- Side-Bar -->
  <nav class="side-bar">
    <div class="user-p">
      <!-- <img src="images/sardar.jpg" alt="" /> -->
       <div class="user">
        <i class="fa fa-user"></i>
       </div>
      <h5><?= $username ?></h5>
    </div>
    <?php if($user=="employee"): ?>
    <!-- Employee Navigation Bar -->
      <ul>
        <li>
          <a href="../index.php" class=<?= $active=='index' ? 'active' : "" ?>>
            <i class="fa fa-tachometer" aria-hidden="true"></i>
            <span>Dashboard</span>
          </a>
        </li>
        <li>
          <a href="my-tasks.php" class=<?= $active=='my-tasks' ? 'active' : "" ?>>
            <i class="fa fa-tasks" aria-hidden="true"></i>
            <span>My Task</span>
          </a>
        </li>
        <li>
          <a href="profile.php" class=<?= $active=='profile' ? 'active' : "" ?>>
            <i class="fa fa-user" aria-hidden="true"></i>
            <span>Profile</span>
          </a>
        </li>
        <li>
          <a href="notification.php" class=<?= $active=='notification' ? 'active' : "" ?>>
            <i class="fa fa-bell" aria-hidden="true"></i>
            <span>Notification</span>
          </a>
        </li>
        <li>
          <a href="logout.php">
            <i class="fa fa-sign-out" aria-hidden="true"></i>
            <span>Logout</span>
          </a>
        </li>
      </ul>
    <?php else: ?>
      <!-- Admin Navigation Bar -->
      <ul>
        <li>
          <a href="../index.php" class=<?= $active=='index' ? 'active' : "" ?> >
            <i class="fa fa-tachometer" aria-hidden="true"></i>
            <span>Dashboard</span>
          </a>
        </li>
        <li>
          <a href="./../users.php" title="Mange Users" class=<?= $active=='user' ? 'active' : "" ?>>
            <i class="fa fa-users" aria-hidden="true"></i>
            <span>Manage Users</span>
          </a>
        </li>
        <li>
          <a href="create-task.php" class=<?= $active=='task' ? 'active' : "" ?>>
            <i class="fa fa-plus" aria-hidden="true"></i>
            <span>Create Task</span>
          </a>
        </li>
        <li>
          <a href="all-tasks.php" class=<?= $active=='tasks' ? 'active' : "" ?>>
            <i class="fa fa-tasks" aria-hidden="true"></i>
            <span>All Tasks</span>
          </a>
        </li>
        <li>
          <a href="./../notification.php"  class=<?= $active=='notification' ? 'active' : "" ?>>
            <i class="fa fa-bell" aria-hidden="true"></i>
            <span>Notification</span>
          </a>
        </li>
        <li>
          <a href="logout.php">
            <i class="fa fa-sign-out" aria-hidden="true"></i>
            <span>Logout</span>
          </a>
        </li>
      </ul>
    <?php endif; ?>
  </nav>