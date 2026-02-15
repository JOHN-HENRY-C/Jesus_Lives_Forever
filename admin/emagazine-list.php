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
    <title>eMagazine List :: JESUS LIVES FOREVER</title>
    <?php include("css.php"); ?>
    <style>
        .status-active {
            color: #28a745;
            font-weight: bold;
        }
        .status-inactive {
            color: #dc3545;
            font-weight: bold;
        }
        .pdf-link {
            color: #007bff;
            text-decoration: none;
        }
        .pdf-link:hover {
            text-decoration: underline;
        }
    </style>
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
				<li>eMagazine</li>
				<li><span><a href="<?php echo URL ?>emagazine/" style="color: #067c70;">Add Magazine</a></span></li>
				<li class="active">
					<span>Magazine List</span>
				</li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			eMagazine
			<a href="<?php echo URL ?>emagazine/"><span class="label label-primary" style="padding: 0px 4px 1px 4px;font-size: 12px;font-weight: 500;">Add New Magazine</span></a>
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
							<th>Language</th>
							<th>Month</th>
							<th>Year</th>
							<th>PDF File</th>
							<th>Cover Image</th>
							<th>Status</th>
							<th>Actions</th> 
						</tr>
					</thead>
                <tbody>
				<?php
					$i=1;
					$sel=mysqli_query($conn , "select *from magazines order by id desc");
					while($res=mysqli_fetch_assoc($sel))
					{						
						?>
						<tr>
							<td><?php echo $i ?></td>
							<td><?php echo $res["title"]?></td>
							<td><?php echo $res["language"]?></td>
							<td><?php echo $res["month"]?></td>
							<td><?php echo $res["year"]?></td>
                            <td>
                                <?php if($res["pdf_file"]): 
                                    $pdf_file = $res["pdf_file"];
                                    // Use helper function to get correct path
                                    $clean_pdf = str_replace('../', '', $pdf_file);
                                    $clean_pdf = str_replace('uploads/magazines/', '', $clean_pdf);
                                    
                                    if(file_exists('admin/uploads/magazines/' . $clean_pdf)) {
                                        $pdf_path = BASE_URL . 'admin/uploads/magazines/' . $clean_pdf;
                                    } else if(file_exists('uploads/magazines/' . $clean_pdf)) {
                                        $pdf_path = BASE_URL . 'uploads/magazines/' . $clean_pdf;
                                    } else if(file_exists($clean_pdf)) {
                                        $pdf_path = BASE_URL . $clean_pdf;
                                    } else {
                                        $pdf_path = BASE_URL . $pdf_file;
                                    }
                                ?>
                                    <a href="<?php echo $pdf_path; ?>" target="_blank" class="pdf-link"><i class="fa fa-file-pdf-o"></i> View PDF</a>
                                <?php else: ?>
                                    <span class="text-muted">No PDF</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($res["cover_image"]): 
                                    $cover = $res["cover_image"];
                                    // Remove ../ prefix if present
                                    $clean_cover = str_replace('../', '', $cover);
                                    $clean_cover = str_replace('uploads/magazines/', '', $clean_cover);
                                    
                                    if(file_exists('admin/uploads/magazines/' . $clean_cover)) {
                                        $cover_path = BASE_URL . 'admin/uploads/magazines/' . $clean_cover;
                                    } else if(file_exists('uploads/magazines/' . $clean_cover)) {
                                        $cover_path = BASE_URL . 'uploads/magazines/' . $clean_cover;
                                    } else if(file_exists($clean_cover)) {
                                        $cover_path = BASE_URL . $clean_cover;
                                    } else {
                                        $cover_path = BASE_URL . $cover;
                                    }
                                ?>
                                    <img src="<?php echo $cover_path; ?>" height="50" alt="Cover">
                                <?php else: ?>
                                    <span class="text-muted">No Cover</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($res["status"] == 1): ?>
                                    <span class="status-active">Active</span>
                                <?php else: ?>
                                    <span class="status-inactive">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td style="width:1%">								
								&nbsp;
								<a href="<?php echo URL."emagazine/".$res["id"];?>" title="Edit Magazine" >
									<i class="fa fa-pencil"></i>
								</a>
                                &nbsp;								
								<a title="Delete Magazine" onclick="deleterec('<?php echo $res["id"]?>','id','magazines','','emagazine-list')">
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
