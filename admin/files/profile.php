<?php 
include("config.php"); 
if(isset($_GET["profile"]))	
{
	mysqli_query($conn, "delete from tbl_members where memberid='".$_SESSION["loginid"]."'");
	echo '<script>window.location.href="'.URL.'logout.php";</script>';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Page title -->
    <title>Profile  </title>
    <?php include("css.php"); ?>
  <script>
  $(function() {
    $("#doj").datepicker({dateFormat: 'yy-mm-dd' });
	$("#dor").datepicker({dateFormat: 'yy-mm-dd' });
  } );
  </script>
</head>
<body class="fixed-navbar fixed-sidebar">
<?php include"top.php" ?>
<!-- Navigation -->
<?php include"side.php" ?>
<!-- Main Wrapper -->
<div id="wrapper">
<div class="content animate-panel">
<div>
	<?php 
		$res=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_members where memberid='".$_SESSION["loginid"]."'"));
		if($_SESSION["usertype"]!='admin') 
		{
	        $res=mysqli_fetch_array(mysqli_query($conn, "select * from tbl_admin where id='".$_SESSION["loginid"]."'"));					
			$pwd=base64_decode($res["password"]);
		?>	
			<script>	
				function checkcupwds()
				{ 
					var pwd="<?php echo $pwd; ?>"; 
					var cupwd=document.getElementById('cupwd').value; 
					if(pwd!=cupwd)
					{
						alert("please enter valid Password..!");
						document.getElementById('cupwd').value="";
						document.getElementById('cupwd').focus();
						return false;
					} 
					else	
						return true;
				}											
				</script>
				<form method="post" action="#" onsubmit="return checkcupwds()">
							<div class="row  col-lg-12">
						<div class="col-lg-8">
							<div class="hpanel">
								<div class="panel-heading">
								  Admin Password Reset
								</div>
								<div class="panel-body">
								<div class="form-group"><label class="col-sm-4 control-label">Current  Password</label>
									
									<input type="password" class="form-control" name="cupwd" required id="cupwd" placeholder="Current Password">
									
								</div>
								<div class="form-group"><label class="col-sm-4 control-label">New Password</label>
									
									<input type="password" class="form-control" name="newpwd1" onkeypress="return checkcupwds()" required id="newpwd" placeholder="New Password">
									
								</div> 
								<div class="form-group"><label class="col-sm-4 control-label">Confirm New Password</label>
									
									<input type="password" class="form-control" name="newpwd1" onkeypress="return checkcupwds()" required id="newpwd" placeholder="Confirm New Password">
									
								</div> 
								
								<div class="box-footer" align="right" >
									<button type="submit" name="updatei" class="btn btn-primary">Update</button>
								  </div>                
							   </div>
							</div>
						</div>
					</div>
				</form>
		<?php
        if(isset($_REQUEST["updatei"])) // for admin pwd update..
		{
			$newpwd1=base64_encode($_POST["newpwd1"]);  	  
			$sql="update tbl_admin set password='$newpwd1' where id='".$_SESSION["loginid"]."' and statid='55' "; 			
			$n=mysqli_query($conn,$sql);			
			if($n)
				echo '<script type="text/javascript">alert("Profile Updated"); window.location.href="'.URL.'profile";</script>';
			else 
			   echo '<script type="text/javascript">alert("Error..");</script>';
		}		
		}
		else
		{
			$res=mysqli_fetch_array(mysqli_query($conn, "select * from tbl_admin where id='".$_SESSION["loginid"]."'"));					
			$pwd=base64_decode($res["password"]);
			?>
			<script>	
				function checkcupwd()
				{ 
					var pwd="<?php echo $pwd; ?>"; 
					var cupwd=document.getElementById('cupwd').value; 
					if(pwd!=cupwd)
					{
						alert("please enter valid Password..!");
						document.getElementById('cupwd').value="";
						document.getElementById('cupwd').focus();
						return false;
					} 
					else	
						return true;
				}											
				</script>
			<form method="post" action="#" onsubmit="return checkcupwd()">
			<div class="row  col-lg-12">
        <div class="col-lg-6">
            <div class="hpanel">
                <div class="panel-heading">
                  Change Password
                </div>
                <div class="panel-body">
                <div class="form-group"><label class="col-sm-4 control-label">Current  Password</label>
                    <div class="col-sm-8">
					<input type="password" class="form-control" name="cupwd" required id="cupwd" placeholder="Current Password">
					</div>
                </div>
                <div class="hr-line-dashed"></div>
				<div class="form-group"><label class="col-sm-4 control-label">New Password</label>
                    <div class="col-sm-8">
					<input type="password" class="form-control" name="newpwd" onkeypress="return checkcupwd()" required id="newpwd" placeholder="New Password">
					</div>
                </div> 
                <div class="hr-line-dashed"></div>
                <div class="box-footer" align="center">
					<button type="submit" name="update" class="btn btn-primary">Update</button>
				  </div>                
               </div>
            </div>
        </div>
    </div>
       </form>
			<?php
		}
		if(isset($_REQUEST["update"])) // for admin pwd update..
		{
			$newpwd=base64_encode($_POST["newpwd"]);  	  
			$sql="update tbl_admin set password='$newpwd' where id='".$_SESSION["loginid"]."' and statid='0' "; 			
			$n=mysqli_query($conn,$sql);			
			if($n)
				echo '<script type="text/javascript">alert("Profile Updated"); window.location.href="'.URL.'profile";</script>';
			else 
			   echo '<script type="text/javascript">alert("Error..");</script>';
		}
		
		if(isset($_POST["submit"]))
		{
			$emp_id=$_POST["emp_id"];
			$fname=$_POST["fname"];
			$lname=$_POST["lname"];
			$designation=$_POST["designation"];
			$doj=$_POST["doj"];
			$qualification=$_POST["qualification"];
			$dor=$_POST["dor"];
			$status=$_POST["status"];
			$mobile=$_POST["mobile"];
			$email=$_POST["email"];
			$address=$_POST["address"];
			$pincode=$_POST["pincode"];
			$city=$_POST["city"];
			$state=$_POST["state"];
			$conperson=$_POST["conperson"];
			$conphone=$_POST["conphone"];
			$conemail=$_POST["conemail"];
			$roletype=$_POST["roletype"];
			$conrelationship=$_POST["conrelationship"];
			$password=base64_encode($_POST["password"]);
			if($_FILES["photo"]["name"])
			{
				unlink($res["photo"]);
				$fileextention1 = explode('.',$_FILES["photo"]["name"]); 
				move_uploaded_file($_FILES["photo"]["tmp_name"], $cov = "images/emp/".time().".".$fileextention1[1]);
			}
			else
				$cov=$res["photo"];
			$n=mysqli_query($conn , "update tbl_employees set emp_id='$emp_id', fname='$fname', lname='$lname', designation='$designation', doj='$doj', qualification='$qualification', photo='$cov', dor='$dor', status='$status', mobile='$mobile', email='$email', address='$address', pincode='$pincode', city='$city', state='$state', conperson='$conperson', conphone='$conphone', conemail='$conemail', conrelationship='$conrelationship', roletype='$roletype',password='$password' where e_id='".$_SESSION["loginid"]."'");
			echo '<script>alert("Updated Successfully."); window.location.href="'.URL.'profile";</script>';
		}
	?>
	</form>
	</div>
</div>
</div>
<?php include("footer.php"); ?>
</body>
</html>