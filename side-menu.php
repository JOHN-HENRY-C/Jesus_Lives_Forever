<div class="subnav-collapse">
  <nav class="navbar navbar-expand-md">
  <div class="navbar-header"><button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbarsExample02" aria-controls="navbarsExample02" aria-expanded="false" aria-label="Toggle navigation"> <i class="fa fa-bars"></i> Quick Menu </button></div>
  <div class="navbar-collapse collapse" id="navbarsExample02" style="">
      <ul class="navbar-nav">
      
      	<?php if ($page == 'salvation.php' || $page == 'healing.php' || $page == 'deliverance.php' || $page == 'goodness.php' || $page == 'exaltation.php' || $page == 'ministry.php' || $page == 'soul-winning.php' || $page == 'miracles.php' || $page == 'spiritual.php' || $page == 'gods-protection.php' || $page == 'gods-guidance.php' || $page == 'others.php') { ?>

        
        <li class="nav-item <?php if ($page == 'salvation.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="salvation.php">SALVATION</a> </li>
        <li class="nav-item <?php if ($page == 'healing.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="healing.php">HEALING</a> </li>
        <li class="nav-item <?php if ($page == 'deliverance.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="deliverance.php">DELIVERANCE</a> </li>
        <li class="nav-item <?php if ($page == 'goodness.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="goodness.php">GOODNESS</a> </li>
        <li class="nav-item <?php if ($page == 'exaltation.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="exaltation.php">EXALTATION</a> </li>
        <li class="nav-item <?php if ($page == 'ministry.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="ministry.php">MINISTRY</a> </li>
        <li class="nav-item <?php if ($page == 'soul-winning.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="soul-winning.php">SOUL WINNING</a> </li>
        <li class="nav-item <?php if ($page == 'miracles.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="miracles.php">MIRACLES</a> </li>
        <li class="nav-item <?php if ($page == 'spiritual.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="spiritual.php">SPIRITUAL</a> </li>
        <li class="nav-item <?php if ($page == 'gods-protection.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="gods-protection.php">GODS PROTECTION</a> </li>
        <li class="nav-item <?php if ($page == 'gods-guidance.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="gods-guidance.php">GODS GUIDANCE</a> </li>
        <li class="nav-item <?php if ($page == 'others.php') { ?>class="active"<?php } ?>"> <a class="nav-link px-2" href="others.php">OTHERS</a> </li>
        
        
        <?php } else if ($page == 'children.php' || $page == 'printing.php' || $page == 'church.php' || $page == 'literature.php') { ?>
        <li> <a href="#">Ministries <span class="caret"></span></a>
          <ul>
            <li <?php if ($page == 'children.php') { ?>class="active"<?php } ?>><a href="children.php">Children</a></li>
            <li <?php if ($page == 'printing.php') { ?>class="active"<?php } ?>><a href="printing.php">Printing</a></li>
            <li <?php if ($page == 'church.php') { ?>class="active"<?php } ?>><a href="church.php">Church</a></li>
            <li <?php if ($page == 'literature.php') { ?>class="active"<?php } ?>><a href="literature.php">Literature</a></li>
          </ul>
        </li>
        <?php } else if ($page == 'calendar.php') { ?>
        <li> <a href="#">Printing <span class="caret"></span></a>
          <ul>
            <li <?php if ($page == 'calendar.php') { ?>class="active"<?php } ?>><a href="calendar.php">Calender</a></li>
          </ul>
        </li>
        <?php } else {?>
        <li class="nav-item <?php if ($page == 'bible-study.php') { ?>active<?php } ?>"> <a class="nav-link px-2" href="bible-study.php">Bible Study</a> </li>
        <li class="nav-item <?php if ($page == 'share-your-testimony.php') { ?>active<?php } ?>"> <a class="nav-link px-2" href="share-your-testimony.php">Share Your Testimony</a> </li>
        <li class="nav-item <?php if ($page == 'contact-us.php') { ?>active<?php } ?>"> <a class="nav-link px-2" href="contact-us.php">Contact Us</a> </li>
		<?php } ?>
      </ul>
    </div>
</nav>
</div>


