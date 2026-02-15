<?php include_once("top-bar.php"); ?>

<div class="container-fluid px-0 header-border">

  

  <div class="col-sm-12">

    <div class="row"><div class="col-sm-6"><a class="navbar-brand px-3" href="."><img src="images/logo.png" alt=""></a></div>

    <div class="col-sm-6"><h2 style="color:#fff;padding: 12px;">இயேசு இன்றும் வாழ்கிறார்</h2>

    </div></div>

  </div>

  <nav class="navbar navbar-expand-sm navbar-light bg-light py-2">

  <button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbarsExample03" aria-controls="navbarsExample03" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>

    <div class="col-sm-12">

      <div class="navbar-collapse collapse" id="navbarsExample03" style="">

        <ul class="navbar-nav ml-auto">

          <li class="nav-item active"> <a class="nav-link px-2" href="."><i class="fa fa-home"></i> <span class="sr-only">(current)</span></a> </li>

          <!--<li class="nav-item dropdown"> <a class="nav-link px-2 dropdown-toggle" href="#" id="dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">TESTIMONY</a>

            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdown"> 

			<?php

				$sel=mysqli_query($conn , "select *from tbl_videocategory order by videocategory_id asc ");

				while($res=mysqli_fetch_assoc($sel))

				{				

			?>

			<a class="dropdown-item" href="video-view.php?videocategory_id=<?php echo $res["videocategory_id"]; ?>"><?php echo $res["title"]; ?></a> 

			<?php } ?>

			</div>

          </li>-->
          <li class="nav-item"> <a class="nav-link px-2" href="testimony.php">TESTIMONY</a> </li>
          <li class="nav-item"> <a class="nav-link px-2" href="bible-study.php">BIBLE STUDY</a> </li>

          <li class="nav-item dropdown"> <a class="nav-link px-2 dropdown-toggle" href="#" id="dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">MINISTRIES</a>

            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdown"> 

				<a class="dropdown-item" href="children-view.php?childrencategory_id=1">CHILDREN</a> 

				<a class="dropdown-item" href="church.php">CHURCH</a> 

				<a class="dropdown-item" href="literature.php">FREE BIBLE</a>

			</div>

          </li>
<!--
          <li class="nav-item dropdown"> <a class="nav-link px-2 dropdown-toggle" href="#" id="dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">PRINTING</a>

            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdown"> 

			<?php

				$sel=mysqli_query($conn , "select *from tbl_printingcategory order by printingcategory_id asc ");

				while($res=mysqli_fetch_assoc($sel))

				{				

			?>

			<a class="dropdown-item" href="printing-view.php?printing_id=1"><?php echo $res["title"]; ?></a> 

			<?php } ?>

			</div>

          </li>-->
          <li class="nav-item"> <a class="nav-link px-2" href="printing-view.php?printingsubcategory_id=1">eMagazine</a> </li>
          <li class="nav-item"> <a class="nav-link px-2" href="share-your-testimony.php">SHARE YOUR TESTIMONY</a> </li>
		  <li class="nav-item"> <a class="nav-link px-2" href="support-us.php">SUPPORT US</a> </li>
          <li class="nav-item"> <a class="nav-link px-2" href="contact-us.php">CONTACT US</a> </li>

        </ul>

      </div>

    </div>

  </nav>

</div>

