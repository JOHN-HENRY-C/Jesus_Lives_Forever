<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Page title -->
    <title>Academic Calandar :: CSI JESSIE MOSES SCHOOL</title>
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
			    <li>ACADEMICS</li>
				<li><span><a href="<?php echo URL ?>academiccalandar" style="color: #067c70;">Academic Calandar</a></span></li>
				<li class="active">    <span><?php if($_GET["lid"]!=''){ echo'EDIT'; } ?><?php if($_GET["lid"]==''){ echo'ADD'; } ?></span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Academic Calandar
		</h4>
    </div>
	<div class="content animate-panel">
        <?php
			$res=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_academiccalandar where lid='".$_GET["lid"]."'"));		
		?>
        <div class="row">
            <form method="post" action="#" enctype="multipart/form-data">
			<div class="col-lg-6">
				<div class="hpanel">
					<div class="panel-body" style="padding: 0px;">
						<p align="center"><b><u>Academic Calandar INFORMATION</u></b></p>
						<div class="modal-body">
							<div class="col-md-12">
								<div class="form-group">
									 <label>Title</label>
									 <input type="text" name="title" autocomplete="off" required class="form-control" value="<?php echo $res["title"]?>">
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									 <label>Entry Date</label>
									 <input type="text" name="entrydate" readonly autocomplete="off" id="datapicker1" value="<?php echo $res["entrydate"]?>" class="form-control">
								</div><div class="clearfix"></div>
							</div>
						</div>
			        </div>
                </div>
			</div>	
			<div class="col-lg-6">
				<div class="hpanel">
					<div class="panel-body" style="padding: 0px;">
					    <p align="center"><b><u>ATTACHMENT</u></b></p>
						<div class="modal-body">
							<div class="col-md-12">
								<div class="col-md-8">
									<div class="form-group">
										 <label>Attachment 1 (Only Pdf)</label>
										 <input type="file" name="attachment1" accept=".pdf" class="form-control">
									</div><div class="clearfix"></div>
								</div>
								<div class="col-md-4">
									<?php if($res['attachment1']!='') { ?><br>
									<a href="<?php echo URL ?><?php echo $res['attachment1']; ?>" target="_blank">
									   <img src="<?php echo URL ?>images/pdf.png" width="30" height="30" />
									</a>
									&nbsp;
									<a title="Delete" onClick="return deleteImage('tbl_academiccalandar','lid','<?php echo $res['lid'];?>','attachment1','<?php echo $res['attachment1']; ?>');" style="cursor:pointer;">
										<i class="fa fa-trash"></i>
									</a>
									<?php } ?>
								</div>
							</div>
							<div class="col-md-12">
								<div class="col-md-8">
									<div class="form-group">
										 <label>Attachment 2 (Only Pdf)</label>
										 <input type="file" name="attachment2" accept=".pdf" class="form-control">
									</div><div class="clearfix"></div>
								</div>
								<div class="col-md-4">
									<?php if($res['attachment2']!='') { ?><br>
									<a href="<?php echo URL ?><?php echo $res['attachment2']; ?>" target="_blank">
									    <img src="<?php echo URL ?>images/pdf.png" width="30" height="30" />
									</a>
									&nbsp;
									<a title="Delete" onClick="return deleteImage('tbl_academiccalandar','lid','<?php echo $res['lid'];?>','attachment2','<?php echo $res['attachment2']; ?>');" style="cursor:pointer;">
										<i class="fa fa-trash"></i>
									</a>
									<?php } ?>
								</div>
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
									window.location.href="<?php echo URL."academiccalandar/".$_GET["lid"] ?>";
								}
								
							</script>
						</div>
			        </div>
			        <div class="clearfix"></div><br>
                </div>
			</div>
			<div class="col-lg-12">
				<div class="hpanel">
					<div class="panel-body" style="padding: 0px;">
						<p align="center"><b><u>FULL DESCRIPTION</u></b></p>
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
					<div class="panel-body" style="padding: 0px;">
					    <p align="center"><b><u>MULTI IMAGES [MAX 15 IMAGES]</u></b></p>
						<div class="modal-body">
							<div class="col-md-5">
								<div class="form-group">
									 <label>Image-<span style="color:red">only .jpg [Best View:800px x 600px]</label>
									 <input type="file" name="gallery[]" accept=".jpg" multiple="multiple" class="form-control">
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-12">
								<?php
									$selg=mysqli_query($conn , "select *from tbl_academiccalandar_img where lid='".$_GET["lid"]."'");
									while($resg=mysqli_fetch_assoc($selg))
									{
										?>
										
										<div class="col-md-2">
											<a href="<?php echo URL.($resg["images"]); ?>" class="fancybox" rel="ligthbox19">
											<img src="<?php echo URL.($resg["images"]); ?>" style="width:150px;height:150px;padding:10px;">
											</a>
											<a title="Delete" onclick="deleterec1('<?php echo $resg["imgid"]?>','imgid','tbl_academiccalandar_img','images','gallerylist')">									
											<i class="fa fa-trash fa-2x" aria-hidden="true" style="padding-left:50px;padding-right:20px"></i>
											</a>
										</div>									
										<?php								
									}
								?> 
							</div>
						</div>
						<script>
							function deleterec1(id, delcol, table , imagecol, page)
							{ 
								var c=window.confirm("Are you sure to Delete..");
								if(c)
								{
									$.get("<?php echo URL ?>scripts.php?action=deleterec&table="+table+"&page="+page+"&imagecol="+imagecol+"&id="+id+"&delcol="+delcol+"&rpage="+page , dispdeleterec1);		
								}
							}
							function dispdeleterec1()
							{
								window.location.href="<?php echo URL."academiccalandar/".$_GET["lid"] ?>";
							}
							
						</script>
			        </div>
			        <div class="clearfix"></div><br>
                </div>
			</div>
			<div class="col-lg-12">
                <div class="hpanel">
				<input type="submit" name="submitprograms" class="btn btn-primary" value="Submit"> 
				<?php
					if(isset($_REQUEST["submitprograms"]))
					{ 			
                        $title=str_replace("'","", $_POST["title"]);
						$entrydate=str_replace("'","", $_POST["entrydate"]);
						$fulldescription=str_replace("'","", $_POST["fulldescription"]);
						
						$gaii=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_academiccalandar order by lid desc"));
						if($_GET["lid"]=='') {	
							if($gaii["lid"]=='') { $gaact='1';  }
							if($gaii["lid"]!='') { $gaact=$gaii["lid"]+1;  }
						}	
						if($_GET["lid"]!='') {	$gaact=$_GET["lid"];   }
						mkdir("images/academiccalandar/caland-$gaact", 0777);
												
						date_default_timezone_set('Asia/Calcutta'); 
						$date = date('Y-m-d H:i:s');
						if($_FILES["attachment1"]["name"]!='')
						{
							$target_path = "images/academiccalandar/caland-$gaact/";
							$target_path = $target_path.$so_no."_". basename($_FILES['attachment1']['name']); 
							$fileextention1 = explode ('.',$_FILES["attachment1"]["name"]);     
							move_uploaded_file($_FILES["attachment1"]["tmp_name"], $attachment1=$target_path);
							unlink(attachment1);  unlink($res["attachment1"]);
						}
						else	{		$attachment1=$res["attachment1"];	}
						if($_FILES["attachment2"]["name"]!='')
						{
							$target_path = "images/academiccalandar/caland-$gaact/";
							$target_path = $target_path.$so_no."_". basename($_FILES['attachment2']['name']); 
							$fileextention1 = explode ('.',$_FILES["attachment2"]["name"]);     
							move_uploaded_file($_FILES["attachment2"]["tmp_name"], $attachment2=$target_path);
							unlink(attachment2);    unlink($res["attachment2"]);
						}
						else	{		$attachment2=$res["attachment2"];	}
						
						if($_GET["lid"]=='')
						{
							mysqli_query($conn, "INSERT INTO tbl_academiccalandar(title,entrydate,fulldescription,attachment1,attachment2,date) VALUES
							('$title','$entrydate','$fulldescription','$attachment1','$attachment2','$date')"); 
							$deptid=mysqli_insert_id($conn);
						}
						else
						{
							mysqli_query($conn, "update tbl_academiccalandar set title='$title',entrydate='$entrydate',fulldescription='$fulldescription',attachment1='$attachment1',attachment2='$attachment2' where lid='".$_GET["lid"]."'");
						    $deptid=$_GET["lid"];
						}
						//$	 = random_password(2);
						if(isset($_FILES['gallery']) && count($_FILES['gallery']['error']) == 1 && $_FILES['gallery']['error'][0] > 0)
						{
						}
						else
						{										
						foreach($_FILES["gallery"]["tmp_name"] as $key=>$tmp_name)
						{
							$i=1;
							$imagename1 = $_FILES['gallery']['name'][$key];
							$fileextentionsss = explode('.',$_FILES['gallery']['name'][$key]);
							$filedetailss = $fileextentionsss[$i];
							$source1 = $_FILES['gallery']['tmp_name'][$key];
							$target1 = "images/academiccalandar/caland-$gaact/".$imagename1;
							move_uploaded_file($source1, $target1);
							$imagepath1 = $imagename1;
							$save1 = "images/academiccalandar/caland-$gaact/multiphoto".time()."." . $filedetailss; //This is the new file you saving
							$file1 = "images/academiccalandar/caland-$gaact/" . $imagepath1; //This is the original file
							list($width1, $height1) = getimagesize($file1) ; 
							$tn1 = imagecreatetruecolor($width1, $height1) ; 
							$image1 = imagecreatefromjpeg($file1) ; 
							imagecopyresampled($tn1, $image1, 0, 0, 0, 0, $width1, $height1, $width1, $height1) ; 
							imagejpeg($tn1, $save1, 70) ; 
							$file1 = "images/academiccalandar/caland-$gaact/multiphoto".time()."." . $filedetailss; //This is the new file you saving
							$file1 = "images/academiccalandar/caland-$gaact/" . $imagepath1; //This is the original file
							list($width1, $height1) = getimagesize($file1) ; 
							$modwidth1 = 800; 
							$diff = $width1 / $modwidth1;
							$modheight1 = 600 ; 
							$tn1 = imagecreatetruecolor($modwidth1, $modheight1) ; 
							$image1 = imagecreatefromjpeg($save1) ; 
							imagecopyresampled($tn1, $image1, 0, 0, 0, 0, $modwidth1, $modheight1, $width1, $height1) ; 
							$iim=imagejpeg($tn1, $save1, 70) ; 
							$n1=mysqli_query($conn, "INSERT INTO tbl_academiccalandar_img(lid,images,album) VALUES ('$deptid','$save1','')");
							$i++;
							unlink($target1);
						}
						}
						echo '<script>alert("Updated Succesfully.");window.location.href="'.URL.'academiccalandarlist";</script>';
					}
				?>
                </div> 
			</div>
			</form>		
        </div>
    </div>
</div>
<?php include("footer.php"); ?>
<?php if($_GET["lid"]!='') { ?>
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