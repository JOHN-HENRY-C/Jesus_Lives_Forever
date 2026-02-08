<?php 
include("config.php");

$action=$_GET["action"];
date_default_timezone_set('Asia/Kolkata');

if($action=="login")
{
	$usr = md5($_GET["username"]);
    $pass = md5($_GET["password"]);
	$sel=mysqli_query($conn, "SELECT * FROM tbl_admin where username='".$usr."' and password='".$pass."' and statid='Admin' ");
	if(mysqli_num_rows($sel)==0)
	{
	    $usrername = $_GET["username"];
        $password = $_GET["password"];
		$sel2=mysqli_query($conn, "SELECT * FROM tbl_admin where username='".$usrername."' and password='".$password."' and statid='Admin' ");
		if(mysqli_num_rows($sel2)!=0)
		{
		    $res2=mysqli_fetch_assoc($sel2);
			$_SESSION["dbcadminloginid"]=$res2["id"];
			echo '1';
		}
	}
	else
	{
		$res=mysqli_fetch_assoc($sel);
		//$_SESSION["myposusername"]=$res["username"];
		//$_SESSION["myposusertype"]="admin";
		$_SESSION["dbcadminloginid"]=$res["id"];
		
		echo '1';
	}
}


if($action=="deleterec")
{
	if($_GET["imagecol"]!='')
	{
		$res=mysqli_fetch_assoc(mysqli_query($conn , "select *from ".$_GET["table"]." where ".$_GET["delcol"]."='".$_GET["id"]."'"));
		unlink($res[$_GET["imagecol"]]);
		$n=mysqli_query($conn, "delete from ".$_GET["table"]." where ".$_GET["delcol"]."='".$_GET["id"]."'");
		$v= $_GET["imagecol"]-$_GET["id"];
		rmdir($v, 0777);
		echo $_GET["rpage"];;	
	}	
	else
	{
		$n=mysqli_query($conn, "delete from ".$_GET["table"]." where ".$_GET["delcol"]."='".$_GET["id"]."'");
		$v= $_GET["imagecol"]-$_GET["id"];
		rmdir($v, 0777);
		echo $_GET["rpage"];
	}
}
if($action=="deleterec5")
{
	if($_GET["imagecol"]!='')
	{
		$res=mysqli_fetch_assoc(mysqli_query($conn , "select *from ".$_GET["table"]." where ".$_GET["delcol"]."='".$_GET["id"]."'"));
		unlink($res[$_GET["imagecol"]]);
		$n=mysqli_query($conn, "delete from ".$_GET["table"]." where ".$_GET["delcol"]."='".$_GET["id"]."'");
		$v= $_GET["imagecol"]-$_GET["id"];
		rmdir($v, 0777);
		echo $_GET["rpage"];;	
	}	
	else
	{
		$n=mysqli_query($conn, "delete from ".$_GET["table"]." where ".$_GET["delcol"]."='".$_GET["id"]."'");
		$v= $_GET["imagecol"]-$_GET["id"];
		rmdir($v, 0777);
		echo $_GET["rpage"];
	}
}
if($action=="deletepdf")
{
	//echo "update ".$_GET["file_name"]." set ".$_GET["delcol"]."='' where ".$_GET["delidname"]."='".$_GET["delid"]."' "; exit;
	mysqli_query($conn,"update ".$_GET["file_name"]." set ".$_GET["delcol"]."='' where ".$_GET["delidname"]."='".$_GET["delid"]."' ");
    unlink($_GET['delpath']);
}




?>
 