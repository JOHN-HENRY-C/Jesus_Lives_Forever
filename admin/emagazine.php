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
        /* Toast Notification Styles */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        .toast {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.5s ease-out, fadeOut 0.5s ease-in 2.5s forwards;
            min-width: 280px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .toast-icon {
            font-size: 20px;
        }
        .toast-message {
            font-size: 15px;
            font-weight: 500;
        }
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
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
				<li><span><a href="<?php echo URL ?>emagazine-list/" style="color: #067c70;">Magazine List</a></span></li>
				<li class="active">    <span><?php if(isset($_GET["id"]) && $_GET["id"]!=''){ echo'EDIT'; } ?><?php if(!isset($_GET["id"]) || $_GET["id"]==''){ echo'ADD'; } ?> Magazine</span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Manage eMagazine
		</h4>
    </div>
	<div class="content animate-panel">
        <?php
			$res = array();
			if(isset($_GET["id"]) && $_GET["id"] != '') {
				$result = mysqli_query($conn, "select * from magazines where id='".$_GET["id"]."'");
				if($result) {
					$res = mysqli_fetch_assoc($result);
				}
			}
			
			// Helper function to get correct file path for display
			function getFilePath($filePath, $basePath = '') {
				if(empty($filePath)) return '';
				
				// Remove any prefixes
				$cleanPath = str_replace('../', '', $filePath);
				
				// Check various possible locations
				if(file_exists($basePath . 'admin/uploads/magazines/' . $cleanPath)) {
					return 'admin/uploads/magazines/' . $cleanPath;
				} else if(file_exists($basePath . 'uploads/magazines/' . $cleanPath)) {
					return 'uploads/magazines/' . $cleanPath;
				} else if(file_exists($basePath . $cleanPath)) {
					return $cleanPath;
				} else if(file_exists('admin/' . $filePath)) {
					return $filePath;
				}
				
				return $filePath;
			}
		?>
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="magazine-form">
                    <h3 class="text-center mb-4"><?php echo (isset($_GET["id"]) && $_GET["id"]) ? 'Edit' : 'Add New'; ?> Magazine</h3>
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
                            <input type="file" name="pdf_file" accept=".pdf,application/pdf" class="form-control" <?php echo (isset($_GET["id"]) && $_GET["id"]) ? '' : 'required'; ?>>
                            <small class="form-text text-muted">Upload PDF file (Any size)</small>
                            <?php if(isset($res['pdf_file']) && $res['pdf_file']): 
                                $pdf_display_path = getFilePath($res['pdf_file']);
                                if($pdf_display_path):
                            ?>
                                <small class="text-success">Current PDF: <a href="<?php echo BASE_URL . $pdf_display_path; ?>" target="_blank">View PDF</a></small>
                            <?php endif; endif; ?>
                        </div>
                        <div class="form-group">
                            <label>Cover Image</label>
                            <input type="file" name="cover_image" accept="image/*" class="form-control" <?php echo (isset($_GET["id"]) && $_GET["id"]) ? '' : 'required'; ?>>
                            <small class="form-text text-muted">Upload a cover image for the magazine (Any size, any image format)</small>
                            <?php if(isset($res['cover_image']) && $res['cover_image']): 
                                $cover_display_path = getFilePath($res['cover_image']);
                                if($cover_display_path):
                            ?>
                                <small class="text-success">Current Cover: <img src="<?php echo BASE_URL . $cover_display_path; ?>" height="50" alt="Cover"></small>
                            <?php endif; endif; ?>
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
                            <a href="<?php echo URL ?>emagazine-list/" class="btn btn-secondary ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php
        // Handle magazine form submission
        if(isset($_REQUEST["submit_magazine"]))
        {
            $title = str_replace("'", "", $_POST["title"]);
            $language = str_replace("'", "", $_POST["language"]);
            $month = str_replace("'", "", $_POST["month"]);
            $year = str_replace("'", "", $_POST["year"]);
            $status = isset($_POST["status"]) ? $_POST["status"] : 1;

            // Create uploads directory if it doesn't exist (in admin folder)
            $upload_dir = dirname(__FILE__) . "/uploads/magazines/";
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $pdf_file = '';
            $cover_image = '';
            $upload_errors = array();

            // Get existing data for update case
            $existing_pdf = '';
            $existing_cover = '';
            if(isset($_GET["id"]) && $_GET["id"] != '') {
                $existing_result = mysqli_query($conn, "SELECT pdf_file, cover_image FROM magazines WHERE id='".$_GET["id"]."'");
                if($existing_result && $existing = mysqli_fetch_assoc($existing_result)) {
                    $existing_pdf = $existing['pdf_file'];
                    $existing_cover = $existing['cover_image'];
                }
            }

            // Handle PDF upload
            if(isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] != UPLOAD_ERR_NO_FILE) {
                if($_FILES['pdf_file']['error'] == UPLOAD_ERR_OK) {
                    $allowed_pdf = array('pdf');
                    $filename = $_FILES['pdf_file']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    if(in_array($ext, $allowed_pdf)) {
                        $pdf_filename = time() . '_magazine_' . uniqid() . '.' . $ext;
                        $pdf_path = $upload_dir . $pdf_filename;
                        $pdf_web_path = 'admin/uploads/magazines/' . $pdf_filename;
                        if(move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $pdf_path)) {
                            $pdf_file = $pdf_web_path;
                        } else {
                            $upload_errors[] = "Failed to upload PDF file";
                        }
                    } else {
                        $upload_errors[] = "Invalid PDF file format";
                    }
                } else {
                    $upload_errors[] = "PDF upload error code: " . $_FILES['pdf_file']['error'];
                }
            } else if(!isset($_GET["id"]) || $_GET["id"] == '') {
                // New magazine requires PDF
                if(!isset($_FILES['pdf_file']) || $_FILES['pdf_file']['error'] == UPLOAD_ERR_NO_FILE) {
                    $upload_errors[] = "PDF file is required";
                }
            }

            // Handle cover image upload
            if(isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] != UPLOAD_ERR_NO_FILE) {
                if($_FILES['cover_image']['error'] == UPLOAD_ERR_OK) {
                    $allowed_images = array('jpg', 'jpeg', 'png', 'gif', 'webp');
                    $filename = $_FILES['cover_image']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    if(in_array($ext, $allowed_images)) {
                        $cover_filename = time() . '_cover_' . uniqid() . '.' . $ext;
                        $cover_path = $upload_dir . $cover_filename;
                        $cover_web_path = 'admin/uploads/magazines/' . $cover_filename;
                        if(move_uploaded_file($_FILES["cover_image"]["tmp_name"], $cover_path)) {
                            $cover_image = $cover_web_path;
                        } else {
                            $upload_errors[] = "Failed to upload cover image";
                        }
                    } else {
                        $upload_errors[] = "Invalid cover image format";
                    }
                } else {
                    $upload_errors[] = "Cover image upload error code: " . $_FILES['cover_image']['error'];
                }
            } else if(!isset($_GET["id"]) || $_GET["id"] == '') {
                // New magazine requires cover image
                if(!isset($_FILES['cover_image']) || $_FILES['cover_image']['error'] == UPLOAD_ERR_NO_FILE) {
                    $upload_errors[] = "Cover image is required";
                }
            }

            // Keep existing files if no new file uploaded
            if(empty($pdf_file) && !empty($existing_pdf)) {
                $pdf_file = $existing_pdf;
            }
            if(empty($cover_image) && !empty($existing_cover)) {
                $cover_image = $existing_cover;
            }

            // Only proceed if no errors
            if(empty($upload_errors)) {
                if(!isset($_GET["id"]) || $_GET["id"] == '') {
                    // Insert new magazine
                    $sql = "INSERT INTO magazines (title, language, month, year, pdf_file, cover_image, status) VALUES ('$title', '$language', '$month', '$year', '$pdf_file', '$cover_image', '$status')";
                    mysqli_query($conn, $sql);
                    $message = 'Magazine added successfully!';
                    $redirect = URL.'emagazine-list/';
                } else {
                    // Update existing magazine
                    if(isset($_GET["id"]) && $_GET["id"] != '') {
                        $sql = "UPDATE magazines SET title='$title', language='$language', month='$month', year='$year', pdf_file='$pdf_file', cover_image='$cover_image', status='$status' WHERE id='".$_GET["id"]."'";
                    }
                    mysqli_query($conn, $sql);
                    $message = 'Magazine updated successfully!';
                    $redirect = URL.'emagazine-list/';
                }
                
                // Output toast notification with redirect
                ?>
                <div class="toast-container">
                    <div class="toast">
                        <span class="toast-icon">✓</span>
                        <span class="toast-message"><?php echo $message; ?></span>
                    </div>
                </div>
                <script>
                    // Show toast and redirect after animation
                    setTimeout(function() {
                        window.location.href = '<?php echo $redirect; ?>';
                    }, 3000);
                </script>
                <?php
            } else {
                // Display errors
                ?>
                <div class="toast-container">
                    <div class="toast" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                        <span class="toast-icon">✗</span>
                        <span class="toast-message"><?php echo implode(', ', $upload_errors); ?></span>
                    </div>
                </div>
                <?php
            }
        }
        ?>
    </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>
