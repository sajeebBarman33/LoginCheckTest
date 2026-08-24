<?php

/* Show  C_MANUF_INFO1_TAB*/

//if(isset($_GET['TOKEN']) && $_GET['TOKEN']=='invoice_info'){
include('admin/connection.php');
date_default_timezone_get("Asia/Dhaka");
	echo date('Y-m-d H:s');
		echo "Start";
 $sql="Delete from IFS_CUSTOMER_ORDER_INV_JOIN";
 $rsr=odbc_exec($conn_db,$sql);


	
 $sql="Select CO.ORDER_NO SHOP_ORDER,  CO.INVOICE_DATE INVOICE_DATE,  CO.NAME CUSTOMER, co.INVOICED_QTY, CO.INVOICE_NO, co.IDENTITY, co.INVOICE_ID  
		From IFSAPP.CUSTOMER_ORDER_INV_JOIN co
		where CO.IDENTITY like 'U1CEX%'
		and   co.CHARGE_GROUP is null
		";

$result=odbc_exec($conn_ifs,$sql);
	
	while(odbc_fetch_row($result)){
		
		$SHOP_ORDER= odbc_result($result, 'SHOP_ORDER');
		$INVOICE_DATE= odbc_result($result, 'INVOICE_DATE');
		$CUSTOMER= odbc_result($result, 'CUSTOMER');
		$INVOICED_QTY= odbc_result($result, 'INVOICED_QTY');
		$INVOICE_NO= odbc_result($result, 'INVOICE_NO');
		$INVOICE_ID= odbc_result($result, 'INVOICE_ID');
		$IDENTITY= odbc_result($result, 'IDENTITY');
		
	
	$SQL="INSERT INTO [IFS_CUSTOMER_ORDER_INV_JOIN]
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
	


	/// CUSTOMER_ORDER_INV_HEAD_UIV TABLE UPDATE 
	
 $sql="delete from IFS_CUSTOMER_ORDER_INV_HEAD_UIV";
 $rsr=odbc_exec($conn_db,$sql);
	
	
	$sql="Select  coi.IDENTITY,coi.INVOICE_NO, coi.INVOICE_ID, COI.SHIPMENT_ID  
			From IFSAPP.CUSTOMER_ORDER_INV_HEAD_UIV coi 
			where COI.IDENTITY like 'U1CEX%'
			";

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
	
	 $SQL="INSERT INTO [IFS_CUSTOMER_ORDER_INV_HEAD_UIV]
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
	echo "Complete";
//	exit;
//}
?>	
