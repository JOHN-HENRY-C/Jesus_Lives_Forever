<?php
include("config.php");

if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Get magazine details to delete files
    $magazine = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM magazines WHERE id = $id"));

    if($magazine) {
        // Delete files - try multiple path variations
        if($magazine['pdf_file']) {
            $pdf_file = str_replace('../', '', $magazine['pdf_file']);
            if(file_exists($pdf_file)) {
                unlink($pdf_file);
            } else if(file_exists('admin/' . $pdf_file)) {
                unlink('admin/' . $pdf_file);
            } else if(file_exists('uploads/magazines/' . $pdf_file)) {
                unlink('uploads/magazines/' . $pdf_file);
            }
        }
        if($magazine['cover_image']) {
            $cover_image = str_replace('../', '', $magazine['cover_image']);
            if(file_exists($cover_image)) {
                unlink($cover_image);
            } else if(file_exists('admin/' . $cover_image)) {
                unlink('admin/' . $cover_image);
            } else if(file_exists('uploads/magazines/' . $cover_image)) {
                unlink('uploads/magazines/' . $cover_image);
            }
        }

        // Delete from database
        mysqli_query($conn, "DELETE FROM magazines WHERE id = $id");
        
        $message = 'Magazine deleted successfully!';
        $redirect = URL.'emagazine-list/';
    } else {
        $message = 'Magazine not found!';
        $redirect = URL.'emagazine-list/';
    }
} else {
    $message = 'Invalid request!';
    $redirect = URL.'emagazine-list/';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Deleting...</title>
    <style>
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        .toast {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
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
<body>
    <div class="toast-container">
        <div class="toast">
            <span class="toast-icon">✓</span>
            <span class="toast-message"><?php echo $message; ?></span>
        </div>
    </div>
    <script>
        setTimeout(function() {
            window.location.href = '<?php echo $redirect; ?>';
        }, 3000);
    </script>
</body>
</html>
