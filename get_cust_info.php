<?php
include("admin/connection.php");
$cust_ID = $_REQUEST["cust_ID"];
$sql = "Select * from tbl_customer where cust_name='$cust_ID'";
//$sql = "Select * from tbl_customer where company='$company'";
$rs=odbc_exec($conn_db,$sql);
        if(!$rs)
			{exit("Error in SQL".$rs);}

				while (odbc_fetch_row($rs))
				{
					$sl=odbc_result($rs,"sl");        
					$apex_code=mb_strtoupper(odbc_result($rs,"apex_code"));   
                    $cust_address = mb_strtoupper(odbc_result($rs,"cust_address"));   
                    $cust_contact = odbc_result($rs,"cust_contact");
					$cust_Country=mb_strtoupper(odbc_result($rs,"cust_Country"));        
					$agent_responsible=mb_strtoupper(odbc_result($rs,"agent_responsible"));        
					$currency=mb_strtoupper(odbc_result($rs,"currency"));        
					$size_region=mb_strtoupper(odbc_result($rs,"size_region"));        
					$sample_cat=mb_strtoupper(odbc_result($rs,"sample_cat"));        
					
					$return_value['apexcode'] = $apex_code;
                    $return_value['cust_address'] = $cust_address;
                    $return_value['cust_contact'] = $cust_contact;
					$return_value['cust_Country'] = $cust_Country;
					$return_value['agent_responsible'] = $agent_responsible;
					$return_value['currency'] = $currency;
					$return_value['size_region'] = $size_region;
					$return_value['sample_cat'] = $sample_cat;
					
				}
					echo json_encode($return_value);
					return json_encode($return_value);
?>