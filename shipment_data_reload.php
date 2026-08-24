<div class="progress">
  <div class="progress-bar" role="progressbar" aria-valuenow="70"
  aria-valuemin="0" aria-valuemax="100" style="width:70%">
    <span class="sr-only">70% Complete</span>
  </div>
</div>

<?php

require('admin/connection.php');

 $sql_oms="DELETE from IFS_SHIPMENT";
	 odbc_exec($conn_db,$sql_oms);
	 				
			$sql="SELECT  SH.SHIPMENT_ID,sh.Ex_Factory_Date, sh.FINAL_DESTINATION, sh.BL_AWB_DATE , sh.APEX_INV_NO
			From IFSAPP.SHIPMENT sh
			where sh.STATE = 'Closed'
			";

			$result=odbc_exec($conn_ifs,$sql);
			$re=odbc_exec($conn_ifs,$sql);
			$count=odbc_num_rows($re);
			
			$value='';
			$x=0;
			while(odbc_fetch_row($result)){
				$x++;
				$FINAL_DESTINATION= odbc_result($result, 'FINAL_DESTINATION');
				$SHIPMENT_ID= odbc_result($result, 'SHIPMENT_ID');
				$Ex_Factory_Date= odbc_result($result, 'Ex_Factory_Date');
				$BL_AWB_DATE=odbc_result($result,'BL_AWB_DATE');
				$APEX_INV_NO=odbc_result($result, 'APEX_INV_NO');

			$SQL="INSERT INTO [IFS_SHIPMENT]
				   ([SHIPMENT_ID]
				   ,[Ex_Factory_Date]
				   ,[FINAL_DESTINATION]
				   ,[BL_AWB_DATE]
				   ,[APEX_INV_NO])
					VALUES (
							$SHIPMENT_ID
						   ,'$Ex_Factory_Date'
						   ,'$FINAL_DESTINATION'
						   ,'$BL_AWB_DATE'
						   ,'$APEX_INV_NO'
						  ) ";
			
			odbc_exec($conn_db,$SQL);
		
			}

			
	/**** Shop Order Create Date for IFS ****/
	
	$sql="delete from IFS_shop_order_create_date";
	odbc_exec($conn_db,$sql);
	

			$sql="SELECT ORDER_NO,   TO_DATE (MAX(DATE_ENTERED)) AS SO_CREATE_DATE
					FROM ifsapp.SHOP_ORD_cfv SO
					WHERE    CONTRACT='UNIT1'
					GROUP BY ORDER_NO";

			$result=odbc_exec($conn_ifs,$sql);
			
			$value='';
			$x=0;
			while(odbc_fetch_row($result)){
				$x++;
				$shop_order_no= odbc_result($result, 'ORDER_NO');
				$so_create_date= date("Y-m-d", strtotime(odbc_result($result, 'SO_CREATE_DATE')));
				$entry_date= date("Y-m-d");
				
			$SQL="INSERT INTO [IFS_shop_order_create_date]
					   ([shop_order_no]
					   ,[so_create_date]
					   ,[entry_date])
				 VALUES
					   ('$shop_order_no'
					   ,'$so_create_date'
					   ,'$entry_date') ";
			
			odbc_exec($conn_db,$SQL);
		
			}


			echo "Complete";
?>	