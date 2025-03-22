<?php
ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();
?>

  <?= $navContant ?>
  <!-- Section 1 -->
  <section class="section-1">
    <h1>Manage Users</h1>
  </section>
</div>