<?php 
error_reporting(0);
session_start();
/**
define("URL","http://localhost/jenish/jesuslives/admin/");
define("URL1","http://localhost/jenish/jesuslives/admin/");
define("SERVER","localhost");
define("DBUSER","root");
define("DBPWD","");
define("DATABASE","jesuslives");
**/
define("URL","https://jesuslivesforever.org/beta/admin/");
define("URL1","https://jesuslivesforever.org/beta/admin/");
define("SERVER","localhost");
define("DBUSER","jesusliv_db");
define("DBPWD","3Ty4!Z3,9SFs");
define("DATABASE","jesusliv_db"); 



$conn=mysqli_connect(SERVER,DBUSER,DBPWD);
mysqli_select_db($conn , DATABASE);

date_default_timezone_set("Asia/Kolkata");
function datechange($date)
{
	$date=explode("-" , $date);
	return $date[2]."-".$date[1]."-".$date[0];
}
?>