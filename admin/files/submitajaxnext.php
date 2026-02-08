<?php include'config.php'; ?>
<?php  
	 //error_reporting(0);
	 date_default_timezone_set('Asia/Kolkata');
	 $date = date('Y-m-d');
	 $datetime = date("Y-m-d H:i:s");
	 
	 if($_POST['printingcategory_id']!='')
	 {
	        $printingcategory_id = $_POST['printingcategory_id'];
	 
			$selcountry1=mysqli_query($conn,"select * from tbl_printingsubcategory where printingcategory_id='".$printingcategory_id."' ");
			//$rescountry1=mysqli_fetch_assoc($selcountry1);
			echo '
			<option value="">--Select--</option>';
			while($res = mysqli_fetch_assoc($selcountry1)){
			echo '<option value='.$res['printingsubcategory_id'].'>'.$res['title'].'</option>'; }																										
	 }
     if($_POST['imgid']!='')
	 {
		$n=mysqli_query($conn, "delete from tbl_printing_img where imgid = '".$_POST["imgid"]."'"); 		 
	 }
	
	 
?>	 