<?php 
$title='login';
include __DIR__.'/header.php'
?>
  <div class="container">
    <center>
      <form action="login.check.php" method="POST">
        <div>
          <label for="username">Username</label>
          <input type="text" name="username" id="username">
        </div>
        <div>
          <label for="password">Password</label>
          <input type="password" name="password" id="password">
        </div>
        <div>
          <input type="submit" value="Submit">
        </div>

      </form>
    </center>
  </div>
  
<?php
include __DIR__.'/footer.php';
?>