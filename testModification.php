<?php 
include('admin/connection.php');
$v = 34175;//'25998';
//echo $v;
$shop_order_no = "Select * from tbl_sample_info a, tbl_order b where a.sample_order_no = b.sample_order_no and a.bom_no=$v "; //and b.order_status=1
			$data = odbc_exec($conn_db,$shop_order_no);
				while(odbc_fetch_row($data)){
					$shop_order_no = odbc_result($data,"shop_order_no");
					 $shipmentCheckSql = "Select * from IFS_SHIPMENT_LINE_OVW where order_no='$shop_order_no'";
					$response = odbc_exec($conn_db,$shipmentCheckSql);
                    while (odbc_fetch_row($response)){
                        $shipMentDate = odbc_result($response,"shipment_Date");
                       // echo $shipMentDate;
                        if(!empty($shipMentDate)){
                            $shipmentStatus = "Shipped";
                        }else{
                            $shipmentStatus = "Not Shipped Yet";
                        }

                        echo $shipmentStatus;
						//bulk_bom_change_email($v,$conn_db,$revision_remarks,$shop_order_no);
                    }
				//	}

				}
?>