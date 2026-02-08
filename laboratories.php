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
        <p>“<strong>Learning by doing</strong>”. Keeping in tune with modern times, GEMS English School ensures that practical knowledge is placed on an equal footing with theoretical knowledge for the all-round development of the students. For this purpose, school provides well equipped laboratory for Computer Science which in turn helps the students to enrich their overall personality through motivation and reinforcement.</p>
        <p>For Physics, Chemistry and Biology, laboratories will be constructed as per the need in coming years.</p>
      </div>
    </div>
  </div>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
</body>
</html>