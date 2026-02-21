<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Increase file upload limits for large files
ini_set('upload_max_filesize', '100M');
ini_set('post_max_size', '100M');
ini_set('max_execution_time', '300');
ini_set('max_input_time', '300');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Restrict admin access to localhost only
$allowed_hosts = ['localhost', '127.0.0.1', '::1'];
$server_name = isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : '';
$remote_addr = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';

if (!in_array($server_name, $allowed_hosts) || !in_array($remote_addr, $allowed_hosts)) {
    http_response_code(403);
    die('<h1>403 Forbidden</h1><p>Admin access is only allowed from localhost.</p>');
}


// define("URL","http://localhost/chruch/admin/");
// define("URL1","http://localhost/chruch/admin/");
// define("SERVER","localhost");
// define("DBUSER","root");
// define("DBPWD","");
// define("DATABASE","chruch");

define("URL","http://localhost/chruch/admin/");
define("URL1","http://localhost/chruch/admin/");
define("BASE_URL", "http://localhost/chruch/");
define("SERVER","localhost");
define("DBUSER","root");
define("DBPWD","");
define("DATABASE","chruch");


// define("URL","https://jesuslivesforever.org/admin/");
// define("URL1","https://jesuslivesforever.org/admin/");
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