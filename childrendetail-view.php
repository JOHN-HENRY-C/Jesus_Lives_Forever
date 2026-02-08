<?php include_once("styles.php"); ?>
<body>
<!-- Navigation -->
<?php include_once("menu.php"); ?>
<!-- Header --> 
<?php
	$view=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_ministry where ministry_id='1' "));		
?>
<!-- Flash -->
<div class="page-header">
  <div class="overlay-header"></div>
  <div class="container">
  <div class="row">
    <div class="col-sm-12 text-center">
    <h2 class="page-title">Ministry</h2>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Ministries</a></li>
		<li class="breadcrumb-item"><a href="#">Children</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ministry</li>
      </ol>
    </div>
  </div>
</div>
</div>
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
								 <?php if($res["childrencategory_id"]!='4') { ?>
								 <li <?php if(($_GET["childrencategory_id"])==($res["childrencategory_id"])) {  ?>class="active"<?php } ?>><a href="children-view.php?childrencategory_id=<?php echo $res["childrencategory_id"]; ?>"><?php echo $res["title"]; ?></a></li>
							     <?php } ?>
								 <?php if($res["childrencategory_id"]=='4') { ?>
								 <li <?php if(($_GET["childrencategory_id"])==($res["childrencategory_id"])) {  ?>class="active"<?php } ?>><a href="childrendetail-view.php?childrencategory_id=<?php echo $res["childrencategory_id"]; ?>"><?php echo $res["title"]; ?></a></li>
							     <?php } ?>
							<?php } ?>
						  </ul>
						</li>
						<li class="nav-item <?php if ($page == 'church.php' || $page == 'church-view.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="church.php">Church</a> </li>
						<li class="nav-item <?php if ($page == 'literature.php' || $page == 'literature-view.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="literature.php">Free Bible</a> </li>
				  </ul>
				</div>
			</nav>
		</div>
    </div>
    <div class="col-md-9">
		<div class="content">
			<h1><?php echo $view["title"] ?></h1>
			<p><?php echo $view["fulldescription"] ?></p>
			<div class="row">
			    <?php
				$sel3=mysqli_query($conn , "select *from tbl_ministry_img order by ministry_id asc ");
				while($res3=mysqli_fetch_assoc($sel3))
				{	
			   ?>
			  <div class="col-md-4"> <a href="admin/<?php echo $res3["attachment"] ?>" class="fancybox" rel="ligthbox1" title="<?php echo $res3["subtitle"] ?>">
				<figure class="wp-caption"><img class="img-responsive galleryshow img-fluid" src="admin/<?php echo $res3["attachment"] ?>" style="height: 205px;width: 255px;"></figure>
				</a> </div>
			  <?php } ?>
			 </div>
		</div>
    </div>
  </div><br><br><br>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
<link rel="stylesheet" href="js/fancybox/jquery.fancybox.css" media="screen">
<script src="js/fancybox/jquery.fancybox.js"></script> 
<script type="text/jscript">
$(document).ready(function(){
    //FANCYBOX
    //https://github.com/fancyapps/fancyBox
    $(".fancybox").fancybox({
        closeEffect: "none"
    });
});
</script>
</body>
</html>