<?php include_once("styles.php"); ?>
<body>
<!-- Navigation -->
<?php include_once("menu.php"); ?>
<!-- Header --> 
<?php
	$view=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_literature where literature_id='".$_GET["literature_id"]."' "));		
?>
<!-- Flash -->
<div class="page-header">
  <div class="overlay-header"></div>
  <div class="container">
  <div class="row">
    <div class="col-sm-12 text-center">
    <h2 class="page-title">Free Bible</h2>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
		<li class="breadcrumb-item"><a href="#">Ministries</a></li>
		<li class="breadcrumb-item"><a href="literature.php">Free Bible</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo $view["title"] ?></li>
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
								 <?php if($res["childrencategory_id"]!='3') { ?>
								 <li <?php if ($page == 'children-view.php') { ?>class="active"<?php } ?>><a href="children-view.php?childrencategory_id=<?php echo $res["childrencategory_id"]; ?>"><?php echo $res["title"]; ?></a></li>
							     <?php } ?>
								 <?php if($res["childrencategory_id"]=='3') { ?>
								 <li <?php if ($page == 'childrendetail-view.php') { ?>class="active"<?php } ?>><a href="childrendetail-view.php?childrencategory_id=<?php echo $res["childrencategory_id"]; ?>"><?php echo $res["title"]; ?></a></li>
							     <?php } ?>
							<?php } ?>
						  </ul>
						</li>
						<li class="nav-item <?php if ($page == 'church.php' || $page == 'church-view.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="church.php">Church</a> </li>
						<li class="nav-item active"> <a class="nav-link px-2" href="literature.php">Free Bible</a> </li>
				  </ul>
				</div>
			</nav>
		</div>
    </div>
    <div class="col-md-9">
		<div class="content">
			<h1><?php echo $view["title"] ?></h1>
			<div class="row">
			    <?php if($view["photo1"]!='') { ?><div class="col-md-4"><a href='admin/<?php echo substr($view["photo1"],0) ?>' <?php if($view["photo1"]!='') { ?>class="fancybox" rel="ligthbox5"<?php } ?>><img src="admin/<?php echo $view["photo1"] ?>" class="img-responsive" style="width: 250px;height:250px"></a></div><?php } ?>
				<?php if($view["photo2"]!='') { ?><div class="col-md-4"><a href='admin/<?php echo substr($view["photo2"],0) ?>' <?php if($view["photo2"]!='') { ?>class="fancybox" rel="ligthbox5"<?php } ?>><img src="admin/<?php echo $view["photo2"] ?>" class="img-responsive" style="width: 250px;height:250px"></a></div><?php } ?>
				<?php if($view["photo3"]!='') { ?><div class="col-md-4"><a href='admin/<?php echo substr($view["photo3"],0) ?>' <?php if($view["photo3"]!='') { ?>class="fancybox" rel="ligthbox5"<?php } ?>><img src="admin/<?php echo $view["photo3"] ?>" class="img-responsive" style="width: 250px;height:250px"></a></div><?php } ?>
			</div>
			<p><?php echo $view["fulldescription"] ?></p>
			<div class="row">
			    <?php if($view["photo4"]!='') { ?><div class="col-md-4"><a href='admin/<?php echo substr($view["photo4"],0) ?>' <?php if($view["photo4"]!='') { ?>class="fancybox" rel="ligthbox5"<?php } ?>><img src="admin/<?php echo $view["photo4"] ?>" class="img-responsive" style="width: 250px;height:250px"></a></div><?php } ?>
				<?php if($view["photo5"]!='') { ?><div class="col-md-4"><a href='admin/<?php echo substr($view["photo5"],0) ?>' <?php if($view["photo5"]!='') { ?>class="fancybox" rel="ligthbox5"<?php } ?>><img src="admin/<?php echo $view["photo5"] ?>" class="img-responsive" style="width: 250px;height:250px"></a></div><?php } ?>
				<?php if($view["photo6"]!='') { ?><div class="col-md-4"><a href='admin/<?php echo substr($view["photo6"],0) ?>' <?php if($view["photo6"]!='') { ?>class="fancybox" rel="ligthbox5"<?php } ?>><img src="admin/<?php echo $view["photo6"] ?>" class="img-responsive" style="width: 250px;height:250px"></a></div><?php } ?>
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