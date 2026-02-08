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
    <title>Video :: JESUS LIVES FOREVER</title>
    <?php include("css.php"); ?>
</head>
<body class="fixed-navbar fixed-sidebar"><!-- Header -->
<?php include"top.php" ?>
<!-- Navigation -->
<?php include"side.php" ?>
<!-- Main Wrapper -->
<?php
$resvideo=mysqli_fetch_assoc(mysqli_query($conn , "select *from tbl_videocategory where videocategory_id='".$_GET["videocategory_id"]."'"));
?>
<div id="wrapper">
    <div class="color-line"></div>
	<div class="panel-body topbreadcrumb">
		<div id="hbreadcrumb" class="pull-right">
			<ol class="hbreadcrumb breadcrumb">
				<li>VIDEO</li>
				<li><span><a href="<?php echo URL ?>videoadd/<?php echo $_GET["videocategory_id"]?>" style="color: #067c70;">Video</a></span></li>
				<li class="active">
					<span>View</span>
				</li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			VIDEO - <?php echo $resvideo["title"]?> &nbsp;
			 <a href="<?php echo URL ?>videoadd/<?php echo $_GET["videocategory_id"]?>"><span class="label label-primary" style="padding: 0px 4px 1px 4px;font-size: 12px;font-weight: 500;">Add New</span></a>
		</h4>
    </div>
	<div class="content animate-panel">
        <div class="hpanel">
            <div class="panel-body" >
				<div class="fixed-table-body overflow-customertable" >
                <table id="example11" class="table table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th style="width:2%">S.No</th>
							<th>Title</th>
							<th>Video Type</th>					
							<th>Actions</th> 
						</tr>
					</thead>
                <tbody>
				<?php
					$i=1;
					$sel=mysqli_query($conn , "select *from tbl_mediavideo where videocategory_id='".$_GET["videocategory_id"]."' order by lid desc");
					while($res=mysqli_fetch_assoc($sel))
					{						
						?>
						<tr>
							<td><?php echo $i ?></td>
							<td><?php echo $res["title"]?></td>
							<td><?php echo $res["videotype"]?></td>
                            <td style="width:1%">								
								&nbsp;
								<a href="<?php echo URL ?>videoadd/<?php echo $_GET["videocategory_id"]?>/<?php echo $res["lid"]?>" title="Edit" >
									<i class="fa fa-pencil"></i>
								</a>
                                &nbsp;								
								<a title="Delete" onclick="deleterec('<?php echo $res["lid"]?>','lid','tbl_mediavideo','attachment1','videolist/<?php echo $_GET["videocategory_id"]?>')">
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