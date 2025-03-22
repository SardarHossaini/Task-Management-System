<?php
ob_start();
require __DIR__."/../../inc/sidebar.inc.php";
$navContant=ob_get_clean();
?>

  <?= $navContant ?>
  <!-- Section 1 -->
  <section class="section-1">
    <div class="back2">
      <h4>Notifications</h4>
    </div>
  </section>
</div>