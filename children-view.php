<?php include_once("styles.php"); ?>
<?php include_once("video-script.php"); ?>   
<style>
    .MultiCarousel { float: left; overflow: hidden; padding: 15px; width: 100%; position:relative; }
    .MultiCarousel .MultiCarousel-inner { transition: 1s ease all; float: left; }
        .MultiCarousel .MultiCarousel-inner .item { float: left;}
        .MultiCarousel .MultiCarousel-inner .item > div { text-align: center; padding:10px; margin:10px; background:#f1f1f1; color:#666;}
    .MultiCarousel .leftLst, .MultiCarousel .rightLst { position:absolute; border-radius:50%;top:calc(50% - 20px); }
    .MultiCarousel .leftLst { left:0; }
    .MultiCarousel .rightLst { right:0; }
    
        .MultiCarousel .leftLst.over, .MultiCarousel .rightLst.over { pointer-events: none; background:#ccc; }
</style>
<script>
    $(document).ready(function () {
    var itemsMainDiv = ('.MultiCarousel');
    var itemsDiv = ('.MultiCarousel-inner');
    var itemWidth = "";

    $('.leftLst, .rightLst').click(function () {
        var condition = $(this).hasClass("leftLst");
        if (condition)
            click(0, this);
        else
            click(1, this)
    });

    ResCarouselSize();




    $(window).resize(function () {
        ResCarouselSize();
    });

    //this function define the size of the items
    function ResCarouselSize() {
        var incno = 0;
        var dataItems = ("data-items");
        var itemClass = ('.item');
        var id = 0;
        var btnParentSb = '';
        var itemsSplit = '';
        var sampwidth = $(itemsMainDiv).width();
        var bodyWidth = $('body').width();
        $(itemsDiv).each(function () {
            id = id + 1;
            var itemNumbers = $(this).find(itemClass).length;
            btnParentSb = $(this).parent().attr(dataItems);
            itemsSplit = btnParentSb.split(',');
            $(this).parent().attr("id", "MultiCarousel" + id);


            if (bodyWidth >= 1200) {
                incno = itemsSplit[1];
                itemWidth = sampwidth / incno;
            }
            else if (bodyWidth >= 992) {
                incno = itemsSplit[1];
                itemWidth = sampwidth / incno;
            }
            else if (bodyWidth >= 768) {
                incno = itemsSplit[1];
                itemWidth = sampwidth / incno;
            }
            else {
                incno = itemsSplit[0];
                itemWidth = sampwidth / incno;
            }
            $(this).css({ 'transform': 'translateX(0px)', 'width': itemWidth * itemNumbers });
            $(this).find(itemClass).each(function () {
                $(this).outerWidth(itemWidth);
            });

            $(".leftLst").addClass("over");
            $(".rightLst").removeClass("over");

        });
    }


    //this function used to move the items
    function ResCarousel(e, el, s) {
        var leftBtn = ('.leftLst');
        var rightBtn = ('.rightLst');
        var translateXval = '';
        var divStyle = $(el + ' ' + itemsDiv).css('transform');
        var values = divStyle.match(/-?[\d\.]+/g);
        var xds = Math.abs(values[4]);
        if (e == 0) {
            translateXval = parseInt(xds) - parseInt(itemWidth * s);
            $(el + ' ' + rightBtn).removeClass("over");

            if (translateXval <= itemWidth / 2) {
                translateXval = 0;
                $(el + ' ' + leftBtn).addClass("over");
            }
        }
        else if (e == 1) {
            var itemsCondition = $(el).find(itemsDiv).width() - $(el).width();
            translateXval = parseInt(xds) + parseInt(itemWidth * s);
            $(el + ' ' + leftBtn).removeClass("over");

            if (translateXval >= itemsCondition - itemWidth / 2) {
                translateXval = itemsCondition;
                $(el + ' ' + rightBtn).addClass("over");
            }
        }
        $(el + ' ' + itemsDiv).css('transform', 'translateX(' + -translateXval + 'px)');
    }

    //It is used to get some elements from btn
    function click(ell, ee) {
        var Parent = "#" + $(ee).parent().attr("id");
        var slide = $(Parent).attr("data-slide");
        ResCarousel(ell, Parent, slide);
    }

});
</script>  	
<body>
<!-- Navigation -->
<?php include_once("menu.php"); ?>
<!-- Header --> 
<?php
	$view=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_childrencategory where childrencategory_id='".$_GET["childrencategory_id"]."' "));		
?>
<!-- Flash -->
<div class="page-header">
  <div class="overlay-header"></div>
  <div class="container">
  <div class="row">
    <div class="col-sm-12 text-center">
    <h2 class="page-title"><?php echo $view["title"] ?></h2>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
		<li class="breadcrumb-item"><a href="#">Ministries</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo $view["title"] ?></li>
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
							     <?php if($res["childrencategory_id"]!='4') { ?>
								 <li <?php if(($_GET["childrencategory_id"])==($res["childrencategory_id"])) {  ?>class="active"<?php } ?>><a href="children-view.php?childrencategory_id=<?php echo $res["childrencategory_id"]; ?>"><?php echo $res["title"]; ?></a></li>
							     <?php } ?>
								 <?php if($res["childrencategory_id"]=='4') { ?>
								 <li <?php if(($_GET["childrencategory_id"])==($res["childrencategory_id"])) {  ?>class="active"<?php } ?>><a href="childrendetail-view.php?childrencategory_id=<?php echo $res["childrencategory_id"]; ?>"><?php echo $res["title"]; ?></a></li>
							     <?php } ?>
							<?php } ?>
						  </ul>
						</li>
						<li class="nav-item <?php if ($page == 'church.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="church.php">Church</a> </li>
						<li class="nav-item <?php if ($page == 'literature.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="literature.php">Free Bible</a> </li>
				  </ul>
					</div>
				</nav>
			</div>
    </div>
	<?php
	   $rescount=mysqli_num_rows(mysqli_query($conn , "select *from tbl_childrenlist where childrencategory_id='".$_GET["childrencategory_id"]."' "));
	?>
    <div class="col-md-9">
      <div class="content">
        <?php
				$i=1;
				$sel=mysqli_query($conn , "select *from tbl_childrenlist where childrencategory_id='".$_GET["childrencategory_id"]."' order by childrenlist_id desc ");
				while($res=mysqli_fetch_assoc($sel))
				{	
                    //$video_id = explode("?v=", $res["youtubeid"]);
                    //$video_id = $video_id[1];
					
					preg_match("#([\/|\?|&]vi?[\/|=]|youtu\.be\/|embed\/)([a-zA-Z0-9_-]+)#", $res["youtubeid"], $matches);
                    $video_id = $matches[2]; 
			?>
           	<div class="row" id="bible<?php echo $res["childrenlist_id"] ?>" <?php if($i!='1') { ?>style="display:none"<?php } ?>>
               	<h4><?php echo $res["title"] ?></h4>
               	<?php  if($res["videotype"]=='youtubeid') { ?>
               	<iframe class="videoown" width="100%" height="381" src="https://www.youtube.com/embed/<?php echo $video_id ?>" frameborder="0" allowfullscreen=""></iframe>
               	<?php } ?>
				<?php  if($res["videotype"]=='normalvideo') { ?>
				<img src="admin/<?php echo $res["photo"]?>" width="800" height="381" >
				<?php } ?>
               	<p><?php echo $res["description"] ?></p>
            </div>
            <?php $i++; } ?>
           	<div class="row">
        		<div class="MultiCarousel" data-items="1,3,5,6" data-slide="1" id="MultiCarousel"  data-interval="1000">
                    <div class="MultiCarousel-inner">
                        <?php
            				$rescount3=mysqli_num_rows(mysqli_query($conn , "select *from tbl_childrenlist order by childrenlist_id desc "));
            				$sel3=mysqli_query($conn , "select *from tbl_childrenlist where childrencategory_id='".$_GET["childrencategory_id"]."' order by childrenlist_id desc ");
            				while($res3=mysqli_fetch_assoc($sel3))
            				{	
                                //$video_id = explode("?v=", $res["youtubeid"]);
                                //$video_id = $video_id[1];
            					
            					preg_match("#([\/|\?|&]vi?[\/|=]|youtu\.be\/|embed\/)([a-zA-Z0-9_-]+)#", $res3["youtubeid"], $matches3);
                                $video_id3 = $matches3[2]; 
            			?>
                        <div class="item">
                            <div class="pad15" onClick="videotypechange<?php echo $res3["childrenlist_id"] ?>('<?php echo $res3["childrenlist_id"] ?>');" style="cursor:pointer">
                                <?php  if($res3["videotype"]=='youtubeid') { ?>
                                <img alt="" src="https://img.youtube.com/vi/<?php echo $video_id3 ?>/sddefault.jpg" height="180" width="220">
                                <?php } ?>
                                <?php  if($res3["videotype"]=='normalvideo') { ?>
                                <img src="admin/<?php echo $res3["photo"]?>" height="180" width="220">
                                <?php } ?>
                                <small><?php echo $res3["title"] ?></small>
                            </div>
                        </div>
                        <script>
							function videotypechange<?php echo $res3["childrenlist_id"] ?>(val)
							{ //alert(val);return false;
								var i;
                                for (i = 1; i < <?php echo $rescount3+1; ?>; i++) {
                                    $("#bible"+i).hide();
                                }
                                $("#bible<?php echo $res3["childrenlist_id"] ?>").show();
							}
						</script>
                        <?php } ?>
                        
                    </div>
                    <button class="btn btn-primary leftLst"><</button>
                    <button class="btn btn-primary rightLst">></button>
                </div>
        	</div>
      </div>
      
    </div>
  </div><br><br><br>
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