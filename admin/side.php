<?php $page = basename($_SERVER['SCRIPT_NAME']); ?>
<aside id="menu">
    <div class="color-line"></div>
	<div id="navigation">
		<ul class="nav" id="side-menu">
			<li <?php if ($page == 'dashboard.php') { ?>class="active"<?php } ?>><a href="<?php echo URL?>dashboard/"><i class="fa fa-object-group"></i> Dashboard</a></li>
			<!--<li <?php if (($page == 'videocategory.php')||($page == 'videocategory.php')||($page == 'videolist.php')||($page == 'videoadd.php')){ ?>class="active"<?php } ?>>
				<a href="#"><span class="nav-label"><i class="fa fa-hand-o-right"></i> Video  </span><span class="fa arrow"></span> </a>
				<ul class="nav nav-second-level">
					<?php
						$sel=mysqli_query($conn , "select *from tbl_videocategory order by videocategory_id asc");
						while($res=mysqli_fetch_assoc($sel))
						{
							?>
					<li <?php if($_GET["videocategory_id"]==$res["videocategory_id"]){ echo'class="active"';} ?>><a href="<?php echo URL?>videolist/<?php echo $res["videocategory_id"];?>"><?php echo $res["title"];?></a></li>
					<?php } ?>					
					<li <?php if (($page == 'videoadd.php')||($page == 'videolist.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>videolist/">Video</a></li>
				</ul>
			</li>-->
			<li <?php if (($page == 'testimonydetail.php')||($page == 'testimonydetaillist.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>testimonydetaillist/"><i class="fa fa-hand-o-right"></i> Testimony</a></li>
			
			
			<li <?php if (($page == 'biblestudy.php')||($page == 'biblestudylist.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>biblestudylist/"><i class="fa fa-hand-o-right"></i> Bible Study</a></li>
			
			<li <?php if (($page == 'childrenlist.php')||($page == 'children.php')||($page == 'ministry.php')||($page == 'churchlist.php')||($page == 'church.php')||($page == 'literature.php')||($page == 'literaturelist.php')){ ?>class="active"<?php } ?>>
				<a href="#"><span class="nav-label"><i class="fa fa-hand-o-right"></i> Ministries </span><span class="fa arrow"></span> </a>
				<ul class="nav nav-second-level">
					<li <?php if (($page == 'children.php')||($page == 'childrenlist.php')||($page == 'ministry.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>childrenlist/1/">Children</a></li>
					<li <?php if (($page == 'church.php')||($page == 'churchlist.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>churchlist/">Church</a></li>
					<li <?php if (($page == 'literature.php')||($page == 'literaturelist.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>literaturelist/">Free Bible</a></li>
				</ul>
			</li>
			<li <?php if (($page == 'printing.php')||($page == 'printinglist.php')||($page == 'printingcategory.php')||($page == 'printingsubcategory.php')){ ?>class="active"<?php } ?>>
				<a href="#"><span class="nav-label"><i class="fa fa-hand-o-right"></i> Printing </span><span class="fa arrow"></span> </a>
				<ul class="nav nav-second-level">
					
					<li <?php if (($page == 'printingcategory.php')||($page == 'printingcategory.php')||($page == 'printingcategory.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>printingcategory/">Category</a></li>
					<li <?php if (($page == 'printingsubcategory.php')||($page == 'printingsubcategory.php')||($page == 'printingsubcategory.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>printingsubcategory/">Sub Category</a></li>
				    <li <?php if (($page == 'printinglist.php')||($page == 'printing.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>printinglist/">Upload Images</a></li>
				</ul>
			</li>
			
			<!--<li <?php if (($page == 'printingcategory.php')||($page == 'printingsubcategory.php')||($page == 'ministry.php')||($page == 'printinglist.php')||($page == 'printing.php')||($page == 'churchlist.php')||($page == 'church.php')||($page == 'literature.php')||($page == 'literaturelist.php')){ ?>class="active"<?php } ?>>
				<a href="#"><span class="nav-label"><i class="fa fa-hand-o-right"></i> Printing </span><span class="fa arrow"></span> </a>
				<ul class="nav nav-second-level">
					<li <?php if (($page == 'printingcategory.php')||($page == 'printingcategory.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>printingcategory/">Category</a></li>
					<li <?php if (($page == 'printingsubcategory.php')||($page == 'printingsubcategory.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>printingsubcategory/">Sub Category</a></li>
					<li <?php if (($page == 'literature.php')||($page == 'literaturelist.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>literaturelist/">Literature</a></li>
				</ul>
			</li>
			<li <?php if (($page == 'admission-form.php')||($page == 'gallerylist.php')||($page == 'video.php')){ ?>class="active"<?php } ?>>
				<a href="#"><span class="nav-label"><i class="fa fa-hand-o-right"></i> Admissions </span><span class="fa arrow"></span> </a>
				<ul class="nav nav-second-level">
					<li <?php if (($page == 'admission-form.php')||($page == 'admission-form.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>admission-form/">Admission form </a></li>
					<li <?php if (($page == 'video.php')||($page == 'video.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>video/">Apply now (Website)</a></li>
				</ul>
			</li>
		    <li <?php if (($page == 'awards.php')||($page == 'awardslist.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>awardslist/"><i class="fa fa-hand-o-right"></i> Awards-Medals</a></li>
			<li <?php if (($page == 'dailyassemblylist.php')||($page == 'dailyassembly.php')||($page == 'campusupdateslist.php')||($page == 'campusupdates.php')||($page == 'upcomingevents.php')||($page == 'upcomingeventslist.php')){ ?>class="active"<?php } ?>>
				<a href="#"><span class="nav-label"><i class="fa fa-hand-o-right"></i> Ministries </span><span class="fa arrow"></span> </a>
				<ul class="nav nav-second-level">
					<li <?php if (($page == 'dailyassemblylist.php')||($page == 'dailyassembly.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>dailyassemblylist/">Daily Assembly </a></li>
					<li <?php if (($page == 'campusupdateslist.php')||($page == 'campusupdates.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>campusupdateslist/">Campus updates </a></li>
					<li <?php if (($page == 'upcomingeventslist.php')||($page == 'upcomingevents.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>upcomingeventslist/">Upcoming Events </a></li>
				</ul>
			</li>
			<li <?php if (($page == 'gallery.php')||($page == 'gallerylist.php')||($page == 'videolist.php')||($page == 'videoadd.php')){ ?>class="active"<?php } ?>>
				<a href="#"><span class="nav-label"><i class="fa fa-hand-o-right"></i> Media </span><span class="fa arrow"></span> </a>
				<ul class="nav nav-second-level">
					<li <?php if (($page == 'gallery.php')||($page == 'gallerylist.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>gallerylist/">Gallery</a></li>
					<li <?php if (($page == 'videoadd.php')||($page == 'videolist.php')) { ?>class="active"<?php } ?>><a href="<?php echo URL?>videolist/">Video</a></li>
				</ul>
			</li>-->
			<!--<footer class="footer">
				Powered by <a href="https://www.dailybread.in/home/" target="_blank">DBC</a>
			</footer>-->
		</ul>
    </div>
</aside>