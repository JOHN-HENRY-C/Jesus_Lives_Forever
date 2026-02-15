<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Page title -->
    <title>eMagazine :: JESUS LIVES FOREVER</title>
    <?php include("css.php"); ?>
    <style>
        .magazine-form {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .form-group label {
            font-weight: 600;
            color: #333;
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body class="fixed-navbar fixed-sidebar">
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
				<li><span><a href="<?php echo URL ?>printinglist" style="color: #067c70;">Magazine List</a></span></li>
				<li class="active">    <span><?php if($_GET["id"]!=''){ echo'EDIT'; } ?><?php if($_GET["id"]==''){ echo'ADD'; } ?> Magazine</span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Manage eMagazine
		</h4>
    </div>
	<div class="content animate-panel">
        <?php
			$res = array();
			if($_GET["id"] != '') {
				$res = mysqli_fetch_assoc(mysqli_query($conn, "select * from magazines where id='".$_GET["id"]."'"));
			}
		?>
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="magazine-form">
                    <h3 class="text-center mb-4"><?php echo $_GET["id"] ? 'Edit' : 'Add New'; ?> Magazine</h3>
                    <form method="post" action="#" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Magazine Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="Enter magazine title" value="<?php echo $res['title'] ?? ''; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Language</label>
                                    <select name="language" class="form-control" required>
                                        <option value="">Select Language</option>
                                        <option value="English" <?php echo ($res['language'] ?? '') == 'English' ? 'selected' : ''; ?>>English</option>
                                        <option value="Tamil" <?php echo ($res['language'] ?? '') == 'Tamil' ? 'selected' : ''; ?>>Tamil</option>
                                        <option value="Hindi" <?php echo ($res['language'] ?? '') == 'Hindi' ? 'selected' : ''; ?>>Hindi</option>
                                        <option value="Telugu" <?php echo ($res['language'] ?? '') == 'Telugu' ? 'selected' : ''; ?>>Telugu</option>
                                        <option value="Gujarati" <?php echo ($res['language'] ?? '') == 'Gujarati' ? 'selected' : ''; ?>>Gujarati</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Month</label>
                                    <select name="month" class="form-control" required>
                                        <option value="">Select Month</option>
                                        <?php
                                        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                                        foreach($months as $month) {
                                            $selected = ($res['month'] ?? '') == $month ? 'selected' : '';
                                            echo "<option value='$month' $selected>$month</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Year</label>
                                    <select name="year" class="form-control" required>
                                        <option value="">Select Year</option>
                                        <?php
                                        $current_year = date('Y');
                                        for($year = $current_year; $year >= $current_year - 10; $year--) {
                                            $selected = ($res['year'] ?? '') == $year ? 'selected' : '';
                                            echo "<option value='$year' $selected>$year</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Upload PDF File</label>
                            <input type="file" name="pdf_file" accept=".pdf" class="form-control" <?php echo $_GET["id"] ? '' : 'required'; ?>>
                            <small class="form-text text-muted">Only PDF files are allowed. Maximum file size: 50MB</small>
                            <?php if($res['pdf_file'] ?? ''): ?>
                                <small class="text-success">Current PDF: <?php echo basename($res['pdf_file']); ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label>Cover Image</label>
                            <input type="file" name="cover_image" accept="image/*" class="form-control" <?php echo $_GET["id"] ? '' : 'required'; ?>>
                            <small class="form-text text-muted">Upload a cover image for the magazine (JPG, PNG)</small>
                            <?php if($res['cover_image'] ?? ''): ?>
                                <small class="text-success">Current Cover: <img src="<?php echo $res['cover_image']; ?>" height="50" alt="Cover"></small>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" <?php echo ($res['status'] ?? 1) == 1 ? 'selected' : ''; ?>>Active</option>
                                <option value="0" <?php echo ($res['status'] ?? 1) == 0 ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="submit_magazine" class="btn btn-submit">Save Magazine</button>
                            <a href="<?php echo URL ?>printinglist" class="btn btn-secondary ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
							</div>
						</div>
			        </div>
                </div>
			</div>	
			
			<div class="col-lg-12">
                <div class="hpanel">
				<input type="submit" name="submitprograms" class="btn btn-primary" value="Submit">
                <button type="button" class="btn btn-danger" onclick="window.history.go(-1); return false;">Back</button>				
				<?php
					if(isset($_REQUEST["submitprograms"]))
					{
                        $printingcategory_id=str_replace("'","", $_POST["printingcategory_id"]);
						$printingsubcategory_id=str_replace("'","", $_POST["printingsubcategory_id"]);
						$magazine_title=str_replace("'","", $_POST["magazine_title"]);

						$gaii=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_printing order by printing_id desc"));
						if($_GET["printing_id"]=='') {
							if($gaii["printing_id"]=='') { $gaact='1';  }
							if($gaii["printing_id"]!='') { $gaact=$gaii["printing_id"]+1;  }
						}
						if($_GET["printing_id"]!='') {	$gaact=$_GET["printing_id"];   }
						mkdir("images/printing/events-$gaact", 0777);

						date_default_timezone_set('Asia/Calcutta');
						$date = date('Y-m-d H:i:s');

						// Handle PDF upload
						$pdf_attachment = '';
						if(isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == 0) {
							$allowed = array('pdf');
							$filename = $_FILES['pdf_file']['name'];
							$ext = pathinfo($filename, PATHINFO_EXTENSION);
							if(in_array(strtolower($ext), $allowed)) {
								$target_path = "images/printing/events-$gaact/";
								$target_path = $target_path . basename($_FILES['pdf_file']['name']);
								if(move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $target_path)) {
									$pdf_attachment = $target_path;
								}
							}
						}

						if($_GET["printing_id"]=='')
						{
							mysqli_query($conn, "INSERT INTO tbl_printing(printingcategory_id,printingsubcategory_id,title,date) VALUES ('$printingcategory_id','$printingsubcategory_id','$magazine_title','$date')");
							$printing_id=mysqli_insert_id($conn);
							if($pdf_attachment != '') {
								mysqli_query($conn , "INSERT INTO tbl_printing_img(printing_id,printingsubcategory_id,subtitle,attachment,date) VALUES ('$printing_id','$printingsubcategory_id','$magazine_title','$pdf_attachment','$date')");
							}
						}
						else
						{
							mysqli_query($conn, "update tbl_printing set printingcategory_id='$printingcategory_id',printingsubcategory_id='$printingsubcategory_id',title='$magazine_title' where printing_id='".$_GET["printing_id"]."'");
						    $printing_id=$_GET["printing_id"];
							if($pdf_attachment != '') {
								// Check if PDF already exists for this printing_id
								$existing_pdf = mysqli_fetch_assoc(mysqli_query($conn, "select * from tbl_printing_img where printing_id='$printing_id' and attachment LIKE '%.pdf'"));
								if($existing_pdf) {
									mysqli_query($conn, "update tbl_printing_img set subtitle='$magazine_title',attachment='$pdf_attachment' where imgid='".$existing_pdf['imgid']."'");
								} else {
									mysqli_query($conn , "INSERT INTO tbl_printing_img(printing_id,printingsubcategory_id,subtitle,attachment,date) VALUES ('$printing_id','$printingsubcategory_id','$magazine_title','$pdf_attachment','$date')");
								}
							}
						}

						echo '<script>alert("Magazine uploaded successfully.");window.location.href="'.URL.'printinglist";</script>';
					}
				?>
                </div> 
			</div>
			</form>		
        </div>
    </div>
</div>
<?php include("footer.php"); ?>
<?php if($_GET["printing_id"]!='') { ?>
<link rel="stylesheet" href="<?php echo URL ?>js/fancybox/jquery.fancybox.css" media="screen">
<script src="<?php echo URL ?>js/fancybox/jquery.fancybox.js"></script> 
<script type="text/jscript">
$(document).ready(function(){
    //FANCYBOX
    //https://github.com/fancyapps/fancyBox
    $(".fancybox").fancybox({
        closeEffect: "none"
    });
});
</script>
<?php } ?>
</body>
</html>				