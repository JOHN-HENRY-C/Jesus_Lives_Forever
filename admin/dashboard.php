<?php 
include("config.php"); 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Page title -->
    <title>Dashboard :: JESUS LIVES FOREVER</title>
    <?php include("css.php"); ?>
</head>
<body class="fixed-navbar fixed-sidebar">
<?php include"top.php" ?>
<!-- Navigation -->
<?php include"side.php" ?>
<!-- Main Wrapper -->
<div id="wrapper">
    <div class="color-line"></div>
	<div class="content animate-panel">
	    <div class="row">
	        <div class="col-lg-12">
				<div class="hpanel forum-box">
					<div class="panel-body">
						<div class="row">						
							<?php $awardslist=mysqli_num_rows(mysqli_query($conn, "select *from tbl_biblestudy "));	?>
							<div class="col-md-3 col-lg-3 col-xs-12 dashboard-panel">
								<a href="<?php echo URL ?>biblestudylist/" class="color-black">
								<div class="hpanel">
									<div class="panel-heading dashboard-headingtext primarycolor">
										<span class="head-text">BIBLE STUDY</span>
										<span class="head-icon"><i class="fa fa-book fa-2x"></i></span>
									</div>
									<div class="panel-body text-center h-150" >
										<h1 class="m-xs primarycolor-count"><?php echo $awardslist; ?></h1>
										<small>To Establish the Centrality of Christ and the Christian faith.</small>
									</div>
								</div>
								</a>
							</div>
							<?php $tbldailyassembly=mysqli_num_rows(mysqli_query($conn, "select *from magazines "));	?>
							<div class="col-md-3 col-lg-3 col-xs-12 dashboard-panel">
								<a href="<?php echo URL ?>emagazine-list/" class="color-black">
								<div class="hpanel">
									<div class="panel-heading dashboard-headingtext primarycolor">
										<span class="head-text">MAGAZINES</span>
										<span class="head-icon"><i class="fa fa-user fa-2x"></i></span>
									</div>
									<div class="panel-body text-center h-150" >
										<h1 class="m-xs primarycolor-count"><?php echo $tbldailyassembly; ?></h1>
										<small>To Establish the Centrality of Christ and the Christian faith.</small>
									</div>
								</div>
								</a>
							</div>
							<?php $campusupdates=mysqli_num_rows(mysqli_query($conn, "select *from tbl_church "));	?>
							<div class="col-md-3 col-lg-3 col-xs-12 dashboard-panel">
								<a href="<?php echo URL ?>churchlist/" class="color-black">
								<div class="hpanel">
									<div class="panel-heading dashboard-headingtext primarycolor">
										<span class="head-text">CHURCH</span>
										<span class="head-icon"><i class="fa fa-user fa-2x"></i></span>
									</div>
									<div class="panel-body text-center h-150" >
										<h1 class="m-xs primarycolor-count"><?php echo $campusupdates; ?></h1>
										<small>To Establish the Centrality of Christ and the Christian faith.</small>
									</div>
								</div>
								</a>
							</div>
							<?php $upcomingevents=mysqli_num_rows(mysqli_query($conn, "select *from tbl_literature "));	?>
							<div class="col-md-3 col-lg-3 col-xs-12 dashboard-panel">
								<a href="<?php echo URL ?>literaturelist/" class="color-black">
								<div class="hpanel">
									<div class="panel-heading dashboard-headingtext primarycolor">
										<span class="head-text">LITERATURE</span>
										<span class="head-icon"><i class="fa fa-shopping-bag fa-2x"></i></span>
									</div>
									<div class="panel-body text-center h-150" >
										<h1 class="m-xs primarycolor-count"><?php echo $upcomingevents; ?></h1>
										<small>To Establish the Centrality of Christ and the Christian faith.</small>
									</div>
								</div>
								</a>
							</div>
						</div>
					</div>
                </div>
            </div>
        </div>
    </div>
	        </div>
		</div>	
    </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>				