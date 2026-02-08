<?php include_once("styles.php"); ?>
<style>
    .subnav-collapse .navbar-nav>li {
    width: 100%;
    padding-top: 16px;
}
</style>
<body>
<!-- Navigation -->
<?php include_once("menu.php"); ?>
<!-- Header --> 
<?php
	$view=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_printingcategory where printingcategory_id='".$_GET["printingcategory_id"]."' "));		
?>
<!-- Flash -->
<div class="page-header">
  <div class="overlay-header"></div>
  <div class="container">
  <div class="row">
    <div class="col-sm-12 text-center">
    <h2 class="page-title">Printing</h2>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
		<li class="breadcrumb-item"><a href="#">Printing</a></li>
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
						<?php
							$sel=mysqli_query($conn , "select *from tbl_printingcategory order by printingcategory_id asc ");
							while($res=mysqli_fetch_assoc($sel))
							{				
						?>
						<li> <a ><?php echo $res["title"]; ?> <span class="caret"></span></a>
						  <?php
						  $subcategorycount=mysqli_num_rows(mysqli_query($conn , "select *from tbl_printingsubcategory where printingcategory_id='".$res["printingcategory_id"]."' "));
						  if($subcategorycount!=''){
						  ?>
						  <ul>
							<?php
								$sel22=mysqli_query($conn , "select *from tbl_printingsubcategory where printingcategory_id='".$res["printingcategory_id"]."' ");
								while($subcategory=mysqli_fetch_assoc($sel22))
								{				
							?>
								 
								 <li <?php if(($_GET["printingsubcategory_id"])==($subcategory["printingsubcategory_id"])) {  ?>class="active"<?php } ?>><a href="printing-view.php?printingsubcategory_id=<?php echo $subcategory["printingsubcategory_id"]; ?>"><?php echo $subcategory["title"] ?></a></li>
							     
							<?php } ?>
						  </ul>
						  <?php } ?>
						</li>
						<?php } ?>
						
					  </ul>
					</div>
				</nav>
			</div>
    </div>
    <div class="col-md-9">
      <div class="content">
        <h1><?php echo $view["title"] ?></h1><br>
		<?php
			$i=1;
			$sel=mysqli_query($conn , "select *from tbl_printingsubcategory where printingsubcategory_id='".$_GET["printingsubcategory_id"]."' ");
			while($res=mysqli_fetch_assoc($sel))
			{	
                $subcategory=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_printingsubcategory where printingsubcategory_id='".$res["printingsubcategory_id"]."' "));			
		?>
		<?php if($i=='1') { ?><?php if($res["printingsubcategory_id"]!='') { ?><h3 style="color:red"><u><?php echo $res["title"] ?></u></h3><?php } ?><?php } ?>	
        <!--<h4><?php echo $res["title"] ?></h4>-->
			<div class="row">
			  <?php
			  //echo "select *from tbl_printing_img where printingsubcategory_id='".$_GET["printingsubcategory_id"]."' order by printing_id asc ";
				$sel3=mysqli_query($conn , "select *from tbl_printing_img where printingsubcategory_id='".$_GET["printingsubcategory_id"]."' order by printing_id asc ");
				while($res3=mysqli_fetch_assoc($sel3))
				{	
			   ?>
			  <div class="col-md-4"> <a href="admin/<?php echo $res3["attachment"] ?>" class="fancybox" rel="ligthbox1" title="<?php echo $res3["subtitle"] ?>">
				<figure class="wp-caption"><img class="img-responsive galleryshow img-fluid" src="admin/<?php echo $res3["attachment"] ?>" style="height: 205px;width: 255px;"></figure>
				</a>
				<p><?php echo $res3["subtitle"] ?></p></div>
			  <?php } ?>	
			</div><br>
		<?php $i++; } ?>
		
      </div>
    </div>
  </div>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
<link rel="stylesheet" href="js/fancybox/jquery.fancybox.css" media="screen">
<script src="js/fancybox/jquery.fancybox.js"></script> 
<script type="text/jscript">
$(document).ready(function(){
    //FANCYBOX
    //https://github.com/fancyapps/fancyBox
    $(".fancybox").fancybox({
        closeEffect: "none"
    });
});
</script>
</body>
</html>