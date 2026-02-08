<?php include_once("styles.php"); ?>
<script type="text/javascript" src="html5gallery/html5gallery.js"></script>
<style type="text/css">
div.guide {margin:12px 24px;}
div.guide span {color:#ff0000; font:italic 14px Arial, Helvetica, sans-serif;}
div.guide p {color:#000000; font:14px Arial, Helvetica, sans-serif;}
div.guide pre {color:#990000;}
div.guide p.title {color:#df501f; font:18px Arial, Helvetica, sans-serif;}
</style>
<body>
<!-- Navigation -->
<?php include_once("menu.php"); ?>
<!-- Header --> 
<!-- Flash -->
<?php include_once("flash.php"); ?>
<!--Content-->
<div class="container">
  <div class="row">
    <div class="col-md-3">
      <?php include_once("side-menu.php"); ?>
    </div>
    <div class="col-md-9">
      <div class="content">
        <h1><?php echo ucwords(str_replace("-"," ",str_replace(".php","",$page))) ?></h1>
        <div style="display:none;margin:0 auto;" class="html5gallery" data-skin="horizontal" data-width="480" data-height="272" data-resizemode="fill">
		
			<!-- Add images to Gallery -->
			<a href="https://www.youtube.com/watch?v=P09c1Iq8Wkc"><img src="https://img.youtube.com/vi/P09c1Iq8Wkc/sddefault.jpg" alt="Youtube Video" data-description="Preview Image 1 Preview Image 1 Preview Image 1 Preview Image 1 Preview Image 1 Preview Image 1 Preview Image 1 Preview Image 1 Preview Image 1 Preview Image 1"></a>
			<a href="http://www.youtube.com/embed/YE7VzlLtp-4"><img src="http://img.youtube.com/vi/YE7VzlLtp-4/2.jpg" alt="Youtube Video"></a>
			<a href="http://www.youtube.com/embed/YE7VzlLtp-4"><img src="http://img.youtube.com/vi/YE7VzlLtp-4/2.jpg" alt="Youtube Video"></a>
			<a href="images/Big_Buck_Bunny.mp4" data-webm="images/Big_Buck_Bunny.webm"><img src="images/Big_Buck_Bunny.jpg" alt="Big Buck Bunny, Copyright Blender Foundation"></a>
			<a href="http://www.youtube.com/embed/YE7VzlLtp-4"><img src="http://img.youtube.com/vi/YE7VzlLtp-4/2.jpg" alt="Youtube Video"></a>
			<a href="http://player.vimeo.com/video/1084537?title=0&amp;byline=0&amp;portrait=0"><img src="images/Big_Buck_Bunny.jpg" alt="Vimeo Video"></a>
		    <a href="https://www.youtube.com/watch?v=P09c1Iq8Wkc"><img src="https://img.youtube.com/vi/P09c1Iq8Wkc/sddefault.jpg" alt="Youtube Video" data-description="Preview Image 2 Description"></a>
			<a href="http://www.youtube.com/embed/YE7VzlLtp-4"><img src="http://img.youtube.com/vi/YE7VzlLtp-4/2.jpg" alt="Youtube Video"></a>
			<a href="http://www.youtube.com/embed/YE7VzlLtp-4"><img src="http://img.youtube.com/vi/YE7VzlLtp-4/2.jpg" alt="Youtube Video"></a>
			<a href="images/Big_Buck_Bunny.mp4" data-webm="images/Big_Buck_Bunny.webm"><img src="images/Big_Buck_Bunny.jpg" alt="Big Buck Bunny, Copyright Blender Foundation"></a>
			<a href="http://www.youtube.com/embed/YE7VzlLtp-4"><img src="http://img.youtube.com/vi/YE7VzlLtp-4/2.jpg" alt="Youtube Video"></a>
			<a href="http://player.vimeo.com/video/1084537?title=0&amp;byline=0&amp;portrait=0"><img src="images/Big_Buck_Bunny.jpg" alt="Vimeo Video"></a>
		</div>
      </div>
    </div>
  </div>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
</body>
</html>