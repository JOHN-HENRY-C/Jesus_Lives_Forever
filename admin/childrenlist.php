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
    <title>Children :: JESUS LIVES FOREVER</title>
    <?php include("css.php"); ?>
</head>
<body class="fixed-navbar fixed-sidebar"><!-- Header -->
<?php include"top.php" ?>
<!-- Navigation -->
<?php include"side.php" ?>
<!-- Main Wrapper -->
<?php
$resvideo=mysqli_fetch_assoc(mysqli_query($conn , "select *from tbl_childrencategory where childrencategory_id='".$_GET["childrencategory_id"]."'"));
?>
<div id="wrapper">
    <div class="color-line"></div>
	<div class="panel-body topbreadcrumb">
		<div id="hbreadcrumb" class="pull-right">
			<ol class="hbreadcrumb breadcrumb">
				<li>MINISTRIES</li>
				<li><span><a href="<?php echo URL ?>literature" style="color: #067c70;">Children</a></span></li>
				<li class="active">
					<span>View</span>
				</li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Children - <?php echo $resvideo["title"]?>
		</h4>
    </div>
	<div class="content animate-panel">
        <div class="hpanel">
            <div class="row">
			     <div class="col-md-4">
				     <select id="childrenchangeid" class="form-control" onchange="return childrenchange(this.value)">
					      <?php
							$sel=mysqli_query($conn , "select *from tbl_childrencategory order by childrencategory_id asc");
							while($res=mysqli_fetch_assoc($sel))
							{
						   ?>
						  <option value="<?php echo $res["childrencategory_id"];?>"><?php echo $res["title"];?></option>
						  <?php							
							}						
						  ?>
					 </select>
					 <script>
						$("#childrenchangeid").val("<?php echo $_GET["childrencategory_id"];?>");
					 </script>
					 <script>
						function childrenchange(val)
						{ 
							if(val!='4') {
							window.location.href="<?php echo URL ?>childrenlist/"+val;
							}
							if(val=='4') {
							window.location.href="<?php echo URL ?>ministry/1";
							}
						}
					</script>
				 </div>
				 <div class="col-md-6"></div>
				 <div class="col-md-2"><a href="<?php echo URL ?>children/<?php echo $_GET["childrencategory_id"];?>/" style="float:right"><span class="btn btn-primary">Add New</span></a></div>
			</div>
			<br>
			<div class="panel-body" >
				<div class="fixed-table-body overflow-customertable" >
                <table id="example11" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th style="width:2%">S.No</th>
							<th>Title</th>
							<th>Description</th>					
							<th>Actions</th> 
						</tr>
					</thead>
                <tbody>
				<?php
					$i=1;
					$sel=mysqli_query($conn , "select *from tbl_childrenlist where childrencategory_id='".$_GET["childrencategory_id"]."' order by childrenlist_id desc");
					while($res=mysqli_fetch_assoc($sel))
					{						
						?>
						<tr>
							<td><?php echo $i ?></td>
							<td><?php echo $res["title"]?></td>
							<td><?php echo $res["description"]?></td>
                            <td style="width:1%">								
								&nbsp;
								<a href="<?php echo URL."children/".$_GET["childrencategory_id"];?>/<?php echo $res["childrenlist_id"]?>" title="Edit Children" >
									<i class="fa fa-pencil"></i>
								</a>
                                &nbsp;								
								<a title="Delete Children" onclick="deleterec('<?php echo $res["childrenlist_id"]?>','childrenlist_id','tbl_childrenlist','images/children/events','childrenlist/<?php echo $_GET["childrencategory_id"];?>')">
									<i class="fa fa-trash"></i>
								</a>
							</td> 
						</tr>
						<?php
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