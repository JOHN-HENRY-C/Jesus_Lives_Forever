<?php include_once("styles.php"); ?>
<?php include_once("admin/config.php"); ?>
<style>
.magazine-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 30px;
}
.magazine-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}
.magazine-cover {
    height: 300px;
    background-size: cover;
    background-position: center;
    position: relative;
    background-color: #ddd;
}
.magazine-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    padding: 20px;
    color: white;
}
.magazine-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 5px;
}
.magazine-meta {
    font-size: 14px;
    opacity: 0.9;
}
.btn-read {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 10px 25px;
    border-radius: 25px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-read:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
}
.pdf-viewer-container {
    width: 100%;
    height: 500px;
    margin: 20px auto;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    border-radius: 10px;
    overflow: hidden;
    background: #f5f5f5;
}
.pdf-viewer-container iframe {
    width: 100%;
    height: 100%;
    border: none;
}
</style>
<body>
<!-- Navigation -->
<?php include_once("menu.php"); ?>
<!-- Header -->
<div class="page-header">
  <div class="overlay-header"></div>
  <div class="container">
  <div class="row">
    <div class="col-sm-12 text-center">
    <h2 class="page-title">eMagazine</h2>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
		<li class="breadcrumb-item"><a href="#">eMagazine</a></li>
      </ol>
    </div>
  </div>
</div>
</div>
<!--Content-->
<div class="container">
  <div class="row">
    <div class="col-md-12">
      <div class="content">
        <h1 class="text-center mb-5">Digital Magazines</h1>

        <?php
        // Get all active magazines
        $magazines_query = mysqli_query($conn, "SELECT * FROM magazines WHERE status = 1 ORDER BY year DESC, month DESC");
        $magazine_count = mysqli_num_rows($magazines_query);
        
        if($magazine_count == 0) {
            echo '<div class="alert alert-info text-center">No magazines available at the moment. Please check back later.</div>';
        }
        ?>

        <div class="row">
          <?php while($magazine = mysqli_fetch_assoc($magazines_query)): ?>
          <div class="col-md-4">
            <div class="magazine-card">
              <?php 
              $cover_image = $magazine['cover_image'];
              $default_cover = BASE_URL . 'images/logo.png'; 
              
              if(!empty($cover_image)) {
                  // Remove ../ prefix if present
                  $clean_cover = str_replace('../', '', $cover_image);
                  $clean_cover = str_replace('uploads/magazines/', '', $clean_cover);
                  
                  // Check admin path first (files are in admin/uploads/magazines/)
                  if(file_exists('admin/uploads/magazines/' . $clean_cover)) {
                      $bg_image = BASE_URL . 'admin/uploads/magazines/' . $clean_cover;
                  } else if(file_exists('uploads/magazines/' . $clean_cover)) {
                      $bg_image = BASE_URL . 'uploads/magazines/' . $clean_cover;
                  } else if(file_exists($clean_cover)) {
                      $bg_image = BASE_URL . $clean_cover;
                  } else {
                      $bg_image = $default_cover;
                  }
              } else {
                  $bg_image = $default_cover;
              }
              ?>
              <div class="magazine-cover" style="background-image: url('<?php echo $bg_image; ?>');">
                <div class="magazine-overlay">
                  <div class="magazine-title"><?php echo htmlspecialchars($magazine['title']); ?></div>
                  <div class="magazine-meta"><?php echo $magazine['month'] . ' ' . $magazine['year'] . ' - ' . $magazine['language']; ?></div>
                </div>
              </div>
              <div class="p-3">
                <?php if(!empty($magazine['pdf_file'])): 
                  $pdf_file = $magazine['pdf_file'];
                  $clean_pdf = str_replace('../', '', $pdf_file);
                  $clean_pdf = str_replace('uploads/magazines/', '', $clean_pdf);
                  
                  // Check admin path first (where files are actually stored)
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
                <button class="btn btn-read btn-block" onclick="openMagazine('<?php echo $pdf_path; ?>', '<?php echo htmlspecialchars($magazine['title'] . ' - ' . $magazine['month'] . ' ' . $magazine['year']); ?>')">
                  <i class="fa fa-book"></i> Read Magazine
                </button>
                <?php endif; ?>
                <?php if(empty($magazine['pdf_file'])): ?>
                <button class="btn btn-secondary btn-block" disabled>
                  <i class="fa fa-warning"></i> PDF Not Available
                </button>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php endwhile; ?>
        </div>

        <!-- Magazine Reader Modal -->
        <div class="modal fade" id="magazineModal" tabindex="-1" role="dialog" aria-labelledby="magazineModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl" role="document" style="max-width: 90%;">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="magazineModalLabel">Magazine Reader</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div id="magazine-reader" class="pdf-viewer-container">
                  <div class="text-center p-5">
                    <div class="spinner-border text-primary" role="status">
                      <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-3">Loading magazine...</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
<script src="js/pdfjs/build/pdf.js"></script>
<script>
pdfjsLib.GlobalWorkerOptions.workerSrc = 'js/pdfjs/build/pdf.worker.js';

function openMagazine(pdfUrl, title) {
    $('#magazineModal').modal('show');
    $('#magazineModalLabel').text(title);
    
    var reader = $('#magazine-reader');
    reader.html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div><p class="mt-3">Loading PDF...</p></div>');
    
    if(pdfUrl) {
        reader.html('<iframe src="js/pdfjs/web/viewer.html?file=' + encodeURIComponent(pdfUrl) + '" allowfullscreen></iframe>');
    } else {
        reader.html('<div class="alert alert-danger text-center">PDF file not found.</div>');
    }
}

$('#magazineModal').on('hidden.bs.modal', function () {
    $('#magazine-reader').html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div><p class="mt-3">Loading magazine...</p></div>');
});
</script>
</body>
</html>
