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
        <p>Gospel Echoing Missionary Society (GEMS), is a Christian registered NGO, a non - profitable and charitable organization working in the Northern States of India especially Bihar for the last 47 years on anon -sectarian basis without any discrimination of caste, colour, creed and religion and is Committed to bring a holistic community transformation through its Educational, Medical and Humanitarian Services. GEMS Educational Mission tools to ensure wholesome education in its intellectual, moral, spiritual, social, and physical attributes It also seeks to accomplish the social development through inculcation of social values and by providing realistic social learning environment with the spirit of Christ Jesus.</p>
        <p>After Successful 33 years in Shaping the lives of students with quality education, discipline and understanding the huge demand in our institution, The General Secretary of GEMS Rev. D. Augustine Jebakumar, who established the GEMS English School, Dehri On Sone had a plan of starting a new branch in GEMS Polytechnic Campus, Ratanpura, Aurangabad which has been executed in 2017.</p>
      </div>
    </div>
  </div>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
</body>
</html>