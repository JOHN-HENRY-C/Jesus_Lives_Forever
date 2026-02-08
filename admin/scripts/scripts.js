var width = 1;
function bars(ids)
{
	var elem = document.getElementById("myBar");   
	var id = setInterval(frame, 10);
	function frame() {
		if (width >= ids) {
		clearInterval(id);
		} else {
		width++; 
		elem.style.width = width + '%'; 
		}
	}	
	return true;
	
}

function deleterec(id, delcol, table , imagecol, page)
{ 
	var c=window.confirm("Are you sure to Delete..");
	if(c)
	{
		$.get("../scripts.php?action=deleterec&table="+table+"&page="+page+"&imagecol="+imagecol+"&id="+id+"&delcol="+delcol+"&rpage="+page , dispdeleterec);		
	}
}
function deleterec5(id, delcol, table , imagecol, page)

{ 

	$.get("../scripts.php?action=deleterec5&table="+table+"&page="+page+"&imagecol="+imagecol+"&id="+id+"&delcol="+delcol+"&rpage="+page , dispdeleterec);

}

function deleterecsub(id, delcol, table , imagecol, page)

{ 
		$.get("../scripts.php?action=deleterecsub&table="+table+"&page="+page+"&imagecol="+imagecol+"&id="+id+"&delcol="+delcol+"&rpage="+page , dispdeleterec);		
}function album(id, delcol, table , imagecol, page){ 	var c=window.confirm("Are you sure to Change..");	if(c)	{		$.get("../scripts.php?action=changestatus&table="+table+"&page="+page+"&imagecol="+imagecol+"&id="+id+"&delcol="+delcol+"&rpage="+page , dispdeleterec);			}}
function changestatus(id, delcol, table , imagecol, page)
{ 
	var c=window.confirm("Are you sure to Change..");
	if(c)
	{
		$.get("../scripts.php?action=changestatus&table="+table+"&page="+page+"&imagecol="+imagecol+"&id="+id+"&delcol="+delcol+"&rpage="+page , dispdeleterec);		
	}
}
function activeprivillage(id, delcol, table , imagecol, page){ 	var c=window.confirm("Are you sure to to Change..");	if(c)	{		$.get("../scripts.php?action=activeprivillage&table="+table+"&page="+page+"&imagecol="+imagecol+"&id="+id+"&delcol="+delcol+"&rpage="+page , dispdeleterec);			}}
function dispdeleterec(rpage)
{ 
	window.location.href="../"+rpage;
}

function servicegroupsave()
{
	var id=document.getElementById("servicegroupid").value;
	var groupname=document.getElementById("groupname").value;
	$.get("../scripts.php?action=servicegroupsave&groupname="+groupname+"&id="+id+"&page=services-list" , dispservicegroupsave);
}
function dispservicegroupsave(msg)
{
	window.location.href="../"+msg;
}

function addservicesgroup()
{ 
	$(".sertitlegroup").html("Add Services Group");	
	$("#groupname").val('');
	$("#servicegroupid").val('');
	$(".deleserg").hide();
}


function addservices(id)
{ 	
	$(".sertitle").html("Add Services"); 
	$("#pid").val(id);	
	$(".deleser").hide();	
}

function showservices(id,pid,servicesname, duration, tax, fullprice, specialprice,ser)
{  
	$(".sertitle").html("Edit Services");
	$("#pid").val(id);
	$("#servicesid").val(pid);
	$("#servicesname").val(servicesname);
	$("#duration").val(duration);
	$("#tax").val(tax);
	$("#fullprice").val(fullprice);
	$("#specialprice").val(specialprice);
	$(".deleser").show();
	
	ser=ser.split(",");
	
	var valArr = ser, i = 0, size = valArr.length,
    $options = $('#staff option');
	
	
	for(i; i < size; i++)
	{
		$options.filter('[value="'+valArr[i]+'"]').prop('selected', true);
	}
	
}
function showservicescat(pid,servicesname)
{
	$(".sertitlegroup").html("Edit Services Group");
	$("#groupname").val(servicesname);
	$("#servicegroupid").val(pid);
	$(".deleserg").show();
}

function deleteserg()
{
	var  id=$("#servicegroupid").val();
	var c=window.confirm("Are you sure to Delete");
	if(c)
		$.get("../scripts.php?action=deleterec&table=tbl_services&id="+id+"&delcol=servicesid&rpage=services-list" , dispdeleterec);	
}

function deleteservices(id)
{
	//var  id=$("#pid").val();
	var c=window.confirm("Are you sure to Delete");
	if(c)
		$.get("../scripts.php?action=deleterec&table=tbl_services&id="+id+"&delcol=servicesid&rpage=services-list" , dispdeleterec);	
}

function addcustomer()
{
	var cid=$("#cid").val();
	var mobile=$("#mobile").val();
	var cusname=$("#cusname").val();
	var cusid=$("#cusid").val();
	var emailid=$("#emailid").val();
	var dob=$("#dob").val();
	var anniversary=$("#anniversary").val();
	var location=$("#location").val();
	var gender=$("#gender").val();
	var smspromotional=$("#smspromotional").is(":checked");
	var smstransactional=$("#smstransactional").is(":checked");
	var membership=$("#membership").is(":checked");	
	var vv=$("#mobilewarningtxt").val();
	
	if(vv==1)
	{
		$("#mobilewarning").show();
		$("#mobilewarningtxt").val("1");
	}
	else
	{
		$("#mobilewarning").hide();
		$("#mobilewarningtxt").val("0");
		$.get("../scripts.php?action=customersave&mobile="+mobile+"&cusname="+cusname+"&cusid="+cusid+"&emailid="+emailid+"&dob="+dob+"&anniversary="+anniversary+"&location="+location+"&gender="+gender+"&smspromotional="+smspromotional+"&smstransactional="+smstransactional+"&cid="+cid+"&membership="+membership , dispaddcustomer);
	}
	
	
	return false;
}
function dispaddcustomer()
{ 
	//window.location.reload();
	$("#customerclosebtn").click(); 
}


function checkpresentno()
{
	var mobile=$("#mobile").val();
	$.get("../scripts.php?action=checkpresentno&mobile="+mobile  , dispcheckpresentno);
}

function dispcheckpresentno(msg)
{
	if(msg==1)
	{
		$("#mobilewarning").show();
		$("#mobilewarningtxt").val("1");
	}
	else
	{
		$("#mobilewarning").hide();
		$("#mobilewarningtxt").val("0");
	}
}

	
function addcus()
{
	var val=$("#s2id_autogen61_search").val();
	$("#cid").val('');
	$("#mobile").val('');
	$("#cusname").val('');
	$("#cusid").val('');
	$("#emailid").val('');
	$("#dob").val('');
	$("#anniversary").val('');
	$("#location").val('');
	$("#gender").val(''); 
	$(".custitle").html("Add Customer");
}

function setcustomervalues(cid, mobile, cusname, cusid, emailid, dob, anniversary, location, gender, smspromotional, smstransactional, membership)
{	
	$("#cid").val(cid);
	$("#mobile").val(mobile);
	$("#cusname").val(cusname);
	$("#cusid").val(cusid);
	$("#emailid").val(emailid);
	$("#dob").val(dob);
	$("#anniversary").val(anniversary);
	$("#location").val(location);
	$("#gender").val(gender);
	$(".custitle").html("Edit Customer");
	if(smspromotional=='true')	
		$('#smspromotional').prop('checked', true);
	else
		$('#smspromotional').prop('checked', false);
	
	if(smstransactional=='true')	
		$('#smstransactional').prop('checked', true);
	else
		$('#smstransactional').prop('checked', false);
	
	if(membership=='true')	
		$('#membership').prop('checked', true);
	else
		$('#membership').prop('checked', false);
	
}
 

function showrow()
{	 
	id=$("#servicetext").val();
	id1=Number(id)+1;
	$("#servicetext").val(id1);
	$("#row_"+id1).show();
	$("#btn_add_"+id).hide();
}
function hiderow(id)
{		
	$("#price_"+id).val('');
	$("#tcost_"+id).val('');
	$("#services_"+id).val('');
	id=Number(id);
	$("#btn_add_"+(id-1)).show();
	$("#row_"+id).hide();
}



function pshowrow()
{		
	id=$("#producttext").val();
	id1=Number(id)+1;
	$("#producttext").val(id1);
	$("#prow_"+id1).show();
	$("#pbtn_add_"+id).hide();
}
function phiderow(id)
{		
	$("#price_"+id).val('');
	$("#tcost_"+id).val('');
	$("#services_"+id).val('');
	id=Number(id);
	$("#pbtn_add_"+(id-1)).show();
	$("#prow_"+id).hide();
}

function getcost(i)
{
	var ser=$("#services_"+i).val(); 
	var memdetails=$("#memdetails").val(); 	
	$.get("../scripts.php?action=getcost&ser="+ser+"&row="+i+"&memdetails="+memdetails , dispgetcost);
}

function dispgetcost(msg)
{    
	msg=msg.split("!!");
	var qty=$("#qty_"+msg[2]).val();
	
	var p=0;
	if(msg[1]!='0')
		p=msg[1];
	else
		p=msg[0];
	
	$("#price_"+msg[2]).val(p);
	$("#tcost_"+msg[2]).val((p*qty));
	totalcalc();
}

function pgetcost(i)
{
	var ser=$("#pservices_"+i).val(); 
	var memdetails=$("#memdetails").val(); 	
	$.get("../scripts.php?action=pgetcost&ser="+ser+"&row="+i+"&memdetails="+memdetails , pdispgetcost);
}
function pdispgetcost(msg)
{    
	msg=msg.split("!!");
	var qty=$("#pqty_"+msg[2]).val();
	
	var p=0;
	if(msg[1]!='0')
		p=msg[1];
	else
		p=msg[0];
	
	$("#pprice_"+msg[2]).val(p);
	$("#ptcost_"+msg[2]).val((p*qty));
	totalcalc();
}
function pcalculate(i)
{ 
	var qty=$("#pqty_"+i).val();
	var price=$("#pprice_"+i).val();	 
	var t=price*qty;
	var dis=$("#pdiscount_"+i).val();	
	var d=Number(t)/100;
	$("#ptcost_"+i).val(t-(d*dis));
	totalcalc();
}


function calculate(i)
{ 
	var qty=$("#qty_"+i).val();
	var price=$("#price_"+i).val();	 
	var t=price*qty;
	var dis=$("#discount_"+i).val();	
	var d=Number(t)/100;
	$("#tcost_"+i).val(t-(d*dis));
	totalcalc();
}
function totalcalc()
{
	var stotal=0;
	var stax=0;
	var total=0;
	for(j=0;j<10;j++)
	{
		var qty=$("#qty_"+j).val();
		var price=$("#price_"+j).val();	
		var t=price*qty;
		stotal+=t;
		
		var dis=$("#discount_"+j).val();	
		var d=Number(t)/100;
		tot=(t-(d*dis));
		total+=tot;
	}
	for(j=0;j<10;j++)
	{
		var qty=$("#pqty_"+j).val();
		var price=$("#pprice_"+j).val();	
		var t=price*qty;
		stotal+=t;
		
		var dis=$("#pdiscount_"+j).val();	
		var d=Number(t)/100;
		tot=(t-(d*dis));
		total+=tot;
	}
	
	
	
	$("#subtotal").val(total-stax);	
	stax=(total/100)*15;
	$("#stax").val(stax.toFixed(2));
	$("#total").val((total+stax).toFixed(2));
	
}



function discountbypercentage(val)
{
	if(val>0)
	{
		$("#tdiscountbyvalue").val("0");
		for(i=0;i<10;i++)
		{
			$("#discount_"+i).val(val);
			var qty=$("#qty_"+i).val();
			var price=$("#price_"+i).val();	 
			var t=price*qty;
			var dis=$("#discount_"+i).val();	
			var d=Number(t)/100;
			$("#tcost_"+i).val(t-(d*dis));
		}
		for(i=0;i<10;i++)
		{
			$("#pdiscount_"+i).val(val);
			var qty=$("#pqty_"+i).val();
			var price=$("#pprice_"+i).val();	 
			var t=price*qty;
			var dis=$("#pdiscount_"+i).val();	
			var d=Number(t)/100;
			$("#ptcost_"+i).val(t-(d*dis));
		} 		
		totalcalc();	
	}
}


function discountbyvalue(val)
{
	
	if(val>0)
	{			

		for(i=0;i<10;i++)
		{
			$("#discount_"+i).val("0");
			var qty=$("#qty_"+i).val();
			var price=$("#price_"+i).val();	 
			var t=price*qty;
			var dis=$("#discount_"+i).val();	
			var d=Number(t)/100;
			$("#tcost_"+i).val(t-(d*dis));
		}
		for(i=0;i<10;i++)
		{
			$("#pdiscount_"+i).val("0");
			var qty=$("#pqty_"+i).val();
			var price=$("#pprice_"+i).val();	 
			var t=price*qty;
			var dis=$("#pdiscount_"+i).val();	
			var d=Number(t)/100;
			$("#ptcost_"+i).val(t-(d*dis));
		} 
		var stotal=0;
		var stax=0;
		var total=0;
		for(j=0;j<10;j++)
		{
			var qty=$("#qty_"+j).val();
			var price=$("#price_"+j).val();	
			var t=price*qty;
			stotal+=t;
			
			var dis=$("#discount_"+j).val();	
			var d=Number(t)/100;
			tot=(t-(d*dis));
			total+=tot;
		}
		for(j=0;j<10;j++)
		{
			var qty=$("#pqty_"+j).val();
			var price=$("#pprice_"+j).val();	
			var t=price*qty;
			stotal+=t;
			
			var dis=$("#pdiscount_"+j).val();	
			var d=Number(t)/100;
			tot=(t-(d*dis));
			total+=tot;
		}
		
		
		
		$("#subtotal").val(total-stax);	
		stax=(total/100)*15;
		$("#stax").val(stax.toFixed(2));
		$("#total").val((total+stax).toFixed(2));
		
		
		$("#tdiscountbypercentage").val("0");
		var total=$("#subtotal").val();	
		total=total-val;
		$("#subtotal").val(total);
		stax=(total/100)*15;
		$("#stax").val(stax.toFixed(2));
		$("#total").val((total+stax).toFixed(2));
	}
}
