<?php 
include("config.php"); 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Page title -->
    <title>Printing :: JESUS LIVES FOREVER</title>
    <?php include("css.php"); ?>
</head>
<body class="fixed-navbar fixed-sidebar">
<!-- Header -->
<?php include"top.php" ?>
<!-- Navigation -->
<?php include"side.php" ?>
<!-- Main Wrapper -->
<div id="wrapper">
    <div class="color-line"></div>
	<div class="panel-body topbreadcrumb">
		<div id="hbreadcrumb" class="pull-right">
			<ol class="hbreadcrumb breadcrumb">
				<li>Upload Images</li>
				<li><span><a href="<?php echo URL ?>printing" style="color: #067c70;">Upload Images List</a></span></li>
				<li class="active">
					<span>View</span>
				</li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Upload Images List
			- <a href="<?php echo URL ?>printing"><span class="label label-primary" style="padding: 0px 4px 1px 4px;font-size: 12px;font-weight: 500;">Add New</span></a>
		</h4>
    </div>
	<div class="content animate-panel">
        <div class="hpanel">
            <!--<div class="row">
				 <div class="col-md-12">
				 <a href="<?php echo URL ?>printingsubcategory/" style="float:right;" target="_blank"><span class="btn btn-primary">Manage Sub Category</span></a>
				 <a href="<?php echo URL ?>printingcategory/" style="float:right;margin-right: 9px;" target="_blank"><span class="btn btn-primary">Manage Category</span></a>
				 </div>
			</div>-->
			<br>
			<div class="panel-body" >
				<div class="fixed-table-body overflow-customertable" >
                <table id="example11" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th style="width:2%">S.No</th>
							<th>Category</th>
							<th>Sub Category</th>
                            <!--<th>Title</th>							-->
							<th>Actions</th> 
						</tr>
					</thead>
                <tbody>
				<?php
					$i=1;
					$sel=mysqli_query($conn , "select *from tbl_printing order by printing_id asc");
					while($res=mysqli_fetch_assoc($sel))
					{
                        $categorycount=mysqli_num_rows(mysqli_query($conn, "select *from tbl_printingcategory where printingcategory_id='".$res["printingcategory_id"]."'"));						
						$subcategorycount=mysqli_num_rows(mysqli_query($conn, "select *from tbl_printingsubcategory where printingsubcategory_id='".$res["printingsubcategory_id"]."'"));
                        $category=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_printingcategory where printingcategory_id='".$res["printingcategory_id"]."'"));						
						$subcategory=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_printingsubcategory where printingsubcategory_id='".$res["printingsubcategory_id"]."'"));						
						if($categorycount!='' && $subcategorycount!=''){
						?>
						<tr>
							<td><?php echo $i ?></td>
							<td><?php echo $category["title"];?></td>
							<td><?php echo $subcategory["title"];?></td>
							<!--<td><?php echo $res["title"]?></td>-->
                            <td style="width:1%">								
								&nbsp;
								<a href="<?php echo URL."printing/".$res["printing_id"];?>" title="Edit Title and Images" >
									<i class="fa fa-pencil"></i>
								</a>
                                &nbsp;								
								<a title="Delete Title and Images" onclick="deleterec('<?php echo $res["printing_id"]?>','printing_id','tbl_printing','','printinglist'),deleterec5('<?php echo $res["printing_id"]?>','printing_id','tbl_printing_img','','printinglist')">
									<i class="fa fa-trash"></i>
								</a>
							</td> 
						</tr>
						<?php
						}
						$i++;
					}
				?>
                </tbody>
                </table>
                </div>
			</div>
        </div>
        </div>
    </div>
        </div>
	</div>	
</div>
<?php include("footer.php"); ?>

</body>

</html>				