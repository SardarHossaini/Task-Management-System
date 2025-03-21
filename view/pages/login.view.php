<section>
  <div class="back">
    <div class="form-box">
    <div class="form-value">
      <form action="app/login.php" method="POST">
        <h2 class="loginTitle">Login</h2>
        <div class="inputbox">
          <i class="fas fa-user"></i>
          <input type="text" name="username" id="username" />
          <label for="username">User Name</label>
        </div>
        <div class="inputbox">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" id="password" />
          <label for="password">Password</label>
        </div>
        <div class="forget">
          <div>
            <input type="radio" name="role" id="role" value="admin">
            <label for="role">Admin</label>
          </div>
          <div>
            <input type="radio" name="role" id="role" value="employee">
            <label for="role">Employee</label>
          </div>
        </div>
        <button type="submit">Submit</button>
        <div class="register">
          <p>Don't have an account? <a href="../../register.php">Register</a></p>
        </div>
      </form>
    </div>
  </div>
  </div>
</section>