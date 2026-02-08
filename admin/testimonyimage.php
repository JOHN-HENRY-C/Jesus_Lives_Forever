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
				<li class="active">    <span><?php if($_GET["testimonyimage_id"]!=''){ echo'EDIT'; } ?><?php if($_GET["testimonyimage_id"]==''){ echo'ADD'; } ?></span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Testimony Key Image
		</h4>
    </div>
	<div class="content animate-panel">
        <?php
			$res=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_testimonyimage where testimonyimage_id='".$_GET["testimonyimage_id"]."'"));		
		?>
        <div class="row">
            <form method="post" action="#" enctype="multipart/form-data">
			<div class="col-lg-12">
				<div class="hpanel">
					<div class="panel-body" style="padding: 0px;">
						<p align="center"><b><u>TESTIMONY INFORMATION</u></b></p>
						<div class="modal-body">
							<div class="col-md-7">
								<div class="form-group">
									 <label>Key Image  </label>
									 <input type="file" name="photo1" accept=".jpg,.png" class="form-control" >
									 <span style="color:red">Max Upload File Size : 1MB </span>
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-5">
								<?php 
									if($res["photo1"]!=''){
										echo '<br><a class="fancybox" rel="ligthbox18" href="'.URL.$res["photo1"].'"><img src='.URL.$res["photo1"].' width="60" height="40" ></a>';
									}
								?>
								<?php  if($res["photo1"]!=''){ ?>
								<a title="Delete" onClick="return deleteImage('tbl_testimonyimage','testimonyimage_id','<?php echo $res['testimonyimage_id'];?>','photo1','<?php echo $res['photo1']; ?>');" style="cursor:pointer;">
									<i class="fa fa-trash"></i>
								</a>
								<?php } ?>
							</div>
							
							<script>
								function deleteImage(file_name,delidname,delid,delcol,delpath)
								{ 
									var c=window.confirm("Are you sure you want to delete this File?");
									if(c)
									{
										$.get("<?php echo URL ?>scripts.php?action=deletepdf&delid="+delid+"&delcol="+delcol+"&file_name="+file_name+"&delidname="+delidname+"&delpath="+delpath , dispdeleterec5);		
									}
								}
								function dispdeleterec5(response)
								{
									window.location.href="<?php echo URL ?>testimonyimage/<?php echo $_GET["testimonyimage_id"]?>";
								}
								
							</script>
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
                        
						$gaii=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_testimonyimage order by testimonyimage_id desc"));
						if($_GET["testimonyimage_id"]=='') {	
							if($gaii["testimonyimage_id"]=='') { $gaact='1';  }
							if($gaii["testimonyimage_id"]!='') { $gaact=$gaii["testimonyimage_id"]+1;  }
						}	
						if($_GET["testimonyimage_id"]!='') {	$gaact=$_GET["testimonyimage_id"];   }
						mkdir("images/testimonyimage/photo-$gaact", 0777);
												
						date_default_timezone_set('Asia/Calcutta'); 
						$date = date('Y-m-d H:i:s');
						$target_dir = "images/testimonyimage/photo-$gaact/";
						$target_file1 = $target_dir . basename($_FILES["photo1"]["name"]);
						$uploadOk = 1;
						$imageFileType1 = pathinfo($target_file1,PATHINFO_EXTENSION);
						if ($_FILES["photo1"]["name"]!=''){
							if($imageFileType1 != "jpg" && $imageFileType1 !="png" && $imageFileType1 !="jpeg" && $imageFileType1 !="gif"){
								//echo "sorry, only jpg, jpeg, Png & gif files are allowed.";
								echo '<script type="text/javascript">alert("Sorry, sorry, only jpg, jpeg, Png & gif files are allowed");return false;</script>';
							}else{
								if(move_uploaded_file($_FILES["photo1"]["tmp_name"], $target_file1))
								{
									$photo1 = "images/testimonyimage/photo-$gaact/".basename($_FILES["photo1"]["name"]);
								}				
							}		
						}
						else
						{
							$photo1=$res["photo1"];
						}
						
						
						
						if($_GET["testimonyimage_id"]=='')
						{
							mysqli_query($conn, "INSERT INTO tbl_testimonyimage(photo1,date) VALUES ('$photo1','$date')"); 
							$deptid=mysqli_insert_id($conn);
						}
						else
						{
							mysqli_query($conn, "update tbl_testimonyimage set photo1='$photo1' where testimonyimage_id='".$_GET["testimonyimage_id"]."'");
						    $deptid=$_GET["testimonyimage_id"];
						}
						//$	 = random_password(2);
						echo '<script>alert("Updated Succesfully.");window.location.href="'.URL.'testimonyimage/1/";</script>';
					}
				?>
                </div> 
			</div>
			</form>		
        </div>
    </div>
</div>
<?php include("footer.php"); ?>
<?php if($_GET["testimonyimage_id"]!='') { ?>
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