<?php
include("config.php");
session_start();
session_destroy();
echo '<script>window.location.href="'.URL.'index";</script>';
?>