<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Page title -->
    <title>Video :: JESUS LIVES FOREVER</title>
    <?php include("css.php"); ?>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
</head>
<body class="fixed-navbar fixed-sidebar">
<?php include"top.php" ?>
<!-- Navigation -->
<?php include"side.php" ?>
<?php
$resvideo=mysqli_fetch_assoc(mysqli_query($conn , "select *from tbl_videocategory where videocategory_id='".$_GET["videocategory_id"]."'"));
?>
<!-- Main Wrapper -->
<div id="wrapper">
    <div class="color-line"></div>
	<div class="panel-body topbreadcrumb">
		<div id="hbreadcrumb" class="pull-right">
			<ol class="hbreadcrumb breadcrumb">
				<li>VIDEO</li>
				<li><span><a href="<?php echo URL ?>videoadd" style="color: #067c70;">Video</a></span></li>
				<li class="active">    <span><?php if($_GET["lid"]!=''){ echo'EDIT'; } ?><?php if($_GET["lid"]==''){ echo'ADD'; } ?></span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			VIDEO - <?php echo $resvideo["title"]?> &nbsp;
		</h4>
    </div>
	<div class="content animate-panel">
        <?php
			$res=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_mediavideo where lid='".$_GET["lid"]."'"));		
		?>
		<script>				
		<?php if($_GET["lid"]!=''){ ?>
		$(document).ready(function(){
			<?php if($res["videotype"]=='normalvideo'){ ?>
			$('#youtubeattachment').hide();$('#videoattachment').show();
			$("#youtubeid"). prop("checked", false);  $("#normalvideo"). prop("checked", true);
			<?php } ?>
		});
		<?php } ?>
		</script>
        <div class="row">
            <form method="post" action="#" enctype="multipart/form-data">
			<div class="col-lg-6">
				<div class="hpanel">
					<div class="panel-body" style="padding: 0px;">
						<p align="center"><b><u>VIDEO INFORMATION</u></b></p>
						<div class="modal-body">
							<div class="col-md-12">
								<div class="form-group">
									 <label>Title <span style="color:red">*</span></label>
									 <input type="text" name="title" autocomplete="off" required class="form-control" value="<?php echo $res["title"]?>">
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									 <label>Description <span style="color:red">(Max Length : 200character)</span></label>
									 <textarea name="description" id="description" maxlength="200" autocomplete="off" class="form-control"><?php echo $res["description"]?></textarea>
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
							<div class="col-md-8">
								<div class="form-group">
									<label>Video Type <span style="color:red">*</span></label><br>
									<input type="radio" id="youtubeid" name="videotype" value="youtubeid" checked onClick="videotypechange('youtubeid');">
									<label>Youtube Video</label>&nbsp;&nbsp;
									<input type="radio" id="normalvideo" name="videotype" value="normalvideo" onClick="videotypechange('normalvideo');">
									<label>Normal Video</label>
								</div><div class="clearfix"></div>
							</div>
							<script>
								function videotypechange(val)
								{ //alert(val);
									if(val=='youtubeid') { $("#youtubeattachment").show(); $("#videoattachment").hide(); }
									if(val=='normalvideo') { $("#youtubeattachment").hide(); $("#videoattachment").show(); }
								}
							</script>
							<div class="col-md-12" id="youtubeattachment">
								<div class="col-md-12">
									<div class="form-group">
										 <label>Youtube URL <span style="color:red">*</span></label>
										 <input type="text" name="youtubeid" id="youtubeid" value="<?php echo $res["youtubeid"]?>" class="form-control">
									</div><div class="clearfix"></div>
								</div>
							</div>
							<div class="col-md-12" id="videoattachment" style="display:none">
								<div class="col-md-8">
									<div class="form-group">
										 <label>Video Key Photo </label>
										 <input type="file" name="photo" accept=".jpg,.png" class="form-control" >
										 <span style="color:red">Max Upload File Size : 1MB </span>
									</div><div class="clearfix"></div>
								</div>
								<div class="col-md-4">
									<?php 
										if($res["photo"]!=''){
											echo '<br><a class="fancybox" rel="ligthbox18" href="'.URL.$res["photo"].'"><img src='.URL.$res["photo"].' width="60" height="40" ></a>';
										}
									?>
								</div>
								<div class="col-md-8">
									<div class="form-group">
										 <label>Attachment (Video)</label>
										 <input type="file" name="attachment1" accept="video/*" class="form-control">
									</div><div class="clearfix"></div>
								</div>
								<div class="col-md-4">
									<?php if($res['attachment1']!='') { ?><br>
									<a href="<?php echo URL ?><?php echo $res['attachment1']; ?>" target="_blank">
									   <img src="<?php echo URL ?>img/video.jpg" width="70" height="70" />
									</a>
									&nbsp;
									<a title="Delete" onClick="return deleteImage('tbl_mediavideo','lid','<?php echo $res['lid'];?>','attachment1','<?php echo $res['attachment1']; ?>');" style="cursor:pointer;">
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
									window.location.href="<?php echo URL ?>videolist/<?php echo $_GET["videocategory_id"] ?>/<?php echo$_GET["lid"] ?>";
								}
								
							</script>
						</div>
			        </div>
			        <div class="clearfix"></div><br>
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
						$videotype=str_replace("'","", $_POST["videotype"]);
						$description=str_replace("'","", $_POST["description"]);
						//$fulldescription=str_replace("'","", $_POST["fulldescription"]);
						date_default_timezone_set('Asia/Calcutta'); 
						$date = date('Y-m-d H:i:s');
						
						if($videotype=='youtubeid'){ 
                            $youtubeid=str_replace("'","", $_POST["youtubeid"]);
                            if($_GET["lid"]=='')
							{
								mysqli_query($conn, "INSERT INTO tbl_mediavideo(videocategory_id,title,description,videotype,youtubeid,date) VALUES
								('".$_GET["videocategory_id"]."','$title','$description','$videotype','$youtubeid','$date')"); 
								echo '<script>alert("Inserted Succesfully.");window.location.href="'.URL.'videolist/'.$_GET["videocategory_id"].'";</script>';
							}
							else
							{
								mysqli_query($conn, "update tbl_mediavideo set title='$title',description='$description',videotype='$videotype',youtubeid='$youtubeid' where lid='".$_GET["lid"]."'");
							    echo '<script>alert("Updated Succesfully.");window.location.href="'.URL.'videolist/'.$_GET["videocategory_id"].'";</script>';
							}
						}
						if($videotype=='normalvideo'){ 
                            if($_FILES["attachment1"]["name"]!='')
							{
								$target_path = "images/mediavideo/";
								$target_path = $target_path."_". basename($_FILES['attachment1']['name']); 
								$fileextention1 = explode ('.',$_FILES["attachment1"]["name"]);     
								move_uploaded_file($_FILES["attachment1"]["tmp_name"], $attachment1=$target_path);
								unlink(attachment1);  unlink($res["attachment1"]);
							}
							else	{		$attachment1=$res["attachment1"];	}
							
							$gaii=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_mediavideo order by lid desc"));
							if($_GET["lid"]=='') {	
								if($gaii["lid"]=='') { $gaact='1';  }
								if($gaii["lid"]!='') { $gaact=$gaii["lid"]+1;  }
							}	
							if($_GET["lid"]!='') {	$gaact=$_GET["lid"];   }
							mkdir("images/mediavideo/photo-$gaact", 0777);
													
							date_default_timezone_set('Asia/Calcutta'); 
							$date = date('Y-m-d H:i:s');
							$target_dir = "images/mediavideo/photo-$gaact/";
							$target_file = $target_dir . basename($_FILES["photo"]["name"]);
							$uploadOk = 1;
							$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
							// Check if image file is a actual image or fake image

							//aloow certain file formats
							if ($_FILES["photo"]["name"]!=''){
								if($imageFileType != "jpg" && $imageFileType !="png" && $imageFileType !="jpeg" && $imageFileType !="gif"){
									//echo "sorry, only jpg, jpeg, Png & gif files are allowed.";
									echo '<script type="text/javascript">alert("Sorry, sorry, only jpg, jpeg, Png & gif files are allowed");return false;</script>';
								}else{
									if(move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file))
									{
										$photo = "images/mediavideo/photo-$gaact/".basename($_FILES["photo"]["name"]);
									}				
								}		
							}
							else
							{
								$photo=$res["photo"];
							}	
							
							if($_GET["lid"]=='')
							{
								mysqli_query($conn, "INSERT INTO tbl_mediavideo(videocategory_id,title,description,videotype,attachment1,photo,date) VALUES
								('".$_GET["videocategory_id"]."','$title','$description','$videotype','$attachment1','$photo','$date')"); 
								echo '<script>alert("Inserted Succesfully.");window.location.href="'.URL.'videolist/'.$_GET["videocategory_id"].'";</script>';
							}
							else
							{
								mysqli_query($conn, "update tbl_mediavideo set title='$title',description='$description',videotype='$videotype',attachment1='$attachment1',photo='$photo' where lid='".$_GET["lid"]."'");
								echo '<script>alert("Updated Succesfully.");window.location.href="'.URL.'videolist/'.$_GET["videocategory_id"].'";</script>';
							}
						}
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