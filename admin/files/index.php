<?php include("config.php");  ?>
<!DOCTYPE html>
<html>
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login </title>
	<link rel="icon" href="<?php echo URL ;?>images/fav-icon.png" type="image/png" sizes="100x500">
    <link rel="icon" href="<?php echo URL ;?>img/logo.png" type="image/png" sizes="16x16">
	<link rel="stylesheet" href="<?php echo URL ;?>vendor/fontawesome/css/font-awesome.css" />
	<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.css" />
     <!--<link rel="stylesheet" href="<?php echo URL ;?>vendor/animate.css/animate.css" /> -->
    <link rel="stylesheet" href="<?php echo URL ;?>vendor/bootstrap/dist/css/bootstrap.css" />
	<link rel="stylesheet" href="<?php echo URL ;?>styles/style.css">
	<link rel="stylesheet" href="<?php echo URL ;?>styles/jquerycode/jquery-ui.css">  
    <script src="<?php echo URL ;?>styles/jquerycode/jquery-2.2.4.min.js"></script>
    <script src="<?php echo URL ;?>styles/jquerycode/jquery-ui.js"></script>
	<style>.errorClass { border:  1px solid red; } 
	.card-container.card {max-width: 350px;padding: 40px 40px;}
    .btn {font-weight: 700;height: 36px;-moz-user-select: none;-webkit-user-select: none;user-select: none; cursor: default;}
    .card {background-color: #F7F7F7; /* just in case there no content*/padding: 20px 25px 30px; margin: 0 auto 25px;margin-top: 50px;/* shadows and rounded borders */-moz-border-radius: 2px; -webkit-border-radius: 2px;border-radius: 2px;-moz-box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);-webkit-box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);}
    .profile-img-card {width: 96px;height: 96px;margin: 0 auto 10px;display: block;-moz-border-radius: 50%;-webkit-border-radius: 50%;border-radius: 50%;}
    .profile-name-card {font-size: 16px;font-weight: bold;text-align: center;margin: 10px 0 0;min-height: 1em;}
    .reauth-email {display: block;color: #404040;line-height: 2;margin-bottom: 10px;font-size: 14px;text-align: center; overflow: hidden;text-overflow: ellipsis; white-space: nowrap; -moz-box-sizing: border-box; -webkit-box-sizing: border-box;box-sizing: border-box;}
    .form-signin #inputEmail,.form-signin #inputPassword {direction: ltr; height: 44px;font-size: 16px;}
    .form-signin input[type=email],.form-signin input[type=password],.form-signin input[type=text],.form-signin button {width: 100%;display: block; margin-bottom: 10px; z-index: 1; position: relative; -moz-box-sizing: border-box; -webkit-box-sizing: border-box;  box-sizing: border-box; }
    .form-signin .form-control:focus { border-color: rgb(104, 145, 162);outline: 0;-webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.075),0 0 8px rgb(104, 145, 162); box-shadow: inset 0 1px 1px rgba(0,0,0,.075),0 0 8px rgb(104, 145, 162); }
    .btn.btn-signin {background-color: #1474a4;padding: 0px;font-weight: 700;font-size: 14px;height: 36px;-moz-border-radius: 3px;-webkit-border-radius: 3px;border-radius: 3px;border: none;-o-transition: all 0.218s;-moz-transition: all 0.218s;-webkit-transition: all 0.218s;transition: all 0.218s;}
    .btn.btn-signin:hover,.btn.btn-signin:active,.btn.btn-signin:focus { background-color: #35a6c3;  }
    .forgot-password { color: rgb(20, 116, 164);font-weight: 700; font-size: 13px;  }
    .forgot-password:hover,.forgot-password:active, .forgot-password:focus{  color: rgb(12, 97, 33);  }
	</style>
</head>
<body class="fixed-navbar fixed-sidebar" >
<!-- Main Wrapper -->
<div class="login-container" >
     <div class="card card-container">
        <h4 align="center">Admin Login</h4>
        <img id="profile-img" class="profile-img-card" src="<?php echo URL ?>img/login-user.png" />
        <p id="profile-name" class="profile-name-card"></p>
        <form action="#" id="loginForm" onsubmit="return login()">
            <span id="reauth-email" class="reauth-email"></span>
            <input type="text" name="uname" id="username" class="form-control" placeholder="User Name" required autofocus><br>
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            
            <div id="remember" class="checkbox">
                <label>
                    <input type="checkbox" value="remember-me"> Remember me
                </label>
				<p id="msgalert">
					<div id="myProgress">
					  <div id="myBar"></div>
					</div>
				</p>
            </div>
            <button class="btn btn-lg btn-primary btn-block btn-signin" id="loginbtn" type="submit">Sign in</button>
        </form><!-- /form --><br>
       <!-- <p align="center">New Member. <a href="<?php echo URL ?>newuser" class="forgot-password">Sign Up</a></p>-->
    </div><!-- /card-container -->
</div> 
</body>
<script>
function login()
{	
	$("#myProgress").show();
	$("#msgalert").html();
	bars(50);	
	var username=$("#username").val();
	var password=$("#password").val();	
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