<?php  include("config.php"); 	?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Video :: CSI JESSIE MOSES SCHOOL</title>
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
				<li><span>Media</span></li>
				<li><span><a href="<?php echo URL ?>video" style="color: #067c70;">Video</a></span></li>
				<li class="active"><span>View</span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Video
		</h4>
    </div>   
    <div class="content animate-panel">
        <div class="hpanel">
			<div class="panel-body">
				<div class="row">
					<form action="" method="post">
						<div class="col-md-6">
							<div class="form-group">
								<label>Youtube video ID</label>
								<input type="text" name="child" id="child" autofocus required placeholder="Youtube video ID" class="form-control">
							</div>	
						</div>
						<div class="col-md-2"><br>
							<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-sm" style="margin-top: 5px;">
						</div>
					</form>
			    </div>
				<?php
					$resp=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_video where tid='".$_GET["tid"]."'"));	
				?>
				<script>
					$('input[name="child"]').val('<?php echo $resp["title"]?>');
				</script>
				<?php				 
					if(isset($_POST["submit"]))
					{
						$child=str_replace("'","",$_POST["child"]);
						date_default_timezone_set('Asia/Kolkata');
						$date= date('d-m-Y H:i');
						if($_GET["tid"]=='')
						{
							$n=mysqli_query($conn , "INSERT INTO tbl_video(title,date) VALUES ('$child','$date')");
							$studentid=mysqli_insert_id($conn);
						}
						else
						{
							$n=mysqli_query($conn , "update tbl_video set title='$child' where tid='".$_GET["tid"]."'");
						}
						echo '<script type="text/javascript">alert("Updated Successfully.");window.location.href="'.URL.'video/";</script>';					
					}
				  ?> 
			<div class="fixed-table-body overflow-customertable" >  
				<table id="example11" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th style='text-transform:capitalize'>Youtube Video ID</th> 
							<th>Actions</th>  
						</tr>
					</thead>
					<tbody>
					<?php
						$sel=mysqli_query($conn , "select *from tbl_video order by tid asc");
						while($res=mysqli_fetch_assoc($sel))
						{
							?>
							<tr>
								<td><?php echo $res["title"];?></td>							
								<td style="width:1%">	
									<a href="<?php echo URL."video/".$res["tid"];?>" >
										<i class="fa fa-pencil"></i>
									</a>
									&nbsp;&nbsp;	
									<a onclick="deleterec1('<?php echo $res["tid"]?>','tid','tbl_video','','video')">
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
	window.location.href="<?php echo URL ?>video/<?php echo $_GET["tid"] ; ?>";
}
</script>
<!-- Vendor scripts -->
<?php include("footer.php"); ?>
</body>
 
</html>