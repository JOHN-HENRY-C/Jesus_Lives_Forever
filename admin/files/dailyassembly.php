<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Page title -->
    <title>Daily Assembly :: CSI JESSIE MOSES SCHOOL</title>
    <?php include("css.php"); ?>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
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
				<li>CAMPUS LIFE</li>
				<li><span><a href="<?php echo URL ?>dailyassembly" style="color: #067c70;">Daily Assembly</a></span></li>
				<li class="active">    <span><?php if($_GET["lid"]!=''){ echo'EDIT'; } ?><?php if($_GET["lid"]==''){ echo'ADD'; } ?></span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Daily Assembly
		</h4>
    </div>
	<div class="content animate-panel">
        <?php
			$res=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_dailyassembly where lid='".$_GET["lid"]."'"));		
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
						<p align="center"><b><u>DAILY ASSEMBLY INFORMATION</u></b></p>
						<div class="modal-body">
							<div class="col-md-12">
								<div class="form-group">
									 <label>Title</label>
									 <input type="text" name="title" autocomplete="off" required class="form-control" value="<?php echo $res["title"]?>">
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-8">
								<div class="form-group">
									<label>Video Type</label><br>
									<input type="radio" id="youtubeid" name="videotype" value="youtubeid" checked onClick="videotypechange('youtubeid');">
									<label>Youtube Video</label>&nbsp;&nbsp;
									<input type="radio" id="normalvideo" name="videotype" value="normalvideo" onClick="videotypechange('normalvideo');">
									<label>Normal Video</label>
								</div><div class="clearfix"></div>
							</div>
						</div>
			        </div>
                </div>
			</div>	
			<script>
			    function videotypechange(val)
				{ //alert(val);
					if(val=='youtubeid') { $("#youtubeattachment").show(); $("#videoattachment").hide(); }
					if(val=='normalvideo') { $("#youtubeattachment").hide(); $("#videoattachment").show(); }
				}
			</script>
			<div class="col-lg-6">
				<div class="hpanel">
					<div class="panel-body" style="padding: 0px;">
					    <p align="center"><b><u>ATTACHMENT</u></b></p>
						<div class="modal-body">
							<div class="col-md-12" id="youtubeattachment">
								<div class="col-md-12">
									<div class="form-group">
										 <label>Youtube ID</label>
										 <input type="text" name="youtubeid" id="youtubeid" value="<?php echo $res["youtubeid"]?>" class="form-control">
									</div><div class="clearfix"></div>
								</div>
							</div>
							<div class="col-md-12" id="videoattachment" style="display:none">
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
									<a title="Delete" onClick="return deleteImage('tbl_dailyassembly','lid','<?php echo $res['lid'];?>','attachment1','<?php echo $res['attachment1']; ?>');" style="cursor:pointer;">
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
									window.location.href="<?php echo URL."dailyassembly/".$_GET["lid"] ?>";
								}
								
							</script>
						</div>
			        </div>
			        <div class="clearfix"></div><br>
                </div>
			</div>
			<!--<div class="col-lg-12">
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
									 <label>Gallery Image-<span style="color:red">only .jpg [Best View:800px x 600px]</label>
									 <input type="file" name="gallery[]" accept=".jpg" multiple="multiple" class="form-control">
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-12">
								<?php
									$selg=mysqli_query($conn , "select *from tbl_dailyassembly_img where lid='".$_GET["lid"]."'");
									while($resg=mysqli_fetch_assoc($selg))
									{
										?>
										
										<div class="col-md-2">
											<a href="<?php echo URL.($resg["images"]); ?>" class="fancybox" rel="ligthbox19">
											<img src="<?php echo URL.($resg["images"]); ?>" style="width:150px;height:150px;padding:10px;">
											</a>
											<a title="Delete" onclick="deleterec1('<?php echo $resg["imgid"]?>','imgid','tbl_dailyassembly_img','images','gallerylist')">									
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
								window.location.href="<?php echo URL."dailyassembly/".$_GET["lid"] ?>";
							}
							
						</script>
			        </div>
			        <div class="clearfix"></div><br>
                </div>
			</div>-->
			<div class="col-lg-12">
                <div class="hpanel">
				<input type="submit" name="submitprograms" class="btn btn-primary" value="Submit"> 
				<?php
					if(isset($_REQUEST["submitprograms"]))
					{ 			
                        $title=str_replace("'","", $_POST["title"]);
						$videotype=str_replace("'","", $_POST["videotype"]);
						//$fulldescription=str_replace("'","", $_POST["fulldescription"]);
						date_default_timezone_set('Asia/Calcutta'); 
						$date = date('Y-m-d H:i:s');
						
						if($videotype=='youtubeid'){ 
                            $youtubeid=str_replace("'","", $_POST["youtubeid"]);
                            if($_GET["lid"]=='')
							{
								mysqli_query($conn, "INSERT INTO tbl_dailyassembly(title,videotype,youtubeid,date) VALUES
								('$title','$videotype','$youtubeid','$date')"); 
								echo '<script>alert("Inserted Succesfully.");window.location.href="'.URL.'dailyassemblylist";</script>';
							}
							else
							{
								mysqli_query($conn, "update tbl_dailyassembly set title='$title',videotype='$videotype',youtubeid='$youtubeid' where lid='".$_GET["lid"]."'");
							    echo '<script>alert("Updated Succesfully.");window.location.href="'.URL.'dailyassemblylist";</script>';
							}
						}
						if($videotype=='normalvideo'){ 
                            if($_FILES["attachment1"]["name"]!='')
							{
								$target_path = "images/dailyassembly/";
								$target_path = $target_path."_". basename($_FILES['attachment1']['name']); 
								$fileextention1 = explode ('.',$_FILES["attachment1"]["name"]);     
								move_uploaded_file($_FILES["attachment1"]["tmp_name"], $attachment1=$target_path);
								unlink(attachment1);  unlink($res["attachment1"]);
							}
							else	{		$attachment1=$res["attachment1"];	}
							if($_GET["lid"]=='')
							{
								mysqli_query($conn, "INSERT INTO tbl_dailyassembly(title,videotype,attachment1,date) VALUES
								('$title','$videotype','$attachment1','$date')"); 
								echo '<script>alert("Inserted Succesfully.");window.location.href="'.URL.'dailyassemblylist";</script>';
							}
							else
							{
								mysqli_query($conn, "update tbl_dailyassembly set title='$title',videotype='$videotype',attachment1='$attachment1' where lid='".$_GET["lid"]."'");
								echo '<script>alert("Updated Succesfully.");window.location.href="'.URL.'dailyassemblylist";</script>';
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