<?php include_once("styles.php"); ?>
<?php include_once("video-script.php"); ?>   	
<body>
<!-- Navigation -->
<?php include_once("menu.php"); ?>
<!-- Header --> 
<!-- Flash -->
<div class="page-header">
  <div class="overlay-header"></div>
  <div class="container">
  <div class="row">
    <div class="col-sm-12 text-center">
    <h2 class="page-title"><?php echo $view["title"] ?></h2>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Video</li>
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
						<li class="nav-item <?php if ($page == 'church.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="church.php">Church</a> </li>
						<li class="nav-item <?php if ($page == 'literature.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="literature.php">Literature</a> </li>
				  </ul>
					</div>
				</nav>
			</div>



    </div>
    <div class="col-md-9">
      <div class="content">
        <h1><?php echo $view["title"] ?></h1>
        <div id="gallery" style="display:none;">
	        <?php
				$i=1;
				$sel=mysqli_query($conn , "select *from tbl_childrenlist order by childrenlist_id desc ");
				while($res=mysqli_fetch_assoc($sel))
				{	
                    preg_match("#([\/|\?|&]vi?[\/|=]|youtu\.be\/|embed\/)([a-zA-Z0-9_-]+)#", $res["youtubeid"], $matches);
                    $video_id = $matches[2]; 
			?>
			    <?php  if($res["videotype"]=='youtubeid') { ?>
				 <img alt="Youtube Video"
				 data-image="https://img.youtube.com/vi/<?php echo $video_id ?>/sddefault.jpg"
				 data-type="youtube"
				 data-videoid="<?php echo $video_id ?>"
				 data-description="<?php echo $res["title"] ?><?php  if($res["description"]!='') { ?> (<?php echo $res["description"] ?>)<?php } ?>">
				 <?php } ?>
				 <?php  if($res["videotype"]=='normalvideo') { ?>
				 <img alt="Html5 Video"
				 <?php  if($res["photo"]=='') { ?>src="images/thumbs/html5_video.png" <?php } ?>
				 <?php  if($res["photo"]!='') { ?>src="admin/<?php echo $res["photo"]?>" <?php } ?>
				 data-type="html5video"
				 data-videomp4="admin/<?php echo $res["attachment1"]?>"
				 data-description="<?php echo $res["title"] ?><?php  if($res["description"]!='') { ?>(<?php echo $res["description"] ?>)<?php } ?>">
				 <?php } ?>
			<?php } ?>	 
			<!--<img alt="Preview Image 1"
				 src="images/thumbs/thumb1.jpg"
				 data-image="images/big/image1.jpg"
				 data-description="Preview Image (Description Preview Image 1 DescriptionPreview Image 1 DescriptionPreview Image 1 DescriptionPreview Image 1 DescriptionPreview Image 1 Description 
				 ">
			
			<img alt="Preview Image 2"
				 src="images/thumbs/thumb2.jpg"
				 data-image="images/big/image2.jpg"
				 data-description="Preview Image 2 Description">

			<img alt="Youtube Video"
				 data-type="youtube"
				 data-videoid="A3PDXmYoF5U"
				 data-description="You can include youtube videos easily!">
				 
			<img alt="Preview Image 3"
				 src="images/thumbs/thumb3.jpg"
				 data-image="images/big/image3.jpg"
				 data-description="Preview Image 3 Description">

			<img alt="Vimeo Video"
				 data-type="vimeo"
				 src="http://i.vimeocdn.com/video/447294219_200x150.jpg"
				 data-image="http://i.vimeocdn.com/video/447294219_640.jpg"
				 data-videoid="73234449"
				 data-description="This gallery can also play vimeo videos!">
				
			<img alt="Preview Image 4"
				 src="images/thumbs/thumb4.jpg"
				 data-image="images/big/image4.jpg"
				 data-description="Preview Image 4 Description">
			
			<img alt="Html5 Video"
				 src="images/thumbs/html5_video.png"
				 data-type="html5video"
				 data-image="http://video-js.zencoder.com/oceans-clip.png"
				 data-videoogv="http://video-js.zencoder.com/oceans-clip.ogv"
				 data-videowebm="http://video-js.zencoder.com/oceans-clip.webm"
				 data-videomp4="http://video-js.zencoder.com/oceans-clip.mp4"
				 data-description="This is html5 video demo played by mediaelement2 player">
			
			<img alt="Preview Image 5"
				 src="images/thumbs/thumb1.jpg"
				 data-image="images/big/image1.jpg"
				 data-description="Preview Image 5 Description">

			<img alt="Wistia Video"			
				 src="images/thumbs/wistia_video.jpg"
				 data-type="wistia"
				 data-image="images/big/wistia_video.jpg"
				 data-videoid="9oedgxuciv"
				 data-description="Hey, the gallery plays Wistia videos too!">
					
			<img alt="Preview Image 6"
				 src="images/thumbs/thumb2.jpg"
				 data-image="images/big/image2.jpg"
				 data-description="Preview Image 6 Description">


			<img alt="Sound Cloud Track"			
				 src="images/thumbs/sound_cloud.jpg"
				 data-type="soundcloud"
				 data-image="images/thumbs/sound_cloud.jpg"
				 data-trackid="8390970"
				 data-description="This gallery can play a soundcloud track">

				 
			<img alt="Preview Image 7"
				 src="images/thumbs/thumb3.jpg"
				 data-image="images/big/image3.jpg"
				 data-description="Preview Image 7 Description">

				 
			<img alt="Preview Image 8"
				 src="images/thumbs/thumb4.jpg"
				 data-image="images/big/image4.jpg"
				 data-description="Preview Image 8 Description">
				 
			<img alt="Preview Image 9"
				 src="images/thumbs/thumb1.jpg"
				 data-image="images/big/image1.jpg"
				 data-description="Preview Image 9 Description">
			
			<img alt="Preview Image 10"
				 src="images/thumbs/thumb2.jpg"
				 data-image="images/big/image2.jpg"
				 data-description="Preview Image 10 Description">
				 
			<img alt="Preview Image 11"
				 src="images/thumbs/thumb3.jpg"
				 data-image="images/big/image3.jpg"
				 data-description="Preview Image 11 Description">
				-->			 
		</div>
		
		
		
      </div>
    </div>
  </div><br><br>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<script src="js/bootstrap.min.js"></script>
<script type="text/javascript">
	jQuery(document).ready(function(){
		jQuery("#gallery").unitegallery();
	});
</script>
</body>
</html>