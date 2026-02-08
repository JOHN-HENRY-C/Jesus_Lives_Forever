<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Page title -->
    <title>Testimony :: JESUS LIVES FOREVER</title>
    <?php include("css.php"); ?>
</head>
<body class="fixed-navbar fixed-sidebar">
<?php include"top.php" ?>
<!-- Navigation -->
<?php include"side.php" ?>
<!-- Main Wrapper -->
<div id="wrapper">
    <div class="color-line"></div>
	<div class="panel-body topbreadcrumb">
		<div id="hbreadcrumb" class="pull-right">
			<ol class="hbreadcrumb breadcrumb">
			    <li>TESTIMONY</li>
				<li><span><a href="<?php echo URL ?>testimony" style="color: #067c70;">Testimony</a></span></li>
				<li class="active">    <span><?php if($_GET["testimony_id"]!=''){ echo'EDIT'; } ?><?php if($_GET["testimony_id"]==''){ echo'ADD'; } ?></span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Testimony
		</h4>
    </div>
	<div class="content animate-panel">
        <?php
			$res=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_testimony where testimony_id='".$_GET["testimony_id"]."'"));		
		?>
        <div class="row">
            <form method="post" action="#" enctype="multipart/form-data">
			<div class="col-lg-12">
				<div class="hpanel">
					<div class="panel-body" style="padding: 0px;">
						<p align="center"><b><u>TESTIMONY INFORMATION</u></b></p>
						<div class="modal-body">
							<div class="col-md-12">
								<div class="form-group">
									 <label>Title <span style="color:red">*</span></label>
									 <input type="text" name="title" autocomplete="off" required class="form-control" value="<?php echo $res["title"]?>">
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									 <label>Full Description <span style="color:red">*</span></label>
									 <textarea name="fulldescription" rows="2" required class="form-control" ><?php echo $res["fulldescription"]?></textarea>
								</div><div class="clearfix"></div>
							</div>
						</div>
			        </div>
                </div>
			</div>	
			<div class="col-lg-12">
                <div class="hpanel">
				<input type="submit" name="submitprograms" class="btn btn-primary" value="Submit">
                <button type="button" class="btn btn-danger" onclick="window.history.go(-1); return false;">Back</button>				
				<?php
					if(isset($_REQUEST["submitprograms"]))
					{ 			
                        $title=str_replace("'","", $_POST["title"]);
						$fulldescription=str_replace("'","", $_POST["fulldescription"]);
						date_default_timezone_set('Asia/Calcutta'); 
						$date = date('Y-m-d');
						
						if($_GET["testimony_id"]=='')
						{
							mysqli_query($conn, "INSERT INTO tbl_testimony(title,fulldescription,date) VALUES ('$title','$fulldescription','$date')"); 
							$deptid=mysqli_insert_id($conn);
						}
						else
						{
							mysqli_query($conn, "update tbl_testimony set title='$title',fulldescription='$fulldescription' where testimony_id='".$_GET["testimony_id"]."'");
						    $deptid=$_GET["testimony_id"];
						}
						//$	 = random_password(2);
						echo '<script>alert("Updated Succesfully.");window.location.href="'.URL.'testimonylist";</script>';
					}
				?>
                </div> 
			</div>
			</form>		
        </div>
    </div>
</div>
<?php include("footer.php"); ?>
<?php if($_GET["testimony_id"]!='') { ?>
<link rel="stylesheet" href="<?php echo URL ?>js/fancybox/jquery.fancybox.css" media="screen">
<script src="<?php echo URL ?>js/fancybox/jquery.fancybox.js"></script> 
<script type="text/jscript">
$(document).ready(function(){
    //FANCYBOX
    //https://github.com/fancyapps/fancyBox
    $(".fancybox").fancybox({
        closeEffect: "none"
    });
});
</script>
<?php } ?>
</body>
</html>				