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
         <div class="subnav-collapse">
			  <nav class="navbar navbar-expand-md">
			  <div class="navbar-header"><button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbarsExample02" aria-controls="navbarsExample02" aria-expanded="false" aria-label="Toggle navigation"> <i class="fa fa-bars"></i> Quick Menu </button></div>
			  <div class="navbar-collapse collapse" id="navbarsExample02" style="">
				  <ul class="navbar-nav">
						<li> <a href="#">Children <span class="caret"></span></a>
						  <ul>
							<?php
								$sel=mysqli_query($conn , "select *from tbl_childrencategory order by childrencategory_id asc ");
								while($res=mysqli_fetch_assoc($sel))
								{				
							?>
							<li <?php if ($page == 'children.php') { ?>class="active"<?php } ?>><a href="children.php"><?php echo $res["title"]; ?></a></li>
							<?php } ?>
						  </ul>
						</li>
						<li class="nav-item <?php if ($page == 'church.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="church.php">Church</a> </li>
						<li class="nav-item <?php if ($page == 'literature.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="literature.php">Free Bible</a> </li>
				  </ul>
				</div>
			</nav>
			</div>



    </div>
    <div class="col-md-9">
      <div class="content">
        <h1><?php echo ucwords(str_replace("-"," ",str_replace(".php","",$page))) ?></h1>
        <p>Under Maintenance</p>
      </div>
    </div>
  </div>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
</body>
</html>