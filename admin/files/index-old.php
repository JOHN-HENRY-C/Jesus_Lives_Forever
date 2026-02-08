<?php 
include("config.php");
/**   
   if ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443) {
		//echo'HTTPS';
	}
	else
	{
		//echo'HTTP';
	echo '<script>window.location.href="'.URL.'index";</script>';
	}
	**/
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login </title>
	<link rel="shortcut icon" type="image/png" href="<?php echo URL ;?>images/fav.png" />
	<link rel="stylesheet" href="<?php echo URL ;?>vendor/fontawesome/css/font-awesome.css" />
	<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.css" />
     <!--<link rel="stylesheet" href="<?php echo URL ;?>vendor/animate.css/animate.css" /> -->
    <link rel="stylesheet" href="<?php echo URL ;?>vendor/bootstrap/dist/css/bootstrap.css" />
	<link rel="stylesheet" href="<?php echo URL ;?>styles/style.css">
	<link rel="stylesheet" href="<?php echo URL ;?>styles/jquerycode/jquery-ui.css">  
    <script src="<?php echo URL ;?>styles/jquerycode/jquery-2.2.4.min.js"></script>
    <script src="<?php echo URL ;?>styles/jquerycode/jquery-ui.js"></script>
</head>
<body class="fixed-navbar fixed-sidebar loginpage-body">
<!-- Main Wrapper -->
<div class="login-container">
    <div class="row">
        <div class="col-md-12">
            <div class="hpanel">
				<div class="panel-body login-panel-body">
					<form action="#" method="post" id="loginForm" onSubmit="return login()">
						<div class="panel-head login-panel-head">
							<div class="login-logo">
							   <img src="<?php echo URL ;?>images/logo-large.png" style="height:100px;padding-left: 33%;" class="img-responsive">
							</div>
						</div>
						<div class="col-md-12">
							<h3 align="center">LOG IN</h3>
							<div class="input-group m-b">
								<input type="text" placeholder="Your email address" title="Please enter your username" required="" id="uname" autocomplete="off" class="form-control login-uname">
								<span class="input-group-addon login-uname-icon"><i class="fa fa-envelope" style="color: #a7224b;"></i></span>
							</div><div class="clearfix"></div><br>
							<div class="input-group m-b">
								<input type="password" title="Password" placeholder="Your password" required="" name="password" id="upwd" autocomplete="off" class="form-control login-uname">
								<span class="input-group-addon login-uname-icon"><i class="fa fa-lock" style="color: #a7224b;"></i></span>
							</div><div class="clearfix"></div><br>
							<input type="submit"  class="ladda-button ladda-button-demo btn btn-primary login-uname-submit" data-style="zoom-in" id="loginbtn" value="Login">
							<p align="center" class="login-textview"><a href style="color: #a7224b;">Forgot Password?</a></p>
							<p id="msgalert" class="login-textview">
								<div id="myProgress">
								  <div id="myBar"></div>
								</div>
							</p>
							<script>
								$("#myProgress").hide();
							</script>
							
							<br>
						</div>	
					</form>
                </div>
            </div>
        </div>
    </div>
</div> 
</body>
<script>
function login()
{	
	$("#myProgress").show();
	$("#msgalert").html();
	bars(50);	
	var username=$("#uname").val();
	var password=$("#upwd").val();	
	$.get("<?php echo URL ?>scripts.php?action=login&username="+username+"&password="+encodeURIComponent(password) , displogin);	
	return false;	
}
function displogin(msg)
{   
	//alert('ass'); return false;
	var s=bars(100);
	if(s)	
	{
		if(msg==1)
		{
			window.location.href="<?php echo URL ?>dashboard";
			$("#loginbtn").val("Success");
		}
		else
		{			
			$("#myProgress").hide();
			$("#msgalert").html('<code>Login Failed..!</code>');
		}
	}
}
</script>
<script src="<?php echo URL ;?>scripts/scripts.js"> </script>
</html>