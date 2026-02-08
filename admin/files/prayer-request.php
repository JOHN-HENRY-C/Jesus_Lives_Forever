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
    <title>Prayer Request :: Bethal United Christian Ministrie</title>
    <?php include("css.php"); ?>
</head>
<body class="fixed-navbar fixed-sidebar"><!-- Header -->
<?php include"top.php" ?>
<!-- Navigation -->
<?php include"side.php" ?>
<!-- Main Wrapper -->
<div id="wrapper">
    <div class="color-line"></div>
	<div class="panel-body topbreadcrumb">
		<div id="hbreadcrumb" class="pull-right">
			<ol class="hbreadcrumb breadcrumb">
				<li>Prayer Request</li>
				<li class="active">
					<span>View</span>
				</li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Prayer Request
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
							<th>Name</th>
							<th>Email</th>	
                            <th>Mobile</th>	
							<th>Request Text</th>
							<th>Request Date</th>
							<th>Actions</th> 
						</tr>
					</thead>
                <tbody>
				<?php
					$i=1;
					$sel=mysqli_query($conn , "select *from tbl_prayerrequest order by rid desc");
					while($res=mysqli_fetch_assoc($sel))
					{						
						?>
						<tr>
							<td><?php echo $i ?></td>
							<td><?php echo $res["name"]?></td>
							<td><?php echo $res["email"]?></td>
							<td><?php echo $res["mobile"]?></td>
							<td><?php echo $res["request"]?></td>
							<td><?php echo $res["date"]?></td>
                            <td style="width:1%">								
                                &nbsp;								
								<a title="Delete" onclick="deleterec('<?php echo $res["rid"]?>','rid','tbl_prayerrequest','','prayer-request')">
									<i class="fa fa-trash"></i>
								</a>
								&nbsp;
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