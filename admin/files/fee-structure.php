<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Page title -->
    <title>Fee Structure :: CSI JESSIE MOSES SCHOOL</title>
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
				<li><span>ACADEMICS</span></li>
				<li><span><a href="<?php echo URL ?>fee-structure/1/" style="color: #067c70;">Fee Structure</a></span></li>
				<li class="active"><span>View</span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Fee Structure
		</h4>
    </div>
	<div class="content animate-panel">
        <?php
			$res=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_feestructure where lid='".$_GET["lid"]."'"));		
		?>
        <div class="row">
            <form method="post" action="#" enctype="multipart/form-data">
			<div class="col-lg-12">
				<div class="hpanel">
					<div class="panel-body" style="padding: 0px;">
						<div class="modal-body">
							<div class="form-group">
								 <textarea name="fulldescription" rows="2" class="form-control col-md-12 ckeditor" ><?php echo $res["fulldescription"]?></textarea>
							</div><div class="clearfix"></div>
						</div>
			        </div>
                </div>
			</div>	
			<div class="col-lg-12">
                <div class="hpanel">
				<input type="submit" name="submitprograms" class="btn btn-primary" value="Submit"> 
				<?php
					if(isset($_REQUEST["submitprograms"]))
					{ 			
						$fulldescription=str_replace("'","", $_POST["fulldescription"]);
										
						date_default_timezone_set('Asia/Calcutta'); 
						$date = date('Y-m-d H:i:s');
						
						if($_GET["lid"]=='')
						{
							mysqli_query($conn, "INSERT INTO tbl_feestructure(fulldescription,date) VALUES ('$fulldescription','$date')"); 
							$deptid=mysqli_insert_id($conn);
						}
						else
						{
							mysqli_query($conn, "update tbl_feestructure set fulldescription='$fulldescription',date='$date' where lid='".$_GET["lid"]."'");
						    $deptid=$_GET["lid"];
						}
						echo '<script>alert("Updated Succesfully.");window.location.href="'.URL.'fee-structure/1/";</script>';
					}
				?>
                </div> 
			</div>
			</form>		
        </div>
    </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>				