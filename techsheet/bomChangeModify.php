<?php 
include("../admin/connection.php");
$bom_no = '34263';
$shop_orderSql = "Select * from tbl_sample_info a, tbl_order b where a.sample_order_no = b.sample_order_no and a.bom_no=$bom_no";
$sql1 = odbc_exec($conn_db,$shop_orderSql);
$counter = 1;
$isItPushed = "Select * from tbl_bom_push_log where bom_no= $bom_no";
			$rs = odbc_exec($conn_db,$isItPushed);			
			if ($rs && odbc_num_rows($rs) > 0) {
			$shop_order_no = "Select * from tbl_sample_info a, tbl_order b where a.sample_order_no = b.sample_order_no and a.bom_no=$bom_no "; //and b.order_status=1
			$data = odbc_exec($conn_db,$shop_order_no);
				while(odbc_fetch_row($data)){
					$shop_order_no = odbc_result($data,"shop_order_no");
					$shipmentCheckSql = "Select * from IFS_SHIPMENT_LINE_OVW where order_no='$shop_order_no'";
					$shipmentChk = odbc_exec($conn_db,$shipmentCheckSql);
					if ($shipmentChk && odbc_num_rows($shipmentChk) > 0)
					{

					}
					else{	
						echo $counter++;
					}

				}
			
			} 

// $q=" SELECT s.bom_no
// 							  ,cast (b.changedate as date) change_date
// 							  ,cast (b.changedate as time(0)) change_time
// 							  , o.shop_order_no, s.apex_sales_part, o.totalqty
// 							  ,[ELEMENT]
// 						      ,[MATERIAL_OLD]
// 						      ,[MATERIAL_NEW]
// 						      ,[UOM_OLD]
// 						      ,[UOM_NEW]
// 						      ,convert(nvarchar(10), round(isnull([QUANTITY_OLD],0),5)) QUANTITY_OLD
// 						      ,convert(nvarchar(10), round(isnull([QUANTITY_NEW],0),5)) QUANTITY_NEW
// 						      ,[position_OLD]
// 						      ,[position_NEW]
// 						      ,[finish_type_OLD]
// 						      ,[finish_type_NEW]
// 						      ,[stampa_code_OLD]
// 						      ,[stampa_code_NEW]
// 						      ,[OP_NO_OLD]
// 						      ,[OP_NO_NEW]
// 						      ,[grade_OLD]
// 						      ,[grade_NEW]
// 						 from
// 						 tbl_order o,
// 						 tbl_sample_info s,
// 						 tbl_BOM_CHANGES b
// 						WHERE 
// 						o.sample_order_no=s.sample_order_no 
// 						AND s.bom_no=b.bom_no and b.bom_no=$bom_no;

?>