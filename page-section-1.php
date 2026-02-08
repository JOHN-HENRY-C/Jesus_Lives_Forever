<!-- Page Section 1 -->
<div class="page-section-1 video-section">
  <div class="container">
    <div class="row">
      <div class="col-sm-12">
        <h2 align="center">TESTIMONY</h2><br>
        <h3>இயேசு கிறிஸ்து உங்களுக்கு அற்புதங்களைச் செய்கிறார்</h3>
        <br>
      </div>
    </div>
    <div class="row">
     <?php $res19=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_mediavideo order by lid desc limit 1 ")); 
	 preg_match("#([\/|\?|&]vi?[\/|=]|youtu\.be\/|embed\/)([a-zA-Z0-9_-]+)#", $res19["youtubeid"], $matches1);
     $video_id1 = $matches1[2];
	 ?>
      <div class="col-sm-8"><h4>Latest <i class="fa fa-play" aria-hidden="true"></i></h4><div class="position-relative video-section"><a class="video-play video-link" href="#"></a>
        <div class="clearfix video-bg" style="background: url(https://img.youtube.com/vi/<?php echo $video_id1 ?>/hqdefault.jpg) center center;">
          <div class="video-title">
            <div class="video-icon"><a href="#" class="video-play"><i class="fa fa-play-circle-o"></i></a></div>
            <h3><a href="."><?php echo $res19["title"]?></a></h3>
          </div>
        </div>
        <div class="video-wrap">
          <div class="fluid-width-video-wrapper" style="padding-top: 56.2061%;">
            <iframe src="https://www.youtube.com/embed/<?php echo $video_id1 ?>" allowfullscreen=""></iframe>
          </div>
        </div>
        </div>
      </div>
      <div class="col-sm-4">
      <h4>Previous Video</h4>
        <div class="video-section-list ps-container ps-theme-default ps-active-y">
          <ul>
            <?php
			$sel2=mysqli_query($conn , "select *from tbl_mediavideo order by lid desc limit 6 ");
			while($res2=mysqli_fetch_assoc($sel2))
			{
				preg_match("#([\/|\?|&]vi?[\/|=]|youtu\.be\/|embed\/)([a-zA-Z0-9_-]+)#", $res2["youtubeid"], $matches);
                 $video_id = $matches[2]; 
				?>
			<li>
              <div class="video-sect-back video-sect-back-mini" style="background: url(https://img.youtube.com/vi/<?php echo $video_id ?>/sddefault.jpg) center center; background-size:cover;"><a href="." data-big-image="https://img.youtube.com/vi/<?php echo $video_id ?>/hqdefault.jpg" data-video-title="<?php echo $res2["title"]?>" data-video-url="https://www.youtube.com/embed/<?php echo $video_id ?>"></a>
                <div class="video-title-icon"><i class="fa fa-play-circle-o"></i></div>
              </div>
              <div class="video-section-title-mini" style="width: 100%;"> <a href="." data-big-image="https://img.youtube.com/vi/<?php echo $video_id ?>/hqdefault.jpg" data-video-title="<?php echo $res2["title"]?>" data-video-url="https://www.youtube.com/embed/<?php echo $video_id ?>"><?php echo $res2["title"]?> </a> </div>
            </li>
			<?php } ?>	
            
          </ul>
        </div>
      </div>
    </div>
  </div>
  <!--<div class="container">
    <div class="col-lg-12">
      <div class="title-read-more video-section-more ">
        <h6><a href="video-view.php?videocategory_id=1">MORE TESTIMONY <i>from</i> <b>JLF</b></a></h6>
      </div>
    </div>
  </div>-->
</div>
<!-- Page Section 1 --> 