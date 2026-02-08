<?php include_once("styles.php"); ?>
<body>
<!-- Navigation -->
<?php include_once("menu.php"); ?>
<!-- Header --> 
<!-- Flash -->
<?php include_once("flash.php"); ?>
<!--Content-->
<div class="container">
  <div class="row">
    <div class="col-md-3">
      <?php include_once("side-menu.php"); ?>
    </div>
    <div class="col-md-9">
      <div class="content">
        <h1><?php echo ucwords(str_replace("-"," ",str_replace(".php","",$page))) ?></h1>
        <p>Under Construction</p>
      </div>
    </div>
  </div>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
</body>
</html>