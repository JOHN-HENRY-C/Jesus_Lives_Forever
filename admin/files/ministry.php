<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Page title -->
    <title>Ministry :: JESUS LIVES FOREVER</title>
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
			    <li>MINISTRIES</li>
				<li><span><a href="<?php echo URL ?>ministry/1/" style="color: #067c70;">Ministry</a></span></li>
				<li class="active">    <span><?php if($_GET["ministry_id"]!=''){ echo'EDIT'; } ?><?php if($_GET["ministry_id"]==''){ echo'ADD'; } ?></span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Children - Ministry
		</h4>
    </div>
	<div class="content animate-panel">
        <?php
			$res=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_ministry where ministry_id='".$_GET["ministry_id"]."'"));		
		?>
        <div class="row">
            <form method="post" action="#" enctype="multipart/form-data">
			<div class="col-lg-12">
				<div class="row">
					 <div class="col-md-4">
						 <select id="childrenchangeid" class="form-control" onchange="return childrenchange(this.value)">
							  <?php
								$sel=mysqli_query($conn , "select *from tbl_childrencategory order by childrencategory_id asc");
								while($res2=mysqli_fetch_assoc($sel))
								{
							   ?>
							  <option value="<?php echo $res2["childrencategory_id"];?>"><?php echo $res2["title"];?></option>
							  <?php							
								}						
							  ?>
						 </select>
						 <script>
							$("#childrenchangeid").val("4");
						 </script>
						 <script>
							function childrenchange(val)
							{ 
								if(val!='4') {
								window.location.href="<?php echo URL ?>childrenlist/"+val;
								}
								if(val=='4') {
								window.location.href="<?php echo URL ?>ministry/"+val;
								}
							}
						</script>
					 </div>
					 <div class="col-md-6"></div>
					 <div class="col-md-2"></div>
				</div>
				<br>
				<div class="hpanel">
					<div class="panel-body" style="padding: 0px;">
						<p align="center"><b><u>MINISTRY INFORMATION</u></b></p>
						<div class="modal-body">
							<div class="col-md-12">
								<div class="form-group">
									 <label>Title <span style="color:red">*</span></label>
									 <input type="text" name="title" autocomplete="off" required class="form-control" value="<?php echo $res["title"]?>">
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									 <label>Full Description</label>
									 <textarea name="fulldescription" rows="2" class="form-control col-md-12 ckeditor" ><?php echo $res["fulldescription"]?></textarea>
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-7">
								<div class="form-group">
									 <label>Image 1 </label>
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
								<a title="Delete" onClick="return deleteImage('tbl_ministry','ministry_id','<?php echo $res['ministry_id'];?>','photo1','<?php echo $res['photo1']; ?>');" style="cursor:pointer;">
									<i class="fa fa-trash"></i>
								</a>
								<?php } ?>
							</div>
							<div class="col-md-7">
								<div class="form-group">
									 <label>Image 2 </label>
									 <input type="file" name="photo2" accept=".jpg,.png" class="form-control" >
									 <span style="color:red">Max Upload File Size : 1MB </span>
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-5">
								<?php 
									if($res["photo2"]!=''){
										echo '<br><a class="fancybox" rel="ligthbox18" href="'.URL.$res["photo2"].'"><img src='.URL.$res["photo2"].' width="60" height="40" ></a>';
									}
								?>
								<?php  if($res["photo2"]!=''){ ?>
								<a title="Delete" onClick="return deleteImage('tbl_ministry','ministry_id','<?php echo $res['ministry_id'];?>','photo2','<?php echo $res['photo2']; ?>');" style="cursor:pointer;">
									<i class="fa fa-trash"></i>
								</a>
								<?php } ?>
							</div>
							<div class="col-md-7">
								<div class="form-group">
									 <label>Image 3 </label>
									 <input type="file" name="photo3" accept=".jpg,.png" class="form-control" >
									 <span style="color:red">Max Upload File Size : 1MB </span>
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-5">
								<?php 
									if($res["photo3"]!=''){
										echo '<br><a class="fancybox" rel="ligthbox18" href="'.URL.$res["photo3"].'"><img src='.URL.$res["photo3"].' width="60" height="40" ></a>';
									}
								?>
								<?php  if($res["photo3"]!=''){ ?>
								<a title="Delete" onClick="return deleteImage('tbl_ministry','ministry_id','<?php echo $res['ministry_id'];?>','photo3','<?php echo $res['photo3']; ?>');" style="cursor:pointer;">
									<i class="fa fa-trash"></i>
								</a>
								<?php } ?>
							</div>
							<div class="col-md-7">
								<div class="form-group">
									 <label>Image 4 </label>
									 <input type="file" name="photo4" accept=".jpg,.png" class="form-control" >
									 <span style="color:red">Max Upload File Size : 1MB </span>
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-5">
								<?php 
									if($res["photo4"]!=''){
										echo '<br><a class="fancybox" rel="ligthbox18" href="'.URL.$res["photo4"].'"><img src='.URL.$res["photo4"].' width="60" height="40" ></a>';
									}
								?>
								<?php  if($res["photo4"]!=''){ ?>
								<a title="Delete" onClick="return deleteImage('tbl_ministry','ministry_id','<?php echo $res['ministry_id'];?>','photo4','<?php echo $res['photo4']; ?>');" style="cursor:pointer;">
									<i class="fa fa-trash"></i>
								</a>
								<?php } ?>
							</div>
							<div class="col-md-7">
								<div class="form-group">
									 <label>Image 5 </label>
									 <input type="file" name="photo5" accept=".jpg,.png" class="form-control" >
									 <span style="color:red">Max Upload File Size : 1MB </span>
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-5">
								<?php 
									if($res["photo5"]!=''){
										echo '<br><a class="fancybox" rel="ligthbox18" href="'.URL.$res["photo5"].'"><img src='.URL.$res["photo5"].' width="60" height="40" ></a>';
									}
								?>
								<?php  if($res["photo5"]!=''){ ?>
								<a title="Delete" onClick="return deleteImage('tbl_ministry','ministry_id','<?php echo $res['ministry_id'];?>','photo5','<?php echo $res['photo5']; ?>');" style="cursor:pointer;">
									<i class="fa fa-trash"></i>
								</a>
								<?php } ?>
							</div>
							<div class="col-md-7">
								<div class="form-group">
									 <label>Image 6 </label>
									 <input type="file" name="photo6" accept=".jpg,.png" class="form-control" >
									 <span style="color:red">Max Upload File Size : 1MB </span>
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-5">
								<?php 
									if($res["photo6"]!=''){
										echo '<br><a class="fancybox" rel="ligthbox18" href="'.URL.$res["photo6"].'"><img src='.URL.$res["photo6"].' width="60" height="40" ></a>';
									}
								?>
								<?php  if($res["photo6"]!=''){ ?>
								<a title="Delete" onClick="return deleteImage('tbl_ministry','ministry_id','<?php echo $res['ministry_id'];?>','photo6','<?php echo $res['photo6']; ?>');" style="cursor:pointer;">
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
									window.location.href="<?php echo URL ?>ministry/<?php echo $_GET["ministry_id"]?>";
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
                        $title=str_replace("'","", $_POST["title"]);
						$fulldescription=str_replace("'","", $_POST["fulldescription"]);
						
						$gaii=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_ministry order by ministry_id desc"));
						if($_GET["ministry_id"]=='') {	
							if($gaii["ministry_id"]=='') { $gaact='1';  }
							if($gaii["ministry_id"]!='') { $gaact=$gaii["ministry_id"]+1;  }
						}	
						if($_GET["ministry_id"]!='') {	$gaact=$_GET["ministry_id"];   }
						mkdir("images/ministry/photo-$gaact", 0777);
												
						date_default_timezone_set('Asia/Calcutta'); 
						$date = date('Y-m-d H:i:s');
						$target_dir = "images/ministry/photo-$gaact/";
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
									$photo1 = "images/ministry/photo-$gaact/".basename($_FILES["photo1"]["name"]);
								}				
							}		
						}
						else
						{
							$photo1=$res["photo1"];
						}
						
						$target_file2 = $target_dir . basename($_FILES["photo2"]["name"]);
						$uploadOk = 1;
						$imageFileType2 = pathinfo($target_file2,PATHINFO_EXTENSION);
						if ($_FILES["photo2"]["name"]!=''){
							if($imageFileType2 != "jpg" && $imageFileType2 !="png" && $imageFileType2 !="jpeg" && $imageFileType2 !="gif"){
								//echo "sorry, only jpg, jpeg, Png & gif files are allowed.";
								echo '<script type="text/javascript">alert("Sorry, sorry, only jpg, jpeg, Png & gif files are allowed");return false;</script>';
							}else{
								if(move_uploaded_file($_FILES["photo2"]["tmp_name"], $target_file2))
								{
									$photo2 = "images/ministry/photo-$gaact/".basename($_FILES["photo2"]["name"]);
								}				
							}		
						}
						else
						{
							$photo2=$res["photo2"];
						}
						
						$target_file3 = $target_dir . basename($_FILES["photo3"]["name"]);
						$uploadOk = 1;
						$imageFileType3 = pathinfo($target_file3,PATHINFO_EXTENSION);
						if ($_FILES["photo3"]["name"]!=''){
							if($imageFileType3 != "jpg" && $imageFileType3 !="png" && $imageFileType3 !="jpeg" && $imageFileType3 !="gif"){
								//echo "sorry, only jpg, jpeg, Png & gif files are allowed.";
								echo '<script type="text/javascript">alert("Sorry, sorry, only jpg, jpeg, Png & gif files are allowed");return false;</script>';
							}else{
								if(move_uploaded_file($_FILES["photo3"]["tmp_name"], $target_file3))
								{
									$photo3 = "images/ministry/photo-$gaact/".basename($_FILES["photo3"]["name"]);
								}				
							}		
						}
						else
						{
							$photo3=$res["photo3"];
						}
						
						$target_file4 = $target_dir . basename($_FILES["photo4"]["name"]);
						$uploadOk = 1;
						$imageFileType4 = pathinfo($target_file4,PATHINFO_EXTENSION);
						if ($_FILES["photo4"]["name"]!=''){
							if($imageFileType4 != "jpg" && $imageFileType4 !="png" && $imageFileType4 !="jpeg" && $imageFileType4 !="gif"){
								//echo "sorry, only jpg, jpeg, Png & gif files are allowed.";
								echo '<script type="text/javascript">alert("Sorry, sorry, only jpg, jpeg, Png & gif files are allowed");return false;</script>';
							}else{
								if(move_uploaded_file($_FILES["photo4"]["tmp_name"], $target_file4))
								{
									$photo4 = "images/ministry/photo-$gaact/".basename($_FILES["photo4"]["name"]);
								}				
							}		
						}
						else
						{
							$photo4=$res["photo4"];
						}
						
						$target_file5 = $target_dir . basename($_FILES["photo5"]["name"]);
						$uploadOk = 1;
						$imageFileType5 = pathinfo($target_file5,PATHINFO_EXTENSION);
						if ($_FILES["photo5"]["name"]!=''){
							if($imageFileType5 != "jpg" && $imageFileType5 !="png" && $imageFileType5 !="jpeg" && $imageFileType5 !="gif"){
								//echo "sorry, only jpg, jpeg, Png & gif files are allowed.";
								echo '<script type="text/javascript">alert("Sorry, sorry, only jpg, jpeg, Png & gif files are allowed");return false;</script>';
							}else{
								if(move_uploaded_file($_FILES["photo5"]["tmp_name"], $target_file5))
								{
									$photo5 = "images/ministry/photo-$gaact/".basename($_FILES["photo5"]["name"]);
								}				
							}		
						}
						else
						{
							$photo5=$res["photo5"];
						}
						
						$target_file6 = $target_dir . basename($_FILES["photo6"]["name"]);
						$uploadOk = 1;
						$imageFileType6 = pathinfo($target_file6,PATHINFO_EXTENSION);
						if ($_FILES["photo6"]["name"]!=''){
							if($imageFileType6 != "jpg" && $imageFileType6 !="png" && $imageFileType6 !="jpeg" && $imageFileType6 !="gif"){
								//echo "sorry, only jpg, jpeg, Png & gif files are allowed.";
								echo '<script type="text/javascript">alert("Sorry, sorry, only jpg, jpeg, Png & gif files are allowed");return false;</script>';
							}else{
								if(move_uploaded_file($_FILES["photo6"]["tmp_name"], $target_file6))
								{
									$photo6 = "images/ministry/photo-$gaact/".basename($_FILES["photo6"]["name"]);
								}				
							}		
						}
						else
						{
							$photo6=$res["photo6"];
						}
						
						
						if($_GET["ministry_id"]=='')
						{
							mysqli_query($conn, "INSERT INTO tbl_ministry(title,fulldescription,photo1,photo2,photo3,photo4,photo5,photo6,date) VALUES
							('$title','$fulldescription','$photo1','$photo2','$photo3','$photo4','$photo5','$photo6','$date')"); 
							$deptid=mysqli_insert_id($conn);
						}
						else
						{
							mysqli_query($conn, "update tbl_ministry set title='$title',fulldescription='$fulldescription',photo1='$photo1',photo2='$photo2',photo3='$photo3',photo4='$photo4',photo5='$photo5',photo6='$photo6' where ministry_id='".$_GET["ministry_id"]."'");
						    $deptid=$_GET["ministry_id"];
						}
						//$	 = random_password(2);
						echo '<script>alert("Updated Succesfully.");window.location.href="'.URL.'ministry/1";</script>';
					}
				?>
                </div> 
			</div>
			</form>		
        </div>
    </div>
</div>
<?php include("footer.php"); ?>
<?php if($_GET["ministry_id"]!='') { ?>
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