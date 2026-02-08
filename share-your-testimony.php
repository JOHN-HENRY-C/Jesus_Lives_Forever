<?php  session_start(); ?>
<?php include_once("styles.php"); ?>
<body>
<!-- Navigation -->
<?php include_once("menu.php"); ?>
<!-- Header --> 
<!-- Flash -->
<?php include_once("flash.php"); ?>
<!--Content-->
<div class="container">
  <div class="row">
    
    <div class="col-md-12">
      <div class="content">
        <h1><?php echo ucwords(str_replace("-"," ",str_replace(".php","",$page))) ?></h1>
        <div class="form-bottom">
          <form method="post" action="#" enctype="multipart/form-data">
            <div class="form-group">
              <label for="form-name"> <span class="label-text">Name </span> <span class="contact-error" style="color:red">*</span> </label>
              <input type="text" name="name" id="name" placeholder="Your name..." class="form-name form-control" required>
            </div>
            <div class="form-group">
              <label for="form-name"> <span class="label-text">Phone No </span> <span class="contact-error" style="color:red">*</span> </label>
              <input type="text" name="contact" placeholder="Phone Number" onKeyPress="return isNumberKey(event)" maxlength="12" class="form-name form-control phone-number" id="contact" required>
            </div>
			<div class="form-group">
              <label for="form-email"> <span class="label-text">Email Id </span> <span class="contact-error" style="color:red">*</span> </label>
              <input type="email" name="email" placeholder="ex: myname@example.com" class="form-email form-control" id="email" required>
            </div>
            <div class="form-group">
              <label for="form-message"> <span class="label-text">Testimony Description </span> <span class="contact-error" style="color:red">*</span> </label>
              <textarea name="message" placeholder="Testimony Description" class="form-message form-control" id="message" required></textarea>
            </div>
			 <div class="form-group">
                <div class="row">
                   <div class="col-md-6">
                       <label for="form-name"> <span class="label-text">Captcha </span> <span class="contact-error" style="color:red">*</span> </label>
                      <input type="text" name="captcha" id="captcha-form" class="form-name form-control country-code" placeholder="Enter Code" autocomplete="off" class="password" required/>
                      &nbsp;
                   </div>
                   <div class="col-md-6"><br>
                       <img src="captcha_org.php" id="captcha" style="width:150px; height:50px;" />
    					<img src="refresh.png" style="cursor:pointer; width:7%;"  onclick="document.getElementById('captcha').src='captcha_org.php?'+Math.random();
    					document.getElementById('captcha-form').focus();" id="change-image" />
                   </div>
                </div>
            </div>
			<button type="submit" name="feedback" class="btn btn-default" -onclick="return productsubmitlist()" style="background-color: #e6ebed;">Send message</button>
			<script>			
			    function isNumberKey(evt){
                    var charCode = (evt.which) ? evt.which : evt.keyCode
                    if (charCode > 31 && (charCode < 48 || charCode > 57))
                        return false;
                    return true;
                }
                
				function productsubmitlist()
				{ //alert('val');return false;
					var name = document.getElementById("name").value;
					if(name==""){ alert('Enter Name'); $("#name").focus(); return false; }
					var contact = document.getElementById("contact").value;
					if(contact==""){ alert('Enter Contact No'); $("#contact").focus(); return false; }
					var email = document.getElementById("email").value;
					if(email==""){ alert('Enter Email Id'); $("#email").focus(); return false; }
					var message = document.getElementById("message").value;
					if(message==""){ alert('Enter message'); $("#message").focus(); return false; }
					var capcode = document.getElementById("captcha-form").value;
					if(capcode==""){
						alert ("Please enter captcha!");
						document.getElementById("captcha-form").focus();
						return false;
					}
					else{ return true; }
				}
			</script>
          </form>
		  <?php
			if(isset($_REQUEST["feedback"]))
			{ 
				$name=str_replace("'","", $_POST["name"]); 					
				$contact=$_POST["contact"]; 
				$email=$_POST["email"];
				$message=$_POST["message"]; 
				$captcha=str_replace("'","", $_POST["captcha"]);
				$date = date('Y-m-d');
				if(strtolower($captcha)==$_SESSION['captcha'])
				//if(strtolower($captcha)!='')
				{
					$n=mysqli_query($conn, "INSERT INTO enquiry_form(name,contact,email,message,date,status) VALUES 
					('$name','$contact','$email','$message','$date','1')");
						
					if($n)
					{
						//require 'phpmailer/class.phpmailer.php';
							 $contentadmin= "
							<table><b>Dear Jesus Lives Forever Team</b>,
							<tr><td height='5' colspan='3'></td></tr>
							 <tr><td height='10' colspan='3'><b>New Testimony Details.</b></td></tr>
							 <tr><td height='5' colspan='3'></td></tr>
							 <tr><td >Name </td><td> : </td><td><font color='#FF0000'> ".$name."</font></td></tr>
							 <tr><td height='5' colspan='3'></td></tr>
							 <tr><td >contact  </td><td> : </td><td><font color='#FF0000'>  ".$contact."</font></td></tr>
							 <tr><td height='5' colspan='3'></td></tr>
							 <tr><td >Email </td><td> : </td><td><font color='#FF0000'> ".$email."</font></td></tr>
							 <tr><td height='5' colspan='3'></td></tr>
							 <tr><td >Description</td><td> : </td><td><font color='#FF0000'> ".$message."</font></td></tr>
							  <tr><td height='15' colspan='3'></td></tr>
							 <tr><td colspan='3'>Thanks & Regards <br><font color='#FF0000'>".$name."</font></td></tr>
							 <tr><td height='10' colspan='3'></td></tr>
							</table>
							 ";
							        //$to='rajesh@dailybreadinc.com';
							        $to='jfm.p.charles@gmail.com';
									$subject = "Testimony from ".$name."";			
									$fromname1='Jesus Lives Forever';
									$from1='no-reply@jesuslivesforever.org';
									$headers  = 'MIME-Version: 1.0' . "\r\n"; 
									$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n"; 
									$headers .='From: '.$fromname1.' <'.$email.'>'. "\r\n";
									//$headers .='From: '.$fromname1.' <'.$from1.'>'. "\r\n";
									$headers .= 'Cc: rajesh@dailybreadinc.com' . "\r\n";
								
									$resultmail = mail($to,$subject,$contentadmin,$headers);
									if(!$resultmail) {   
										 echo "Error";   
									} else {
										echo '<script type="text/javascript">alert("Testimony Submitted Successfully.");window.location.href="share-your-testimony.php";</script>';
									}
							 
						
					  
					}
				}
				else
				{
					echo '<script>alert("Invalid Captcha");window.location.href="share-your-testimony.php";</script>';
				}	
			}
		?>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Footer -->
<?php include_once("footer.php"); ?>
<?php include_once("scripts.php"); ?>
</body>
</html>