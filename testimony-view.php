<?php include_once("styles.php"); ?>
<link rel="stylesheet" href="css/pagination/simplePagination.css" />
<body>
<!-- Navigation -->
<?php include_once("menu.php"); ?>
<!-- Header --> 
<?php
	$view=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_literature where literature_id='".$_GET["literature_id"]."' "));		
?>
<!-- Flash -->
<?php include_once("flash.php"); ?>
<!--Content-->
<div class="container">
  <div class="row">
    <div class="col-md-3">
        <?php include_once("side-menu.php"); ?>
    </div>
    <div class="col-md-9">
        <?php 
					$number_gallery_page=mysqli_num_rows(mysqli_query($conn, "select *from tbl_testimony "));
					if($number_gallery_page!='')
					{
				?>
				<div class="row">
				    <?php    	   
						$limit = 6;  
						$i=1;
						if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
						$start_from = ($page-1) * $limit;
						$sel=mysqli_query($conn,"select * from tbl_testimony order by testimony_id desc limit $start_from, $limit ");
						while($res=mysqli_fetch_assoc($sel))
						{	
					?>
					<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
						<div class="offer offer-danger badger-left badger-danger" data-badger="<?php echo $res["title"]; ?>">
							<?php if($i=='1'){ ?>
							<div class="shape">
								<div class="shape-text">
									New							
								</div>
							</div>
							
							<?php } ?>
							<br>
							<div class="offer-content">
								<h3></h3>		
								<?php echo substr($res["fulldescription"],0,250); ?> 
								<!--<p><a href="literature-view.php?testimony_id=<?php echo $res["testimony_id"]; ?>">View more</a></p>-->
							</div>
						</div>
					</div>
						<?php $i++; } ?>
						
					<div class="row">
						  
						  
						  <?php 
							 $number_gallery=mysqli_num_rows(mysqli_query($conn, "select *from tbl_testimony order by testimony_id desc "));
							 if($number_gallery>6)
							 {
						  ?>
						  <div class="col-md-2 col-sm-2"><button type="button" class="btn btn-danger" onclick="window.history.go(-1); return false;" style="padding: 0px 12px;]">Back</button></div>
						  <div class="col-md-1 col-sm-1"></div>
						  <div class="col-md-8 col-sm-8">
							<?php  
							$sql = "SELECT COUNT(testimony_id) FROM tbl_testimony ";  
							$rs_result = mysqli_query($conn, $sql);  
							$row = mysqli_fetch_row($rs_result);  
							$total_records = $row[0];  
							$limit=6;
							$total_pages = ceil($total_records / $limit);  
							$pagLink = "<nav><ul class='pagination'>";  
							for ($i=1; $i<=$total_pages; $i++) { ?>	
										
							<?php		
										 //$pagLink .= "<li><a href='awardsandachivements/".$i." '>".$i."</a></li>";					
										 $pagLink .= "<li><a href='testimony-view.php?page=".$i."'>".$i."</a></li>";  
							};  
							echo $pagLink . "</ul></nav>";  
							?>
						  </div>
							 <?php } ?>
						  
							<div class="col-md-1 col-sm-1"></div>
					</div>	
						
				</div>
				<?php } ?>
    </div>
  </div><br><br>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
<script src="css/pagination/jquery.simplePagination.js"></script>
<script type="text/javascript">
	$(document).ready(function(){
	$('.pagination').pagination({
			items: <?php echo $total_records;?>,
			itemsOnPage: <?php echo $limit;?>,
			cssStyle: 'light-theme',
			currentPage : <?php echo $page;?>,
			
			hrefTextPrefix : 'testimony-view.php?page='
		});
		});
</script>
</body>
</html>