<?php


	if(isset($_POST['name']))
	{
	$input=$_POST['name'];
	}else{
	$input=20;
	}


	 $return_val = array();

		include('admin/connection.php');

			$sql="SELECT * FROM tbl_customer where sl=$input";

			$rs=odbc_exec($conn_db,$sql);
			if(!$rs)
			{exit("Error in SQL".$rs);}
			
			if(odbc_num_rows($rs)>0){

				while (odbc_fetch_row($rs))
				{
					$apex_code=odbc_result($rs,"apex_code");        
					$cust_code=odbc_result($rs,"cust_code");        
					$cust_name=odbc_result($rs,"cust_name");        
					
					$apex_code=mb_strtoupper($apex_code);		
					$return_val['apex_code'] = $apex_code;
					$return_val['cust_code'] = $cust_code;
					$return_val['cust_name'] = $cust_name;
				
					echo json_encode($return_val);
					return json_encode($return_val);

				}
			}else{
					$return_val="Null";
					echo json_encode($return_val);
					return json_encode($return_val);

			}
					
?>