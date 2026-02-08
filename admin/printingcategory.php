<?php  include("config.php"); 	?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Printing :: JESUS LIVES FOREVER</title>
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
				<li><span><a href="<?php echo URL ?>printingcategory" style="color: #067c70;">Category</a></span></li>
				<li class="active"><span>View</span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Printing (Manage Category)
		</h4>
    </div>   
    <div class="content animate-panel">
        <div class="hpanel">
			<div class="panel-body">
				<?php
					$resp=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_printingcategory where printingcategory_id='".$_GET["printingcategory_id"]."'"));	
				?>
				<div class="row">
					<form action="" method="post" enctype="multipart/form-data">
						<div class="col-md-5">
							<div class="form-group">
								<label><?php if($_GET["printingcategory_id"]=='') { ?>Add<?php } ?><?php if($_GET["printingcategory_id"]!='') { ?>Edit<?php } ?> Main Category</label>
								<input type="text" name="title" id="title" autofocus required placeholder="Title" <?php if($_GET["printingcategory_id"]!='') { ?>style="border-color: red !important"<?php } ?> class="form-control">
							</div>	
						</div>
						
						<div class="col-md-2"><br>
							<?php if($_GET["printingcategory_id"]!='') { ?>
							<input type="submit" name="submit" value="Update" class="btn btn-primary btn-sm" style="margin-top: 5px;">
							<?php } ?>
							<?php if($_GET["printingcategory_id"]=='') { ?>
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
						$title=str_replace("'","",$_POST["title"]);
						date_default_timezone_set('Asia/Kolkata');
						$date= date('d-m-Y H:i');
						
						if($_GET["printingcategory_id"]=='')
						{
							$n=mysqli_query($conn , "INSERT INTO tbl_printingcategory(title,date) VALUES ('$title','$date')");
							$studenprintingcategory_id=mysqli_insert_id($conn);
						}
						else
						{
							$n=mysqli_query($conn , "update tbl_printingcategory set title='$title' where printingcategory_id='".$_GET["printingcategory_id"]."'");
						}
						echo '<script type="text/javascript">alert("Updated Successfully.");window.location.href="'.URL.'printingcategory/";</script>';					
					}
				  ?> 
			<div class="fixed-table-body overflow-customertable" >  
				<table id="example11" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th style='text-transform:capitalize'>Manage Main Category</th> 
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
					<?php
						$sel=mysqli_query($conn , "select *from tbl_printingcategory order by printingcategory_id asc");
						while($res=mysqli_fetch_assoc($sel))
						{
							?>
							<tr>
								<td><?php echo $res["title"];?></td>
                                <td style="width:1%">	
									<a href="<?php echo URL."printingcategory/".$res["printingcategory_id"];?>" title="Edit Main Category">
										<i class="fa fa-pencil"></i>
									</a>
									&nbsp;&nbsp;	
									<a title="Delete Main Category" onclick="deleterec1('<?php echo $res["printingcategory_id"]?>','printingcategory_id','tbl_printingcategory','','printingcategory')">
										<i class="fa fa-trash"></i>
									</a>
								</td> 
							</tr>
							<?php							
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
	window.location.href="<?php echo URL ?>printingcategory/<?php echo $_GET["printingcategory_id"] ; ?>";
}
</script>
<!-- Vendor scripts -->
<?php include("footer.php"); ?>
</body>
 
</html>