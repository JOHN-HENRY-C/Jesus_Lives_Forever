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
        <p>“<strong>A sound mind in a sound body</strong>”. Sports and games are an integral part of the school's curriculum and it is needless to say that School has always given equal importance to academics and sports over the years, which has led to the development of skills like sportsmanship, team work, team spirit in children. Students exhibit their skills and sportsmanship which culminates with the Annual Sports Day where all the four houses (Blue, Green, Red and Yellow) battle for the Championship.</p>
      </div>
    </div>
  </div>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
</body>
</html>