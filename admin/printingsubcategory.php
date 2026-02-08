<?php  include("config.php"); 	?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Printing Subcategory :: JESUS LIVES FOREVER</title>
    <?php include("css.php"); ?>
</head>
<body class="fixed-navbar fixed-sidebar">
<!-- Header -->
<?php include"top.php" ?>
<?php include"side.php" ?>
<!-- Main Wrapper -->
<div id="wrapper">
    <div class="color-line"></div>
	<div class="panel-body topbreadcrumb" style="padding: 0px 10px 0px 10px;background-color: #fff;">
		<div id="hbreadcrumb" class="pull-right">
			<ol class="hbreadcrumb breadcrumb">
				<li>PRINTING</li>
				<li><span><a href="<?php echo URL ?>printingsubcategory" style="color: #067c70;">Sub category</a></span></li>
				<li class="active"><span>View</span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Printing - (Manage Subcategory)
		</h4>
    </div>   
    <div class="content animate-panel">
        <div class="hpanel">
			<div class="panel-body">
				<?php
					$resp=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_printingsubcategory where printingsubcategory_id='".$_GET["printingsubcategory_id"]."'"));	
				?>
				<div class="row">
					<form action="" method="post" enctype="multipart/form-data">
						<div class="col-md-4">
							<div class="form-group">
								<label>Select main category</label>
								<select id="printingcategory_id" name="printingcategory_id" class="form-control" required <?php if($_GET["printingsubcategory_id"]!='') { ?>style="border-color: red !important"<?php } ?>>
									  <option value="">---Select main category ---</option>
									  <?php
										$sel=mysqli_query($conn , "select *from tbl_printingcategory order by printingcategory_id asc");
										while($res=mysqli_fetch_assoc($sel))
										{
									   ?>
									  <option value="<?php echo $res["printingcategory_id"];?>"><?php echo $res["title"];?></option>
									  <?php							
										}						
									  ?>
								 </select>
							</div>	
						</div>
                        <script>
							$("#printingcategory_id").val("<?php echo $resp["printingcategory_id"];?>");
						 </script>
						<div class="col-md-4">
							<div class="form-group">
								<label>Add new sub category</label>
								<input type="text" name="title" id="title" autofocus required placeholder="Title" <?php if($_GET["printingsubcategory_id"]!='') { ?>style="border-color: red !important"<?php } ?> class="form-control">
							</div>	
						</div>
						
						<div class="col-md-2"><br>
							<?php if($_GET["printingsubcategory_id"]!='') { ?>
							<input type="submit" name="submit" value="Update" class="btn btn-primary btn-sm" style="margin-top: 5px;">
							<?php } ?>
							<?php if($_GET["printingsubcategory_id"]=='') { ?>
							<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-sm" style="margin-top: 5px;">
							<?php } ?>
						</div>
					</form>
			    </div>
				
				<script>
					$('input[name="title"]').val('<?php echo $resp["title"]?>');
				</script>
				<?php				 
					if(isset($_POST["submit"]))
					{
						$printingcategory_id=str_replace("'","",$_POST["printingcategory_id"]);
						$title=str_replace("'","",$_POST["title"]);
						date_default_timezone_set('Asia/Kolkata');
						$date= date('d-m-Y H:i');
						
						if($_GET["printingsubcategory_id"]=='')
						{
							$n=mysqli_query($conn , "INSERT INTO tbl_printingsubcategory(printingcategory_id,title,date) VALUES ('$printingcategory_id','$title','$date')");
							$studenprintingsubcategory_id=mysqli_insert_id($conn);
						}
						else
						{
							$n=mysqli_query($conn , "update tbl_printingsubcategory set title='$title' where printingsubcategory_id='".$_GET["printingsubcategory_id"]."'");
						}
						echo '<script type="text/javascript">alert("Updated Successfully.");window.location.href="'.URL.'printingsubcategory/";</script>';					
					}
				  ?> 
			<div class="fixed-table-body overflow-customertable" >  
				<table id="example11" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th style='text-transform:capitalize'>Main Category</th> 
							<th style='text-transform:capitalize'>Sub Category</th> 
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
					<?php
						$sel=mysqli_query($conn , "select *from tbl_printingsubcategory order by printingsubcategory_id asc");
						while($res=mysqli_fetch_assoc($sel))
						{
							$categorycount=mysqli_num_rows(mysqli_query($conn, "select *from tbl_printingcategory where printingcategory_id='".$res["printingcategory_id"]."'"));
							$category=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_printingcategory where printingcategory_id='".$res["printingcategory_id"]."'"));
							if($categorycount!=''){
							?>
							<tr>
								<td><?php echo $category["title"];?></td>
								<td><?php echo $res["title"];?></td>
                                <td style="width:1%">	
									<a href="<?php echo URL."printingsubcategory/".$res["printingsubcategory_id"];?>" title="Edit Sub Category">
										<i class="fa fa-pencil"></i>
									</a>
									&nbsp;&nbsp;	
									<a title="Delete Sub Category" onclick="deleterec1('<?php echo $res["printingsubcategory_id"]?>','printingsubcategory_id','tbl_printingsubcategory','','printingsubcategory')">
										<i class="fa fa-trash"></i>
									</a>
								</td> 
							</tr>
							<?php
							}
						}						
					?>
					</tbody>
               </table>
			</div>
					  
		   </div>
		</div>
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
function dispdeleterec1(rpage)
{  
	window.location.href="<?php echo URL ?>printingsubcategory";
}
</script>
<!-- Vendor scripts -->
<?php include("footer.php"); ?>
</body>
 
</html>