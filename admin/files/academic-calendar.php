<?php  include("config.php"); 	?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Academic Calendar :: CSI JESSIE MOSES SCHOOL</title>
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
				<li>ACADEMICS</li>
				<li><span><a href="<?php echo URL ?>question-bank" style="color: #067c70;">Academic Calendar</a></span></li>
				<li class="active"><span>View</span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Academic Calendar
		</h4>
    </div>   
    <div class="content animate-panel">
        <div class="hpanel">
			<div class="panel-body">
				<?php
					$resp=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_academic_calendar where tid='".$_GET["tid"]."'"));	
				?>
				<div class="row">
					<form action="" method="post" enctype="multipart/form-data">
						<div class="col-md-5">
							<div class="form-group">
								<label>Academic Calendar Title</label>
								<input type="text" name="title" id="title" autofocus required placeholder="Title" class="form-control">
							</div>	
						</div>
						<div class="col-md-3">
						    <div class="form-group">
								<label>PDF</label>
								<input type="file" name="attachment1" id="pdf" accept="application/pdf" required class="form-control">
							</div>	
						</div>
                        <?php  if($resp["pdf"]!='') { ?>
                        <div class="col-md-1">
						    <div class="form-group">
								<label>&nbsp;</label><br>	
								<a href="<?php echo URL.($resp["pdf"]); ?>" target="blank"><i class="fa fa-file-pdf-o fa-2x" aria-hidden="true" style="margin-top: 0px;"></i></a>	
							</div>	
						</div>
                        <?php } ?>
						<div class="col-md-2"><br>
							<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-sm" style="margin-top: 5px;">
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
						if($_FILES["attachment1"]["name"]!='')
						{
							$target_path = "images/academic-calendar/";
							$target_path = $target_path."_". basename($_FILES['attachment1']['name']); 
							$fileextention1 = explode ('.',$_FILES["attachment1"]["name"]);     
							move_uploaded_file($_FILES["attachment1"]["tmp_name"], $attachment1=$target_path);
							unlink($res["attachment1"]);
						}
						else	{		$attachment1=$res["attachment1"];	}
						
						if($_GET["tid"]=='')
						{
							$n=mysqli_query($conn , "INSERT INTO tbl_academic_calendar(title,pdf,date) VALUES ('$title','$attachment1','$date')");
							$studentid=mysqli_insert_id($conn);
						}
						else
						{
							$n=mysqli_query($conn , "update tbl_academic_calendar set title='$title',pdf='$attachment1' where tid='".$_GET["tid"]."'");
						}
						echo '<script type="text/javascript">alert("Updated Successfully.");window.location.href="'.URL.'academic-calendar/";</script>';					
					}
				  ?> 
			<div class="fixed-table-body overflow-customertable" >  
				<table id="example11" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th style='text-transform:capitalize'>Title</th>
							<th>PDF</th>  
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
					<?php
						$sel=mysqli_query($conn , "select *from tbl_academic_calendar order by tid asc");
						while($res=mysqli_fetch_assoc($sel))
						{
							?>
							<tr>
								<td><?php echo $res["title"];?></td>
                                <td align="center" style="width:1%"><?php if($res["pdf"]!='') { ?><a href="<?php echo URL.($res["pdf"]); ?>" target="blank"><i class="fa fa-file-pdf-o fa-2x" aria-hidden="true" ></i></a><?php } ?></td>  															
								<td style="width:1%">	
									<a href="<?php echo URL."academic-calendar/".$res["tid"];?>" >
										<i class="fa fa-pencil"></i>
									</a>
									&nbsp;&nbsp;	
									<a onclick="deleterec1('<?php echo $res["tid"]?>','tid','tbl_academic_calendar','pdf','academic-calendar')">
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
	window.location.href="<?php echo URL ?>academic-calendar/<?php echo $_GET["tid"] ; ?>";
}
</script>
<!-- Vendor scripts -->
<?php include("footer.php"); ?>
</body>
 
</html>