<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Page title -->
    <title>Ministry :: JESUS LIVES FOREVER</title>
    <?php include("css.php"); ?>
</head>
<body class="fixed-navbar fixed-sidebar">
<?php include"top.php" ?>
<!-- Navigation -->
<?php include"side.php" ?>
<!-- Main Wrapper -->
<div id="wrapper">
    <div class="color-line"></div>
	<div class="panel-body topbreadcrumb">
		<div id="hbreadcrumb" class="pull-right">
			<ol class="hbreadcrumb breadcrumb">
			    <li>MINISTRIES</li>
				<li><span><a href="<?php echo URL ?>ministry/1/" style="color: #067c70;">Ministry</a></span></li>
				<li class="active">    <span><?php if($_GET["ministry_id"]!=''){ echo'EDIT'; } ?><?php if($_GET["ministry_id"]==''){ echo'ADD'; } ?></span></li>
			</ol>
		</div>
		<h4 class="font-light m-b-xs">
			Children - Ministry
		</h4>
    </div>
	<div class="content animate-panel">
        <?php
			$res=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_ministry where ministry_id='".$_GET["ministry_id"]."'"));		
		?>
        <div class="row">
            <form method="post" action="#" enctype="multipart/form-data">
			<div class="col-lg-12">
				<div class="row">
					 <div class="col-md-4">
						 <select id="childrenchangeid" class="form-control" onchange="return childrenchange(this.value)">
							  <?php
								$sel=mysqli_query($conn , "select *from tbl_childrencategory order by childrencategory_id asc");
								while($res2=mysqli_fetch_assoc($sel))
								{
							   ?>
							  <option value="<?php echo $res2["childrencategory_id"];?>"><?php echo $res2["title"];?></option>
							  <?php							
								}						
							  ?>
						 </select>
						 <script>
							$("#childrenchangeid").val("4");
						 </script>
						 <script>
							function childrenchange(val)
							{ 
								if(val!='4') {
								window.location.href="<?php echo URL ?>childrenlist/"+val;
								}
								if(val=='4') {
								window.location.href="<?php echo URL ?>ministry/"+val;
								}
							}
						</script>
					 </div>
					 <div class="col-md-6"></div>
					 <div class="col-md-2"></div>
				</div>
				<br>
				<div class="hpanel">
					<div class="panel-body" style="padding: 0px;">
						<p align="center"><b><u>MINISTRY INFORMATION</u></b></p>
						<div class="modal-body">
							<div class="col-md-12">
								<div class="form-group">
									 <label>Title <span style="color:red">*</span></label>
									 <input type="text" name="title" autocomplete="off" required class="form-control" value="<?php echo $res["title"]?>">
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									 <label>Full Description</label>
									 <textarea name="fulldescription" rows="2" class="form-control col-md-12 ckeditor" ><?php echo $res["fulldescription"]?></textarea>
								</div><div class="clearfix"></div>
							</div>
							<div class="col-md-12">	
								<p><b><u>ATTACHMENT (IMAGE)</u></b></p>
								<script type="text/javascript">
								  function addnewexpense() {
									var table = document.getElementById("expenseentry");
									var rowcount = table.rows.length;
									var row = table.insertRow(rowcount);
									var colcount = table.rows[1].cells.length;
									for (var i = 0; i <= colcount-1; i++) {
										var cell1 = row.insertCell(i);
										if (i == 0) {
											var rm=Math.floor((Math.random()*1000)+1);
											var element1 = document.createElement("input");
											element1.type = "text";
											element1.style.fontSize="14px";
											element1.className="form-control";
											element1.id = "dtext" + rm;
											element1.name='subtitle[]';
											element1.required='required';
											element1.placeholder='Attachment Title';
											cell1.appendChild(element1);	
										}
										if (i == 1) {
											var rm=Math.floor((Math.random()*1000)+1);
											var element2 = document.createElement("input");
											element2.type = "file";
											element2.style.fontSize="14px";
											element2.className="form-control";
											element2.id = "dtext" + rm;
											element2.accept = ".jpg,.png";
											element2.name='attachment[]';
											element2.required='required';
											element2.placeholder='Attachment File';
											cell1.appendChild(element2);	
										}
										if(i == 2)
										{	
											var butt=document.createElement("button");
											butt.id = "butt" + i;
											butt.className="btn btn-danger lyphicon glyphicon-minus";
											butt.style.fontweight="bolder";
											butt.style.cursor="pointer";
											butt.onclick = function () 
											{
												butt.remove(this);			
												element1.remove(this);	
                                                element2.remove(this);												
											}	
											cell1.appendChild(butt);
										}
									}
								  }
								</script>					
								<table class="table" id="expenseentry">  
									<tr>
										<td class="padd-px1"><span class="btn btn-primary" style="width: 100%">Attachment Title</span></td>
										<td class="padd-px1"><span class="btn btn-primary" style="width: 100%">Upload Attachment</span></td>
										<td class="padd-px1"><button class="btn btn-primary" type="button" onclick="addnewexpense()"><i class="fa fa-plus"></i></button></td>
									</tr>
									<?php 
									$p=1;
									$query=mysqli_query($conn , "select * FROM tbl_ministry_img WHERE ministry_id = '".$_GET["ministry_id"]."'  ORDER BY imgid asc");
									while($row=mysqli_fetch_assoc($query))
									{
									?>
									<tr>
										<input type="hidden" name="imgid[]" value="<?php echo $row['imgid'] ?>" >
										<td class="padd-px1"><input type="text" placeholder="Attachment Title" value="<?php echo $row['subtitle'] ?>" name="subtitle[]" class="form-control" ></td>
										<td class="padd-px1" style="width:30%;text-align: center;"><input type="file" name="attachment[]" accept=".jpg,.png" class="form-control" ><a href="<?php echo URL ?><?php echo $row['attachment']; ?>" title="<?php echo $row['subtitle'] ?>" class="fancybox" rel="ligthbox19"><img src="<?php echo URL ?><?php echo $row['attachment']; ?>" height="25" width="25"></a></td>
										<td class="padd-px1"><button class="btn btn-danger" type="button" onclick="deletesubcategory(<?php echo $row['imgid'] ?>)"><i class="fa fa-times"></i></button></td>
									</tr>
									<script>
										function deletesubcategory(val)
										{ 
										   //alert(childeduremarks);return false;
										   $.ajax({
											type: "POST",
											url: "<?php echo URL ?>submitajaxnext.php",
											data: "imgid="+val,
											cache: false,
											beforeSend:function(){
											 return confirm("Are you sure to delete ?");
											},
											success: function(checkdeletesubcategory)
											{
												window.location.reload(true);
											}
											}); 
										}
									</script>
									<?php $p=$p+1; } ?>	
									<?php
									$pcount=mysqli_num_rows(mysqli_query($conn, "select *from tbl_ministry_img where ministry_id = '".$_GET["ministry_id"]."'  ORDER BY imgid asc "));
									if($pcount=='')
									{
									?>								 
									 <tr style="display:none">
										   <td class="padd-px1"><input type="text" placeholder="Sub-Category" name="subcategory[]" class="form-control" ></td>
										   <td class="padd-px1"><input type="file" name="file[]" class="form-control" ></td>
										   <td class="padd-px1"><button onclick="deleteRow(this);" class="btn btn-danger lyphicon glyphicon-minus" type="button"></button></td>
										</tr>
										<tr id="addcat">
										   <td class="padd-px1"><input type="text" placeholder="Attachment Title" name="subtitle[]" class="form-control" ></td>
										   <td class="padd-px1" style="width:30%"><input type="file" name="attachment[]" accept=".jpg,.png" class="form-control" ></td>
										   <td class="padd-px1"><button onclick="deleteRow(this);" class="btn btn-danger lyphicon glyphicon-minus" type="button"></button></td>
										</tr>
										<script>
											function deleteRow(el) {
												$("#addcat").remove();
											}
										</script>
									<?php	} ?>
									</table>
							</div>
						</div>
			        </div>
                </div>
			</div>	
			<div class="col-lg-12">
                <div class="hpanel">
				<input type="submit" name="submitprograms" class="btn btn-primary" value="Submit"> 
				<button type="button" class="btn btn-danger" onclick="window.history.go(-1); return false;">Back</button>
				<?php
					if(isset($_REQUEST["submitprograms"]))
					{ 			
                        $title=str_replace("'","", $_POST["title"]);
						$fulldescription=str_replace("'","", $_POST["fulldescription"]);
						$subtitle=str_replace("'","", $_POST["subtitle"]);
						
						$gaii=mysqli_fetch_assoc(mysqli_query($conn, "select *from tbl_ministry order by ministry_id desc"));
						if($_GET["ministry_id"]=='') {	
							if($gaii["ministry_id"]=='') { $gaact='1';  }
							if($gaii["ministry_id"]!='') { $gaact=$gaii["ministry_id"]+1;  }
						}	
						if($_GET["ministry_id"]!='') {	$gaact=$_GET["ministry_id"];   }
						mkdir("images/ministry/events-$gaact", 0777);						
						date_default_timezone_set('Asia/Calcutta'); 
						$date = date('Y-m-d H:i:s');
						
						
						if($_GET["ministry_id"]=='')
						{
							mysqli_query($conn, "INSERT INTO tbl_ministry(title,fulldescription,photo1,photo2,photo3,photo4,photo5,photo6,date) VALUES
							('$title','$fulldescription','$photo1','$photo2','$photo3','$photo4','$photo5','$photo6','$date')"); 
							$ministry_id=mysqli_insert_id($conn);
							for($b=0;$b<count($subtitle);$b++) 
							{
								$target_path = "images/ministry/events-$gaact/";
								$target_path = $target_path."_". basename($_FILES['attachment']['name'][$b]); 
								$fileextention1 = explode ('.',$_FILES["attachment"]["name"][$b]);     
								move_uploaded_file($_FILES["attachment"]["tmp_name"][$b], $attachment=$target_path);
                                if ($_FILES["attachment"]["name"][$b]!=''){
								mysqli_query($conn , "INSERT INTO tbl_ministry_img(ministry_id,subtitle,attachment,date) VALUES ('$ministry_id','$subtitle[$b]','$attachment','$date')");
							    }
							}
						}
						else
						{
							mysqli_query($conn, "update tbl_ministry set title='$title',fulldescription='$fulldescription',photo1='$photo1',photo2='$photo2',photo3='$photo3',photo4='$photo4',photo5='$photo5',photo6='$photo6' where ministry_id='".$_GET["ministry_id"]."'");
						    $ministry_id=$_GET["ministry_id"];
							for($b=0;$b<count($subtitle);$b++) 
							{
								$target_path = "images/ministry/events-$gaact/";
								$target_path = $target_path."_". basename($_FILES['attachment']['name'][$b]); 
								$fileextention1 = explode ('.',$_FILES["attachment"]["name"][$b]);     
								move_uploaded_file($_FILES["attachment"]["tmp_name"][$b], $attachment=$target_path);
								if ($_FILES["attachment"]["name"][$b]!=''){
								 
                                mysqli_query($conn , "INSERT INTO tbl_ministry_img(ministry_id,subtitle,attachment,date) VALUES ('$ministry_id','$subtitle[$b]','$attachment','$date')");
							    }
							}
						}
						//$	 = random_password(2);
						echo '<script>alert("Updated Succesfully.");window.location.href="'.URL.'ministry/1";</script>';
					}
				?>
                </div> 
			</div>
			</form>		
        </div>
    </div>
</div>
<?php include("footer.php"); ?>
<?php if($_GET["ministry_id"]!='') { ?>
<link rel="stylesheet" href="<?php echo URL ?>js/fancybox/jquery.fancybox.css" media="screen">
<script src="<?php echo URL ?>js/fancybox/jquery.fancybox.js"></script> 
<script type="text/jscript">
$(document).ready(function(){
    //FANCYBOX
    //https://github.com/fancyapps/fancyBox
    $(".fancybox").fancybox({
        closeEffect: "none"
    });
});
</script>
<?php } ?>
</body>
</html>				