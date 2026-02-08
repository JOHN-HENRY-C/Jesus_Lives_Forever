<!-- Header -->
<?php if ($page == 'index.php') { ?>
<div id="carouselExampleFade" class="carousel slide carousel-fade" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleFade" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleFade" data-slide-to="1"></li>
    <li data-target="#carouselExampleFade" data-slide-to="2"></li>
  </ol>
  <div class="carousel-inner">
    <div class="carousel-item active"> <img src="images/slider3.jpg" class="d-block w-100" alt="..."></div>
    <div class="carousel-item"> <img src="images/0001.png" class="d-block w-100" alt="...">
      <!--<div class="carousel-caption d-none d-md-block">
        <h5>இயேசு ஆச்சரியம் செய்கிறார்</h5>
        <p>இயேசு இறந்த பிறகு மூன்றாம் நாள் உயிர்த்தெழுந்தார்</p>
      </div>-->
    </div>
    <div class="carousel-item"> <img src="images/0002.png" class="d-block w-100" alt="...">
      <!--<div class="carousel-caption d-none d-md-block">
        <h5>இயேசுவின் பிறப்பு</h5>
        <p>அவர் சிலுவையில் அறையப்பட்ட நாள் புனித வெள்ளியாக போற்றப்படுகிறது</p>
      </div>-->
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleFade" role="button" data-slide="prev"> <span class="carousel-control-prev-icon" aria-hidden="true"></span> <span class="sr-only">Previous</span> </a> <a class="carousel-control-next" href="#carouselExampleFade" role="button" data-slide="next"> <span class="carousel-control-next-icon" aria-hidden="true"></span> <span class="sr-only">Next</span> </a> </div>
<?php } else if ($page != 'index.php') { ?>
<div class="page-header">
  <div class="overlay-header"></div>
  <div class="container">
  <div class="row">
    <div class="col-sm-12 text-center">
    <h2 class="page-title"><?php echo ucwords(str_replace("-"," ",str_replace(".php","",$page))) ?></h2>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo ucwords(str_replace("-"," ",str_replace(".php","",$page))) ?></li>
      </ol>
    </div>
  </div>
</div>
</div>

<?php } ?>
