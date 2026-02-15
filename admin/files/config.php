<?php 
error_reporting(0);
session_start();

// error_reporting(E_ALL);
// ini_set('display_errors', 1);


define("URL","http://localhost/chruch/admin/");
define("URL1","http://localhost/chruch/admin/");
define("SERVER","localhost");
define("DBUSER","root");
define("DBPWD","");
define("DATABASE","chruch");


// define("URL","https://jesuslivesforever.org/beta/admin/");
// define("URL1","https://jesuslivesforever.org/beta/admin/");
// define("SERVER","localhost");
// define("DBUSER","jesusliv_db");
// define("DBPWD","3Ty4!Z3,9SFs");
// define("DATABASE","jesusliv_db"); 



$conn=mysqli_connect(SERVER,DBUSER,DBPWD);
mysqli_select_db($conn , DATABASE);
mysqli_set_charset($conn, "utf8mb4");
header('Content-Type: text/html; charset=utf-8');

date_default_timezone_set("Asia/Kolkata");
function datechange($date)
{
	$date=explode("-" , $date);
	return $date[2]."-".$date[1]."-".$date[0];
}
?>