
<?php

/* Show  C_MANUF_INFO1_TAB*/

if(isset($_GET['TOKEN']) && $_GET['TOKEN']=='invoice_info'){
include('admin/connection.php');
date_default_timezone_get("Asia/Dhaka");
	echo date('Y-m-d H:s');
	
 $sql="select max(invoice_id) as mx_inv_id from IFS_CUSTOMER_ORDER_INV_JOIN";
 $rsr=odbc_exec($conn_db,$sql);
echo "<BR />MAX INVOICE ID:". $inv_id=odbc_result($rsr,"mx_inv_id");

if($inv_id=='')
$inv_id=0;
	
 $sql="Select CO.ORDER_NO SHOP_ORDER,  CO.INVOICE_DATE INVOICE_DATE,  CO.NAME CUSTOMER, co.INVOICED_QTY, CO.INVOICE_NO, co.IDENTITY, co.INVOICE_ID  
		From IFSAPP.CUSTOMER_ORDER_INV_JOIN co
		where CO.IDENTITY like 'U1CEX%'
		and   co.CHARGE_GROUP is null
		and CO.invoice_id>$inv_id";

$result=odbc_exec($conn_ifs,$sql);
	
	while(odbc_fetch_row($result)){
		
		$SHOP_ORDER= odbc_result($result, 'SHOP_ORDER');
		$INVOICE_DATE= odbc_result($result, 'INVOICE_DATE');
		$CUSTOMER= odbc_result($result, 'CUSTOMER');
		$INVOICED_QTY= odbc_result($result, 'INVOICED_QTY');
		$INVOICE_NO= odbc_result($result, 'INVOICE_NO');
		$INVOICE_ID= odbc_result($result, 'INVOICE_ID');
		$IDENTITY= odbc_result($result, 'IDENTITY');
		
	
echo	$SQL="INSERT INTO [IFS_CUSTOMER_ORDER_INV_JOIN]
           ([SHOP_ORDER]
           ,[INVOICE_DATE]
           ,[CUSTOMER]
           ,[INVOICED_QTY]
           ,[INVOICE_ID]
           ,[INVOICE_NO]
           ,[IDENTITY])
		  VALUES (
			'$SHOP_ORDER'
		   ,'$INVOICE_DATE'
		   ,'$CUSTOMER'
		   ,$INVOICED_QTY
		   ,$INVOICE_ID
		   ,$INVOICE_NO
		   ,'$IDENTITY'
			)";
	
	odbc_exec($conn_db,$SQL);
	
	}
	
	/* shipment TABLE UPDATE */
	


 $sql_oms="select SHIPMENT_ID from IFS_SHIPMENT";
	 $rso=odbc_exec($conn_db,$sql_oms);
	 $array_oms=array();
		 while (odbc_fetch_row($rso)){
			 $array_oms[]=odbc_result($rso,"SHIPMENT_ID");
		 }
	 
	 $sql_ifs="SELECT  SH.SHIPMENT_ID From IFSAPP.SHIPMENT sh	where sh.STATE = 'Closed'";
	 $rsi=odbc_exec($conn_ifs ,$sql_ifs);
	 $array_ifs=array();
		 while (odbc_fetch_row($rsi)){
			 $array_ifs[]=odbc_result($rsi,"SHIPMENT_ID");
		 }
		 
	$result=array_diff($array_ifs,$array_oms);

	if(!empty($result)){
		$list='';
			foreach($result as $k=>$v){
				$list.=$v." ,";
			} 
		echo $list=rtrim($list,",");
		
					
			$sql="SELECT  SH.SHIPMENT_ID,sh.Ex_Factory_Date, sh.FINAL_DESTINATION 
			From IFSAPP.SHIPMENT sh
			where sh.STATE = 'Closed'
			and SH.SHIPMENT_ID in($list);";

			$result=odbc_exec($conn_ifs,$sql);
			$value='';
			$x=0;
			while(odbc_fetch_row($result)){
				$x++;
				$SHIPMENT_ID= odbc_result($result, 'SHIPMENT_ID');
				$FINAL_DESTINATION= odbc_result($result, 'FINAL_DESTINATION');
				$Ex_Factory_Date= odbc_result($result, 'Ex_Factory_Date');

			$SQL="INSERT INTO [IFS_SHIPMENT]
				   ([SHIPMENT_ID]
				   ,[Ex_Factory_Date])
					VALUES (
							$SHIPMENT_ID
						   ,'$Ex_Factory_Date'
						  ) ";
			
			odbc_exec($conn_db,$SQL);
				
			}
		
		
		
	}
	 

	 
	
 /* 
 $sql="select max(SHIPMENT_ID) as mx_id from IFS_SHIPMENT";
 $rsr=odbc_exec($conn_db,$sql);
echo "<BR />MAX SHIPMENT ID:". $SHIP_ID=odbc_result($rsr,"mx_id");

if($SHIP_ID=='')
$SHIP_ID=0;
	
	
	$sql="SELECT  SH.SHIPMENT_ID,sh.Ex_Factory_Date 
	From IFSAPP.SHIPMENT sh
	where sh.STATE = 'Closed'
	and SH.SHIPMENT_ID>$SHIP_ID;";

	$result=odbc_exec($conn_ifs,$sql);
	$value='';
	$x=0;
	while(odbc_fetch_row($result)){
		$x++;
		$SHIPMENT_ID= odbc_result($result, 'SHIPMENT_ID');
		$Ex_Factory_Date= odbc_result($result, 'Ex_Factory_Date');

	$SQL="INSERT INTO [IFS_SHIPMENT]
           ([SHIPMENT_ID]
           ,[Ex_Factory_Date])
			VALUES (
					$SHIPMENT_ID
				   ,'$Ex_Factory_Date'
				  ) ";
	
	odbc_exec($conn_db,$SQL);
		
	} */
	
	/// CUSTOMER_ORDER_INV_HEAD_UIV TABLE UPDATE 
	
	
 $sql="select max(INVOICE_ID) as mx_id from IFS_CUSTOMER_ORDER_INV_HEAD_UIV";
 $rsr=odbc_exec($conn_db,$sql);
echo "<BR />MAX INVOICE ID:". $c_inv_id=odbc_result($rsr,"mx_id");

if($c_inv_id=='')
$c_inv_id=0;
	
	
	$sql="Select  coi.IDENTITY,coi.INVOICE_NO, coi.INVOICE_ID, COI.SHIPMENT_ID  
			From IFSAPP.CUSTOMER_ORDER_INV_HEAD_UIV coi 
			where COI.IDENTITY like 'U1CEX%'
			and COI.INVOICE_ID>$c_inv_id";

	$result=odbc_exec($conn_ifs,$sql);
	$value='';
	while(odbc_fetch_row($result)){
		
		$IDENTITY= odbc_result($result, 'IDENTITY');
		$INVOICE_ID= odbc_result($result, 'INVOICE_ID');
		$INVOICE_NO= odbc_result($result, 'INVOICE_NO');
		$SHIPMENT_ID= odbc_result($result, 'SHIPMENT_ID');
		if($SHIPMENT_ID==''){
			$SHIPMENT_ID='NULL';
		}
	
	echo $SQL="INSERT INTO [IFS_CUSTOMER_ORDER_INV_HEAD_UIV]
           ([IDENTITY]
           ,[INVOICE_ID]
           ,[INVOICE_NO]
           ,[SHIPMENT_ID])
		VALUES(
					'$IDENTITY'
				   ,$INVOICE_ID
				   ,'$INVOICE_NO'
				   ,$SHIPMENT_ID
				  )";
	
	odbc_exec($conn_db,$SQL); 
	
	}
	
	exit;
}
?>	

<!DOCTYPE html>
<html lang="en">

<link href="css/bootstrap.css" rel="stylesheet">
<div class="container-fluid">
<div class="nav nav-bar">
<div id="timer"></div>
<div id="Result"></div>
<a href="#" class="btn "><button class="btn">Load Data</button></a>
</div>


</div>

<div class="hero-unit">
</div>

<script src="js/bootstrap.js"></script>
<script type="text/javascript" src="js/jquery.js"></script>

<script type="text/javascript">

$(function(){
	function datee() {
    var x=0;
	
	//var now = new Date();
    //    now = now.getHours()+':'+now.getMinutes()+':'+now.getSeconds();
	x++;
		$('#timer').html(x);
	
	}
	$('body').on('click','.nav-bar', function(){
		
			load_data();
		
	});	
	
	
	
		function load_data(){
		
			$.ajax({
				//url:"inv_info_insrt_process.php",
				//type:"get",
				data:{TOKEN:'invoice_info'},
				beforeSend:function(){
					$('#Result').html('loading.....');
					},
				success: function(result){

						$('#Result').html("Last Update Successfully completed at :"+result);
				},
				complete: function(){
					setTimeout(load_data, 1000*60*5);
				}
				
			});
		}
	
	
		function reload_shipment(){
		
			$.ajax({
				//url:"inv_info_insrt_process.php",
				//type:"get",
				data:{TOKEN:'invoice_info'},
				beforeSend:function(){
					$('#Result').html('loading.....');
					},
				success: function(result){

						$('#Result').html("Last Update Successfully completed at :"+result);
				},
				complete: function(){
					setTimeout(load_data, 1000*60*5);
				}
				
			});
		}
	


	
});
</script>

 
</html>