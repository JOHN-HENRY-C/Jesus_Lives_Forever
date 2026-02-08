<?php
if($_SESSION["dbcadminloginid"]=='')
{
	echo '<script>window.location.href="'.URL.'index";</script>';
}
else
{
	
}
?>
<div id="header">
	<div id="logo" class="light-version">
        <img src="<?php echo URL ?>images/logo.png" class="img-responsive" style="height:50px">
    </div>
    <nav role="navigation">
        <div class="header-link hide-menu"><i class="fa fa-bars"></i></div>
        <div class="small-logo">
            <span class="text-primary">CSI JESSIE MOSES SCHOOL</span>
        </div>
        <div class="navbar-right">
			 
			<ul class="nav navbar-nav no-borders">
				<li><a class="remove-hover-menu" style="color: #fff;">Welcome Admin</a></li>
				<li>
                    <a href="<?php echo URL ?>logout" id="sidebar" class="right-sidebar-toggle remove-hover-menu" title="logout">
                        <i class="fa fa-sign-out" style="color: #fff;"></i>
                    </a>
                </li>
			</ul>  
        </div>
    </nav> 
</div>
 