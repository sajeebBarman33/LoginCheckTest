<?php
include("admin/connection.php");
$poNo = trim($_REQUEST["poNo"]);
$sql = "select a.sample_order_id,a.sample_order_no,a.size,a.last,a.pair,b.* from tbl_sample_info a 
        Left outer join 
		view_sample_mdl_code b on a.BOM_no = b.BOM_NO 
        where a.sample_order_no='$poNo'";

$rs=odbc_exec($conn_db,$sql);
$return_val = [];
        if(!$rs)
			{exit("Error in SQL".$rs);}

				while (odbc_fetch_row($rs))
				{
					//$sl=odbc_result($rs,"sl");   
					     
					$poNo=mb_strtoupper(odbc_result($rs,"sample_order_no")); 
					$sample_order_id=mb_strtoupper(odbc_result($rs,"sample_order_id")); 

                    $apex_sales_part = mb_strtoupper(odbc_result($rs,"apex_sales_part"));   
                  //  $cust_art_no = odbc_result($rs,"cust_art_no");
					$last=mb_strtoupper(odbc_result($rs,"last"));        
					$leather_1=mb_strtoupper(odbc_result($rs,"Leather_1"));        
					$size=mb_strtoupper(odbc_result($rs,"size"));        
					$qty=mb_strtoupper(odbc_result($rs,"pair"));        
					
					
					$return_val['sample_order_id'] = $sample_order_id;
					$return_val['sample_order_no'] = $poNo;
                    $return_val['apex_sales_part'] = $apex_sales_part;
                  //  $return_val['cust_art_no'] = $cust_art_no;
					$return_val['last'] = $last;
					$return_val['leather_1'] = $leather_1;
					
					$return_val['size'] = $size;
					$return_val['pair'] = $qty;
					
				}
					echo json_encode($return_val);
					return json_encode($return_val);
?>